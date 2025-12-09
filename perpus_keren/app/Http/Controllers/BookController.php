<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data buku (bisa ditambah fitur search query disini kalau mau)
        $books = DB::table('books')->orderBy('created_at', 'desc')->get();
        
        // AMBIL DATA ANGGOTA (Hanya yang role-nya member)
        $members = DB::table('users')->where('role', 'member')->orderBy('name', 'asc')->get();

        return view('books.index', compact('books', 'members'));
    }
}