-- ==============================================================================
-- Migration SQL: Penambahan Kolom Fitur Verifikasi Identitas & KYC (KTP & Wajah)
-- Target Table: user_web
-- Database: onlinetestdb2
-- Ditambahkan pada commit: 800926a ("feat: add KYC verification flow...")
-- ==============================================================================

-- 1. JALANKAN UNTUK MENAMBAHKAN SEMUA KOLOM KYC KE TABEL user_web (TANPA AFTER):
ALTER TABLE `user_web`
  ADD COLUMN `ktp_path` VARCHAR(255) NULL,
  ADD COLUMN `selfie_path` VARCHAR(255) NULL,
  ADD COLUMN `ktp_ocr_nik` VARCHAR(50) NULL,
  ADD COLUMN `ktp_status` VARCHAR(20) DEFAULT 'pending',
  ADD COLUMN `face_status` VARCHAR(20) DEFAULT 'pending',
  ADD COLUMN `nik_match_status` VARCHAR(20) DEFAULT 'pending',
  ADD COLUMN `kyc_score` DOUBLE NULL,
  ADD COLUMN `kyc_verified_at` DATETIME NULL,
  ADD COLUMN `kyc_error` TEXT NULL;

-- ==============================================================================
-- 2. KHUSUS DATABASE LOCAL / SERVER YANG MENGALAMI TYPO KOLOM:
-- Jika sebelumnya sempat terpotong jadi `ace_status` dan `ik_match_status`:
-- ==============================================================================
-- ALTER TABLE `user_web` 
--   CHANGE `ace_status` `face_status` VARCHAR(20) DEFAULT 'pending',
--   CHANGE `ik_match_status` `nik_match_status` VARCHAR(20) DEFAULT 'pending';
