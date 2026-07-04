<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="author" content="shakib@reflexit.com.bd" />
    <title>@yield('title')</title>
    <meta name="description" content="@yield('meta_description')" />
    <meta name="keywords" content="@yield('meta_keywords')" />
    <link rel="canonical" href="@yield('canonical')" />
    <link rel="icon" href="{{asset('Frontend/images/favicon_new.png')}}" />
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for fallback icons if needed -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <meta name="google-site-verification" content="tfgTB4mgLNx4tw-coA-1_XibHYa1GYK8iN7HMkejDF8" />
    
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-WC2V3KGX');</script>
    <!-- End Google Tag Manager -->
    
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-2WP2HXPCMK');
    </script>

    <!-- Tailwind CSS & Vite Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Fancybox CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        Fancybox.bind("[data-fancybox]", {
          // Custom options can go here
        });
      });
    </script>
  </head>

  <body class="font-sans antialiased text-gray-800 bg-gray-50 flex flex-col min-h-screen">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WC2V3KGX"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    @include('Frontend.includes.header')

    <main class="flex-grow">
        @yield('body')
    </main>

    @include('Frontend.includes.footer')

    <!-- Scroll to Top Button (Alpine.js) -->
    <div x-data="{ show: false }" 
         @scroll.window="show = window.pageYOffset > 500" 
         class="fixed bottom-6 right-6 z-50">
        <button x-show="show" 
                x-transition.opacity 
                @click="window.scrollTo({top: 0, behavior: 'smooth'})"
                class="bg-blue-600 hover:bg-blue-700 text-white rounded-full p-3 shadow-lg transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <i class="fa-solid fa-arrow-up"></i>
        </button>
    </div>
    <!-- WhatsApp Floating Button -->
    <div style="position: fixed; bottom: 90px; right: 30px; z-index: 9999; display: flex; align-items: center; justify-content: center;">
        <a href="https://wa.me/8801711703279" target="_blank" style="background-color: #25D366; width: 60px; height: 60px; border-radius: 50%; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); display: flex; align-items: center; justify-content: center; position: relative; text-decoration: none;">
            <span class="animate-ping" style="position: absolute; width: 100%; height: 100%; border-radius: 50%; background-color: #25D366; opacity: 0.75;"></span>
            <i class="fa-brands fa-whatsapp text-white" style="font-size: 35px; color: white; position: relative; z-index: 10;"></i>
        </a>
    </div>

  </body>
</html>
