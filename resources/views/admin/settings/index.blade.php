
<x-admin-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Pengaturan Website
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola identitas, informasi kontak, media sosial, dan SEO TemuPendidikan.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- NOTIFIKASI SUKSES --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI VALIDASI --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4">
                <p class="mb-2 font-semibold text-red-700">
                    Terdapat kesalahan pada pengisian:
                </p>

                <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.settings.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- INFORMASI WEBSITE --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="font-bold text-slate-800">
                        Informasi Website
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Atur identitas dasar website yang ditampilkan kepada pengunjung.
                    </p>
                </div>

                <div class="grid gap-5 p-6">

                    <div>
                        <label for="site_name" class="mb-2 block text-sm font-medium text-slate-700">
                            Nama Website <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="site_name"
                            name="site_name"
                            value="{{ old('site_name', $settings->get('site_name', 'TemuPendidikan')) }}"
                            required
                            maxlength="100"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                        <p class="mt-1 text-xs text-slate-500">
                            Nama utama website.
                        </p>
                    </div>

                    <div>
                        <label for="site_tagline" class="mb-2 block text-sm font-medium text-slate-700">
                            Tagline
                        </label>

                        <input
                            type="text"
                            id="site_tagline"
                            name="site_tagline"
                            value="{{ old('site_tagline', $settings->get('site_tagline')) }}"
                            maxlength="255"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Contoh: Temukan Informasi Pendidikan dengan Mudah"
                        >
                    </div>

                    <div>
                        <label for="site_description" class="mb-2 block text-sm font-medium text-slate-700">
                            Deskripsi Website
                        </label>

                        <textarea
                            id="site_description"
                            name="site_description"
                            rows="4"
                            maxlength="1000"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Tuliskan deskripsi singkat website..."
                        >{{ old('site_description', $settings->get('site_description')) }}</textarea>
                    </div>

                </div>
            </section>

            {{-- LOGO DAN FAVICON --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="font-bold text-slate-800">
                        Logo dan Favicon
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Atur logo utama dan ikon website.
                    </p>
                </div>

                <div class="grid gap-6 p-6 md:grid-cols-2">

                    {{-- LOGO --}}
                    <div>
                        <label class="mb-3 block text-sm font-medium text-slate-700">
                            Logo Website
                        </label>

                        <div class="flex min-h-32 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5">
                            @if ($settings->get('site_logo'))
                                <img
                                    src="{{ asset('storage/' . $settings->get('site_logo')) }}"
                                    alt="Logo Website"
                                    class="max-h-24 max-w-full object-contain"
                                >
                            @else
                                <span class="text-sm text-slate-400">
                                    Belum ada logo
                                </span>
                            @endif
                        </div>

                        <input
                            type="file"
                            name="site_logo"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="mt-3 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100"
                        >

                        <p class="mt-2 text-xs text-slate-500">
                            Format JPG, PNG, WEBP. Maksimal 2 MB.
                        </p>
                    </div>

                    {{-- FAVICON --}}
                    <div>
                        <label class="mb-3 block text-sm font-medium text-slate-700">
                            Favicon Website
                        </label>

                        <div class="flex min-h-32 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5">
                            @if ($settings->get('site_favicon'))
                                <img
                                    src="{{ asset('storage/' . $settings->get('site_favicon')) }}"
                                    alt="Favicon Website"
                                    class="h-16 w-16 object-contain"
                                >
                            @else
                                <span class="text-sm text-slate-400">
                                    Belum ada favicon
                                </span>
                            @endif
                        </div>

                        <input
                            type="file"
                            name="site_favicon"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="mt-3 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100"
                        >

                        <p class="mt-2 text-xs text-slate-500">
                            Format JPG, PNG, WEBP. Maksimal 1 MB.
                        </p>
                    </div>

                </div>
            </section>

            {{-- INFORMASI KONTAK --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="font-bold text-slate-800">
                        Informasi Kontak
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Informasi yang dapat digunakan pengunjung untuk menghubungi pengelola website.
                    </p>
                </div>

                <div class="grid gap-5 p-6 md:grid-cols-2">

                    <div>
                        <label for="contact_email" class="mb-2 block text-sm font-medium text-slate-700">
                            Email Resmi
                        </label>

                        <input
                            type="email"
                            id="contact_email"
                            name="contact_email"
                            value="{{ old('contact_email', $settings->get('contact_email')) }}"
                            maxlength="255"
                            placeholder="contoh@email.com"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="contact_phone" class="mb-2 block text-sm font-medium text-slate-700">
                            Nomor Telepon
                        </label>

                        <input
                            type="text"
                            id="contact_phone"
                            name="contact_phone"
                            value="{{ old('contact_phone', $settings->get('contact_phone')) }}"
                            maxlength="30"
                            placeholder="021xxxxxxxx"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="contact_whatsapp" class="mb-2 block text-sm font-medium text-slate-700">
                            Nomor WhatsApp
                        </label>

                        <input
                            type="text"
                            id="contact_whatsapp"
                            name="contact_whatsapp"
                            value="{{ old('contact_whatsapp', $settings->get('contact_whatsapp')) }}"
                            maxlength="30"
                            placeholder="628xxxxxxxxxx"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                        <p class="mt-1 text-xs text-slate-500">
                            Gunakan kode negara, misalnya 628xxxxxxxxxx.
                        </p>
                    </div>

                    <div>
                        <label for="contact_address" class="mb-2 block text-sm font-medium text-slate-700">
                            Alamat Pengelola
                        </label>

                        <textarea
                            id="contact_address"
                            name="contact_address"
                            rows="3"
                            maxlength="500"
                            placeholder="Masukkan alamat pengelola website..."
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >{{ old('contact_address', $settings->get('contact_address')) }}</textarea>
                    </div>

                </div>
            </section>

            {{-- MEDIA SOSIAL --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="font-bold text-slate-800">
                        Media Sosial
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Masukkan tautan akun media sosial resmi TemuPendidikan.
                    </p>
                </div>

                <div class="grid gap-5 p-6">

                    <div>
                        <label for="social_instagram" class="mb-2 block text-sm font-medium text-slate-700">
                            Instagram
                        </label>

                        <input
                            type="url"
                            id="social_instagram"
                            name="social_instagram"
                            value="{{ old('social_instagram', $settings->get('social_instagram')) }}"
                            maxlength="255"
                            placeholder="https://www.instagram.com/username"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="social_facebook" class="mb-2 block text-sm font-medium text-slate-700">
                            Facebook
                        </label>

                        <input
                            type="url"
                            id="social_facebook"
                            name="social_facebook"
                            value="{{ old('social_facebook', $settings->get('social_facebook')) }}"
                            maxlength="255"
                            placeholder="https://www.facebook.com/username"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="social_youtube" class="mb-2 block text-sm font-medium text-slate-700">
                            YouTube
                        </label>

                        <input
                            type="url"
                            id="social_youtube"
                            name="social_youtube"
                            value="{{ old('social_youtube', $settings->get('social_youtube')) }}"
                            maxlength="255"
                            placeholder="https://www.youtube.com/@channel"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                </div>
            </section>

            {{-- SEO WEBSITE --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="font-bold text-slate-800">
                        SEO Website
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Atur judul dan deskripsi yang dapat digunakan mesin pencari untuk mengenali website.
                    </p>
                </div>

                <div class="grid gap-5 p-6">

                    <div>
                        <label for="meta_title" class="mb-2 block text-sm font-medium text-slate-700">
                            Meta Title
                        </label>

                        <input
                            type="text"
                            id="meta_title"
                            name="meta_title"
                            value="{{ old('meta_title', $settings->get('meta_title')) }}"
                            maxlength="70"
                            placeholder="TemuPendidikan - Informasi Pendidikan"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                        <p class="mt-1 text-xs text-slate-500">
                            Maksimal 70 karakter. Judul untuk identitas halaman di mesin pencari.
                        </p>
                    </div>

                    <div>
                        <label for="meta_description" class="mb-2 block text-sm font-medium text-slate-700">
                            Meta Description
                        </label>

                        <textarea
                            id="meta_description"
                            name="meta_description"
                            rows="4"
                            maxlength="300"
                            placeholder="Temukan informasi sekolah, universitas, dan perpustakaan melalui TemuPendidikan."
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >{{ old('meta_description', $settings->get('meta_description')) }}</textarea>

                        <p class="mt-1 text-xs text-slate-500">
                            Maksimal 300 karakter. Jelaskan secara singkat tujuan dan layanan website.
                        </p>
                    </div>

                    {{-- PRATINJAU SEO --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Pratinjau hasil pencarian
                        </p>

                        <div class="max-w-2xl">
                            <p class="text-sm text-green-700">
                                {{ url('/') }}
                            </p>

                            <h4
                                id="seo-preview-title"
                                class="mt-1 text-lg font-medium text-blue-700"
                            >
                                {{ $settings->get('meta_title') ?: 'TemuPendidikan - Informasi Pendidikan' }}
                            </h4>

                            <p
                                id="seo-preview-description"
                                class="mt-1 text-sm leading-relaxed text-slate-600"
                            >
                                {{ $settings->get('meta_description') ?: 'Temukan informasi sekolah, universitas, dan perpustakaan melalui TemuPendidikan.' }}
                            </p>
                        </div>
                    </div>

                </div>
            </section>

            {{-- TOMBOL SIMPAN --}}
            <div class="flex justify-end">
                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Simpan Pengaturan
                </button>
            </div>

        </form>

    </div>

    {{-- SCRIPT PRATINJAU SEO --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const titleInput = document.getElementById('meta_title');
            const descriptionInput = document.getElementById('meta_description');

            const previewTitle = document.getElementById('seo-preview-title');
            const previewDescription = document.getElementById('seo-preview-description');

            const defaultTitle = 'TemuPendidikan - Informasi Pendidikan';
            const defaultDescription = 'Temukan informasi sekolah, universitas, dan perpustakaan melalui TemuPendidikan.';

            titleInput.addEventListener('input', function () {
                previewTitle.textContent = this.value.trim() || defaultTitle;
            });

            descriptionInput.addEventListener('input', function () {
                previewDescription.textContent = this.value.trim() || defaultDescription;
            });
        });
    </script>

</x-admin-layout>
