<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Galeri Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
                <a href="{{ route('books.index') }}" class="flex items-center px-4 py-3.5 rounded-xl bg-white/10 text-white shadow-lg border border-white/10"><i class="fas fa-book w-8 text-lg"></i> Koleksi Buku</a>
                <a href="{{ route('members.index') }}" class="flex items-center px-4 py-3.5 rounded-xl text-indigo-200 hover:bg-white/5 hover:text-white"><i class="fas fa-users w-8 text-lg"></i> Data Anggota</a>
                <div class="pt-6 mt-6 border-t border-white/10">
                    <p class="px-4 text-[10px] font-bold text-indigo-300 uppercase tracking-wider mb-2">Admin Area</p>
                    <a href="{{ route('borrow.index') }}" class="flex items-center px-4 py-3.5 rounded-xl text-indigo-200 hover:bg-white/5 hover:text-white"><i class="fas fa-clipboard-list w-8 text-lg"></i> Data Peminjaman</a>
                </div>
            </nav>
        </aside>

        <div class="flex-1 ml-64 flex flex-col h-screen overflow-hidden">
            <header class="bg-white border-b h-20 flex items-center justify-between px-10 z-10 sticky top-0 shadow-sm">
                <div>
                    <h1 class="font-bold text-2xl text-gray-800">Galeri Buku 📖</h1>
                    <p class="text-sm text-gray-500">Pilih buku dan pinjamkan ke anggota.</p>
                </div>
                
                <div class="relative w-96">
                    <input type="text" id="searchInput" placeholder="Cari judul, penulis, atau sinopsis..." 
                        class="w-full pl-12 pr-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 transition shadow-inner">
                    <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-10 bg-slate-50">
                
                <div id="bookGrid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8">
                    @foreach($books as $book)
                    
                    <div x-data="{ openModal: false }" class="book-item flex flex-col h-full" data-title="{{ strtolower($book->judul) }} {{ strtolower($book->penulis) }} {{ strtolower($book->deskripsi) }}">
                        
                        <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl hover:shadow-indigo-500/20 transition-all duration-300 hover:-translate-y-2 flex flex-col h-full">
                            
                            <div class="relative aspect-[2/3] overflow-hidden bg-gray-100">
                                <img src="{{ $book->cover_url }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" onerror="this.onerror=null; this.src='https://placehold.co/400x600?text=No+Cover';">
                                
                                <div class="absolute inset-0 bg-black/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-4 flex flex-col justify-center text-center">
                                    <p class="text-white text-xs font-bold uppercase mb-2 tracking-widest text-indigo-300">Prolog</p>
                                    <p class="text-gray-300 text-xs leading-relaxed line-clamp-6 italic">
                                        "{{ $book->deskripsi ?? 'Belum ada deskripsi untuk buku ini.' }}"
                                    </p>
                                </div>

                                <div class="absolute top-3 right-3">
                                    <span class="bg-white/90 backdrop-blur text-indigo-600 text-[10px] font-bold px-3 py-1 rounded-full shadow-sm uppercase">
                                        {{ $book->kategori }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-5 flex-1 flex flex-col">
                                <h3 class="font-bold text-gray-800 text-lg leading-tight mb-1 line-clamp-2 group-hover:text-indigo-600 transition-colors">
                                    {{ $book->judul }}
                                </h3>
                                <p class="text-xs text-gray-400 mb-3">{{ $book->penulis }} • {{ $book->tahun }}</p>
                                
                                <div class="mt-auto pt-4 border-t border-gray-100">
                                    @if($book->stok > 0)
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider border border-emerald-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Tersedia: {{ $book->stok }}
                                            </span>
                                        </div>
                                        <button @click="openModal = true" class="w-full py-2 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30 flex justify-center items-center gap-2">
                                            <span>PINJAM BUKU</span> <i class="fas fa-arrow-right"></i>
                                        </button>
                                    @else
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="flex items-center gap-1.5 bg-red-50 text-red-700 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider border border-red-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Stok Kosong
                                            </span>
                                        </div>
                                        <button disabled class="w-full py-2 bg-gray-100 text-gray-400 text-xs font-bold rounded-lg cursor-not-allowed border border-gray-200">
                                            TIDAK BISA DIPINJAM
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             style="display: none;">
                            
                            <div @click.away="openModal = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
                                <div class="bg-indigo-600 p-4 flex justify-between items-center">
                                    <h3 class="text-white font-bold flex items-center gap-2">
                                        <i class="fas fa-hand-holding-heart"></i> Form Peminjaman
                                    </h3>
                                    <button @click="openModal = false" class="text-white/70 hover:text-white transition">
                                        <i class="fas fa-times text-xl"></i>
                                    </button>
                                </div>

                                <div class="p-6">
                                    <div class="flex gap-4 mb-6">
                                        <img src="{{ $book->cover_url }}" class="w-20 h-28 object-cover rounded-lg shadow-md bg-gray-200">
                                        <div>
                                            <h4 class="font-bold text-gray-800 leading-tight">{{ $book->judul }}</h4>
                                            <p class="text-xs text-gray-500 mb-2">{{ $book->penulis }}</p>
                                            <div class="text-xs bg-indigo-50 text-indigo-700 px-2 py-1 rounded inline-block">
                                                Batas Kembali: <b>{{ \Carbon\Carbon::now()->addDays(7)->translatedFormat('d M Y') }}</b>
                                            </div>
                                        </div>
                                    </div>

                                    <form action="{{ route('borrow.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                                        
                                        <div class="mb-4">
                                            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Pilih Anggota Peminjam</label>
                                            <div class="relative">
                                                <select name="user_id" required class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 appearance-none bg-gray-50">
                                                    <option value="" disabled selected>-- Pilih Nama Anggota --</option>
                                                    @foreach($members as $member)
                                                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                                                    @endforeach
                                                </select>
                                                <i class="fas fa-user absolute left-3.5 top-3.5 text-gray-400"></i>
                                                <i class="fas fa-chevron-down absolute right-3.5 top-3.5 text-gray-400 text-xs"></i>
                                            </div>
                                        </div>

                                        <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/30 transition flex justify-center items-center gap-2">
                                            <i class="fas fa-check-circle"></i> KONFIRMASI PINJAM
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        </div>
                    @endforeach
                </div>
            </main>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const bookItems = document.querySelectorAll('.book-item');

        searchInput.addEventListener('keyup', function(e) {
            const term = e.target.value.toLowerCase();
            bookItems.forEach(item => {
                const data = item.getAttribute('data-title');
                if (data.includes(term)) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });
    </script>

    @if(session('success'))
    <script>
        Swal.fire({ title: 'Berhasil!', text: "{{ session('success') }}", icon: 'success', confirmButtonColor: '#4f46e5' })
    </script>
    @endif

</body>
</html>