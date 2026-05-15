@extends('front.base')

@section('content')
    {{-- Header --}}
    <section
        class="min-h-screen flex flex-col items-center justify-start pt-26 pb-20 relative overflow-hidden px-4 text-center">
        <div class="absolute w-80 h-80 bg-blue-500/10 blur-[120px] rounded-full animate-pulse pointer-events-none top-1/4">
        </div>

        <div class="relative z-10 flex flex-col items-center">
            <div class="badge-stellar scale-90 md:scale-100">
                Connecting the Unconnected <span class="text-white/50 px-2">|</span> StellarLib v.1
            </div>

            <h1 class="animate-float text-6xl md:text-8xl font-light tracking-tighter mb-6 leading-tight text-white">
                Manifest <span class="italic font-serif">the Light</span>
            </h1>

            <p class="text-white/40 tracking-[0.2em] uppercase text-[10px] md:text-xs max-w-lg leading-relaxed mb-10">
                Digital Library for the Stellar Minds. <br> Explore the sanctuary of wisdom and motion.
            </p>

            <div class="flex justify-center mt-8 mb-12">
                <a href="{{ route("book.all-books.front") }}"
                    class="btn-stellar group flex items-center gap-4 bg-white text-black px-6 py-3 rounded-full hover:bg-slate-100 transition-all duration-300 shadow-lg">

                    <span class="tracking-[0.2em] text-[10px] md:text-xs uppercase font-bold">
                        Explore More
                    </span>

                    <div
                        class="bg-slate-900/10 rounded-full p-2 group-hover:bg-slate-900 group-hover:text-white transition-all duration-500 transform group-hover:rotate-360">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>

            </div>

            <div class="relative z-10 w-full max-w-6xl mx-auto px-3 animate-float-slow">
                <img src="{{ asset('assets/Frame 16 (4).png') }}" alt="Showchase"
                    class="w-full h-auto drop-shadow-[0_0_50px_rgba(59,130,246,0.2)] hover:scale-[1.02] transition-transform duration-700">
            </div>

    </section>

    {{-- About Section --}}
    <section id="about" class="relative p-6 md:p-20  text-white overflow-hidden">

        <img src="{{ asset('assets/Vector 14.svg') }}"
            class="absolute -bottom-10 -left-10 w-40 h-40 opacity-40 pointer-events-none z-0" alt="">
        <img src="{{ asset('assets/Vector 9.svg') }}"
            class="absolute -top-10 -right-10 w-40 h-40 opacity-40 pointer-events-none z-0 rotate-180" alt="">

        <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-4 max-w-6xl mx-auto">

            <div
                class="bento-reveal md:col-span-2 border border-white rounded-[30px] p-8 bg-black min-h-62.5
                 flex flex-col justify-start">
                <h3 class="text-4xl font-bold uppercase tracking-tighter max-w-50">What We Have?</h3>
            </div>

            <div
                class="bento-reveal rounded-[30px] p-8 bg-linear-to-br from-emas via-emasfrom-emas/80 to-[#B59A5A] text-black">
                <h3 class="text-2xl font-bold mb-10">The Golden <br> Archive</h3>
                <p class="text-[16px] opacity-70 leading-tight break-all">
                    -Rare Finds: Limited editions and <br> historical manuscripts.
                    <br>
                    -Premium Quality: Curated for serious <br> collectors and thinkers.
                </p>
            </div>

            <div
                class="bento-reveal border border-white rounded-[30px] relative min-h-0.5 overflow-hidden flex items-center justify-center">
                <svg class="absolute inset-0 w-full h-full stroke-white/20" preserveAspectRatio="none">
                    <line x1="0" y1="0" x2="100%" y2="100%" stroke-width="2" />
                    <line x1="100%" y1="0" x2="0" y2="100%" stroke-width="2" />
                </svg>
            </div>

            <div class="bento-reveal rounded-[30px] p-8 bg-[#C4C4C4] text-black">
                <h3 class="text-2xl font-bold mb-10">Visual <br> Immersion</h3>
                <p class="text-[16px] opacity-70 leading-tight break-all">
                    Experience literature through dynamic multimedia and art exhibits.
                </p>
            </div>

            <div class="bento-reveal rounded-[30px] p-8 bg-white text-black">
                <h3 class="text-2xl font-bold mb-10"> Minimalist Clarity </h3>
                <p class="text-[16px] opacity-70 leading-tight break-all">
                    Curated modern poetry and design for deep focus and creativity.
                </p>
            </div>

            <div
                class="bento-reveal md:col-span-2 border border-white rounded-[30px] p-8 bg-black flex justify-between items-start overflow-hidden">
                <div>
                    <h3 class="text-2xl font-bold mb-10">Nocturnal Wisdom: The Underground Series</h3>
                    <p class="text-[16px] opacity-80 leading-tight break-all max-w-75">
                        Exploring the shadowed corners of literature, from Gothic mysteries to the avant-garde underground
                        movement. This section is dedicated to the unconventional, the daring, and the enigmatic thinkers
                        who thrive after dark</p>
                </div>
                <img src="{{ asset('assets/Vector 26.png') }}" class="w-32 h-auto mt-4 self-center" alt="Bat">
            </div>

            <div class="bento-reveal border border-white rounded-[30px] p-8 bg-black">
                <h3 class="text-2xl font-bold mb-10">Future <br> Literacies </h3>
                <p class="text-[16px] opacity-80 leading-tight break-all">
                    Algorithmic logic and speculative fiction for the next generation</p>
            </div>
        </div>
    </section>

    {{-- Showchase --}}
    <section id="showchase" class="min-h-screen px-6 py-20 ">
        <div class="max-w-6xl mx-auto bg-white rounded-[50px] p-8 md:p-16 text-black">

            <div class="mb-12">
                <h2 class="text-5xl md:text-7xl font-bold tracking-tight mb-6">Our Library</h2>
                <p class="text-sm text-black/60 max-w-md leading-relaxed">
                    Explore our curated selection of stellar visual archives.
                    Every piece is a journey through motion and light.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">

                @forelse ($books->take(4) as $index => $book)
                    <div
                        class="group relative overflow-hidden rounded-[30px] bg-slate-200 md:col-span-1 h-75 md:h-100 shadow-lg">

                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                        <div
                            class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 backdrop-blur-[2px]">
                        </div>

                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 rounded-lg text-[10px] font-bold tracking-wider backdrop-blur-md {{ $book->stock > 0 ? 'bg-green-500/80 text-white' : 'bg-red-500/80 text-white' }}">
                                {{ $book->stock > 0 ? 'AVAILABLE' : 'OUT OF STOCK' }}
                            </span>
                        </div>

                        <div
                            class="absolute bottom-0 right-0 p-6 text-right transform translate-x-full opacity-0 group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-500 ease-out flex flex-col items-end">

                            <p class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-1">
                                {{ $book->author }}
                            </p>

                            <h3 class="text-lg md:text-xl font-black text-white leading-tight mb-3 line-clamp-2">
                                {{ $book->title }}
                            </h3>

                            <div class="flex items-center gap-3">
                                <span
                                    class="text-[11px] font-mono text-white/60">#{{ str_pad($book->id, 3, '0', STR_PAD_LEFT) }}</span>
                                <a href="{{ route('book.detail.front', $book->id) }}"
                                    class="bg-blue-600 hover:bg-white hover:text-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300 shadow-xl">
                                    <i class="ri-eye-line text-lg"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="col-span-full text-center py-20 border-2 border-dashed border-gray-200 rounded-[40px]">
                        <p class="text-gray-400 italic">No books found in the gallery.</p>
                    </div>
                @endforelse

            </div>

            <div class="flex justify-center">
                <a href="{{ route('book.all-books.front') }}"
                    class="bg-black text-white px-10 py-4 rounded-full flex items-center gap-4 hover:bg-zinc-800 transition-all duration-300 group">
                    <span class="text-sm font-bold tracking-widest uppercase">Explore More</span>
                    <div class="bg-white/10 rounded-full p-1">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>
            </div>

        </div>
    </section>

    {{-- Testimoni --}}
    <section id="testimoni"
        class="relative min-h-screen mt-10 md:mt-20 mb-20 md:mb-32 overflow-hidden border border-white rounded-3xl md:rounded-4xl max-w-6xl w-[95%] mx-auto px-4 md:px-8 py-12 md:py-16">

        <div class="mb-12">
            <div class="flex flex-col items-end bento-reveal">
                <span
                    class="text-[8px] md:text-[10px] tracking-[0.3em] uppercase opacity-40 mr-12 md:mr-16 mb-1 font-bold text-white">
                    The Lightbearer
                </span>

                <div class="flex items-start justify-end gap-2 md:gap-4 transition-all hover:-translate-x-2">
                    <div class="relative group max-w-[80%] md:max-w-lg">
                        <img src="{{ asset('assets/Rectangle 47.svg') }}" alt="Welcome Title" class="w-full h-auto">
                        <div class="absolute inset-0 flex items-center justify-center p-4 md:p-10 text-right">
                            <h2 class="sm:text-2xl md:text-4xl font-bold text-black leading-tight uppercase ">
                                Welcome to <br class="hidden sm:block"> "What They Say?" <br class="hidden sm:block">
                                Section!
                            </h2>
                        </div>
                    </div>
                    <img src="{{ asset('assets/Ellipse 4.svg') }}"
                        class="w-10 h-10 md:w-12 md:h-12 rounded-full border border-white/20 mt-6 md:mt-10"
                        alt="Lightbearer">
                </div>
            </div>
        </div>

        <div class="max-w-5xl mx-auto relative space-y-8 md:space-y-12">

            {{-- REVIEW 1 --}}
            <div class="flex items-start gap-2 md:gap-4 bento-reveal transition-all hover:translate-x-2">
                <img src="{{ asset('assets/Ellipse 1.svg') }}"
                    class="w-10 h-10 md:w-12 md:h-12 rounded-full border border-white mt-8 md:mt-10" alt="Reviewer 1">
                <div class="relative max-w-[85%] md:max-w-md">
                    <span
                        class="text-[8px] md:text-[10px] tracking-[0.3em] uppercase opacity-40 ml-2 md:ml-4 mb-1 block font-bold text-white">
                        Almayra Rafifa El.
                    </span>
                    <div class="relative">
                        <img src="{{ asset('assets/Rectangle 48.png') }}" alt="Review 1" class="w-full h-auto">
                        <p
                            class="absolute inset-0 flex items-center p-4 md:p-8 text-[11px] sm:text-xs md:text-sm text-black font-medium leading-relaxed">
                            "This platform has been a game-changer for my thesis research. Highly organized and
                            resourceful!"
                        </p>
                    </div>
                </div>
            </div>
            {{-- REVIEW 2 --}}
            <div class="flex items-start gap-2 md:gap-4 bento-reveal transition-all hover:translate-x-2">
                <img src="{{ asset('assets/Ellipse 2.svg') }}"
                    class="w-10 h-10 md:w-12 md:h-12 rounded-full border border-white mt-8 md:mt-10" alt="Reviewer 1">
                <div class="relative max-w-[85%] md:max-w-md">
                    <span
                        class="text-[8px] md:text-[10px] tracking-[0.3em] uppercase opacity-40 ml-2 md:ml-4 mb-1 block font-bold text-white">
                        Aura Cinta Ar.
                    </span>
                    <div class="relative">
                        <img src="{{ asset('assets/Rectangle 49.png') }}" alt="Review 1" class="w-full h-auto">
                        <p
                            class="absolute inset-0 flex items-center p-4 md:p-8 text-[11px] sm:text-xs md:text-sm text-black font-medium leading-relaxed">
                            "A comprehensive hub for all my academic needs. It makes gathering references so much easier."
                        </p>
                    </div>
                </div>
            </div>
            {{-- REVIEW 3 --}}
            <div class="flex items-start gap-2 md:gap-4 bento-reveal transition-all hover:translate-x-2">
                <img src="{{ asset('assets/Ellipse 5.svg') }}"
                    class="w-10 h-10 md:w-12 md:h-12 rounded-full border border-white mt-8 md:mt-10" alt="Reviewer 1">
                <div class="relative max-w-[85%] md:max-w-md">
                    <span
                        class="text-[8px] md:text-[10px] tracking-[0.3em] uppercase opacity-40 ml-2 md:ml-4 mb-1 block font-bold text-white">
                        Elina Syifa Ul.
                    </span>
                    <div class="relative">
                        <img src="{{ asset('assets/Rectangle 50.png') }}" alt="Review 1" class="w-full h-auto">
                        <p
                            class="absolute inset-0 flex items-center p-4 md:p-8 text-[11px] sm:text-xs md:text-sm text-black font-medium leading-relaxed">
                            "The best place to find reliable sources. It truly streamlined my research process from day
                            one." </p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-end bento-reveal">
                <span
                    class="text-[8px] md:text-[10px] tracking-[0.3em] uppercase opacity-40 mr-12 md:mr-16 mb-1 font-bold text-white">
                    The Lightbearer
                </span>
                <div class="flex items-start justify-end gap-2 md:gap-4 transition-all hover:-translate-x-2">
                    <div class="relative max-w-[80%] md:max-w-md">
                        <img src="{{ asset('assets/Rectangle 51 (1).png') }}" alt="Special Review"
                            class="w-full h-auto">
                        <p
                            class="absolute inset-0 flex items-center justify-center p-4 md:p-8 text-[11px] sm:text-xs md:text-sm text-black font-medium leading-relaxed text-center">
                            "Welcome home, pioneers. This is where your wisdom finds its constellation."
                        </p>
                    </div>
                    <img src="{{ asset('assets/Ellipse 4.svg') }}"
                        class="w-10 h-10 md:w-12 md:h-12 rounded-full border border-white/20 mt-8 md:mt-10"
                        alt="Lightbearer">
                </div>
            </div>

        </div>
    </section>

    {{-- Footer --}}
    <footer id="contact"
        class="mt-24 w-full max-w-7xl bg-white rounded-[2.5rem] overflow-hidden relative text-black border border-gray-200 shadow-sm">

        <div class="grid grid-cols-1 md:grid-cols-2 relative">

            <div class="hidden md:block absolute top-1/2 left-0 w-full h-px bg-black/10"></div>
            <div class="hidden md:block absolute top-0 left-1/2 w-px h-full bg-black/10"></div>

            <div class="p-8 md:p-12 border-b md:border-b-0 border-black/10">
                <div class="flex items-start gap-4">
                    <img src="{{ asset('assets/Frame 14.png') }}" alt="SA" class="h-15 w-auto shrink-0">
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
                        <li><a href="#" class="hover:opacity-50 transition-opacity">Stellar Collections</a>
                        </li>
                        <li><a href="#" class="hover:opacity-50 transition-opacity">New Formations</a></li>
                        <li><a href="#" class="hover:opacity-50 transition-opacity">The Vault</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-[12px] uppercase tracking-tighter mb-4">Support & Access</h3>
                    <ul class="text-[12px] space-y-1">
                        <li><a href="#" class="hover:opacity-50 transition-opacity">Astronavigation</a></li>
                        <li><a href="#" class="hover:opacity-50 transition-opacity">Communication Hub</a>
                        </li>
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
            <img src="{{ asset('assets/Frame 13 (6).png') }}" alt="STELLARLIB" class="">
        </div>

    </footer>
@endsection
