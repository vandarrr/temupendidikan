<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan website.
     */
    public function index(): View
    {
        $settings = Setting::pluck('value', 'key');

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Menyimpan seluruh pengaturan website.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([

            // INFORMASI WEBSITE
            'site_name' => [
                'required',
                'string',
                'max:100',
            ],
            'site_tagline' => [
                'nullable',
                'string',
                'max:255',
            ],
            'site_description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            // LOGO DAN FAVICON
            'site_logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'site_favicon' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:1024',
            ],

            // INFORMASI KONTAK
            'contact_email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'contact_phone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'contact_whatsapp' => [
                'nullable',
                'string',
                'max:30',
            ],
            'contact_address' => [
                'nullable',
                'string',
                'max:500',
            ],

            // MEDIA SOSIAL
            'social_instagram' => [
                'nullable',
                'url',
                'max:255',
            ],
            'social_facebook' => [
                'nullable',
                'url',
                'max:255',
            ],
            'social_youtube' => [
                'nullable',
                'url',
                'max:255',
            ],

            // SEO WEBSITE
            'meta_title' => [
                'nullable',
                'string',
                'max:70',
            ],
            'meta_description' => [
                'nullable',
                'string',
                'max:300',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | INFORMASI WEBSITE
        |--------------------------------------------------------------------------
        */

        $generalFields = [
            'site_name',
            'site_tagline',
            'site_description',
        ];

        foreach ($generalFields as $field) {
            Setting::setValue(
                'general',
                $field,
                $validated[$field] ?? null
            );
        }

        /*
        |--------------------------------------------------------------------------
        | INFORMASI KONTAK
        |--------------------------------------------------------------------------
        */

        $contactFields = [
            'contact_email',
            'contact_phone',
            'contact_whatsapp',
            'contact_address',
        ];

        foreach ($contactFields as $field) {
            Setting::setValue(
                'contact',
                $field,
                $validated[$field] ?? null
            );
        }

        /*
        |--------------------------------------------------------------------------
        | MEDIA SOSIAL
        |--------------------------------------------------------------------------
        */

        $socialFields = [
            'social_instagram',
            'social_facebook',
            'social_youtube',
        ];

        foreach ($socialFields as $field) {
            Setting::setValue(
                'social',
                $field,
                $validated[$field] ?? null
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SEO WEBSITE
        |--------------------------------------------------------------------------
        */

        $seoFields = [
            'meta_title',
            'meta_description',
        ];

        foreach ($seoFields as $field) {
            Setting::setValue(
                'seo',
                $field,
                $validated[$field] ?? null
            );
        }

        /*
        |--------------------------------------------------------------------------
        | UPLOAD LOGO DAN FAVICON
        |--------------------------------------------------------------------------
        */

        $fileFields = [
            'site_logo' => 'settings/logo',
            'site_favicon' => 'settings/favicon',
        ];

        foreach ($fileFields as $field => $directory) {

            if (!$request->hasFile($field)) {
                continue;
            }

            $oldPath = Setting::getValue($field);

            // Upload file baru
            $newPath = $request->file($field)
                ->store($directory, 'public');

            // Simpan lokasi file baru
            Setting::setValue(
                'general',
                $field,
                $newPath
            );

            // Hapus file lama setelah file baru tersimpan
            if (
                $oldPath &&
                $oldPath !== $newPath &&
                Storage::disk('public')->exists($oldPath)
            ) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('admin.settings.index')
            ->with(
                'success',
                'Pengaturan website berhasil diperbarui.'
            );
    }
}
