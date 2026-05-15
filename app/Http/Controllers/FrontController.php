<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('welcome', compact('books'));
    }

    public function detail(string $id) {
        $book = Book::findOrFail($id);
        return view('front.detail', compact('book'));
    }

    public function borrow(Request $request, string $id) {

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:28',
            'duration' => 'required|integer|in:3,7,14',
        ]);

        $duration = (int) $request->input('duration');
        $borrowDate = now();
        $returnDate = now()->addDays($duration);
        $code = strtoupper(uniqid('BRW-'));

        $book = Book::findOrFail($id);
        if($book->stock <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok buku sudah habis.');
        }

        Borrowing::create([
            'book_id'     => $id,
            'name'        => $request->input('name'),
            'phone'       => $request->input('phone'),
            'duration'    => $duration,
            'borrow_date' => $borrowDate,
            'return_date' => $returnDate,
            'code'        => $code,
            'status'      => 'pending',
        ]);

        $book->decrement('stock');

        return redirect()->route('book.detail.front', $book->id)->with([
            'borrow_success' => true,
            'borrow_code'    => $code,
            'borrow_name'    => $request->input('name'),
            'borrow_duration'=> $duration,
            'borrow_return'  => $returnDate->translatedFormat('d F Y'),
        ]);
    }

    public function allBooks(){
        $books = Book::latest()->get();
        return view('front.all-book', compact('books'));
    }
}
