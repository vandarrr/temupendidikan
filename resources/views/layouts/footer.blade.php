
@php
    $siteName = $siteSettings->get('site_name', 'TemuPendidikan');
    $siteTagline = $siteSettings->get('site_tagline', 'Temukan informasi pendidikan');
    $siteDescription = $siteSettings->get('site_description', '');
    $siteLogo = $siteSettings->get('site_logo');

    $email = $siteSettings->get('contact_email');
    $phone = $siteSettings->get('contact_phone');
    $whatsapp = $siteSettings->get('contact_whatsapp');
    $address = $siteSettings->get('contact_address');

    $instagram = $siteSettings->get('social_instagram');
    $facebook = $siteSettings->get('social_facebook');
    $youtube = $siteSettings->get('social_youtube');

    // Normalisasi nomor WhatsApp Indonesia
    $whatsappNumber = preg_replace('/\D/', '', $whatsapp ?? '');

    if (str_starts_with($whatsappNumber, '0')) {
        $whatsappNumber = '62' . substr($whatsappNumber, 1);
    } elseif (str_starts_with($whatsappNumber, '8')) {
        $whatsappNumber = '62' . $whatsappNumber;
    }
@endphp

<footer class="site-footer">
    <div class="footer-container">

        {{-- KOLOM 1: IDENTITAS WEBSITE --}}
        <div class="footer-column footer-about">

            <div class="footer-brand">
                @if ($siteLogo)
                    <img
                        src="{{ asset('storage/' . $siteLogo) }}"
                        alt="{{ $siteName }}"
                        class="footer-logo"
                    >
                @else
                    <div class="footer-logo-placeholder">
                        {{-- Ikon pendidikan SVG --}}
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M2 9.5 12 4l10 5.5L12 15 2 9.5Z"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M6 12v5c3.5 2.5 8.5 2.5 12 0v-5M22 9.5V16"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                        </svg>
                    </div>
                @endif

                <div>
                    <h3>{{ $siteName }}</h3>
                    <p>{{ $siteTagline }}</p>
                </div>
            </div>

            @if ($siteDescription)
                <p class="footer-description">
                    {{ $siteDescription }}
                </p>
            @endif

        </div>

        {{-- KOLOM 2: INFORMASI KONTAK --}}
        <div class="footer-column">

            <h3 class="footer-heading">Hubungi Kami</h3>

            <ul class="footer-list">

                {{-- EMAIL --}}
                @if ($email)
                    <li>
                        <span class="footer-contact-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect
                                    x="3"
                                    y="5"
                                    width="18"
                                    height="14"
                                    rx="2"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />
                                <path
                                    d="m4 7 8 6 8-6"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>

                        <a href="mailto:{{ $email }}">
                            {{ $email }}
                        </a>
                    </li>
                @endif

                {{-- TELEPON --}}
                @if ($phone)
                    <li>
                        <span class="footer-contact-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M6.5 3.5h3l1.5 4-2 1.5a15 15 0 0 0 6 6l1.5-2 4 1.5v3c0 1.1-.9 2-2 2C10 19.5 4.5 14 4.5 5.5c0-1.1.9-2 2-2Z"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>

                        <a href="tel:{{ $phone }}">
                            {{ $phone }}
                        </a>
                    </li>
                @endif

                {{-- WHATSAPP --}}
                @if ($whatsappNumber)
                    <li>
                        <span class="footer-contact-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.5-4A8 8 0 1 1 20 11.5Z"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                                <path
                                    d="M9 8.5c.5 2 2 3.5 4 4.5l1.5-1 2 1c-.5 2-2 2.5-3 2.5-3.5-.5-6-3-6.5-6.5 0-1 1-2.5 2-2.5l1 2Z"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.4"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>

                        <a
                            href="https://wa.me/{{ $whatsappNumber }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Hubungi melalui WhatsApp
                        </a>
                    </li>
                @endif

                {{-- ALAMAT --}}
                @if ($address)
                    <li>
                        <span class="footer-contact-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linejoin="round"
                                />
                                <circle
                                    cx="12"
                                    cy="10"
                                    r="2.5"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />
                            </svg>
                        </span>

                        <span>{{ $address }}</span>
                    </li>
                @endif

            </ul>
        </div>

        {{-- KOLOM 3: MEDIA SOSIAL --}}
        <div class="footer-column">

            <h3 class="footer-heading">Ikuti Kami</h3>

            <p class="footer-social-text">
                Temukan informasi dan pembaruan terbaru dari kami.
            </p>

            <div class="footer-social">

                {{-- INSTAGRAM --}}
                @if ($instagram)
                    <a
                        href="{{ $instagram }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram"
                        title="Instagram"
                        class="social-instagram"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect
                                x="3"
                                y="3"
                                width="18"
                                height="18"
                                rx="5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            />
                            <circle
                                cx="12"
                                cy="12"
                                r="4"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            />
                            <circle
                                cx="17.5"
                                cy="6.5"
                                r="1.2"
                                fill="currentColor"
                            />
                        </svg>
                    </a>
                @endif

                {{-- FACEBOOK --}}
                @if ($facebook)
                    <a
                        href="{{ $facebook }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Facebook"
                        title="Facebook"
                        class="social-facebook"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                fill="currentColor"
                                d="M13.5 21v-8h2.7l.4-3.1h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.7c-.8-.1-1.7-.2-2.5-.2-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13h2.8v8z"
                            />
                        </svg>
                    </a>
                @endif

                {{-- YOUTUBE --}}
                @if ($youtube)
                    <a
                        href="{{ $youtube }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="YouTube"
                        title="YouTube"
                        class="social-youtube"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                fill="currentColor"
                                d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.7V8.3l6.3 3.7z"
                            />
                        </svg>
                    </a>
                @endif

            </div>
        </div>

    </div>

    {{-- COPYRIGHT --}}
    <div class="footer-bottom">
        <p>
            &copy; {{ date('Y') }} {{ $siteName }}.
            Semua hak dilindungi.
        </p>
    </div>
