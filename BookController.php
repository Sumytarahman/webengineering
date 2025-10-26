<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books=Book::paginate(10);
        return view('books.index')-> with('books',$books);
    }
    public function show($id){
        $books = Book::find($id);
        return view('books.show')->with('books',$books);
    }
    // public function create(){
    //     return view('books.create');
    // }
}
