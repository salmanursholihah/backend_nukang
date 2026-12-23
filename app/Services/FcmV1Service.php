<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Kirim push notification lewat FCM HTTP v1 (API lama /fcm/send sudah dimatikan Google).
 *
 * Setup:
 *  1. Firebase Console → Project settings → Service accounts → Generate new private key.
 *  2. Simpan file JSON di storage/app/firebase/service-account.json
 *     (atau set FCM_CREDENTIALS di .env ke path lain). JANGAN di-commit ke git.
 *  3. Project Firebase HARUS sama dengan google-services.json yang dipakai aplikasi Flutter.
 *
 * Tanpa dependency tambahan: token OAuth dibuat sendiri (JWT RS256 via openssl).
 */
class FcmV1Service
{
    public const OK            = 'ok';
    public const INVALID_TOKEN = 'invalid_token';
    public const ERROR         = 'error';

    private static function credentials(): ?array
    {
        $path = config('services.fcm.credentials');
        if (! $path || ! is_file($path)) {
            return null;
        }
        $json = json_decode((string) file_get_contents($path), true);
        if (! is_array($json) || empty($json['client_email']) || empty($json['private_key']) || empty($json['project_id'])) {
            return null;
        }
        return $json;
    }

    private static function b64url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function accessToken(array $cred): ?string
    {
        return Cache::remember('fcm_v1_access_token', now()->addMinutes(50), function () use ($cred) {
            $now    = time();
            $header = self::b64url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
            $claims = self::b64url(json_encode([
                'iss'   => $cred['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud'   => 'https://oauth2.googleapis.com/token',
                'iat'   => $now,
                'exp'   => $now + 3600,
            ]));

            $signature = '';
            $input     = $header . '.' . $claims;
            if (! openssl_sign($input, $signature, $cred['private_key'], OPENSSL_ALGO_SHA256)) {
                Log::error('FCM: gagal menandatangani JWT (private_key tidak valid?)');
                return null;
            }

            try {
                $res = (new Client(['timeout' => 8]))->post('https://oauth2.googleapis.com/token', [
                    'form_params' => [
                        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                        'assertion'  => $input . '.' . self::b64url($signature),
                    ],
                ]);
                $body = json_decode((string) $res->getBody(), true);
                return $body['access_token'] ?? null;
            } catch (\Throwable $e) {
                Log::error('FCM: gagal mengambil access token: ' . $e->getMessage());
                return null;
            }
        });
    }

    /**
     * @param array<string,mixed> $data nilai apa pun; akan dikonversi ke string sesuai syarat FCM
     */
    public static function send(string $token, string $title, string $body, array $data = []): string
    {
        $cred = self::credentials();
        if (! $cred) {
            Log::warning('FCM: service account belum ada / tidak valid (services.fcm.credentials). Push dilewati.');
            return self::ERROR;
        }

        $access = self::accessToken($cred);
        if (! $access) {
            Cache::forget('fcm_v1_access_token');
            return self::ERROR;
        }

        $strData = [];
        foreach ($data as $k => $v) {
            $strData[(string) $k] = is_array($v) || is_object($v)
                ? json_encode($v)
                : (is_null($v) ? '' : (string) $v);
        }

        $message = [
            'token'        => $token,
            'notification' => ['title' => $title, 'body' => $body],
            'android'      => ['priority' => 'HIGH', 'notification' => ['sound' => 'default']],
            'apns'         => ['payload' => ['aps' => ['sound' => 'default']]],
        ];
        if ($strData) {
            $message['data'] = $strData;
        }

        try {
            (new Client(['timeout' => 8]))->post(
                "https://fcm.googleapis.com/v1/projects/{$cred['project_id']}/messages:send",
                [
                    'headers' => ['Authorization' => 'Bearer ' . $access],
                    'json'    => ['message' => $message],
                ]
            );
            return self::OK;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $status = $e->getResponse()->getStatusCode();
            $raw    = (string) $e->getResponse()->getBody();

            if ($status === 401) {
                Cache::forget('fcm_v1_access_token'); // token kedaluwarsa, coba lagi di pengiriman berikutnya
            }
            if ($status === 404 || str_contains($raw, 'UNREGISTERED') || str_contains($raw, 'INVALID_ARGUMENT')) {
                Log::info('FCM: token tidak valid/terlepas', ['status' => $status]);
                return self::INVALID_TOKEN;
            }
            Log::error('FCM send error', ['status' => $status, 'body' => mb_substr($raw, 0, 500)]);
            return self::ERROR;
        } catch (\Throwable $e) {
            Log::error('FCM send error: ' . $e->getMessage());
            return self::ERROR;
        }
    }
}
