<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3.5 rounded-xl transition-all text-indigo-200 hover:bg-white/5 hover:text-white"><i class="fas fa-home w-8 text-lg"></i> Dashboard</a>
                <a href="{{ route('books.index') }}" class="flex items-center px-4 py-3.5 rounded-xl transition-all text-indigo-200 hover:bg-white/5 hover:text-white"><i class="fas fa-book w-8 text-lg"></i> Koleksi Buku</a>
                
                <a href="{{ route('members.index') }}" class="flex items-center px-4 py-3.5 rounded-xl bg-white/10 text-white shadow-lg border border-white/10"><i class="fas fa-users w-8 text-lg"></i> Data Anggota</a>
                
                <div class="pt-6 mt-6 border-t border-white/10">
                    <p class="px-4 text-[10px] font-bold text-indigo-300 uppercase tracking-wider mb-2">Admin Area</p>
                    <a href="{{ route('borrow.index') }}" class="flex items-center px-4 py-3.5 rounded-xl transition-all text-indigo-200 hover:bg-white/5 hover:text-white"><i class="fas fa-clipboard-list w-8 text-lg"></i> Data Peminjaman</a>
                </div>
            </nav>
        </aside>

        <div class="flex-1 ml-64 flex flex-col h-screen overflow-hidden">
            
            <header class="bg-white border-b h-20 flex items-center justify-between px-10 z-10 sticky top-0">
                <div>
                    <h1 class="font-bold text-2xl text-gray-800">Data Anggota 👥</h1>
                    <p class="text-sm text-gray-500">Daftar member aktif perpustakaan.</p>
                </div>
                </header>

            <main class="flex-1 overflow-y-auto p-10 bg-slate-50 relative">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($members as $member)
                    
                    <div class="group bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl hover:shadow-purple-500/10 border border-gray-100 transition-all duration-300 hover:-translate-y-2 flex flex-col items-center">
                        
                        <div class="relative mb-4 w-24 h-24">
                            <div class="absolute inset-0 rounded-full bg-gradient-to-tr from-pink-500 via-purple-500 to-indigo-500 p-1 animate-pulse"></div>
                            
                            <img src="{{ $member->avatar_url ?? 'https://ui-avatars.com/api/?name='.$member->name }}" 
                                 class="w-full h-full rounded-full object-cover border-4 border-white relative z-10 shadow-md"
                                 alt="{{ $member->name }}"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=random';">
                                 
                            <div class="absolute bottom-1 right-1 z-20 w-6 h-6 {{ $member->total_pinjam > 0 ? 'bg-emerald-500' : 'bg-gray-400' }} border-4 border-white rounded-full"></div>
                        </div>

                        <h3 class="font-bold text-gray-800 text-lg mb-1 group-hover:text-purple-600 transition-colors">{{ $member->name }}</h3>
                        <p class="text-xs text-gray-400 mb-4 bg-gray-100 px-3 py-1 rounded-full">{{ $member->email }}</p>

                        <div class="flex justify-center gap-4 w-full mb-5 border-t border-b border-gray-50 py-3">
                            <div class="text-center">
                                <span class="block font-bold text-lg {{ $member->total_pinjam > 0 ? 'text-indigo-600' : 'text-gray-400' }}">
                                    {{ $member->total_pinjam }}
                                </span>
                                <span class="text-[10px] text-gray-400 uppercase">Total Buku</span>
                            </div>
                            <div class="text-center border-l border-gray-100 pl-4">
                                @if($member->total_pinjam > 0)
                                    <span class="block font-bold text-emerald-500 text-sm mt-1">Aktif</span>
                                @else
                                    <span class="block font-bold text-gray-400 text-sm mt-1">Pasif</span>
                                @endif
                                <span class="text-[10px] text-gray-400 uppercase">Status</span>
                            </div>
                        </div>

                        <button class="w-full py-2 rounded-lg bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-600 text-xs font-bold transition shadow-sm">
                            Detail Profile
                        </button>
                    </div>

                    @endforeach
                </div>
            </main>
        </div>
    </div>
</body>
</html>