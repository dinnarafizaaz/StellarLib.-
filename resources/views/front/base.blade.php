<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StellarLib.id</title>
     {{-- link css& js --}}
    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js', 'resources/js/main.js'])
    {{-- fav icon --}}
    <link rel="icon" type="image/png" href="{{ asset('assets/Frame 15 (2).png') }}">
    {{-- remix icon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
</head>

<body class="bg-[#020205] text-white font-sans antialiased overflow-x-hidden">
    <div class="silver-stars"></div>

    <nav class="relative z-100 p-6 md:p-8 flex justify-between items-center border-b border-white/5 backdrop-blur-sm">
        <div class="font-bold tracking-[0.2em] uppercase text-sm">StellarLib</div>

        <ul class="hidden md:flex gap-8 text-[10px] tracking-widest uppercase">
            <li><a href="/" class="text-white/60 hover:text-white transition-colors">Home</a></li>
            <li><a href="#about" class="text-white/60 hover:text-white transition-colors">About</a></li>
            <li><a href="#Showchase" class="text-white/60 hover:text-white transition-colors">Showcase</a></li>
            <li><a href="#testimoni" class="text-white/60 hover:text-white transition-colors">Testimonial</a></li>
            <li><a href="#contact" class="text-white/60 hover:text-white transition-colors">Contact</a></li>
        </ul>

        <button id="hamburger"
            class="md:hidden text-lg text-white z-110 p-2 -mr-2 active:scale-90 transition-transform">
            <i id="menu-icon" class="ri-menu-4-line"></i>
        </button>

        <div id="mobile-menu"
            class="fixed top-20 right-6 w-48 bg-[#0a0a14]/90 backdrop-blur-xl border border-white/10 rounded-2xl p-6 z-105 opacity-0 scale-90 pointer-events-none transition-all duration-300 ease-out origin-top-right shadow-[0_20px_40px_rgba(0,0,0,0.4)]">
            <ul class="flex flex-col gap-5 text-[10px] tracking-[0.2em] uppercase font-medium">
                <li><a href="/" class="text-white/60 hover:text-white">Home</a></li>
                <li><a href="#about" class="text-white/60 hover:text-white">About</a></li>
                <li><a href="#showchase" class="text-white/60 hover:text-white">Showcase</a></li>
                <li><a href="#testimoni" class="text-white/60 hover:text-white">Testimonial</a></li>
                <li><a href="#contact" class="text-white/60 hover:text-white">Contact</a></li>
                <li class="pt-4 mt-4 border-t border-white/5 text-blue-400 font-bold">
                    <a href="{{ route('login') }}">Login</a>
                </li>
            </ul>
        </div>

        <div class="hidden md:block">
            <a href="{{ route('login') }}"
                class="text-[10px] tracking-widest uppercase px-6 py-2.5 bg-white/5 border border-white text-white rounded-xl backdrop-blur-md hover:bg-white hover:text-black transition-all duration-500">
                Login
            </a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

</body>

</html>
