@extends('Frontend.master')

@section('title')
    {{ $find_product->meta_title }}
@endsection

@section('meta_description')
    {{ $find_product->meta_description }}
@endsection

@section('canonical')
    {{ $find_product->canonical }}
@endsection

@section('body')
    <!-- Success Modal Popup -->
    @if(session('success'))
        <div x-data="{ open: true }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center space-y-6 shadow-2xl border border-slate-100 transform transition-all">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto">
                    <i class="fa-solid fa-circle-check text-4xl"></i>
                </div>
                <div class="space-y-2">
                    <h3 class="text-xl font-bold text-slate-900">Thank You!</h3>
                    <p class="text-slate-600 text-sm">
                        {{ session('success') }}
                    </p>
                </div>
                <button @click="open = false" class="w-full py-3 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl shadow-lg transition-colors">
                    Okay
                </button>
            </div>
        </div>
    @endif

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
                    <li class="inline-flex items-center">
                        <i class="fa-solid fa-chevron-right text-[10px] mx-1 text-slate-400"></i>
                        <a href="{{ route('product') }}" class="hover:text-brand-600 transition-colors">Products</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fa-solid fa-chevron-right text-[10px] mx-1 text-slate-400"></i>
                            <span class="text-slate-800 font-semibold line-clamp-1">{{ $find_product->product_name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Product Details Content -->
    <div class="bg-white py-12">
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <!-- Main Product Column -->
                <div class="lg:col-span-9 space-y-8">
                    <!-- Heading -->
                    <div class="space-y-4">
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            {{ $find_product->product_name }}
                        </h1>
                        <div class="h-1.5 w-24 bg-brand-600 rounded-full"></div>
                    </div>

                    <!-- Product Image -->
                    <div class="relative group max-w-3xl mx-auto md:mx-0">
                        <div class="absolute -inset-1 bg-gradient-to-r from-brand-600 to-accent-500 rounded-2xl blur opacity-20 transition duration-300"></div>
                        <div class="relative bg-white rounded-2xl overflow-hidden shadow-xl border border-slate-100 max-h-[450px]">
                            <img src="{{ asset('upload/product/' . $find_product->Product_Image) }}" 
                                 alt="{{ $find_product->product_name }}" 
                                 class="w-full h-full object-contain mx-auto max-h-[450px] p-2" />
                        </div>
                    </div>

                    <!-- Specifications / Description Card -->
                    <div class="bg-slate-50 border border-slate-200/60 rounded-3xl p-6 sm:p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                            <i class="fa-solid fa-square-poll-horizontal text-brand-600 mr-3 text-2xl"></i> Technical Specifications & Details
                        </h3>
                        
                        <!-- Rich text description container with standard Tailwind layout rules for HTML table/text renders -->
                        <div class="prose max-w-none text-slate-700 leading-relaxed overflow-x-auto 
                                    prose-table:w-full prose-table:border-collapse prose-table:border prose-table:border-slate-200 
                                    prose-th:bg-slate-100 prose-th:p-3 prose-th:border prose-th:border-slate-200 
                                    prose-td:p-3 prose-td:border prose-td:border-slate-200 prose-td:text-slate-600">
                            {!! $find_product->product_description !!}
                        </div>
                    </div>

                    <!-- Partnerships & Partners Info -->
                    <div class="bg-brand-50/50 rounded-3xl p-6 sm:p-8 border border-brand-100 flex flex-col md:flex-row items-center gap-6">
                        <div class="flex-shrink-0 bg-white p-4 rounded-2xl shadow-md max-w-[120px] md:max-w-none">
                            <img src="{{ asset('Frontend/images/resources/vc.png') }}" alt="Quality Seal" class="h-auto w-16 mx-auto" />
                        </div>
                        <div class="space-y-2 text-center md:text-left">
                            <h3 class="text-lg font-bold text-slate-900">Peace of Mind for You and Your Industry</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Leader Engineering Cooling System Limited installs systems with world-class products in the field of HVACR with technical support from global leaders like Bitzer (Germany), Copeland (USA), Carrier (USA), Emerson (USA), Hanbell (Taiwan), Schneider (France), Alfa Laval (Sweden), Samsung (Korea), HITACHI (Japan), and BLUECOLD (India).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Column -->
                <div class="lg:col-span-3 space-y-8">
                    <!-- Office Details Box -->
                    <div class="bg-slate-50 border border-slate-100 rounded-3xl p-6 shadow-md space-y-6">
                        <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-3 flex items-center">
                            <i class="fa-solid fa-building text-brand-600 mr-2"></i> Operation Office
                        </h3>
                        
                        <ul class="space-y-4">
                            <li class="flex items-start space-x-3">
                                <span class="text-brand-600 mt-1"><i class="fa-solid fa-map-location-dot"></i></span>
                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Address</h4>
                                    <p class="text-sm text-slate-700 font-semibold mt-0.5 leading-relaxed">
                                        Road: 30, House 432 (4th Floor), Mohakhali DOHS, Dhaka 1206
                                    </p>
                                </div>
                            </li>

                            <li class="flex items-start space-x-3">
                                <span class="text-brand-600 mt-1"><i class="fa-solid fa-clock"></i></span>
                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Working Hours</h4>
                                    <p class="text-sm text-slate-700 font-semibold mt-0.5">
                                        Saturday - Thursday <br />
                                        9:00 am - 6:00 pm
                                    </p>
                                </div>
                            </li>

                            <li class="flex items-start space-x-3">
                                <span class="text-brand-600 mt-1"><i class="fa-solid fa-square-phone"></i></span>
                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Phone</h4>
                                    <p class="text-sm text-slate-700 font-semibold mt-0.5">
                                        <a href="tel:02-9833454" class="hover:text-brand-600 transition-colors block">02-9833454</a>
                                        <a href="tel:01711703279" class="hover:text-brand-600 transition-colors block">01711703279</a>
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Ask Question Form Box -->
                    <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-lg space-y-6">
                        <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-3 flex items-center">
                            <i class="fa-solid fa-circle-question text-brand-600 mr-2"></i> Ask Question
                        </h3>

                        <form id="contactform" name="contactform" method="post" action="{{ route('store.contact.info') }}" class="space-y-4">
                            @csrf
                            <!-- Response States -->
                            <div id="success" class="hidden p-3 rounded-xl bg-green-50 text-green-700 border border-green-200 text-xs font-medium">
                                Message sent successfully!
                            </div>
                            <div id="error" class="hidden p-3 rounded-xl bg-red-50 text-red-700 border border-red-200 text-xs font-medium">
                                Something went wrong.
                            </div>

                            <div>
                                <label for="user_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Your Name</label>
                                <input type="text" id="user_name" name="user_name" required placeholder="John Doe" 
                                       class="w-full text-sm rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500 transition-colors placeholder-slate-400" />
                            </div>

                            <div>
                                <label for="email_address" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Your Email</label>
                                <input type="email" id="email_address" name="email_address" required placeholder="john@example.com" 
                                       class="w-full text-sm rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500 transition-colors placeholder-slate-400" />
                            </div>

                            <div>
                                <label for="question" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Your Question</label>
                                <textarea id="question" name="question" rows="4" required placeholder="Ask about specs, installation, or request a quote..." 
                                          class="w-full text-sm rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500 transition-colors placeholder-slate-400"></textarea>
                            </div>

                            <button type="submit" id="submit" name="submit" 
                                    class="w-full py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl shadow-md hover:shadow-lg transition-all hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500">
                                <i class="fa-solid fa-paper-plane mr-2"></i> Submit Inquiry
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </section>
    </div>
@endsection
