<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    /**
     * Daftar field yang bisa diedit superadmin, dikelompokkan per section
     * landing page. Tambah baris di sini kalau butuh field baru.
     */
    private array $fields = [
        'hero' => [
            'hero_title' => 'Judul Hero',
            'hero_subtitle' => 'Sub judul Hero',
            'hero_cta_primary_text' => 'Teks tombol utama (Cari Jasa)',
            'hero_cta_primary_link' => 'Link tombol utama',
            'hero_cta_secondary_text' => 'Teks tombol kedua (Daftar Mitra)',
            'hero_cta_secondary_link' => 'Link tombol kedua',
        ],
        'search' => [
            'search_placeholder' => 'Placeholder kolom pencarian',
        ],
        'cta_mitra' => [
            'cta_mitra_title' => 'Judul CTA Mitra',
            'cta_mitra_subtitle' => 'Sub judul CTA Mitra',
            'cta_mitra_button_text' => 'Teks tombol CTA Mitra',
        ],
        'footer' => [
            'footer_tagline' => 'Tagline footer',
            'footer_copyright' => 'Teks copyright',
            'social_instagram' => 'Link Instagram',
            'social_facebook' => 'Link Facebook',
            'social_twitter' => 'Link Twitter/X',
            'social_youtube' => 'Link YouTube',
        ],
    ];

    public function edit()
    {
        $values = SiteSetting::all()->pluck('value', 'key');

        return view('admin.landing.settings.edit', [
            'fieldGroups' => $this->fields,
            'values' => $values,
        ]);
    }

    public function update(Request $request)
    {
        $allKeys = collect($this->fields)->flatMap(fn ($group) => array_keys($group));

        $validated = $request->validate(
            $allKeys->mapWithKeys(fn ($key) => [$key => 'nullable|string|max:1000'])->toArray()
        );

        foreach ($this->fields as $group => $groupFields) {
            foreach ($groupFields as $key => $label) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $validated[$key] ?? null, 'group' => $group, 'label' => $label]
                );
            }
        }

        return back()->with('success', 'Pengaturan landing page berhasil diperbarui.');
    }
}