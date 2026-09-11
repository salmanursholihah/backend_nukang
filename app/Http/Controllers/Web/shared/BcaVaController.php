<?php

namespace App\Http\Controllers\Web\shared;

use App\Http\Controllers\Controller;
use App\Services\BcaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BcaVaController extends Controller
{
    // GET /bca/token — admin utility page to check/generate token
    public function token(BcaService $bca): View
    {
        $tokenData = $bca->getToken();

        return view('bca.token', [
            'token' => $tokenData,
        ]);
    }

    // Webhook remains server-to-server; keep as JSON even in web module,
    // routed outside auth middleware (POST /bca/callback)
    public function callback(Request $request)
    {
        Log::info('BCA CALLBACK DATA:', $request->all());

        return response()->json([
            'responseCode'    => '2002500',
            'responseMessage' => 'Success',
        ]);
    }

    // POST /bca/virtual-account — admin action to manually generate a VA
    public function createVa(BcaService $bca): RedirectResponse
    {
        $tokenData = $bca->getToken();
        $token     = $tokenData['access_token'];

        $data = ['amount' => '10000'];
        $body = json_encode($data, JSON_UNESCAPED_SLASHES);

        $timestamp = $bca->generateTimestamp();
        $signature = $bca->generateSignature('POST', '/va/bca-va', $token, $body, $timestamp);

        $response = Http::withHeaders([
            'Authorization'   => 'Bearer ' . $token,
            'X-BCA-Key'       => env('BCA_CLIENT_ID'),
            'X-BCA-Timestamp' => $timestamp,
            'X-BCA-Signature' => $signature,
            'Content-Type'    => 'application/json',
        ])->post('https://sandbox.bca.co.id/va/bca-va', $data);

        return back()->with('success', 'VA berhasil dibuat.')->with('va_response', $response->json());
    }
}