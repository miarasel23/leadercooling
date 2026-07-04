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

@section('meta_keywords', 'Cold room supplier near me, Cold room supplier in Bangladesh, Cold room manufacturer in Bangladesh, Solar Based Cold Room Supplier in Bangladesh, Customize cold room supplier in Bangladesh, Industrial cold storage design, Chiller room supplier in Bangladesh, Freezer Room Supplier in Bangladesh, Data logger based cold room Supplier in Bangladesh, Cold room for fish and meat, Cold room for fruits and vegetables, Mortuary Cold room supplier in Bangladesh, Pcm based Solar cold room supplier in Bangladesh, Cold room for food factories, Commercial refrigeration maintenance, HVAC condensing unit replacement, Commercial condensing unit cost, Condensing unit for Cold storage supply, High-efficiency condensing unit, Condensing unit maintenance, Troubleshooting air cooled condensing unit, Condensing Unit supplier near me, Condensing unit supplier in Bangladesh, Condenser fan motor replacement, Compressor for condensing unit, Compressor selection for Condensing Unit, Condensing Coil replacement, Best Condensing unit for cold storage solution, Signs of a failing condensing unit, Condensing unit vs compressor, Industrial evaporative cooler, Evaporator Unit Price, Evaporative unit for Cold storage supply, High-efficiency Evaporative unit, Evaporator unit maintenance, Ducted evaporative cooling, Evaporative Unit supplier near me, Evaporative unit supplier in Bangladesh, Evaporator fan motor replacement, Buy evaporative cooler in best price, Evaporative unit selection for Cold room, Evaporative unit fan replacement, Best Evaporative unit for cold storage solution, Signs of a failing Evaporative unit, Evaporative cooler installation near me')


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
                            <span class="text-slate-800 font-semibold">Our Products</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Products Catalog Section -->
    <div class="bg-white py-16">
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Solutions Catalog</span>
                <h2 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">Our Premium Cooling Products</h2>
                <div class="h-1.5 w-16 bg-brand-600 rounded-full mx-auto"></div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($all_product as $Item)
                    <div class="group bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition duration-500 border border-slate-100 flex flex-col justify-between">
                        <!-- Product Image Link -->
                        <a href="{{ asset('upload/product/'.$Item->Product_Image) }}" data-fancybox="products" data-caption="{{ $Item->product_name }}" class="block overflow-hidden aspect-[4/3] relative bg-slate-50 cursor-pointer">
                            <img src="{{ asset('upload/product/'.$Item->Product_Image) }}"
                                 alt="{{ $Item->product_name }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500" />
                            <div class="absolute inset-0 bg-slate-950/10 opacity-0 group-hover:opacity-100 transition duration-300">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="bg-white/90 text-slate-900 rounded-full p-3 shadow-lg">
                                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                        
                        <!-- Product Text Area -->
                        <div class="p-6 space-y-4 flex-grow flex flex-col justify-between">
                            <h3 class="text-xl font-bold text-slate-900 group-hover:text-brand-600 transition-colors line-clamp-2">
                                <a href="{{ url('product/details/'.$Item->id) }}">{{ $Item->product_name }}</a>
                            </h3>
                            
                            <a href="{{ url('product/details/'.$Item->id) }}" 
                               class="inline-flex items-center text-sm font-bold text-brand-600 hover:text-brand-700 transition-colors">
                                View Technical Specifications <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
