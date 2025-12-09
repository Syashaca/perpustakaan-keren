<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BorrowController extends Controller
{
    // 1. MENAMPILKAN DATA PEMINJAMAN
    public function index()
    {
        $borrows = DB::table('borrowings')
            ->join('users', 'borrowings.user_id', '=', 'users.id')
            ->join('books', 'borrowings.book_id', '=', 'books.id')
            ->select(
                'borrowings.id as borrow_id',
                'borrowings.borrow_date',
                'borrowings.return_date',
                'borrowings.status',
                'borrowings.denda', // Pastikan ini ada
                'books.judul',
                'books.cover_url',
                'books.penulis',
                'users.name as borrower_name',
                'users.avatar_url',
                'users.role'
            )
            ->orderBy('borrowings.created_at', 'desc')
            ->get();

        return view('borrow.index', compact('borrows'));
    }

    // 2. PROSES PINJAM (REAL: Sesuai Pilihan Admin)
    public function store(Request $request)
    {
        // Validasi: Pastikan Buku DAN Anggota sudah dipilih
        $request->validate([
            'book_id' => 'required',
            'user_id' => 'required' // <--- Wajib ada input user_id dari form
        ]);
        
        try {
            // PANGGIL STORED PROCEDURE
            // Parameter 1: $request->user_id (ID Anggota yang dipilih di Form)
            // Parameter 2: $request->book_id (ID Buku)
            // Parameter 3: now() (Tanggal Hari Ini)
            
            DB::statement("CALL sp_borrow_book(?, ?, ?)", [
                $request->user_id, 
                $request->book_id, 
                now()
            ]);
            
            // Ambil nama peminjam untuk pesan notifikasi yang jelas
            $borrower = DB::table('users')->where('id', $request->user_id)->first();
            
            return back()->with('success', "Sukses! Buku berhasil dipinjamkan kepada: " . $borrower->name);

        } catch (\Exception $e) {
            // Tangkap error jika stok habis atau masalah database
            return back()->withErrors(['msg' => 'Gagal meminjam: ' . $e->getMessage()]);
        }
    }

    // 3. PROSES PENGEMBALIAN (DENGAN DENDA)
    public function returnBook($id)
    {
        $borrow = DB::table('borrowings')->where('id', $id)->first();
        
        // Hitung Denda
        $dueDate = \Carbon\Carbon::parse($borrow->borrow_date)->addDays(7);
        $returnDate = \Carbon\Carbon::now();
        $denda = 0;
        $daysLate = 0;
        
        if ($returnDate->gt($dueDate)) {
            $daysLate = $returnDate->diffInDays($dueDate);
            $denda = $daysLate * 2000; // Rp 2.000 per hari
        }

        // Update Database
        DB::table('borrowings')->where('id', $id)->update([
            'status' => 'returned',
            'return_date' => $returnDate,
            'denda' => $denda,
            'updated_at' => now()
        ]);

        if ($denda > 0) {
            return back()->with('success', 'Buku dikembalikan. Terlambat ' . $daysLate . ' hari. Denda: Rp ' . number_format($denda, 0, ',', '.'));
        } else {
            return back()->with('success', 'Terima kasih, buku dikembalikan tepat waktu.');
        }
    }
} 
// ^^^ PASTIKAN ADA KURUNG TUTUP DI SINI UNTUK MENUTUP CLASS