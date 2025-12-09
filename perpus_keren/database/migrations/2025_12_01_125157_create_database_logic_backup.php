<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================================
        // INI ADALAH ARSIP LOGIKA DATABASE KAMU
        // (Stored Procedure, Function, Trigger, View)
        // =============================================================

        // 1. FUNCTION: Hitung Denda (Rp 2.000/hari)
        DB::unprepared('DROP FUNCTION IF EXISTS sf_calculate_fine');
        DB::unprepared('
            CREATE FUNCTION sf_calculate_fine(due_date DATE, return_date DATE) 
            RETURNS INT
            DETERMINISTIC
            BEGIN
                DECLARE fine INT;
                IF return_date > due_date THEN
                    SET fine = DATEDIFF(return_date, due_date) * 2000;
                ELSE
                    SET fine = 0;
                END IF;
                RETURN fine;
            END
        ');

        // 2. PROCEDURE: Pinjam Buku (Cek Stok Dulu)
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_borrow_book');
        DB::unprepared('
            CREATE PROCEDURE sp_borrow_book(IN p_user_id INT, IN p_book_id INT, IN p_borrow_date DATETIME)
            BEGIN
                DECLARE current_stock INT;
                SELECT stok INTO current_stock FROM books WHERE id = p_book_id;
                
                IF current_stock > 0 THEN
                    INSERT INTO borrowings (user_id, book_id, borrow_date, status, created_at, updated_at)
                    VALUES (p_user_id, p_book_id, p_borrow_date, "borrowed", NOW(), NOW());
                ELSE
                    SIGNAL SQLSTATE "45000" SET MESSAGE_TEXT = "Stok habis!";
                END IF;
            END
        ');

        // 3. TRIGGER: Kurangi Stok saat Pinjam
        DB::unprepared('DROP TRIGGER IF EXISTS tr_decrease_stock');
        DB::unprepared('
            CREATE TRIGGER tr_decrease_stock
            AFTER INSERT ON borrowings
            FOR EACH ROW
            BEGIN
                UPDATE books SET stok = stok - 1 WHERE id = NEW.book_id;
            END
        ');

        // 4. TRIGGER: Tambah Stok & Hitung Denda saat Kembali
        DB::unprepared('DROP TRIGGER IF EXISTS tr_return_book_logic');
        DB::unprepared('
            CREATE TRIGGER tr_return_book_logic
            BEFORE UPDATE ON borrowings
            FOR EACH ROW
            BEGIN
                DECLARE due_date DATE;
                IF NEW.status = "returned" AND OLD.status = "borrowed" THEN
                    UPDATE books SET stok = stok + 1 WHERE id = NEW.book_id;
                    SET due_date = DATE_ADD(OLD.borrow_date, INTERVAL 7 DAY);
                    SET NEW.denda = sf_calculate_fine(due_date, NEW.return_date);
                END IF;
            END
        ');

        // 5. VIEW: Laporan Lengkap (Multi-Join)
        DB::unprepared('DROP VIEW IF EXISTS view_complete_report');
        DB::unprepared('
            CREATE VIEW view_complete_report AS
            SELECT 
                b.id AS borrow_id,
                b.borrow_date,
                b.return_date,
                b.status,
                b.denda,
                u.name AS borrower_name,
                u.avatar_url,
                u.role,
                bk.judul,
                bk.cover_url,
                bk.penulis
            FROM borrowings b
            JOIN users u ON b.user_id = u.id
            JOIN books bk ON b.book_id = bk.id
            ORDER BY b.created_at DESC
        ');
    }

    public function down(): void
    {
        // Perintah untuk menghapus fitur jika rollback
        DB::unprepared('DROP VIEW IF EXISTS view_complete_report');
        DB::unprepared('DROP TRIGGER IF EXISTS tr_return_book_logic');
        DB::unprepared('DROP TRIGGER IF EXISTS tr_decrease_stock');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_borrow_book');
        DB::unprepared('DROP FUNCTION IF EXISTS sf_calculate_fine');
    }
};