</footer>

<style>
    /* ========================================
       FOOTER UTAMA
    ======================================== */

    .site-footer {
        background: #111827;
        color: #d1d5db;
        padding: 55px 7% 0;
        margin-top: 60px;
        font-family: inherit;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr;
        gap: 45px;
        padding-bottom: 40px;
    }

    .footer-column {
        min-width: 0;
    }

    /* ========================================
       IDENTITAS WEBSITE
    ======================================== */

    .footer-brand {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 18px;
    }

    .footer-logo {
        width: 55px;
        height: 55px;
        object-fit: contain;
        border-radius: 8px;
    }

    .footer-logo-placeholder {
        width: 55px;
        height: 55px;
        min-width: 55px;
        border-radius: 10px;
        background: #4f46e5;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
    }

    .footer-logo-placeholder svg {
        width: 29px;
        height: 29px;
    }

    .footer-brand h3 {
        color: #ffffff;
        font-size: 21px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .footer-brand p {
        color: #9ca3af;
        font-size: 13px;
        margin: 0;
    }

    .footer-description,
    .footer-social-text {
        color: #9ca3af;
        font-size: 14px;
        line-height: 1.8;
    }

    .footer-description {
        margin: 0;
    }

    /* ========================================
       JUDUL KOLOM
    ======================================== */

    .footer-heading {
        color: #ffffff;
        font-size: 17px;
        font-weight: 700;
        margin: 5px 0 22px;
    }

    /* ========================================
       INFORMASI KONTAK
    ======================================== */

    .footer-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 15px;
        font-size: 14px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .footer-contact-icon {
        width: 18px;
        min-width: 18px;
        height: 18px;
        margin-top: 3px;
        color: #818cf8;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .footer-contact-icon svg {
        width: 18px;
        height: 18px;
        display: block;
    }

    .footer-list a {
        color: #d1d5db;
        text-decoration: none;
        transition: color 0.2s ease;
        overflow-wrap: anywhere;
    }

    .footer-list a:hover {
        color: #818cf8;
    }

    /* ========================================
       MEDIA SOSIAL
    ======================================== */

    .footer-social-text {
        margin: 0;
    }

    .footer-social {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 20px;
    }

    .footer-social a {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 50%;
        background: #1f2937;
        color: #ffffff;

        display: flex;
        align-items: center;
        justify-content: center;

        text-decoration: none;
        transition:
            background 0.25s ease,
            color 0.25s ease,
            transform 0.25s ease;
    }

    .footer-social svg {
        width: 21px;
        height: 21px;
        display: block;
    }

    .footer-social a:hover {
        transform: translateY(-4px);
        color: #ffffff;
    }

    .footer-social .social-instagram:hover {
        background: #E1306C;
    }

    .footer-social .social-facebook:hover {
        background: #1877F2;
    }

    .footer-social .social-youtube:hover {
        background: #FF0000;
    }

    /* ========================================
       COPYRIGHT
    ======================================== */

    .footer-bottom {
        border-top: 1px solid #374151;
        padding: 22px 0;
        text-align: center;
    }

    .footer-bottom p {
        color: #9ca3af;
        font-size: 13px;
        margin: 0;
    }

    /* ========================================
       RESPONSIVE TABLET & MOBILE
    ======================================== */

    @media (max-width: 768px) {
        .site-footer {
            padding: 40px 6% 0;
        }

        .footer-container {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .footer-heading {
            margin-bottom: 16px;
        }
    }

    @media (max-width: 480px) {
        .site-footer {
            padding: 35px 20px 0;
        }

        .footer-brand h3 {
            font-size: 19px;
        }

        .footer-social a {
            width: 42px;
            height: 42px;
            min-width: 42px;
        }
    }

    /* ========================================
       AKSESIBILITAS
    ======================================== */

    .footer-social a:focus-visible,
    .footer-list a:focus-visible {
        outline: 2px solid #818cf8;
        outline-offset: 4px;
    }

    @media (prefers-reduced-motion: reduce) {
        .footer-social a,
        .footer-list a {
            transition: none;
        }
    }
</style>

