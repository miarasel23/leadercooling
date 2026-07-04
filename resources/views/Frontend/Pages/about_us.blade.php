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
                            <span class="text-slate-800 font-semibold">About Us</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="space-y-16 py-12 bg-white">
        
        <!-- About Us Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @foreach ($data as $Item)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-brand-600 to-accent-500 rounded-2xl blur opacity-25 group-hover:opacity-45 transition duration-1000 group-hover:duration-200"></div>
                        <div class="relative bg-white rounded-2xl overflow-hidden shadow-2xl">
                            <img src="{{ asset('upload/about/' . $Item->about_image) }}" alt="{{ $Item->about_name }}" class="w-full h-auto object-cover transform hover:scale-105 transition-all duration-500" />
                        </div>
                    </div>
                    <div class="space-y-6">
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            {{ $Item->about_name }}
                        </h2>
                        <div class="h-1.5 w-20 bg-brand-600 rounded-full"></div>
                        <p class="text-slate-600 text-lg leading-relaxed whitespace-pre-line">
                            {{ $Item->about_description }}
                        </p>
                    </div>
                </div>
            @endforeach
        </section>

        <!-- Our Advantages -->
        <section class="bg-slate-50 py-16 border-y border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-12 space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Our Advantages</span>
                    <h2 class="text-3xl font-bold text-slate-900">Why Partner With Us?</h2>
                    <p class="text-slate-500">
                        Leader Engineering Cooling System Services is your single source for a complete range of high-quality services, including design, engineering, installation, and maintenance.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Advantage 1 -->
                    <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-12 h-12 bg-brand-100 text-brand-600 rounded-xl flex items-center justify-center mb-6">
                            <i class="fa-solid fa-clock text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">24/7 Emergency Services</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">Round-the-clock availability for critical repairs and cooling emergencies.</p>
                    </div>

                    <!-- Advantage 2 -->
                    <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-12 h-12 bg-brand-100 text-brand-600 rounded-xl flex items-center justify-center mb-6">
                            <i class="fa-solid fa-calculator text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Free Estimates</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">Transparent, detailed pricing quotes before we start any cooling system project.</p>
                    </div>

                    <!-- Advantage 3 -->
                    <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-12 h-12 bg-brand-100 text-brand-600 rounded-xl flex items-center justify-center mb-6">
                            <i class="fa-solid fa-tags text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Low Price Guarantee</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">Competitive pricing without compromising on material or installation quality.</p>
                    </div>

                    <!-- Advantage 4 -->
                    <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-12 h-12 bg-brand-100 text-brand-600 rounded-xl flex items-center justify-center mb-6">
                            <i class="fa-solid fa-user-shield text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Licensed & Insured</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">All works are executed by certified industry professionals for your peace of mind.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services & Mission/Vision Grid -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Services Column -->
                <div class="space-y-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Leader Engineering Cooling System Limited</span>
                        <h2 class="text-3xl font-bold text-slate-900 mt-2">Our Key Services</h2>
                    </div>
                    <p class="text-slate-600 leading-relaxed">
                        No matter what type of system or setup you have, you can count on our team to provide you with the services you need and deserve. Our technicians have the skills and knowledge to repair and maintain any type of heating or cooling system.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <ul class="space-y-3">
                            <li class="flex items-center space-x-3 text-slate-700 font-medium">
                                <i class="fa-solid fa-circle-check text-brand-600"></i>
                                <span>Freon Cold Room</span>
                            </li>
                            <li class="flex items-center space-x-3 text-slate-700 font-medium">
                                <i class="fa-solid fa-circle-check text-brand-600"></i>
                                <span>Ammonia Cold Room</span>
                            </li>
                            <li class="flex items-center space-x-3 text-slate-700 font-medium">
                                <i class="fa-solid fa-circle-check text-brand-600"></i>
                                <span>Water Cooled Scroll Chiller</span>
                            </li>
                            <li class="flex items-center space-x-3 text-slate-700 font-medium">
                                <i class="fa-solid fa-circle-check text-brand-600"></i>
                                <span>Water Cooled Screw Chiller</span>
                            </li>
                        </ul>
                        <ul class="space-y-3">
                            <li class="flex items-center space-x-3 text-slate-700 font-medium">
                                <i class="fa-solid fa-circle-check text-brand-600"></i>
                                <span>Air Cooled Scroll Chiller</span>
                            </li>
                            <li class="flex items-center space-x-3 text-slate-700 font-medium">
                                <i class="fa-solid fa-circle-check text-brand-600"></i>
                                <span>Air Cooled Screw Chiller</span>
                            </li>
                            <li class="flex items-center space-x-3 text-slate-700 font-medium">
                                <i class="fa-solid fa-circle-check text-brand-600"></i>
                                <span>HVAC System</span>
                            </li>
                            <li class="flex items-center space-x-3 text-slate-700 font-medium">
                                <i class="fa-solid fa-circle-check text-brand-600"></i>
                                <span>VRF Air Conditioning System</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Mission Accordion Column -->
                <div class="space-y-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Corporate Values</span>
                        <h2 class="text-3xl font-bold text-slate-900 mt-2">Mission, Vision & Values</h2>
                    </div>

                    <!-- Accordion container using Alpine.js -->
                    <div x-data="{ active: 1 }" class="space-y-4">
                        <!-- Item 1 -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden transition-all duration-300">
                            <button @click="active = active === 1 ? null : 1" class="w-full flex items-center justify-between p-5 text-left font-bold text-slate-800 bg-slate-50 hover:bg-slate-100 transition-colors">
                                <span>Company Mission</span>
                                <i class="fa-solid fa-chevron-down transition-transform duration-300" :class="active === 1 ? 'rotate-180 text-brand-600' : ''"></i>
                            </button>
                            <div x-show="active === 1" x-transition.opacity class="p-5 border-t border-slate-200 bg-white text-slate-600 text-sm leading-relaxed">
                                To grow in the market in such a way that we become a household trusted name in our industry through client satisfaction.
                            </div>
                        </div>

                        <!-- Item 2 -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden transition-all duration-300">
                            <button @click="active = active === 2 ? null : 2" class="w-full flex items-center justify-between p-5 text-left font-bold text-slate-800 bg-slate-50 hover:bg-slate-100 transition-colors">
                                <span>Company Vision</span>
                                <i class="fa-solid fa-chevron-down transition-transform duration-300" :class="active === 2 ? 'rotate-180 text-brand-600' : ''"></i>
                            </button>
                            <div x-show="active === 2" x-transition.opacity class="p-5 border-t border-slate-200 bg-white text-slate-600 text-sm leading-relaxed">
                                Aims to be known as one of the best and most respected technical and engineering solutions providers, well recognized for its consistent quality services in industrial air-conditioning and refrigeration systems.
                            </div>
                        </div>

                        <!-- Item 3 -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden transition-all duration-300">
                            <button @click="active = active === 3 ? null : 3" class="w-full flex items-center justify-between p-5 text-left font-bold text-slate-800 bg-slate-50 hover:bg-slate-100 transition-colors">
                                <span>Our Core Values</span>
                                <i class="fa-solid fa-chevron-down transition-transform duration-300" :class="active === 3 ? 'rotate-180 text-brand-600' : ''"></i>
                            </button>
                            <div x-show="active === 3" x-transition.opacity class="p-5 border-t border-slate-200 bg-white text-slate-600 text-sm leading-relaxed">
                                The Company will continue to grow, adopting modern technologies and developing competencies among its people, in order to continuously assure customer satisfaction through quality service workmanship.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Call to Action -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-brand-800 to-brand-900 text-white shadow-2xl py-12 px-6 sm:px-12 text-center sm:text-left">
                <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-2xl"></div>
                <div class="relative z-10 sm:flex sm:items-center sm:justify-between">
                    <div class="space-y-4 max-w-2xl">
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                            Do You Need Help with Your Cooling Setup?
                        </h2>
                        <p class="text-brand-100 text-sm sm:text-base">
                            Contact us today – our expert technicians are ready to help you solve any cooling or heating issue.
                        </p>
                    </div>
                    <div class="mt-8 sm:mt-0 flex flex-col sm:flex-row items-center justify-center sm:justify-start gap-4">
                        <a href="tel:02-55076042" class="inline-flex items-center justify-center px-6 py-3 bg-white text-brand-900 font-bold rounded-xl shadow-lg hover:bg-slate-100 transition-all hover:scale-105">
                            <i class="fa-solid fa-phone mr-2"></i> Give Us A Call
                        </a>
                        <span class="text-lg font-bold">02-55076042</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Quality & Video -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 items-center">
                <div class="md:col-span-7 space-y-6">
                    <h2 class="text-3xl font-bold text-slate-900">Why Choose <span class="text-brand-600">Quality?</span></h2>
                    <p class="text-slate-600 leading-relaxed">
                        Our name says it all. We’re committed to quality in everything we do. The quality of our work lies in our craftsmanship and experience. Our technicians are specialists who take pride in the work they do. We’re not satisfied until our customers are satisfied.
                    </p>
                    <div class="space-y-3">
                        <h4 class="font-bold text-slate-900">Quality influences every part of our business, including:</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="flex items-center space-x-2 text-slate-600 text-sm">
                                <i class="fa-solid fa-chevron-right text-brand-600 text-xs"></i>
                                <span>Quality Products</span>
                            </div>
                            <div class="flex items-center space-x-2 text-slate-600 text-sm">
                                <i class="fa-solid fa-chevron-right text-brand-600 text-xs"></i>
                                <span>Quality Energy Evaluations</span>
                            </div>
                            <div class="flex items-center space-x-2 text-slate-600 text-sm">
                                <i class="fa-solid fa-chevron-right text-brand-600 text-xs"></i>
                                <span>Quality Technicians</span>
                            </div>
                            <div class="flex items-center space-x-2 text-slate-600 text-sm">
                                <i class="fa-solid fa-chevron-right text-brand-600 text-xs"></i>
                                <span>Quality Installations</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-5 relative group">
                    <div class="absolute -inset-1 bg-brand-600/20 rounded-2xl blur-xl opacity-50 group-hover:opacity-85 transition duration-300"></div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('Frontend/images/resources/vid-img.jpg') }}" alt="Quality Video" class="w-full h-auto object-cover transform group-hover:scale-105 transition duration-500" />
                        <div class="absolute inset-0 bg-slate-950/20 flex items-center justify-center">
                            <a href="#" class="w-16 h-16 bg-brand-600 text-white rounded-full flex items-center justify-center shadow-2xl hover:bg-brand-700 hover:scale-110 transition-all duration-300">
                                <i class="fa-solid fa-play text-xl ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection
