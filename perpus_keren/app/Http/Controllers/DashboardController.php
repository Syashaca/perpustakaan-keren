<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // Tambahkan ini biar aman

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data Utama
        $books = DB::table('books')->orderBy('created_at', 'desc')->get();
        $totalBooks = DB::table('books')->count();
        $totalStock = DB::table('books')->sum('stok');
        
        // 2. Modal Stok & Peminjaman
        $availableBooks = DB::table('books')->where('stok', '>', 0)->orderBy('stok', 'desc')->get();
        $members = DB::table('users')->where('role', 'member')->orderBy('name', 'asc')->get();

        // ==========================================
        // 3. PERBAIKAN LOGIC GRAFIK (SUPAYA MUNCUL)
        // ==========================================

        // A. Grafik Kategori (Donut Chart)
        $categories = DB::table('books')
                        ->select('kategori', DB::raw('count(*) as total'))
                        ->groupBy('kategori')
                        ->get();
                        
        $catLabels = $categories->pluck('kategori');
        $catData = $categories->pluck('total');

        // B. Grafik Tren Peminjaman (Area Chart) - Query Lebih Aman
        // Kita group berdasarkan Tahun-Bulan (2025-11) agar urutannya benar
        $trends = DB::table('borrowings')
                    ->select(
                        DB::raw("DATE_FORMAT(borrow_date, '%Y-%m') as month_key"), 
                        DB::raw("DATE_FORMAT(borrow_date, '%M') as month_label"), 
                        DB::raw('count(*) as total')
                    )
                    ->groupBy('month_key', 'month_label')
                    ->orderBy('month_key', 'asc')
                    ->limit(6) // Ambil 6 bulan terakhir
                    ->get();
            
        $borrowLabels = $trends->pluck('month_label');
        $borrowData = $trends->pluck('total');

        return view('dashboard.index', compact(
            'books', 'totalBooks', 'totalStock', 'availableBooks', 'members',
            'catLabels', 'catData', 'borrowLabels', 'borrowData'
        ));
    }
}