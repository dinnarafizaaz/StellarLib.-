<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->latest()->get();
        return view('admin.book.index', compact('books'));
    }

    public function create()
    {
        $categories = Categories::all();
        return view('admin.book.create', compact('categories'));
    }

    public function upload(BookRequest $request)
    {
        $coverPath = null;

        // Proses upload file
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('cover', 'public');
        }

        Book::create([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'author'      => $request->author,
            'publisher'   => $request->publisher,
            'year'        => $request->year,
            'stock'       => $request->stock,
            'cover'       => $coverPath,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.book.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function detail(string $id)
    {
        $book = Book::with('category')->findOrFail($id);
        return view('admin.book.detail', compact('book'));
    }

    public function edit(string $id)
    {
        $categories = Categories::all();
        $book = Book::findOrFail($id);
        // Pastikan variabelnya $book (bukan cuma categories)
        return view('admin.book.edit', compact('categories', 'book'));
    }

    public function update(BookRequest $request, string $id)
    {
        $book = Book::findOrFail($id);

        if($request->hasFile('cover')) {
            // Hapus file lama jika ada
            if ($book->cover && Storage::disk('public')->exists($book->cover)) {
                Storage::disk('public')->delete($book->cover);
            }
            $coverPath = $request->file('cover')->store('cover', 'public');
        } else {
            $coverPath = $book->cover;
        }

        $book->update([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'author'      => $request->author,
            'publisher'   => $request->publisher,
            'year'        => $request->year,
            'stock'       => $request->stock,
            'cover'       => $coverPath,
            'description' => $request->description,
        ]);

        // Perbaikan: Redirect ke INDEX, bukan ke UPDATE (update itu method POST/PUT)
        return redirect()->route('admin.book.index')->with('success', 'Buku berhasil diupdate!');
    }

    public function delete(string $id)
    {
        $book = Book::findOrFail($id);

        // Hapus file cover dari storage
        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return back()->with('success', 'Buku berhasil dihapus!');
    }
}
