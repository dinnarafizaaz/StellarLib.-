@extends('front.base')

@section('content')

    <body class="bg-[#020205] text-white font-sans antialiased overflow-x-hidden">
        <div class="silver-stars"></div>

        {{-- Form --}}
        <section class="max-w-7xl mx-auto px-6 py-12">
            {{-- DETAIL --}}
            <div
                class="relative w-full rounded-[3rem] overflow-hidden bg-linear-to-br from-slate-900/80 via-black/50 to-slate-800/50 border border-gold/20 p-8 md:p-12 mb-10 shadow-[0_0_50px_-12px_rgba(212,175,55,0.15)] backdrop-blur-sm">
                <div class="flex flex-col lg:flex-row items-center lg:items-start gap-12 relative z-10">

                    <div class="w-64 shrink-0 group">
                        <div
                            class="relative aspect-3/4 rounded-2xl overflow-hidden shadow-[0_30px_60px_-15px_rgba(0,0,0,0.9)] border border-gold/10 transform transition-transform duration-500 group-hover:-translate-y-2">
                            <img id="detail-img" src="{{ asset('storage/' . $book->cover) }}"
                                class="w-full h-full object-cover" alt="Cover">
                            <div class="absolute inset-0 bg-linear-to-t from-black/60 via-transparent to-transparent">
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 text-center lg:text-left space-y-6">
                        <div class="flex flex-wrap justify-center lg:justify-start gap-3">
                            <span id="detail-category"
                                class="px-4 py-1 bg-transparent text-emas border border-emastext-emas/50 rounded-full text-[10px] font-emastext-emas tracking-widest uppercase">
                                {{ $book->category->name }}</span>
                            <span
                                class="px-4 py-1 bg-emastext-emas/10 text-white border border-emas bg-emas rounded-full text-[10px] font-emastext-emas tracking-widest uppercase">Premium
                                Membership </span>
                        </div>

                        {{-- Judul --}}
                        <h1 id="detail-title"
                            class="text-4xl md:text-5xl font-emastext-emas tracking-tight leading-tight italic font-serif">
                            {{ $book->title }}<span class="text-emas">(Empat Besar)</span>
                        </h1>

                        {{-- Penulis + penerbit  --}}
                        <div
                            class="flex flex-col lg:flex-row gap-4 lg:gap-8 items-center text-sm text-gray-400 font-medium italic">
                            <p>oleh <span id="detail-author"
                                    class="text-white not-italic font-emastext-emas tracking-wide">{{ $book->author }}</span>
                            </p>
                            <span class="hidden lg:block w-1.5 h-1.5 bg-emastext-emas/40 rounded-full"></span>
                            <p id="detail-publisher-top" class="uppercase tracking-wider text-[11px]">{{ $book->publisher }}
                            </p>
                        </div>

                        {{-- Stock + Tombol pinjam --}}
                        <div class="flex flex-wrap justify-center lg:justify-start gap-4 pt-4">
                            <div
                                class="flex items-center gap-3 px-6 py-3 bg-emastext-emas/5 border border-emastext-emas/20 rounded-2xl text-emas font-emastext-emas text-sm">
                                <span class="relative flex h-3 w-3">
                                    <span
                                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emastext-emas opacity-75"></span>
                                    <span
                                        class="relative inline-flex rounded-full h-3 w-3 bg-emastext-emas shadow-[0_0_10px_#D4AF37]"></span>
                                </span>
                                <span id="detail-stock-top">{{ $book->stock }} </span> Tersedia
                            </div>
                            <button
                                class="px-8 py-3 bg-white text-black hover:text-white hover:bg-black hover:border border-white rounded-2xl text-sm transition-all active:scale-95 uppercase tracking-widest">
                                <a href="#form">
                                    Pinjam Sekarang
                                </a>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FORM PEMINJAMAN --}}
            <div id="form" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                {{-- Sinopsis + detail book --}}
                <div class="lg:col-span-8 space-y-8 bg-white rounded-[2.5rem] p-10 text-slate-800 shadow-2xl">
                    <div class="space-y-4">
                        <h3
                            class="flex items-center gap-3 text-xs font-emastext-emas uppercase tracking-[0.2em] text-slate-400">
                            <span class="w-8 h-px bg-emastext-emas/30"></span> Tentang Buku Ini
                        </h3>
                        <p id="detail-desc"
                            class="text-lg leading-relaxed text-slate-600 font-serif italic border-l-4 border-emastext-emas pl-6 py-2">
                            {{ $book->description }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-8 gap-x-12">
                        {{-- Pengarang --}}
                        <div class="flex flex-col border-b border-slate-50 pb-4">
                            <span
                                class="text-[10px] uppercase font-bold text-slate-300 tracking-widest mb-1">Pengarang</span>
                            <span id="info-author" class="text-sm font-semibold text-slate-800">{{ $book->author }}</span>
                        </div>

                        {{-- Penerbit --}}
                        <div class="flex flex-col border-b border-slate-50 pb-4">
                            <span
                                class="text-[10px] uppercase font-bold text-slate-300 tracking-widest mb-1">Penerbit</span>
                            <span id="info-publisher" class="text-sm font-semibold text-gold">{{ $book->publisher }}</span>
                        </div>

                        {{-- Tahun Terbit --}}
                        <div class="flex flex-col border-b border-slate-50 pb-4">
                            <span class="text-[10px] uppercase font-bold text-slate-300 tracking-widest mb-1">Tahun
                                Terbit</span>
                            <span id="info-year" class="text-sm font-semibold text-slate-800">{{ $book->year }}</span>
                        </div>

                        {{-- Status --}}
                        @if ($book->stock > 0)
                            <div
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold font-sora bg-green-500/10 border border-green-500/25 text-green-400">
                                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse-dot"></span>
                                Tersedia {{ $book->stock }} stok
                            </div>
                        @else
                            <div
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold font-sora bg-red-500/10 border border-red-500/25 text-red-400">
                                <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse-dot"></span>
                                Stok Habis
                            </div>
                        @endif
                    </div>
                </div>

                {{-- FORM PEMINJAMAN --}}
                <aside class="lg:col-span-4 space-y-8">
                    <div class="bg-white rounded-[2.5rem] p-10 text-slate-800 shadow-xl border border-gold/10">
                        <h2 class="text-xl font-bold mb-8 flex items-center gap-3 italic font-serif text-black">
                            Form Peminjaman
                            <span class="h-px flex-1 bg-gold/20"></span>
                        </h2>

                        <form action="{{ route('book.borrow.front', $book->id) }}" method="POST" class="space-y-6">
                            @csrf
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3 ml-1">Nama
                                    Lengkap</label>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Sim Jake"
                                    class="w-full bg-slate-50 border border-transparent rounded-2xl px-6 py-4 text-sm focus:border-gold/50 focus:bg-white transition-all outline-none">
                                @error('name')
                                    <p class="text-red-500 text-[10px] mt-1 ml-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3 ml-1">WhatsApp</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                    placeholder="0812-3456-xxxx"
                                    class="w-full bg-slate-50 border border-transparent rounded-2xl px-6 py-4 text-sm focus:border-gold/50 focus:bg-white transition-all outline-none">
                                @error('phone')
                                    <p class="text-red-500 text-[10px] mt-1 ml-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3 ml-1">Durasi</label>
                                <select name="duration"
                                    class="w-full bg-slate-50 border border-transparent rounded-2xl px-6 py-4 text-sm outline-none cursor-pointer appearance-none focus:border-gold/50">
                                    <option value="3">3 Hari</option>
                                    <option value="7">7 Hari</option>
                                    <option value="14">14 Hari</option>
                                </select>
                            </div>

                            <button type="submit"
                                class="w-full py-5 bg-black hover:bg-white hover:text-black text-white hover:border rounded-2xl font-bold uppercase tracking-[0.2em] text-[10px] transition-all shadow-lg">
                                Submit Request
                            </button>
                        </form>

                    </div>
                </aside>
            </div>

            {{-- Tata cara pengisian --}}
            <div
                class="bg-linear-to-br from-slate-900 to-black rounded-[2.5rem] p-10 mt-4 text-white shadow-2xl relative overflow-hidden group border border-gold/20">
                <div
                    class="absolute -right-4 -bottom-4 opacity-10 text-gold group-hover:scale-110 transition-transform duration-700">
                    <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z" />
                    </svg>
                </div>

                <h3 class="text-xs font-bold uppercase tracking-widest mb-8 text-gold flex items-center gap-3">
                    <span class="w-2 h-2 bg-white rounded-full shadow-[0_0_8px_#D4AF37]"></span>
                    Instructions
                </h3>

                <div class="space-y-6 relative z-10">
                    <div class="flex gap-4">
                        <span class="text-xs font-mono text-gold/40">01</span>
                        <p class="text-[11px] leading-relaxed text-white/70 italic font-serif">Isi form di atas
                            dengan data yang benar sesuai identitas.</p>
                    </div>
                    <div class="flex gap-4">
                        <span class="text-xs font-mono text-gold/40">02</span>
                        <p class="text-[11px] leading-relaxed text-white/70 italic font-serif">Simpan kode
                            reservasi
                            yang akan dikirim petugas.</p>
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
                <img src="{{ asset('assets/Frame 13 (6).png') }}" alt="STELLARLIB" class="">
            </div>

        </footer>

        {{-- Pop Up --}}
        @if (session('borrow_success'))
            <div id="success-modal-container" class="fixed inset-0 z-[200] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

                <div
                    class="bg-white max-w-md w-full rounded-[2.5rem] p-10 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.25)] relative overflow-hidden animate-in fade-in zoom-in duration-300 z-10 border border-slate-200">

                    {{-- Garis Atas Tebal --}}
                    <div
                        class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-emas-600 via-emas-500 to-emas-600">
                    </div>

                    <div class="text-center mb-8 relative z-10">
                        <div
                            class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-blue-50 text-black-600 mb-6 border border-blue-100 shadow-sm">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z">
                                </path>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-black text-slate-900 mb-2">Berhasil Dipinjam!</h2>
                        <p class="text-[11px] uppercase tracking-[0.3em] text-black-600 font-black">Resi Transmisi Digital
                        </p>
                    </div>

                    {{-- Box Code - Text Hitam Pekat --}}
                    <div class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-3xl p-6 mb-8 text-center">
                        <p class="text-[10px] uppercase tracking-widest text-slate-500 mb-2 font-black">Booking Code</p>
                        <h3 class="text-2xl font-mono font-bold tracking-[0.1em] text-slate-900">
                            {{ session('borrow_code') }}
                        </h3>
                    </div>

                    {{-- Detail Section - Text Dipertebal --}}
                    <div class="space-y-4 px-2 mb-10">
                        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                            <span class="text-[11px] uppercase tracking-widest font-black text-slate-500">Pioneer</span>
                            <span class="text-sm font-bold text-slate-900 uppercase">{{ session('borrow_name') }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                            <span class="text-[11px] uppercase tracking-widest font-black text-slate-500">Arsip</span>
                            <span class="text-sm font-bold text-slate-900 italic">{{ $book->title }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                            <span class="text-[11px] uppercase tracking-widest font-black text-slate-500">Durasi</span>
                            <span class="text-sm font-bold text-slate-900">{{ session('borrow_duration') }} Hari</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[11px] uppercase tracking-widest font-black text-red-600">Batas
                                Kembali</span>
                            <span
                                class="text-sm font-black text-red-700 bg-red-50 px-4 py-1 rounded-full border border-red-100">
                                {{ session('borrow_return') }}
                            </span>
                        </div>
                    </div>

                    {{-- Tombol Hitam Solid --}}
                    <button onclick="this.closest('#success-modal-container').remove()"
                        class="w-full py-5 bg-slate-900 text-white rounded-2xl font-black text-[11px] tracking-[0.3em] uppercase hover:bg-emas-700 transition-all duration-300 shadow-xl active:scale-95">
                        Tutup Transmisi
                    </button>
                </div>
            </div>
        @endif
    @endsection
