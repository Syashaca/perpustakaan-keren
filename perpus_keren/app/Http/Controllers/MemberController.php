<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    public function index()
    {
        $members = DB::table('users')
            ->where('role', 'member')
            ->leftJoin('borrowings', 'users.id', '=', 'borrowings.user_id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.role',
                'users.avatar_url',
                'users.created_at',
                // Hitung jumlah peminjaman
                DB::raw('COUNT(borrowings.id) as total_pinjam')
            )
            // KITA HANYA GROUP BY KOLOM YANG PASTI ADA SAJA
            ->groupBy('users.id', 'users.name', 'users.email', 'users.role', 'users.avatar_url', 'users.created_at')
            ->get();

        return view('members.index', compact('members'));
    }
}