@php
    $social_media = App\Models\SocialMedia::first();
    $data = App\Models\OfficeAddressSetup::orderBy('phone_number')->get();
    $email_data = App\Models\OfficeAddressSetup::orderBy('email_address')->get();
@endphp

<!-- Promo / Trust Badges Section -->
<section class="bg-brand-50 border-t border-b border-brand-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <ul class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            <li class="flex flex-col items-center justify-center p-4 bg-white rounded-lg shadow-sm">
                <span class="text-brand-600 font-extrabold text-2xl mb-1">FREE</span>
                <span class="text-gray-600 font-medium">Site Visit & Consultation</span>
            </li>
            <li class="flex flex-col items-center justify-center p-4 bg-white rounded-lg shadow-sm">
                <span class="text-brand-600 font-extrabold text-2xl mb-1">FREE</span>
                <span class="text-gray-600 font-medium">Project Engineering Designs</span>
            </li>
            <li class="flex flex-col items-center justify-center p-4 bg-white rounded-lg shadow-sm">
                <span class="text-brand-600 font-extrabold text-2xl mb-1">FREE</span>
                <span class="text-gray-600 font-medium">Project Estimate & Costing</span>
            </li>
        </ul>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 pt-16 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-12">
            <!-- Col 1: About & Socials -->
            <div class="md:col-span-4 space-y-6">
                <a href="{{ route('home.index') }}" class="inline-block bg-white p-2 rounded">
                    <img class="h-12 w-auto object-contain" src="{{ asset('Frontend/images/logo2.png') }}" alt="Leader Cooling" />
                </a>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Leader Engineering Cooling System Limited is dedicated to providing high-quality, efficient, and reliable industrial cooling and HVAC setups.
                </p>
                <p class="text-xs text-gray-500">
                    &copy; {{ date('Y') }} Leader Engineering Cooling System Limited.<br>All rights reserved.
                </p>
                <div class="flex space-x-4">
                    @if($social_media)
                        <a href="{{ $social_media->facebook_link }}" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-800 hover:bg-brand-600 hover:text-white transition-colors">
                            <i class="fa-brands fa-facebook-f text-sm"></i>
                        </a>
                        <a href="{{ $social_media->twitter_link }}" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-800 hover:bg-brand-600 hover:text-white transition-colors">
                            <i class="fa-brands fa-twitter text-sm"></i>
                        </a>
                        <a href="{{ $social_media->instagram_link }}" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-800 hover:bg-brand-600 hover:text-white transition-colors">
                            <i class="fa-brands fa-instagram text-sm"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Col 2: Contact Info -->
            <div class="md:col-span-4 space-y-6">
                <h3 class="text-white font-semibold text-lg tracking-wider uppercase">Contact Channels</h3>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start">
                        <i class="fa-solid fa-phone text-brand-400 mt-1 mr-3"></i>
                        <div>
                            <span class="font-semibold block text-gray-400 mb-1">Phone Numbers:</span>
                            @foreach ($data as $Item)
                                <a href="tel:{{ $Item->phone_number }}" class="block hover:text-brand-400 transition-colors">{{ $Item->phone_number }}</a>
                            @endforeach
                        </div>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-envelope text-brand-400 mt-1 mr-3"></i>
                        <div>
                            <span class="font-semibold block text-gray-400 mb-1">Email Addresses:</span>
                            @foreach ($email_data as $Item)
                                <span class="block">{{ $Item->email_address }}</span>
                            @endforeach
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Col 3: Location Map -->
            <div class="md:col-span-4 space-y-6">
                <h3 class="text-white font-semibold text-lg tracking-wider uppercase">Our Head Office</h3>
                <div class="w-full h-48 rounded-lg overflow-hidden border border-gray-700 shadow-inner">
                    <iframe
                        class="w-full h-full"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.424308345028!2d90.40991111493274!3d23.732243984598334!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8f61b2e9245%3A0x53829191f8f11a4e!2sBangladesh%20Cold%20Storage%20Association!5e0!3m2!1sen!2sbd!4v1635759843047!5m2!1sen!2sbd"
                        style="border: 0"
                        allowfullscreen=""
                        loading="lazy"
                        title="Head Office Location"
                    ></iframe>
                </div>
            </div>
        </div>
    </div>
</footer>
