
<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            {{-- LOGO DAN NAMA WEBSITE --}}
            <div class="flex">

                <div class="shrink-0 flex items-center">

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3">

                        @if ($siteSettings->get('site_logo'))
                            <img src="{{ asset('storage/' . $siteSettings->get('site_logo')) }}"
                                 alt="Logo Website"
                                 class="h-10 w-10 rounded-lg object-contain">
                        @else
                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                        @endif

                        <div class="hidden sm:block">
                            <div class="text-base font-bold text-gray-800 dark:text-gray-200">
                                {{ $siteSettings->get('site_name', 'TemuPendidikan') }}
                            </div>

                            @if ($siteSettings->get('site_tagline'))
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $siteSettings->get('site_tagline') }}
                                </div>
                            @endif
                        </div>

                    </a>

                </div>

                {{-- NAVIGATION LINKS DESKTOP --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    {{-- DASHBOARD --}}
                    <x-nav-link :href="route('dashboard')"
                                :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    {{-- PERPUSTAKAAN --}}
                    <x-nav-link :href="route('libraries.index')"
                                :active="request()->routeIs('libraries.index') || request()->routeIs('libraries.show')">
                        Perpustakaan
                    </x-nav-link>

                    {{-- FAVORIT PERPUSTAKAAN --}}
                    <x-nav-link :href="route('libraries.favorites')"
                                :active="request()->routeIs('libraries.favorites')">
                        Favorit Perpustakaan
                    </x-nav-link>

                </div>

            </div>

            {{-- SETTINGS DROPDOWN DESKTOP --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">

                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4"
                                     xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd" />
                                </svg>
                            </div>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        {{-- PROFILE --}}
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        {{-- LOGOUT --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

            {{-- HAMBURGER MOBILE --}}
            <div class="-me-2 flex items-center sm:hidden">

                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">

                    <svg class="h-6 w-6"
                         stroke="currentColor"
                         fill="none"
                         viewBox="0 0 24 24">

                        <path :class="{'hidden': open, 'inline-flex': ! open}"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{'hidden': ! open, 'inline-flex': open}"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>

        </div>

    </div>

    {{-- RESPONSIVE NAVIGATION MENU --}}
    <div :class="{'block': open, 'hidden': ! open}"
         class="hidden sm:hidden">

        {{-- LOGO DAN IDENTITAS MOBILE --}}
        <div class="flex items-center gap-3 border-t border-gray-200 px-4 py-4 dark:border-gray-600">

            @if ($siteSettings->get('site_logo'))
                <img src="{{ asset('storage/' . $siteSettings->get('site_logo')) }}"
                     alt="Logo Website"
                     class="h-10 w-10 rounded-lg object-contain">
            @else
                <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
            @endif

            <div>
                <div class="font-semibold text-gray-800 dark:text-gray-200">
                    {{ $siteSettings->get('site_name', 'TemuPendidikan') }}
                </div>

                @if ($siteSettings->get('site_tagline'))
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        {{ $siteSettings->get('site_tagline') }}
                    </div>
                @endif
            </div>

        </div>

        {{-- NAVIGATION LINKS MOBILE --}}
        <div class="pt-2 pb-3 space-y-1">

            {{-- DASHBOARD --}}
            <x-responsive-nav-link :href="route('dashboard')"
                                   :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            {{-- PERPUSTAKAAN --}}
            <x-responsive-nav-link :href="route('libraries.index')"
                                   :active="request()->routeIs('libraries.index') || request()->routeIs('libraries.show')">
                Perpustakaan
            </x-responsive-nav-link>

            {{-- FAVORIT PERPUSTAKAAN --}}
            <x-responsive-nav-link :href="route('libraries.favorites')"
                                   :active="request()->routeIs('libraries.favorites')">
                Favorit Perpustakaan
            </x-responsive-nav-link>

        </div>

        {{-- RESPONSIVE SETTINGS OPTIONS --}}
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">

            <div class="px-4">

                <div class="font-medium text-base text-gray-800 dark:text-gray-200">
                    {{ Auth::user()->name }}
                </div>

                <div class="font-medium text-sm text-gray-500">
                    {{ Auth::user()->email }}
                </div>

            </div>

            <div class="mt-3 space-y-1">

                {{-- PROFILE --}}
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>

            </div>

        </div>

    </div>

</nav>
