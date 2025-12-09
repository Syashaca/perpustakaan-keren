<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ==========================================
        // LANGKAH 1: BUAT TABEL BORROWINGS DULU
        // ==========================================
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('book_id')->constrained('books')->onDelete('cascade');
            $table->date('borrow_date');
            $table->date('return_date')->nullable();
            $table->enum('status', ['borrowed', 'returned'])->default('borrowed');
            $table->timestamps();
        });

        // ==========================================
        // LANGKAH 2: BUAT LOGIC DATABASE (TRIGGER & PROCEDURE)
        // ==========================================
        
        // A. STORED PROCEDURE
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_borrow_book');
        DB::unprepared('
            CREATE PROCEDURE sp_borrow_book(IN p_user_id INT, IN p_book_id INT, IN p_date DATE)
             BEGIN
                DECLARE current_stock INT;
                SELECT stok INTO current_stock FROM books WHERE id = p_book_id;
                
                IF current_stock > 0 THEN
                    INSERT INTO borrowings (user_id, book_id, borrow_date, status, created_at, updated_at)
                    VALUES (p_user_id, p_book_id, p_date, "borrowed", NOW(), NOW());
                ELSE
                    SIGNAL SQLSTATE "45000" SET MESSAGE_TEXT = "Stok habis!";
                END IF;
            END
        ');

        // B. TRIGGER (Kurangi Stok saat Pinjam)
        DB::unprepared('DROP TRIGGER IF EXISTS tr_decrease_stock');
        DB::unprepared('
            CREATE TRIGGER tr_decrease_stock
            AFTER INSERT ON borrowings
            FOR EACH ROW
            BEGIN
                UPDATE books SET stok = stok - 1 WHERE id = NEW.book_id;
            END
        ');

        // C. TRIGGER (Tambah Stok saat Kembali)
        DB::unprepared('DROP TRIGGER IF EXISTS tr_return_stock');
        DB::unprepared('
            CREATE TRIGGER tr_return_stock
            AFTER UPDATE ON borrowings
            FOR EACH ROW
            BEGIN
                IF NEW.status = "returned" AND OLD.status = "borrowed" THEN
                    UPDATE books SET stok = stok + 1 WHERE id = NEW.book_id;
                END IF;
            END
        ');

        // D. VIEW (Untuk Laporan/Subquery)
        DB::unprepared('DROP VIEW IF EXISTS view_borrow_details');
        DB::unprepared('
            CREATE VIEW view_borrow_details AS
            SELECT 
                b.id AS borrow_id,
                b.user_id,
                b.borrow_date,
                b.return_date,
                b.status,
                books.judul,
                books.cover_url,
                books.penulis,
                (SELECT COUNT(*) FROM borrowings WHERE borrowings.book_id = books.id) as total_dipinjam
            FROM borrowings b
            JOIN books ON b.book_id = books.id
        ');
    }

    public function down(): void
    {
        // Urutan Hapus: Logic dulu, baru Tabel
        DB::unprepared('DROP VIEW IF EXISTS view_borrow_details');
        DB::unprepared('DROP TRIGGER IF EXISTS tr_return_stock');
        DB::unprepared('DROP TRIGGER IF EXISTS tr_decrease_stock');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_borrow_book');
        Schema::dropIfExists('borrowings');
    }
};