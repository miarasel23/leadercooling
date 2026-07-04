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
    <!-- Breadcrumb Header -->
    <div class="bg-slate-100 border-b border-slate-200/80 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex text-sm font-medium text-slate-500">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home.index') }}" class="hover:text-brand-600 transition-colors inline-flex items-center">
                            <i class="fa-solid fa-house mr-2 text-xs"></i> Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fa-solid fa-chevron-right text-[10px] mx-1 text-slate-400"></i>
                            <span class="text-slate-800 font-semibold">Photo Gallery</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Gallery Section -->
    <div class="bg-white py-16">
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Our Showcase</span>
                <h2 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">Photo & Video Gallery</h2>
                <div class="h-1.5 w-16 bg-brand-600 rounded-full mx-auto"></div>
            </div>

            <!-- Grid Container -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                <!-- Loop through files (images) -->
                @foreach ($files as $item)
                    <div class="group relative bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition duration-500 border border-slate-100 transform hover:-translate-y-1">
                        <a href="{{ asset('Frontend/PhotoGellary/HomePage/' . $item) }}" target="_blank">
                            <div class="relative overflow-hidden aspect-[4/3] w-full">
                                <img src="{{ asset('Frontend/PhotoGellary/HomePage/' . $item) }}" alt="Gallery Image" 
                                     class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500" />
                                <div class="absolute inset-0 bg-slate-950/20 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                    <span class="p-3 bg-white/90 backdrop-blur-md rounded-full shadow-lg text-slate-800">
                                        <i class="fa-solid fa-expand text-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach

                <!-- Loop through photos (images & videos) -->
                @foreach ($photos as $item)
                    <div class="group relative bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition duration-500 border border-slate-100 transform hover:-translate-y-1">
                        @if ($item['type'] === 'image')
                            <!-- Image -->
                            <a href="{{ asset($item['path']) }}" target="_blank">
                                <div class="relative overflow-hidden aspect-[4/3] w-full">
                                    <img src="{{ asset($item['path']) }}" alt="Gallery Image" 
                                         class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500" />
                                    <div class="absolute inset-0 bg-slate-950/20 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                        <span class="p-3 bg-white/90 backdrop-blur-md rounded-full shadow-lg text-slate-800">
                                            <i class="fa-solid fa-expand text-lg"></i>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @else
                            <!-- Native HTML5 Video Card (avoids fancybox dependencies) -->
                            <div class="relative overflow-hidden aspect-[4/3] w-full bg-slate-950 flex items-center justify-center">
                                <video class="w-full h-full object-cover" controls preload="metadata">
                                    <source src="{{ asset($item['path']) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
