<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perpus Keren</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav { background: rgba(65, 37, 155, 1); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(247, 247, 247, 0.4); }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.5); }
    </style>
</head>

<body class="bg-gray-50 text-gray-800" x-data="{ showStockModal: false }">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-gradient-to-b from-indigo-900 via-purple-900 to-indigo-900 text-white flex flex-col fixed h-full z-50 shadow-2xl">
            <div class="h-20 flex items-center px-8 border-b border-white/10">
                <i class="fas fa-book-reader text-yellow-400 text-3xl mr-3"></i>
                <div>
                    <span class="font-bold text-xl tracking-wide block">LIBRARY</span>
                    <span class="text-[10px] text-indigo-200 uppercase tracking-widest">System v2.0</span>
                </div>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-3 overflow-y-auto">
                <p class="px-4 text-[10px] font-bold text-indigo-300 uppercase tracking-wider mb-2">Main Menu</p>
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3.5 rounded-xl bg-white/10 text-white shadow-lg border border-white/10"><div class="w-8 flex justify-center"><i class="fas fa-home text-lg"></i></div><span class="font-medium">Dashboard</span></a>
                <a href="{{ route('books.index') }}" class="flex items-center px-4 py-3.5 rounded-xl text-indigo-200 hover:bg-white/5 hover:text-white"><div class="w-8 flex justify-center"><i class="fas fa-book text-lg"></i></div><span class="font-medium">Koleksi Buku</span></a>
                <a href="{{ route('members.index') }}" class="flex items-center px-4 py-3.5 rounded-xl text-indigo-200 hover:bg-white/5 hover:text-white"><div class="w-8 flex justify-center"><i class="fas fa-users text-lg"></i></div><span class="font-medium">Data Anggota</span></a>
                <div class="pt-6 mt-6 border-t border-white/10">
                    <p class="px-4 text-[10px] font-bold text-indigo-300 uppercase tracking-wider mb-2">Admin Area</p>
                    <a href="{{ route('borrow.index') }}" class="flex items-center px-4 py-3.5 rounded-xl text-indigo-200 hover:bg-white/5 hover:text-white"><div class="w-8 flex justify-center"><i class="fas fa-clipboard-list text-lg"></i></div><span class="font-medium">Data Peminjaman</span></a>
                </div>
            </nav>

            <div class="p-4 bg-black/20">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-red-500/10 hover:bg-red-500 text-red-200 hover:text-white rounded-xl transition-all duration-300 border border-red-500/20"><i class="fas fa-sign-out-alt"></i> Keluar Aplikasi</button>
                </form>
            </div>
        </aside>

        <div class="flex-1 ml-64 flex flex-col overflow-hidden bg-slate-50/50 relative">
            <div class="absolute top-0 left-0 w-full h-96 bg-gradient-to-br from-indigo-200 via-purple-100 to-transparent rounded-b-[4rem] -z-20 opacity-70 blur-2xl"></div>
            <div class="absolute bottom-0 right-0 w-full h-96 bg-gradient-to-tl from-rose-200 via-pink-100 to-transparent rounded-t-[4rem] -z-20 opacity-60 blur-2xl"></div>

            <header class="h-20 glass-nav flex items-center justify-between px-10 sticky top-0 z-40">
                <div><h2 class="text-2xl font-bold text-white">Selamat Pagi, Karina! 🌤️</h2><p class="text-sm text-white">Semangat menjaga perpustakaan hari ini.</p></div>
                
                <div class="flex items-center gap-4 bg-white/80 px-2 py-2 pr-6 rounded-full shadow-sm border border-gray-100 backdrop-blur-md">
                    
                    <img src="{{ Auth::user()->avatar_url }}" 
                        class="h-10 w-10 rounded-full object-cover border-2 border-indigo-500 shadow-md" 
                        referrerpolicy="no-referrer"
                        alt="Karina Glowmist">

                    <div class="text-left"><p class="text-sm font-bold text-gray-800 leading-tight">{{ Auth::user()->name }}</p><p class="text-[10px] text-indigo-500 font-bold uppercase tracking-wider">Pustakawan Utama</p></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-10 z-0">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                    <div class="relative overflow-hidden glass-card p-6 rounded-2xl shadow-sm group hover:-translate-y-1 transition duration-300">
                        <div class="absolute right-0 top-0 w-32 h-32 bg-indigo-50 rounded-bl-full -mr-8 -mt-8 transition group-hover:bg-indigo-100"></div>
                        <div class="relative z-10"><div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 mb-4 shadow-sm"><i class="fas fa-book text-xl"></i></div><h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $totalBooks }}</h3><p class="text-gray-500 font-medium">Total Judul Buku</p></div>
                    </div>
                    
                    <div @click="showStockModal = true" class="relative overflow-hidden glass-card p-6 rounded-2xl shadow-sm group hover:-translate-y-1 transition duration-300 cursor-pointer hover:ring-2 hover:ring-emerald-400">
                        <div class="absolute right-0 top-0 w-32 h-32 bg-emerald-50 rounded-bl-full -mr-8 -mt-8 transition group-hover:bg-emerald-100"></div>
                        <div class="relative z-10">
                            <div class="flex justify-between items-start"><div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600 mb-4 shadow-sm"><i class="fas fa-cubes text-xl"></i></div><span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2 py-1 rounded-full animate-pulse">KLIK DETAIL</span></div>
                            <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $totalStock }}</h3><p class="text-gray-500 font-medium">Stok Tersedia</p>
                        </div>
                    </div>

                    <div class="relative overflow-hidden glass-card p-6 rounded-2xl shadow-sm group hover:-translate-y-1 transition duration-300">
                        <div class="absolute right-0 top-0 w-32 h-32 bg-rose-50 rounded-bl-full -mr-8 -mt-8 transition group-hover:bg-rose-100"></div>
                        <div class="relative z-10"><div class="w-12 h-12 bg-rose-100 rounded-xl flex items-center justify-center text-rose-600 mb-4 shadow-sm"><i class="fas fa-heart text-xl"></i></div><h3 class="text-3xl font-bold text-gray-800 mb-1">Aktif</h3><p class="text-gray-500 font-medium">Status Admin</p></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                    <div class="lg:col-span-2 glass-card p-6 rounded-2xl shadow-sm">
                        <div class="flex justify-between items-center mb-6"><div><h3 class="text-lg font-bold text-gray-800">Tren Peminjaman 📈</h3><p class="text-xs text-gray-500">Aktivitas perpustakaan bulan ini</p></div></div>
                        <div id="chartBorrow"></div>
                    </div>
                    <div class="glass-card p-6 rounded-2xl shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800 mb-1">Kategori Favorit 🍩</h3><p class="text-xs text-gray-500 mb-6">Komposisi koleksi buku</p>
                        <div id="chartCategory" class="flex justify-center"></div>
                    </div>
                </div>

                <div class="glass-card rounded-2xl shadow-sm overflow-hidden">
                    <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-white/40">
                        <h3 class="font-bold text-lg text-gray-800">📚 Koleksi Paling Populer</h3>
                        <a href="{{ route('books.index') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-full shadow-lg hover:scale-105 transition">Lihat Semua Buku</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-indigo-50/40 text-indigo-900 text-xs uppercase tracking-wider font-bold">
                                <tr><th class="px-8 py-4">Informasi Buku</th><th class="px-8 py-4">Kategori</th><th class="px-8 py-4">Ketersediaan</th><th class="px-8 py-4 text-right">Aksi Cepat</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white/60">
                                @foreach($books->take(5) as $book)
                                <tr class="hover:bg-white/80 transition duration-200">
                                    <td class="px-8 py-4 flex items-center">
                                        <img src="{{ $book->cover_url }}" class="h-14 w-10 object-cover rounded-lg shadow-md mr-4" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://placehold.co/400x600?text=No+Cover';">
                                        <div><p class="font-bold text-gray-800">{{ $book->judul }}</p><p class="text-xs text-gray-500 mt-0.5">{{ $book->penulis }}</p></div>
                                    </td>
                                    <td class="px-8 py-4"><span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-full border border-indigo-100">{{ $book->kategori }}</span></td>
                                    <td class="px-8 py-4">
                                        @if($book->stok > 0)
                                            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-pulse"></span><span class="text-sm font-bold text-gray-600">{{ $book->stok }} pcs</span></div>
                                        @else
                                            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 bg-red-500 rounded-full"></span><span class="text-sm font-bold text-red-500">Habis</span></div>
                                        @endif
                                    </td>
                                    <td class="px-8 py-4 text-right" x-data="{ openModal: false }">
                                        @if($book->stok > 0)
                                            <button @click="openModal = true" class="px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-xs font-bold rounded-lg shadow-md hover:shadow-indigo-500/30 hover:scale-105 transition transform">PINJAM SEKARANG</button>
                                            <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 text-left" style="display: none;">
                                                <div @click.away="openModal = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
                                                    <div class="bg-indigo-600 p-4 flex justify-between items-center"><h3 class="text-white font-bold">Form Peminjaman</h3><button @click="openModal = false" class="text-white"><i class="fas fa-times"></i></button></div>
                                                    <div class="p-6">
                                                        <form action="{{ route('borrow.store') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                                                            <label class="block text-xs font-bold text-gray-700 mb-2">Pilih Peminjam:</label>
                                                            <select name="user_id" required class="w-full p-3 border rounded-xl text-sm mb-4 bg-gray-50">
                                                                <option value="" disabled selected>-- Cari Nama --</option>
                                                                @foreach($members as $member)<option value="{{ $member->id }}">{{ $member->name }}</option>@endforeach
                                                            </select>
                                                            <button type="submit" class="w-full py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700">KONFIRMASI</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <button disabled class="px-4 py-2 bg-gray-100 text-gray-400 text-xs font-bold rounded-lg cursor-not-allowed">HABIS</button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div x-show="showStockModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" style="display: none;">
        <div @click.away="showStockModal = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col max-h-[80vh]">
            <div class="bg-emerald-600 p-4 flex justify-between items-center text-white">
                <h3 class="font-bold text-lg flex items-center gap-2"><i class="fas fa-cubes"></i> Buku Ready Stok</h3>
                <button @click="showStockModal = false" class="hover:bg-white/20 rounded-full p-1"><i class="fas fa-times text-xl"></i></button>
            </div>
            <div class="p-6 overflow-y-auto">
                @foreach($availableBooks as $ab)
                <div class="flex items-center gap-4 p-3 border-b hover:bg-gray-50">
                    <img src="{{ $ab->cover_url }}" class="w-10 h-14 object-cover rounded" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='https://placehold.co/400x600?text=No+Cover';">
                    <div class="flex-1"><h4 class="font-bold text-sm">{{ $ab->judul }}</h4><p class="text-xs text-gray-500">{{ $ab->penulis }}</p></div>
                    <span class="font-bold text-emerald-600">{{ $ab->stok }} Pcs</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    @if(session('success'))
    <script>Swal.fire({ title: 'Berhasil!', text: "{{ session('success') }}", icon: 'success', confirmButtonColor: '#4f46e5' })</script>
    @endif

    <script>
        var optionsBorrow = { series: [{ name: 'Jumlah Peminjaman', data: @json($borrowData ?? []) }], chart: { type: 'area', height: 300, toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif' }, colors: ['#6366f1'], fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.3, stops: [0, 90, 100] } }, dataLabels: { enabled: false }, stroke: { curve: 'smooth', width: 3 }, xaxis: { categories: @json($borrowLabels ?? []) }, tooltip: { theme: 'dark' } };
        var chartBorrow = new ApexCharts(document.querySelector("#chartBorrow"), optionsBorrow); chartBorrow.render();

        var optionsCategory = { series: @json($catData ?? []), chart: { type: 'donut', height: 320, fontFamily: 'Plus Jakarta Sans, sans-serif' }, labels: @json($catLabels ?? []), colors: ['#6366f1', '#ec4899', '#10b981', '#f59e0b', '#8b5cf6'], plotOptions: { pie: { donut: { size: '70%', labels: { show: true, total: { show: true, showAlways: true, label: 'Total Buku', fontSize: '14px', fontWeight: 600, color: '#6b7280' } } } } }, dataLabels: { enabled: false }, legend: { position: 'bottom', fontFamily: 'Plus Jakarta Sans, sans-serif' }, tooltip: { theme: 'dark' } };
        var chartCategory = new ApexCharts(document.querySelector("#chartCategory"), optionsCategory); chartCategory.render();
    </script>

</body>
</html>