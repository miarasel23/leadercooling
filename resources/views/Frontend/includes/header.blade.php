@php
    $social_media = App\Models\SocialMedia::first();
    $all_number = [
        '01817339545',
        '01711703279',
        '01911556280',
        '01828936487',
        '01712292400',
        '01612292400'
    ];
@endphp

<header x-data="{ mobileMenuOpen: false, phoneDropdownOpen: false }" class="relative z-50 bg-white border-b border-gray-200">
    <!-- Top Info Bar (Desktop) -->
    <div class="hidden lg:block bg-brand-900 text-white py-2 text-sm px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <span class="flex items-center"><i class="fa-solid fa-phone mr-2 text-brand-300"></i> 24/7 Emergency Support</span>
                <span class="flex items-center"><i class="fa-solid fa-envelope mr-2 text-brand-300"></i> furkan@leadercooling.com / info@leadercooling.com</span>
            </div>
            <div class="flex items-center space-x-4">
                @if($social_media)
                    <a href="{{ $social_media->facebook_link }}" target="_blank" class="hover:text-brand-300 transition-colors"><i class="fa-brands fa-facebook text-base"></i></a>
                    <a href="{{ $social_media->instagram_link }}" target="_blank" class="hover:text-brand-300 transition-colors"><i class="fa-brands fa-linkedin text-base"></i></a>
                    <a href="{{ $social_media->google_link }}" target="_blank" class="hover:text-brand-300 transition-colors"><i class="fa-brands fa-google text-base"></i></a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between py-4 items-center">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home.index') }}">
                    <img class="h-20 w-auto object-contain" src="{{ asset('Frontend/images/logo2.png') }}" alt="Leader Cooling Logo" />
                </a>
            </div>

            <!-- Desktop Nav Items -->
            <nav class="hidden lg:flex space-x-8 font-medium">
                <a href="{{ route('home.index') }}" class="text-gray-700 hover:text-brand-600 px-1 py-2 text-sm transition-colors {{ Route::currentRouteName() == 'home.index' ? 'text-brand-600 border-b-2 border-brand-600' : '' }}">HOME</a>
                <a href="{{ route('about.us') }}" class="text-gray-700 hover:text-brand-600 px-1 py-2 text-sm transition-colors {{ Route::currentRouteName() == 'about.us' ? 'text-brand-600 border-b-2 border-brand-600' : '' }}">ABOUT US</a>
                <a href="{{ route('product') }}" class="text-gray-700 hover:text-brand-600 px-1 py-2 text-sm transition-colors {{ Route::currentRouteName() == 'product' ? 'text-brand-600 border-b-2 border-brand-600' : '' }}">PRODUCTS</a>
                <a href="https://blog.leadercooling.com" target="_blank" class="text-gray-700 hover:text-brand-600 px-1 py-2 text-sm transition-colors">BLOG</a>
                <a href="{{ route('photo.gallery') }}" class="text-gray-700 hover:text-brand-600 px-1 py-2 text-sm transition-colors {{ Route::currentRouteName() == 'photo.gallery' ? 'text-brand-600 border-b-2 border-brand-600' : '' }}">GALLERY</a>
                <a href="{{ route('contact.us') }}" class="text-gray-700 hover:text-brand-600 px-1 py-2 text-sm transition-colors {{ Route::currentRouteName() == 'contact.us' ? 'text-brand-600 border-b-2 border-brand-600' : '' }}">CONTACT US</a>
            </nav>

            <!-- Actions (Desktop Phone Dropdown & CTA) -->
            <div class="hidden lg:flex items-center space-x-4">
                <div class="relative">
                    <button @click="phoneDropdownOpen = !phoneDropdownOpen" @click.away="phoneDropdownOpen = false" class="inline-flex items-center bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-md text-sm font-semibold transition-colors">
                        <i class="fa-solid fa-phone mr-2 text-brand-600"></i> Call Support
                        <svg class="ml-2 h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <!-- Dropdown Panel -->
                    <div x-show="phoneDropdownOpen" x-transition class="absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                        <div class="py-1">
                            @foreach($all_number as $num)
                                <a href="tel:{{ $num }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700 transition-colors"><i class="fa-solid fa-phone mr-2 text-gray-400"></i> {{ $num }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Toggle & Phone -->
            <div class="flex items-center lg:hidden space-x-4">
                <a href="tel:01817339545" class="p-2 text-gray-500 hover:text-brand-600 transition-colors">
                    <i class="fa-solid fa-phone text-xl"></i>
                </a>
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-500 hover:text-brand-600 focus:outline-none p-2" aria-label="Toggle menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Overlay & Panel -->
    <div x-show="mobileMenuOpen" class="lg:hidden fixed inset-0 z-40 flex" role="dialog" aria-modal="true">
        <!-- Overlay -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black bg-opacity-25" @click="mobileMenuOpen = false"></div>

        <!-- Panel -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="relative max-w-xs w-full bg-white shadow-xl flex flex-col pb-12 overflow-y-auto">
            <div class="px-4 pt-5 pb-2 flex justify-between items-center">
                <img class="h-14 w-auto object-contain" src="{{ asset('Frontend/images/logo2.png') }}" alt="Logo" />
                <button @click="mobileMenuOpen = false" class="-mr-2 p-2 rounded-md inline-flex items-center justify-center text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Mobile Links -->
            <div class="border-t border-gray-200 py-6 px-4 space-y-4">
                <a href="{{ route('home.index') }}" class="block font-medium text-gray-900 hover:text-brand-600 transition-colors">HOME</a>
                <a href="{{ route('about.us') }}" class="block font-medium text-gray-900 hover:text-brand-600 transition-colors">ABOUT US</a>
                <a href="{{ route('product') }}" class="block font-medium text-gray-900 hover:text-brand-600 transition-colors">PRODUCTS</a>
                <a href="https://blog.leadercooling.com" target="_blank" class="block font-medium text-gray-900 hover:text-brand-600 transition-colors">BLOG</a>
                <a href="{{ route('photo.gallery') }}" class="block font-medium text-gray-900 hover:text-brand-600 transition-colors">GALLERY</a>
                <a href="{{ route('contact.us') }}" class="block font-medium text-gray-900 hover:text-brand-600 transition-colors">CONTACT US</a>
            </div>

            <!-- Mobile Support Call Info -->
            <div class="border-t border-gray-200 py-6 px-4 space-y-2">
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Emergency Support</p>
                @foreach($all_number as $num)
                    <a href="tel:{{ $num }}" class="flex items-center text-gray-700 hover:text-brand-600 py-1 transition-colors">
                        <i class="fa-solid fa-phone mr-3 text-brand-500"></i> {{ $num }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</header>
