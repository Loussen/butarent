<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    @include('partials.seo')
    @vite('resources/css/app.css')
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/logos/favicon-32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/logos/favicon-16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/logos/apple-touch-icon.png">
    @vite('resources/js/flowbite.min.js')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.default.min.css">
    <style>
        html { scroll-behavior: smooth; }
        body { min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1 0 auto; }
        .ts-wrapper {
            width: 100%;
            border: 0 !important;
            box-shadow: none !important;
            background: transparent !important;
            padding: 0 !important;
        }
        .ts-control {
            border-radius: 0.5rem !important;
            border: 1px solid #d1d5db !important;
            min-height: 40px;
            padding: 0.35rem 0.65rem !important;
            box-shadow: none !important;
            background: #fff !important;
            outline: none !important;
        }
        .ts-wrapper.focus .ts-control {
            border-color: #D53338 !important;
            box-shadow: 0 0 0 2px rgba(213, 51, 56, 0.18) !important;
        }
        .ts-dropdown {
            border-radius: 0.5rem !important;
            border-color: #e5e7eb !important;
            overflow: hidden;
        }
        .ts-dropdown .active { background-color: #fdebec !important; color: #111827 !important; }
        button[data-collapse-toggle][aria-expanded="true"] > svg:nth-of-type(1) { display: none; }
        button[data-collapse-toggle][aria-expanded="true"] > svg:nth-of-type(2) { display: block; }
        .site-logo {
            display: block;
            height: 40px;
            width: auto;
            max-width: 160px;
            object-fit: contain;
        }
        @media (min-width: 1024px) {
            .site-logo { height: 44px; max-width: 180px; }
        }
    </style>
</head>

@php
    $isAdminUser = Auth::check() && Auth::user()->role === 'admin';
    $isAdminArea = request()->is('buta_manager/*');
@endphp

<body class="bg-sec-400">

    {{-- -------------------------------------------------------------- Header -------------------------------------------------------------- --}}
    @if ($isAdminUser && $isAdminArea)
        <header>
            <nav class="sticky top-0 z-40 border-b border-gray-200/80 bg-white/95 px-4 py-2 backdrop-blur lg:px-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mx-auto max-w-screen-xl">
                    <a href="{{ route('home') }}" class="flex items-center" title="{{ __('View site') }}">
                        <img loading="lazy" src="/images/logos/butarent-logo.png" class="site-logo mr-2" alt="{{ config('app.name') }}" />
                    </a>

                    <div class="flex items-center gap-2 lg:order-2">
                        @include('partials.lang-switcher')
                        <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown"
                            class="text-white bg-pr-400 hover:bg-pr-600 font-medium rounded-lg text-sm px-3 py-2.5 text-center inline-flex items-center"
                            type="button">
                            <img loading="lazy" src="/images/user.png" width="24" alt="user icon" class="mr-3">
                            <p>Admin ( {{ Auth::user()->name }} )</p>
                            <svg class="w-4 h-4 ml-2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                            <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
                                <li>
                                    <a href="{{ route('home') }}" class="block px-4 py-2 hover:bg-pr-200">{{ __('View site') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.profile.edit') }}" class="block px-4 py-2 hover:bg-pr-200">{{ __('Profile') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('adminDashboard') }}" class="block px-4 py-2 hover:bg-pr-200">{{ __('Dashboard') }}</a>
                                </li>
                                <li>
                                    <a class="block px-4 py-2 hover:bg-pr-200" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                                </li>
                            </ul>
                        </div>

                        <button data-collapse-toggle="mobile-menu-2" type="button"
                            class="inline-flex items-center p-2 text-pr-400 rounded-lg lg:hidden hover:bg-pr-50 focus:outline-none focus:ring-2 focus:ring-pr-200"
                            aria-controls="mobile-menu-2" aria-expanded="false">
                            <span class="sr-only">{{ __('Open main menu') }}</span>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <svg class="hidden w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="hidden order-last w-full justify-between items-center lg:order-1 lg:flex lg:w-auto" id="mobile-menu-2">
                        <ul class="flex flex-col font-medium lg:flex-row lg:space-x-8 lg:mt-0">
                            <li>
                                <a href="{{ route('adminDashboard') }}">
                                    <div class="group text-center">
                                        <div class="group-hover:cursor-pointer">{{ __('Dashboard') }}</div>
                                        <div class="block invisible bg-pr-400 w-20 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible"></div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('cars.index') }}">
                                    <div class="group text-center">
                                        <div class="group-hover:cursor-pointer">{{ __('Cars') }}</div>
                                        <div class="block invisible bg-pr-400 w-8 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible"></div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('insurances.index') }}">
                                    <div class="group text-center">
                                        <div class="group-hover:cursor-pointer">{{ __('Insurances') }}</div>
                                        <div class="block invisible bg-pr-400 w-20 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible"></div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('users') }}">
                                    <div class="group text-center">
                                        <div class="group-hover:cursor-pointer">{{ __('Users') }}</div>
                                        <div class="block invisible bg-pr-400 w-10 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible"></div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('siteContent.edit') }}">
                                    <div class="group text-center">
                                        <div class="group-hover:cursor-pointer">{{ __('Site content') }}</div>
                                        <div class="block invisible bg-pr-400 w-20 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible"></div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('pages.index') }}">
                                    <div class="group text-center">
                                        <div class="group-hover:cursor-pointer">{{ __('Pages') }}</div>
                                        <div class="block invisible bg-pr-400 w-12 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible"></div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
    @else
        <header>
            <nav class="sticky top-0 z-40 border-b border-gray-200/80 bg-white/95 px-4 py-2 backdrop-blur lg:px-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mx-auto max-w-screen-xl">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <img loading="lazy" src="/images/logos/butarent-logo.png" class="site-logo mr-2" alt="{{ config('app.name') }}" />
                    </a>

                    <div class="flex items-center gap-2 lg:order-2">
                        @include('partials.lang-switcher')

                        @auth
                            <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown"
                                class="text-white bg-pr-400 hover:bg-pr-600 font-medium rounded-lg text-sm px-3 py-2.5 text-center inline-flex items-center"
                                type="button">
                                <img loading="lazy" src="/images/user.png" width="24" alt="user icon" class="mr-3">
                                @if ($isAdminUser)
                                    Admin ( {{ Auth::user()->name }} )
                                @else
                                    {{ Auth::user()->name }}
                                @endif
                                <svg class="w-4 h-4 ml-2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                                <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
                                    @if ($isAdminUser)
                                        <li>
                                            <a href="{{ route('admin.profile.edit') }}" class="block px-4 py-2 hover:bg-pr-200">{{ __('Profile') }}</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('adminDashboard') }}" class="block px-4 py-2 hover:bg-pr-200">{{ __('admin panel') }}</a>
                                        </li>
                                    @else
                                        <li>
                                            <a href="{{ route('clientReservation') }}" class="block px-4 py-2 hover:bg-pr-200">{{ __('Reservations') }}</a>
                                        </li>
                                    @endif
                                    <li>
                                        <a class="block px-4 py-2 hover:bg-pr-200" href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                                    </li>
                                </ul>
                            </div>
                        @endauth

                        <button data-collapse-toggle="mobile-menu-2" type="button"
                            class="inline-flex items-center p-2 text-pr-400 rounded-lg lg:hidden hover:bg-pr-50 focus:outline-none focus:ring-2 focus:ring-pr-200"
                            aria-controls="mobile-menu-2" aria-expanded="false">
                            <span class="sr-only">{{ __('Open main menu') }}</span>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <svg class="hidden w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="hidden order-last w-full justify-between items-center lg:order-1 lg:flex lg:w-auto" id="mobile-menu-2">
                        <ul class="flex flex-col mt-4 font-medium lg:flex-row lg:space-x-8 lg:mt-0">
                            <li>
                                <a href="{{ route('home') }}">
                                    <div class="group text-center">
                                        <div class="group-hover:cursor-pointer">{{ __('Home') }}</div>
                                        <div class="block invisible bg-pr-400 w-12 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible"></div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('cars') }}">
                                    <div class="group text-center">
                                        <div class="group-hover:cursor-pointer">{{ __('Cars') }}</div>
                                        <div class="block invisible bg-pr-400 w-8 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible"></div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('location') }}">
                                    <div class="group text-center">
                                        <div class="group-hover:cursor-pointer">{{ __('Location') }}</div>
                                        <div class="block invisible bg-pr-400 w-16 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible"></div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('contact_us') }}">
                                    <div class="group text-center">
                                        <div class="group-hover:cursor-pointer">{{ __('Contact Us') }}</div>
                                        <div class="block invisible bg-pr-400 w-20 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible"></div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
    @endif

    {{-- --------------------------------------------------------------- Main  --------------------------------------------------------------- --}}
    <main>
        @include('partials.alerts')
        @yield('content')
    </main>
    {{-- --------------------------------------------------------------- Footer  --------------------------------------------------------------- --}}
    @if ($isAdminUser && $isAdminArea)
        <footer class="px-4 h-[100px] sm:p-6 bg-gray-800 flex justify-center items-center">
            <p class="text-gray-100 font-car font-medium text-5xl">{{ __('admin panel') }}</p>
        </footer>
    @else
        @php
            $footerBrand = setting('contact.company_name') ?: 'RealRentCar';
            $footerBrand = preg_replace('/\s+LLC$/i', '', $footerBrand) ?: 'RealRentCar';
            $socialLinks = collect([
                'facebook' => setting('social.facebook'),
                'instagram' => setting('social.instagram'),
                'whatsapp' => setting('social.whatsapp'),
                'telegram' => setting('social.telegram'),
                'youtube' => setting('social.youtube'),
                'tiktok' => setting('social.tiktok'),
                'linkedin' => setting('social.linkedin'),
                'x' => setting('social.x'),
            ])->filter(fn ($url) => filled($url));
        @endphp

        <footer class="site-footer">
            <div class="site-footer-inner">
                <div class="site-footer-grid">
                    <div class="site-footer-brand">
                        <a href="{{ route('home') }}">
                            <img loading="lazy" src="/images/logos/butarent-logo-light.png" alt="{{ $footerBrand }}">
                        </a>
                        <p>{{ setting('contact.company_name', $footerBrand) }}</p>
                        @if (setting('contact.phone'))
                            <a class="site-footer-phone" href="tel:{{ preg_replace('/\s+/', '', setting('contact.phone')) }}">{{ setting('contact.phone') }}</a>
                        @endif
                    </div>

                    <div>
                        <h2>{{ __('Menu') }}</h2>
                        <ul>
                            <li><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
                            <li><a href="{{ route('cars') }}">{{ __('Cars') }}</a></li>
                            <li><a href="{{ route('location') }}">{{ __('Location') }}</a></li>
                            <li><a href="{{ route('contact_us') }}">{{ __('Contact Us') }}</a></li>
                        </ul>
                    </div>

                    <div>
                        <h2>{{ __('Cars') }}</h2>
                        <ul>
                            <li><a href="{{ route('cars') }}">{{ __('All rental cars') }}</a></li>
                            <li><a href="{{ route('carSearch') }}">{{ __('Search') }}</a></li>
                            @auth
                                @if (! $isAdminUser)
                                    <li><a href="{{ route('clientReservation') }}">{{ __('Reservations') }}</a></li>
                                @endif
                            @endauth
                        </ul>
                    </div>

                    <div>
                        <h2>{{ __('Legal') }}</h2>
                        <ul>
                            <li><a href="{{ route('privacy_policy') }}">{{ __('Privacy Policy') }}</a></li>
                            <li><a href="{{ route('terms_conditions') }}">{{ __('Terms & Conditions') }}</a></li>
                            <li><a href="{{ route('contact_us') }}">{{ __('Contact Us') }}</a></li>
                        </ul>
                    </div>
                </div>

                <div class="site-footer-bottom">
                    <span>© {{ date('Y') }} <a href="{{ route('home') }}">{{ $footerBrand }}</a>. {{ __('All Rights Reserved.') }}</span>

                    @php $footerSocial = $socialLinks->except('whatsapp'); @endphp
                    @if ($footerSocial->isNotEmpty())
                        <div class="site-footer-social">
                            @foreach ($footerSocial as $network => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($network) }}">
                                    @include('partials.social-icon', ['network' => $network])
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <button type="button" class="site-footer-top" onclick="scrollToTop();" aria-label="{{ __('Back to top') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 4l-7 7h4v9h6v-9h4l-7-7z"/>
                    </svg>
                </button>
            </div>
        </footer>

        <style>
            .site-footer { background: #1f2937; color: #9ca3af; padding: 2.5rem 1rem 1.5rem; }
            .site-footer-inner { position: relative; max-width: 1280px; margin: 0 auto; }
            .site-footer-grid {
                display: grid;
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            @media (min-width: 768px) {
                .site-footer-grid { grid-template-columns: 1.4fr 1fr 1fr 1fr; gap: 1.5rem 2rem; align-items: start; }
            }
            .site-footer-brand img {
                height: 52px;
                width: auto;
                max-width: 200px;
                object-fit: contain;
                display: block;
                margin-bottom: 0.75rem;
            }
            .site-footer-brand p { margin: 0 0 0.35rem; color: #d1d5db; font-size: 0.9rem; }
            .site-footer-phone { color: #D53338; font-weight: 600; text-decoration: none; font-size: 0.95rem; }
            .site-footer-phone:hover { text-decoration: underline; }
            .site-footer h2 {
                margin: 0 0 0.85rem;
                color: #fff;
                font-size: 0.8rem;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }
            .site-footer ul { list-style: none; margin: 0; padding: 0; }
            .site-footer li + li { margin-top: 0.55rem; }
            .site-footer a { color: #9ca3af; text-decoration: none; font-size: 0.9rem; }
            .site-footer a:hover { color: #fff; text-decoration: underline; }
            .site-footer-bottom {
                margin-top: 2rem;
                padding-top: 1.25rem;
                border-top: 1px solid #374151;
                display: flex;
                flex-wrap: wrap;
                gap: 1rem;
                align-items: center;
                justify-content: space-between;
            }
            .site-footer-bottom span { font-size: 0.85rem; color: #9ca3af; }
            .site-footer-bottom span a { color: #d1d5db; }
            .site-footer-social { display: flex; flex-wrap: wrap; gap: 0.5rem; }
            .site-footer-social a {
                width: 36px; height: 36px; border-radius: 9999px;
                display: inline-flex; align-items: center; justify-content: center;
                background: #374151; color: #fff; text-decoration: none;
            }
            .site-footer-social a svg { fill: currentColor; color: inherit; }
            .site-footer-social a:hover,
            .site-footer-social a:focus-visible {
                background: #D53338;
                color: #ffffff;
                text-decoration: none;
            }
            .site-footer-social a:hover svg,
            .site-footer-social a:focus-visible svg {
                fill: #ffffff;
                color: #ffffff;
            }
            .site-footer-top {
                position: fixed;
                right: 1.25rem;
                bottom: 5.5rem;
                z-index: 61;
                width: 48px;
                height: 48px;
                border: 0;
                border-radius: 9999px;
                background: #D53338;
                color: #ffffff;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            }
            @media (min-width: 768px) {
                .site-footer-top { right: 1.65rem; bottom: 6rem; }
            }
            .site-footer-top svg {
                width: 18px;
                height: 18px;
                fill: #ffffff;
                display: block;
            }
            .site-footer-top:hover,
            .site-footer-top:focus-visible {
                background: #a82529;
                color: #ffffff;
                outline: none;
            }
            .site-footer-top:hover svg,
            .site-footer-top:focus-visible svg {
                fill: #ffffff;
            }
        </style>
    @endif


    @unless ($isAdminUser && $isAdminArea)
        @php
            $whatsappFloat = setting('social.whatsapp') ?: 'https://wa.me/994997777675';
            if (! str_starts_with($whatsappFloat, 'http')) {
                $digits = preg_replace('/\D+/', '', $whatsappFloat);
                $whatsappFloat = 'https://wa.me/' . ltrim($digits, '0');
            }
        @endphp
        <a href="{{ $whatsappFloat }}"
            class="whatsapp-float"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="WhatsApp">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </a>
        <style>
            .whatsapp-float {
                position: fixed;
                right: 1.1rem;
                bottom: 1.1rem;
                z-index: 60;
                width: 56px;
                height: 56px;
                border-radius: 9999px;
                background: #25D366;
                color: #fff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.22);
                text-decoration: none;
                transition: transform .15s ease, background .15s ease;
            }
            .whatsapp-float svg {
                width: 30px;
                height: 30px;
                fill: currentColor;
                display: block;
            }
            .whatsapp-float:hover,
            .whatsapp-float:focus-visible {
                background: #1ebe57;
                transform: translateY(-2px) scale(1.04);
                outline: none;
            }
            @media (min-width: 768px) {
                .whatsapp-float { right: 1.5rem; bottom: 1.5rem; }
            }
        </style>
    @endunless
</body>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    window.createSearchableSelect = function (el, options) {
        if (!el || typeof TomSelect === 'undefined') {
            return null;
        }
        if (el.tomselect) {
            el.tomselect.destroy();
        }
        return new TomSelect(el, Object.assign({
            allowEmptyOption: true,
            create: false,
            maxOptions: null,
            sortField: { field: 'text', direction: 'asc' },
            placeholder: el.getAttribute('data-placeholder') || @json(__('Type to search...')),
            plugins: ['dropdown_input'],
            render: {
                no_results: function () {
                    return '<div class="no-results">' + @json(__('No results found')) + '</div>';
                }
            }
        }, options || {}));
    };

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('select.js-searchable').forEach(function (el) {
            window.createSearchableSelect(el);
        });
    });
</script>

</html>
