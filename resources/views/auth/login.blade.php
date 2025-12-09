<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library System</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Mewah: Cinzel (Serif Klasik) & Inter (Modern Sans) -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: #020617; /* Slate 950 (Sangat Gelap) */
        }

        .font-luxury { font-family: 'Cinzel', serif; }
        
        /* Background Gradasi Gelap Mewah */
        .bg-dark-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -2;
        }

        /* Efek Cahaya Ungu (Glow) di Background */
        .glow-purple {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(139,92,246,0.15) 0%, rgba(0,0,0,0) 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
            pointer-events: none;
        }

        /* Input Field Gelap Modern */
        .input-neon {
            background-color: rgba(30, 41, 59, 0.5); /* Slate 800 Transparan */
            border: 1px solid rgba(71, 85, 105, 0.5); /* Border tipis */
            color: #e2e8f0;
            transition: all 0.3s ease;
        }
        .input-neon:focus {
            background-color: rgba(30, 41, 59, 0.8);
            border-color: #8b5cf6; /* Ungu Neon */
            box-shadow: 0 0 15px rgba(139, 92, 246, 0.3); /* Glow Ungu */
            outline: none;
        }
        .input-neon::placeholder {
            color: #64748b;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        /* Tombol Gradient Ungu-Biru */
        .btn-primary-gradient {
            background: linear-gradient(90deg, #4f46e5, #7c3aed); /* Indigo ke Violet */
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-primary-gradient:hover {
            background: linear-gradient(90deg, #4338ca, #6d28d9);
            box-shadow: 0 0 20px rgba(124, 58, 237, 0.5);
            transform: translateY(-2px);
        }

        /* --- ANIMASI INTRO --- */
        #intro-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #020617;
            z-index: 9999; /* Paling atas */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: opacity 1s ease-out; /* Efek fade out */
        }

        /* Animasi Buku Terbuka */
        .book-loader {
            width: 60px;
            height: 45px;
            position: relative;
            perspective: 150px;
        }
        .book-page {
            width: 30px;
            height: 45px;
            position: absolute;
            top: 0;
            right: 0;
            transform-origin: 0 50%;
            background-color: #8b5cf6; /* Ungu */
            animation: pageTurn 1.2s infinite ease-in-out;
            border-radius: 0 5px 5px 0;
        }
        .book-page:nth-child(1) { animation-delay: 0s; background-color: #6366f1; } /* Indigo */
        .book-page:nth-child(2) { animation-delay: 0.15s; background-color: #8b5cf6; } /* Ungu */
        .book-page:nth-child(3) { animation-delay: 0.3s; background-color: #a855f7; } /* Ungu Terang */

        @keyframes pageTurn {
            0% { transform: rotateY(0deg); }
            50% { transform: rotateY(-180deg); }
            100% { transform: rotateY(-180deg); }
        }

        .intro-text {
            margin-top: 20px;
            font-family: 'Cinzel', serif;
            color: white;
            font-size: 1.5rem;
            letter-spacing: 3px;
            opacity: 0;
            animation: fadeInText 2s ease-in-out forwards;
        }

        @keyframes fadeInText {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Animasi Masuk Konten Utama */
        .main-content {
            opacity: 0;
            transform: scale(0.95);
            transition: all 1s ease-out;
        }
        .main-content.show {
            opacity: 1;
            transform: scale(1);
        }

    </style>
</head>
<body class="h-screen w-full flex items-center justify-center relative">

    <!-- LAYAR INTRO (ANIMASI LOADING) -->
    <div id="intro-screen">
        <div class="book-loader">
            <div class="book-page"></div>
            <div class="book-page"></div>
            <div class="book-page"></div>
        </div>
        <h1 class="intro-text">LIBRARY SYSTEM</h1>
    </div>

    <!-- BACKGROUND -->
    <div class="bg-dark-gradient"></div>
    
    <!-- Hiasan Cahaya (Glow Effects) -->
    <div class="glow-purple" style="top: 20%; left: 20%;"></div>
    <div class="glow-purple" style="top: 80%; left: 80%; background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, rgba(0,0,0,0) 70%);"></div>

    <!-- KONTAINER UTAMA (SPLIT LAYOUT) -->
    <div id="main-container" class="main-content relative z-10 w-full max-w-6xl h-[85vh] flex flex-col md:flex-row rounded-3xl overflow-hidden shadow-2xl border border-white/5 mx-4">
        
        <!-- BAGIAN KIRI: GAMBAR & QUOTE (50%) -->
        <div class="hidden md:flex w-1/2 relative flex-col justify-between p-12 overflow-hidden">
            <!-- Gambar Perpustakaan Gelap -->
            <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=2000&auto=format&fit=crop" 
                 class="absolute inset-0 w-full h-full object-cover opacity-40" 
                 alt="Library Dark">
            
            <!-- Overlay Gradient Biru-Ungu -->
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-indigo-950/80 to-purple-900/80 mix-blend-multiply"></div>

            <!-- Konten di atas gambar -->
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/20 flex items-center justify-center border border-indigo-500/30">
                        <i class="fas fa-book-open text-indigo-400"></i>
                    </div>
                    <span class="text-indigo-300 font-bold tracking-[0.2em] text-xs uppercase">Library System</span>
                </div>

                <h1 class="font-luxury text-5xl lg:text-6xl text-white leading-tight mb-6 drop-shadow-lg">
                    Guardian of<br> 
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Knowledge
                </h1>
            </div>

            <div class="relative z-10 border-l-2 border-indigo-500/50 pl-6">
                <p class="text-gray-400 text-sm italic leading-relaxed">
                    "The noble duty of a librarian is not just to arrange books, but to arrange civilization." <br>
                    <span class="text-indigo-400 not-italic font-bold text-xs mt-2 block">~Anonim</span>
                </p>
            </div>
        </div>

        <!-- BAGIAN KANAN: FORM LOGIN (50%) -->
        <div class="w-full md:w-1/2 bg-[#0B0F19] flex flex-col justify-center px-10 md:px-20 relative">
            
            <!-- Efek Cahaya Halus di Pojok -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-600/10 rounded-full blur-[80px] pointer-events-none"></div>

            <div class="relative z-10">
                <div class="mb-10">
                    <h2 class="text-3xl font-bold text-white mb-2">Staff Acces</h2>
                    <p class="text-gray-500 text-sm">Silakan verifikasi identitas untuk mengelola sistem.</p>
                </div>

                <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Input Email -->
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-indigo-300 uppercase tracking-wider ml-1">Id Pustakawan / Email</label>
                        <div class="relative">
                            <input type="email" name="email" required 
                                class="input-neon w-full p-4 pl-12 rounded-xl text-sm"
                                placeholder="admin@library.com">
                            <i class="fas fa-envelope absolute left-4 top-4 text-gray-500"></i>
                        </div>
                    </div>

                    <!-- Input Password -->
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-indigo-300 uppercase tracking-wider ml-1">Kode Akses</label>
                        <div class="relative">
                            <input type="password" name="password" required 
                                class="input-neon w-full p-4 pl-12 rounded-xl text-sm"
                                placeholder="••••••••">
                            <i class="fas fa-lock absolute left-4 top-4 text-gray-500"></i>
                        </div>
                    </div>

                    <!-- Ingat Saya & Lupa Password -->
                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-600 bg-gray-800 text-indigo-500 focus:ring-indigo-500/50">
                            <span class="text-xs text-gray-400 group-hover:text-gray-300 transition">Ingat Saya</span>
                    </div>

                    <!-- Tombol Masuk -->
                    <button type="submit" class="btn-primary-gradient w-full py-4 rounded-xl text-white font-bold text-sm tracking-wide uppercase shadow-lg mt-4">
                        Masuk
                    </button>
                </form>

                <div class="mt-10 text-center border-t border-gray-800 pt-6">
                    <p class="text-gray-500 text-xs">
                        &copy; 2025 Library System. Secured by <span class="text-indigo-400">Caca</span>.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- SCRIPT ANIMASI -->
    <script>
        // Tunggu halaman dimuat
        window.addEventListener('load', function() {
            // Tunggu 2.5 detik agar animasi buku terlihat
            setTimeout(function() {
                const introScreen = document.getElementById('intro-screen');
                const mainContent = document.getElementById('main-container');

                // Hilangkan layar intro
                introScreen.style.opacity = '0';
                
                // Tampilkan konten utama dengan efek halus
                setTimeout(() => {
                    introScreen.style.display = 'none';
                    mainContent.classList.add('show');
                }, 1000); // Waktu transisi opacity

            }, 2500); // Durasi loading screen (2.5 detik)
        });
    </script>

</body>
</html>