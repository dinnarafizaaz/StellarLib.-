@extends('front.base')

@section('content')

    <body class="bg-[#020205] text-white">
        <div class="silver-stars"></div>

        {{-- header --}}
        <section class="text-white overflow-hidden">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-5xl md:text-6xl font-light tracking-tight mt-16 mb-10">
                        Where Will You <span class="italic font-serif">Land?</span>
                    </h2>
                </div>
            </div>
        </section>

        {{-- nav 2 --}}
        <div class="text-center mb-16 px-4">
            <nav id="navbar-container"
                class="inline-flex relative items-center gap-6 md:gap-8 rounded-full border border-white/20 px-8 py-4 font-mono text-[10px] md:text-sm tracking-widest text-white overflow-x-auto max-w-full no-scrollbar">

                <a href="All-book.html" class="relative group shrink-0 whitespace-nowrap">Tecnology<span
                        class="underline-nav"></span></a>
                <a href="history.html" class="relative group shrink-0 whitespace-nowrap">History <span
                        class="underline-nav"></span></a>
                <a href="fiction.html" class="relative group shrink-0 whitespace-nowrap">Fiction <span
                        class="underline-nav"></span></a>
                <a href="philosophy.html" class="relative group shrink-0 whitespace-nowrap">Philosophy <span
                        class="underline-nav"></span></a>
                <a href="self-grow.html" class="relative group shrink-0 whitespace-nowrap">Self-Improvement <span
                        class="underline-nav"></span></a>
            </nav>
        </div>

        {{-- all book --}}
        <section class="min-h-screen px-4 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
                @foreach ($books as $book)
                    <div class="group">
                        <div class="relative overflow-hidden rounded-2xl shadow-lg bg-[#1a2332]/20">
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                class="img-product w-full aspect-3/4 object-cover transition-transform duration-700 group-hover:scale-110">

                            <div
                                class="absolute inset-0 bg-linear-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            </div>

                            <a href="{{ route('book.detail.front', $book->id) }}" class="btn-plus">
                                <i class="ri-eye-fill"></i>
                            </a>
                        </div>

                        <div class="mt-6 space-y-1">
                            <p class="text-[10px] tracking-[0.2em] text-white/40 uppercase font-mono">{{ $book->author }}
                            </p>

                            <h3
                                class="text-sm font-bold text-white tracking-wide uppercase leading-snug group-hover:text-blue-400 transition-colors">
                                {{ $book->title }}
                            </h3>

                            <div class="flex items-center gap-2 pt-1">
                                @if ($book->stock > 0)
                                    <span class="text-[10px] font-bold text-green-500">Tersedia</span>
                                @else
                                    <span class="text-[10px] font-bold text-red-500">Habis</span>
                                @endif

                                <span class="w-1 h-1 bg-white/20 rounded-full"></span>
                                <p class="text-[11px] text-white/60">Library #{{ $book->id }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </section>

        {{-- footer --}}
        <footer id="contact"
            class="mt-24 w-full max-w-7xl bg-white rounded-[2.5rem] overflow-hidden relative text-black border border-gray-200 shadow-sm">

            <div class="grid grid-cols-1 md:grid-cols-2 relative">

                <div class="hidden md:block absolute top-1/2 left-0 w-full h-px bg-black/10"></div>
                <div class="hidden md:block absolute top-0 left-1/2 w-px h-full bg-black/10"></div>

                <div class="p-8 md:p-12 border-b md:border-b-0 border-black/10">
                    <div class="flex items-start gap-4">
                        <img src="asset/Frame 14.png" alt="SA" class="h-15 w-auto shrink-0">
                        <p class="text-md italic leading-tight max-w-55 mt-3">
                            "Knowledge is the only light that never fades. Manifest it."
                        </p>
                    </div>
                </div>

                <div class="p-8 md:p-12 grid grid-cols-2 gap-4 border-b md:border-b-0 border-black/10">
                    <div>
                        <h3 class="font-bold text-[12px] uppercase tracking-tighter mb-4">The Archive</h3>
                        <ul class="text-[12px] space-y-1">
                            <li><a href="#" class="hover:opacity-50 transition-opacity">Discovery</a></li>
                            <li><a href="#" class="hover:opacity-50 transition-opacity">Stellar Collections</a></li>
                            <li><a href="#" class="hover:opacity-50 transition-opacity">New Formations</a></li>
                            <li><a href="#" class="hover:opacity-50 transition-opacity">The Vault</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-[12px] uppercase tracking-tighter mb-4">Support & Access</h3>
                        <ul class="text-[12px] space-y-1">
                            <li><a href="#" class="hover:opacity-50 transition-opacity">Astronavigation</a></li>
                            <li><a href="#" class="hover:opacity-50 transition-opacity">Communication Hub</a></li>
                            <li><a href="#" class="hover:opacity-50 transition-opacity">System Status</a></li>
                        </ul>
                    </div>
                </div>

                <div class="p-8 md:p-12 flex flex-col justify-end min-h-40">
                    <div class="text-[12px] uppercase tracking-widest leading-relaxed">
                        <p>Designed by <span class="font-bold italic underline">Dira_z</span> | Manifested by Stellar
                            Command
                        </p>
                        <p>© 2026 STELLARLIB.ID — ALL SYSTEMS OPERATIONAL</p>
                    </div>
                    <div class="mt-6 flex gap-4 text-[12px] font-bold border-b border-black w-fit pb-1 uppercase">
                        <a href="#" class="hover:opacity-50 transition-opacity">Terms of Orbit</a>
                        <span>|</span>
                        <a href="#" class="hover:opacity-50 transition-opacity">Privacy Protocol</a>
                    </div>
                </div>

                <div class="p-8 md:p-12 flex flex-col justify-start">
                    <div class="flex items-center gap-2 mb-4 group cursor-pointer w-fit">
                        <span class="text-[12px] font-bold uppercase">Newsletter</span>
                        <span class="text-lg group-hover:translate-x-1 transition-transform">→</span>
                    </div>

                    <div class="relative max-w-xs">
                        <input type="email" placeholder="Email"
                            class="w-full bg-[#e5e5e5] rounded-full py-2.5 px-6 text-sm
                           transition-all duration-300
                           placeholder-[#fffff]
                           hover:bg-[#ffffff]
                          focus:ring-2 focus:ring-black/20 focus:outline-none focus:placeholder:opacity-0">
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <img src="asset/Frame 13 (6).png" alt="STELLARLIB" class="">
            </div>

        </footer>

        <script src="main.js"></script>
    @endsection
