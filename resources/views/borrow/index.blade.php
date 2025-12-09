<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sirkulasi & Denda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-gradient-to-b from-indigo-900 via-purple-900 to-indigo-900 text-white flex flex-col fixed h-full z-20 shadow-2xl">
            <div class="h-20 flex items-center px-8 border-b border-white/10">
                <i class="fas fa-book-reader text-yellow-400 text-3xl mr-3"></i>
                <span class="font-bold text-xl tracking-wide">LIBRARY</span>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-3">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3.5 rounded-xl text-indigo-200 hover:bg-white/5 hover:text-white"><i class="fas fa-home w-8 text-lg"></i> Dashboard</a>
                <a href="{{ route('books.index') }}" class="flex items-center px-4 py-3.5 rounded-xl text-indigo-200 hover:bg-white/5 hover:text-white"><i class="fas fa-book w-8 text-lg"></i> Koleksi Buku</a>
                <a href="{{ route('members.index') }}" class="flex items-center px-4 py-3.5 rounded-xl text-indigo-200 hover:bg-white/5 hover:text-white"><i class="fas fa-users w-8 text-lg"></i> Data Anggota</a>
                <div class="pt-6 mt-6 border-t border-white/10">
                    <p class="px-4 text-[10px] font-bold text-indigo-300 uppercase tracking-wider mb-2">Admin Area</p>
                    <a href="{{ route('borrow.index') }}" class="flex items-center px-4 py-3.5 rounded-xl bg-gradient-to-r from-pink-500 to-rose-500 text-white shadow-lg shadow-pink-500/30">
                        <i class="fas fa-clipboard-list w-8 text-lg"></i> Data Peminjaman
                    </a>
                </div>
            </nav>
        </aside>

        <div class="flex-1 ml-64 flex flex-col h-screen overflow-hidden">
            
            <header class="bg-white border-b h-20 flex items-center justify-between px-10 z-10 sticky top-0">
                <div>
                    <h1 class="font-bold text-2xl text-gray-800">Sirkulasi & Denda 💸</h1>
                    <p class="text-sm text-gray-500">Monitor pengembalian buku dan denda keterlambatan.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="bg-rose-50 text-rose-700 px-4 py-2 rounded-full text-xs font-bold border border-rose-200 animate-pulse">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Denda: Rp 2.000 / Hari
                    </span>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-10 bg-slate-50 relative">
                
                @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-r-lg shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-xl"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800"><i class="fas fa-times"></i></button>
                </div>
                @endif

                <div class="grid grid-cols-12 gap-4 px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">
                    <div class="col-span-3">Peminjam</div>
                    <div class="col-span-4">Buku Dipinjam</div>
                    <div class="col-span-3">Tanggal & Deadline</div>
                    <div class="col-span-2 text-right">Status & Aksi</div>
                </div>

                <div class="space-y-4">
                    @foreach($borrows as $item)
                    
                    @php
                        $dueDate = \Carbon\Carbon::parse($item->borrow_date)->addDays(7);
                        $now = \Carbon\Carbon::now();
                        $isLate = $now->gt($dueDate) && $item->status == 'borrowed';
                        $potentialFine = $isLate ? $now->diffInDays($dueDate) * 2000 : 0;
                    @endphp

                    <div class="group bg-white rounded-xl p-4 shadow-sm border border-gray-100 hover:shadow-md transition-all duration-200 grid grid-cols-12 gap-4 items-center {{ $item->status == 'returned' ? 'bg-gray-50 opacity-75' : '' }}">
                        
                        <div class="col-span-3 flex items-center gap-3">
                            <img src="{{ $item->avatar_url ?? 'https://ui-avatars.com/api/?name='.$item->borrower_name }}" 
                                 class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($item->borrower_name) }}&background=random';">
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm line-clamp-1">{{ $item->borrower_name }}</h4>
                                <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wide">{{ $item->role }}</p>
                            </div>
                        </div>

                        <div class="col-span-4 flex items-center gap-3">
                            <img src="{{ $item->cover_url }}" class="w-10 h-14 object-cover rounded shadow-sm bg-gray-200" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://placehold.co/400x600?text=No+Cover';">
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm line-clamp-1 group-hover:text-indigo-600 transition">{{ $item->judul }}</h4>
                                <p class="text-xs text-gray-500 line-clamp-1">{{ $item->penulis }}</p>
                            </div>
                        </div>

                        <div class="col-span-3">
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <i class="far fa-calendar text-indigo-400"></i>
                                    <span>Pinjam: {{ \Carbon\Carbon::parse($item->borrow_date)->format('d M Y') }}</span>
                                </div>
                                
                                @if($item->return_date)
                                    <div class="flex items-center gap-2 text-xs text-emerald-600 font-bold">
                                        <i class="fas fa-check-double"></i>
                                        <span>Kembali: {{ \Carbon\Carbon::parse($item->return_date)->format('d M Y') }}</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2 text-xs {{ $isLate ? 'text-red-500 font-bold' : 'text-gray-400' }}">
                                        <i class="far fa-clock"></i>
                                        <span>Batas: {{ $dueDate->format('d M Y') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-span-2 text-right flex flex-col items-end gap-2">
                            
                            @if($item->status == 'borrowed')
                                @if($isLate)
                                    <span class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded border border-red-200 animate-pulse">
                                        Denda: Rp {{ number_format($potentialFine, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 text-[10px] font-bold px-2 py-0.5 rounded border border-yellow-200">
                                        Sedang Dipinjam
                                    </span>
                                @endif

                                <form action="{{ route('borrow.return', $item->borrow_id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-lg shadow transition flex items-center gap-2">
                                        <i class="fas fa-undo"></i> Kembali
                                    </button>
                                </form>

                            @else
                                @if($item->denda > 0)
                                    <span class="text-red-500 text-xs font-bold">Denda: Rp {{ number_format($item->denda, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-emerald-500 text-xs font-bold flex items-center gap-1"><i class="fas fa-shield-alt"></i> Aman</span>
                                @endif
                                
                                <span class="bg-gray-200 text-gray-500 text-[10px] font-bold px-3 py-1.5 rounded-lg cursor-default">
                                    SELESAI
                                </span>
                            @endif

                        </div>

                    </div>
                    @endforeach
                </div>

            </main>
        </div>
    </div>

</body>
</html>