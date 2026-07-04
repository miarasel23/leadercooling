@extends('Frontend.master')

@if (!empty($meta))
    @section('title')
        {{ $meta->meta_title }}
    @endsection

    @section('meta_description')
        {{ $meta->meta_description }}
    @endsection

    @section('canonical')
        {{ $meta->canonical }}
    @endsection
@endif

@section('body')
    <!-- Hero Alpine Slider -->
    @if(count($slider) > 0)
    <div x-data="{ activeSlide: 0, slidesCount: {{ count($slider) }} }" 
         x-init="setInterval(() => activeSlide = (activeSlide + 1) % slidesCount, 6000)" 
         class="relative h-[500px] md:h-[650px] lg:h-[750px] w-full overflow-hidden bg-gray-900">
        
        <!-- Slides -->
        @foreach ($slider as $index => $Item)
            <div x-show="activeSlide === {{ $index }}" 
                 x-transition:enter="transition ease-out duration-1000"
                 x-transition:enter-start="opacity-0 scale-105"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-500"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 bg-cover bg-center bg-no-repeat flex items-center" 
                 style="background-image: url('{{ asset('upload/slider/' . $Item->slider_image) }}')">
                
                <!-- Dark Overlay -->
                <div class="absolute inset-0 bg-slate-900/40"></div>
                
                <!-- Text Content -->
                @if (!empty($Item->title) && !empty($Item->description))
                    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full z-10 md:pb-0 mb-[20%] md:mb-0">
                        <div class="max-w-2xl bg-transparent p-6 sm:p-10 rounded-2xl transform transition-all">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-100 text-brand-800 mb-4">
                                Premium Cooling Solution
                            </span>
                            <h2 class="text-2xl sm:text-4xl font-extrabold text-white mb-4 leading-tight">
                                {{ $Item->title }}
                            </h2>
                           <p class="text-sm sm:text-lg text-white leading-relaxed pb-[10%] md:pb-0 mb-[20%] md:mb-0 line-clamp-3 md:line-clamp-none">
                                {{ $Item->description }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach

        <!-- Navigation Arrows -->
        <button @click="activeSlide = (activeSlide - 1 + slidesCount) % slidesCount" 
                class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-slate-800 p-3 rounded-full shadow-lg z-20 transition-all hover:scale-110 focus:outline-none focus:ring-2 focus:ring-brand-500">
            <i class="fa-solid fa-chevron-left text-lg"></i>
        </button>
        <button @click="activeSlide = (activeSlide + 1) % slidesCount" 
                class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-slate-800 p-3 rounded-full shadow-lg z-20 transition-all hover:scale-110 focus:outline-none focus:ring-2 focus:ring-brand-500">
            <i class="fa-solid fa-chevron-right text-lg"></i>
        </button>

        <!-- Indicators -->
        <div class="absolute bottom-6 left-0 right-0 flex justify-center space-x-2 z-20">
            <template x-for="i in Array.from({ length: slidesCount })" :key="i">
                <span class="h-2 w-8 rounded-full cursor-pointer transition-all duration-300"
                      :class="activeSlide === i ? 'bg-brand-600 w-12' : 'bg-white/50 hover:bg-white'"
                      @click="activeSlide = i"></span>
            </template>
        </div>
    </div>
    @endif

    <!-- Offices / Locations Bar -->
    <section class="-mt-8 relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 md:p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($office_location as $Item)
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 bg-brand-100 text-brand-600 p-3 rounded-xl">
                            <i class="fa-solid fa-location-dot text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-900">{{ $Item->office_name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $Item->office_address }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Welcome Section -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Welcome to Leader Engineering Cooling System <br>
                <span class="text-brand-600">The Best Cold Room Storage Supplier in Bangladesh</span>
            </h1>
            <div class="h-1 w-20 bg-brand-500 mx-auto rounded-full"></div>
            <p class="text-base sm:text-lg text-gray-600 leading-relaxed">
                Leader Engineering Cooling System Limited provides industrial and commercial cooling solutions. We are experts in providing advanced, energy-efficient cold storage in Bangladesh for many different industrial and commercial uses.
            </p>
            <p class="text-base text-gray-500 leading-relaxed">
                If you're running a data center, food processing plant, pharmaceutical facility, or any other large operation that needs precise climate control, our high-performance systems are built to be very reliable and durable.
            </p>
        </div>
    </section>

    <!-- Clients Grid -->
    <section class="py-16 bg-slate-50 border-t border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-12">
                <span class="text-brand-600 font-bold text-xs uppercase tracking-wider block mb-2">Quality Brands We Trust</span>
                <h2 class="text-3xl font-extrabold text-slate-900">Our Trusted Clients</h2>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($data as $Item)
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-between hover:shadow-md transition-shadow">
                        <span class="text-xs font-semibold text-brand-600 bg-brand-50 px-2 py-0.5 rounded mb-3">{{ $Item->company_category }}</span>
                        <img class="h-16 w-auto object-contain transition-all duration-300" 
                             src="{{ url('upload/client_logo/' . $Item->company_logo) }}" 
                             alt="{{ $Item->company_name }}" />
                        <h4 class="text-sm font-semibold text-slate-800 mt-4 text-center">{{ $Item->company_name }}</h4>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-16">
                <span class="text-brand-600 font-bold text-xs uppercase tracking-wider block mb-2 font-mono">Our Portfolio</span>
                <h2 class="text-3xl font-extrabold text-slate-900">Featured Products</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($product as $Item)
                    <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col">
                        <a href="{{ asset('upload/product/' . $Item->Product_Image) }}" data-fancybox="products" data-caption="{{ $Item->product_name }}" class="aspect-video bg-gray-100 overflow-hidden relative block cursor-pointer">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                 src="{{ asset('upload/product/' . $Item->Product_Image) }}" 
                                 alt="{{ $Item->product_name }}" />
                        </a>
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-brand-600 transition-colors mb-4">
                                {{ $Item->product_name }}
                            </h3>
                            <a href="{{ url('product/details/' . $Item->id) }}" class="inline-flex items-center text-sm font-bold text-brand-600 hover:text-brand-700">
                                View Details <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('product') }}" class="btn-primary">All Products</a>
            </div>
        </div>
    </section>

    <!-- Photo Gallery Grid -->
    <section class="py-20 bg-slate-50 border-t border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-16">
                <span class="text-brand-600 font-bold text-xs uppercase tracking-wider block mb-2">Visual Showcase</span>
                <h2 class="text-3xl font-extrabold text-slate-900 font-sans">Photo Gallery</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($files as $item)
                    <a href="{{ asset('Frontend/PhotoGellary/HomePage/' . $item) }}" 
                       data-fancybox="gallery" 
                       class="group block relative aspect-square bg-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                             src="{{ asset('Frontend/PhotoGellary/HomePage/' . $item) }}" 
                             alt="Gallery Showcase" />
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                            <span class="bg-white/95 text-slate-900 px-4 py-2 rounded-full text-sm font-bold shadow-md">
                                <i class="fa-solid fa-magnifying-glass-plus mr-2"></i> View Larger
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('photo.gallery') }}" class="btn-outline">All Photos</a>
            </div>
        </div>
    </section>

    <!-- Expertise Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <h2 class="text-3xl font-extrabold text-slate-950">Expertise in Industrial Cooling</h2>
                <p class="text-gray-600 leading-relaxed">
                    Our team has years of experience designing and installing chillers, cold rooms, and cooling towers. We understand the unique needs of industrial environments. We provide solutions that are technically sound, durable, and tailored to your specific operations.
                </p>
                <div class="border-l-4 border-brand-500 pl-4 py-2 bg-slate-50 rounded-r-lg">
                    <h4 class="font-bold text-slate-900 mb-1">Custom, Energy-Efficient Solutions</h4>
                    <p class="text-sm text-gray-500">Every cooling system we deliver is custom-designed to work as well as possible while using less energy.</p>
                </div>
                <div class="border-l-4 border-brand-500 pl-4 py-2 bg-slate-50 rounded-r-lg">
                    <h4 class="font-bold text-slate-900 mb-1">Reliable Support & Maintenance</h4>
                    <p class="text-sm text-gray-500">We offer after-sales service, maintenance, and troubleshooting to keep your system running smoothly all year long.</p>
                </div>
            </div>
            
            <div class="space-y-6 bg-slate-50 p-8 rounded-2xl border border-gray-100">
                <h3 class="text-2xl font-extrabold text-slate-950">Why Choose Us</h3>
                <ul class="space-y-6">
                    <li class="flex items-start space-x-4">
                        <div class="bg-brand-100 text-brand-600 p-2.5 rounded-lg mt-1"><i class="fa-solid fa-award"></i></div>
                        <div>
                            <h4 class="font-bold text-slate-900">Solid Core Values</h4>
                            <p class="text-sm text-gray-600">We base our business on honesty, integrity, teamwork, and accountability.</p>
                        </div>
                    </li>
                    <li class="flex items-start space-x-4">
                        <div class="bg-brand-100 text-brand-600 p-2.5 rounded-lg mt-1"><i class="fa-solid fa-users"></i></div>
                        <div>
                            <h4 class="font-bold text-slate-900">We Treat Customers Like Family</h4>
                            <p class="text-sm text-gray-600">We always put the customer first, delivering our best service at every stage.</p>
                        </div>
                    </li>
                    <li class="flex items-start space-x-4">
                        <div class="bg-brand-100 text-brand-600 p-2.5 rounded-lg mt-1"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <h4 class="font-bold text-slate-900">Setting Standards Higher</h4>
                            <p class="text-sm text-gray-600">We are determined to stay at the cutting edge of industrial cooling innovation.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Google Map Section -->
    <section class="w-full h-96 relative">
        <iframe class="absolute inset-0 w-full h-full border-0" 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.1087637772243!2d90.39153601493362!3d23.77914098457519!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c110aee440e1%3A0x19e4238c2eb2a152!2sLeader%20Engineering%20Cooling%20System%20Limited!5e0!3m2!1sen!2sbd!4v1635759887605!5m2!1sen!2sbd" 
                allowfullscreen="" 
                loading="lazy" 
                title="Office Location Map"></iframe>
    </section>
@endsection

@section('scripts')
    <!-- Add Lightbox2 CSS and JS (CDN) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js" defer></script>
@endsection

