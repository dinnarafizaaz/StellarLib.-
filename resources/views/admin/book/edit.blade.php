@extends('base')

@section('content')
    <!-- ════════════ MAIN CONTENT ════════════ -->
    <!-- Page content -->
    <div class="p-6 max-w-5xl mx-auto">

        <!-- Heading -->
        <div class="flex items-center justify-between flex-wrap gap-3 mb-6 animate-fade-up">
            <div>
                <h1 class="text-[22px] font-extrabold text-gray-900 leading-tight" style="font-family:'Sora',sans-serif">
                    Update Buku 📚</h1>
                <p class="text-[13px] text-gray-500 mt-0.5">Isi informasi buku dengan lengkap dan benar</p>
            </div>
            <a href="{{ route('admin.book.index') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-600 border border-gray-200 bg-white hover:bg-gray-50 transition-all">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>


        <!-- Form grid: left (main form) + right (preview + extra) -->
        <div>
            <!-- ── LEFT: Main form ── -->
            <div class="lg:col-span-2 flex flex-col gap-5">
                <form action="{{ route('admin.book.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="p-6 flex flex-col gap-5">
                    @method('PUT')
                    @csrf

                    <!-- Judul -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Buku</label>
                        <input value="{{ old('title', $book->title) }}" name="title" type="text"
                            placeholder="Contoh: Pemrograman"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-400 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Pengarang + Penerbit -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Penulis</label>
                            <input value="{{ old('author', $book->author) }}" name="author" type="text"
                                placeholder="Nama Pengarang"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-400 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all">
                            @error('author')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Penerbit</label>
                            <input value="{{ old('publisher', $book->publisher) }}" name="publisher" type="text"
                                placeholder="Nama Penerbit"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-400 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all">
                            @error('publisher')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Kategori + Tahun -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-input">
                                <option value="">Pilih kategori</option>

                                @foreach ($categories as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('category_id', $book->category_id) == $item->id ? 'selected' : ' ' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tahun Penerbit</label>
                            <input value="{{ old('year', $book->year) }}" name="year" type="text"
                                placeholder="Contoh: 2023"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-400 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all">
                            @error('year')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Cover -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Cover</label>
                            <input name="cover" type="file" placeholder="URL gambar cover buku"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-400 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all">
                            @error('cover')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stock</label>
                            <input value="{{ old('stock', $book->stock) }}" name="stock" type="text"
                                placeholder="Jumlah stok buku"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-400 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all">
                            @error('stock')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="w-28 mt-3">
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                        <textarea name="description" type="text" placeholder="Tulis sinopsis atau deskripsi singkat tentang isi buku..."
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-400 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all">
                            {{ old('description', $book->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- button --}}
                    <div>
                        <button type="submit"
                            class="bg-blue-400 inline-flex items-center gap-1.5 px-6 py-2.5 rounded-xl text-sm font-semibold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg">
                            Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
