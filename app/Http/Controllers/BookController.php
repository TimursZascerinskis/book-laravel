<?php

namespace App\Http\Controllers;

use App\Models\Book;
// use Resources\view\books\index;

class BookController extends Controller
{
    public function index()
    {

        $books = Book::all();

        // return $books;
        return view('books.index', ['allBooks' => $books]);
    }
    public function create(){
        return "timut";
    }
}
