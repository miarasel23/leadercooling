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
                    <li>
                        <div class="flex items-center">
                            <i class="fa-solid fa-chevron-right text-[10px] mx-1 text-slate-400"></i>
                            <span class="text-slate-800 font-semibold">Contact Us</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="bg-white py-16 space-y-20">
        <!-- Office Locations -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Our Offices</span>
                <h2 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">Visit or Reach Out to Us</h2>
                <div class="h-1.5 w-16 bg-brand-600 rounded-full mx-auto"></div>
            </div>

            <div class="space-y-12">
                @foreach ($office_location_address as $Item)
                    <div class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-100 shadow-lg hover:shadow-xl transition duration-300">
                        <div class="grid grid-cols-1 lg:grid-cols-12">
                            <!-- Map Column -->
                            <div class="lg:col-span-5 h-[300px] lg:h-auto min-h-[300px]">
                                <iframe class="w-full h-full border-0" src="{{ $Item->map_src }}" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                            <!-- Contact Details Column -->
                            <div class="lg:col-span-7 p-8 sm:p-10 flex flex-col justify-center space-y-6">
                                <h3 class="text-2xl font-bold text-slate-900 border-b border-slate-200 pb-4">
                                    {{ $Item->office_name }}
                                </h3>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-2">
                                    <!-- Address -->
                                    <div class="space-y-2">
                                        <div class="flex items-center space-x-2 text-brand-600">
                                            <i class="fa-solid fa-map-location-dot text-lg"></i>
                                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Address</span>
                                        </div>
                                        <p class="text-sm text-slate-600 leading-relaxed font-medium">
                                            {{ $Item->office_address }}
                                        </p>
                                    </div>

                                    <!-- Email -->
                                    <div class="space-y-2">
                                        <div class="flex items-center space-x-2 text-brand-600">
                                            <i class="fa-solid fa-envelope-open-text text-lg"></i>
                                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Email</span>
                                        </div>
                                        <div class="space-y-1 text-sm text-slate-600 font-semibold break-all">
                                            <a href="mailto:{{ $Item->email_address }}" class="hover:text-brand-600 transition-colors block">{{ $Item->email_address }}</a>
                                            @if(!empty($Item->email_address2))
                                                <a href="mailto:{{ $Item->email_address2 }}" class="hover:text-brand-600 transition-colors block">{{ $Item->email_address2 }}</a>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Phone -->
                                    <div class="space-y-2">
                                        <div class="flex items-center space-x-2 text-brand-600">
                                            <i class="fa-solid fa-phone-volume text-lg"></i>
                                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Phone</span>
                                        </div>
                                        <div class="space-y-1 text-sm text-slate-600 font-semibold">
                                            <a href="tel:{{ $Item->phone_number }}" class="hover:text-brand-600 transition-colors block">{{ $Item->phone_number }}</a>
                                            @if(!empty($Item->telephone_phone_number))
                                                <a href="tel:{{ $Item->telephone_phone_number }}" class="hover:text-brand-600 transition-colors block">{{ $Item->telephone_phone_number }}</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Get In Touch / Contact Form -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 bg-slate-50 rounded-3xl overflow-hidden border border-slate-100 p-8 sm:p-12 shadow-xl">
                <!-- Info Column -->
                <div class="lg:col-span-4 flex flex-col justify-between space-y-8">
                    <div class="space-y-6">
                        @foreach ($GetData as $data)
                            <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                                {{ $data->title }}
                            </h3>
                            <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                                {{ $data->description }}
                            </p>
                        @endforeach
                    </div>

                    <div class="space-y-4">
                        @php
                            $social_media = App\Models\SocialMedia::first();
                        @endphp
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Follow us:</h4>
                        <div class="flex space-x-3">
                            @if(!empty($social_media->facebook_link))
                                <a href="{{ $social_media->facebook_link }}" target="_blank" class="w-10 h-10 bg-brand-100 hover:bg-brand-600 text-brand-600 hover:text-white rounded-xl flex items-center justify-center transition-all duration-300 shadow-sm">
                                    <i class="fa-brands fa-facebook-f text-lg"></i>
                                </a>
                            @endif
                            @if(!empty($social_media->twitter_link))
                                <a href="{{ $social_media->twitter_link }}" target="_blank" class="w-10 h-10 bg-brand-100 hover:bg-brand-600 text-brand-600 hover:text-white rounded-xl flex items-center justify-center transition-all duration-300 shadow-sm">
                                    <i class="fa-brands fa-twitter text-lg"></i>
                                </a>
                            @endif
                            @if(!empty($social_media->instagram_link))
                                <a href="{{ $social_media->instagram_link }}" target="_blank" class="w-10 h-10 bg-brand-100 hover:bg-brand-600 text-brand-600 hover:text-white rounded-xl flex items-center justify-center transition-all duration-300 shadow-sm">
                                    <i class="fa-brands fa-instagram text-lg"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Form Column -->
                <div class="lg:col-span-8 bg-white rounded-2xl p-6 sm:p-8 shadow-inner border border-slate-100">
                    <form id="contactform" name="contactform" method="post" action="{{ route('store.contact.info') }}" class="space-y-6">
                        @csrf

                        <!-- Success & Error Alert Boxes -->
                        <div id="success" class="hidden p-4 rounded-xl bg-green-50 text-green-700 border border-green-200 text-sm font-medium">
                            Your message was sent successfully!
                        </div>
                        <div id="error" class="hidden p-4 rounded-xl bg-red-50 text-red-700 border border-red-200 text-sm font-medium">
                            Something went wrong, try refreshing and submitting the form again.
                        </div>

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="user_name" class="block text-sm font-semibold text-slate-700 mb-1">Your Name</label>
                                <input type="text" id="user_name" name="user_name" required placeholder="John Doe" 
                                       class="w-full rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500 transition-colors placeholder-slate-400" />
                            </div>

                            <!-- Phone and Email Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="phone_number" class="block text-sm font-semibold text-slate-700 mb-1">Phone Number</label>
                                    <input type="tel" id="phone_number" name="phone_number" required placeholder="+880 1700-000000" 
                                           class="w-full rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500 transition-colors placeholder-slate-400" />
                                </div>
                                <div>
                                    <label for="email_address" class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                                    <input type="email" id="email_address" name="email_address" required placeholder="john@example.com" 
                                           class="w-full rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500 transition-colors placeholder-slate-400" />
                                </div>
                            </div>

                            <!-- Question -->
                            <div>
                                <label for="question" class="block text-sm font-semibold text-slate-700 mb-1">Your Question / Message</label>
                                <textarea id="question" name="question" rows="5" required placeholder="How can we assist you today?" 
                                          class="w-full rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500 transition-colors placeholder-slate-400"></textarea>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" id="submit" name="submit" 
                                    class="px-8 py-3 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500">
                                <i class="fa-solid fa-paper-plane mr-2"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
