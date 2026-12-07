<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::where('publish_status', 'published')
        ->latest('published_date')
        ->get();

        return view('book-store', compact('books'));
    }

    public function show($slug)
    {
        $book = Book::where('slug', $slug)
        ->where('publish_status', 'published')->firstOrFail();

        return view('book-detail', compact('book'));
    }
}
