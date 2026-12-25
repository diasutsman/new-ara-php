-- ==============================================================================
-- Migration SQL: Pembuatan Tabel Log Pelanggaran Ujian & Bukti Foto Snapshot
-- Target Table: assessment_violation_log
-- Database: onlinetestdb2
-- Fitur: Pengawasan AI Proctoring (Face Missing, Multi Face, Tab Switch, dll)
-- ==============================================================================

-- ------------------------------------------------------------------------------
-- OPSI 1: JIKA TABEL BELUM PERNAH DIBUAT SAMA SEKALI (CREATE TABLE LENGKAP)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `assessment_violation_log` (
    `violationID` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `userID` VARCHAR(30) NOT NULL,
    `username` VARCHAR(100) DEFAULT NULL,
    `employee_name` VARCHAR(150) DEFAULT NULL,
    `classID` INT DEFAULT NULL,
    `classNm` VARCHAR(200) DEFAULT NULL,
    `examID` INT DEFAULT NULL,
    `examTitle` VARCHAR(255) DEFAULT NULL,
    `responseID` INT DEFAULT NULL,
    `violation_type` VARCHAR(60) NOT NULL,
    `violation_label` VARCHAR(150) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `snapshot_image` VARCHAR(255) DEFAULT NULL,
    `source` VARCHAR(30) NOT NULL DEFAULT 'web',
    `platform` VARCHAR(120) DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`violationID`),
    KEY `idx_user` (`userID`),
    KEY `idx_class` (`classID`),
    KEY `idx_exam` (`examID`),
    KEY `idx_type` (`violation_type`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- OPSI 2: JIKA TABEL SEBELUMNYA SUDAH ADA & HANYA INGIN MENAMBAH KOLOM FOTO
-- ------------------------------------------------------------------------------
-- ALTER TABLE `assessment_violation_log` 
--   ADD COLUMN `snapshot_image` VARCHAR(255) NULL AFTER `description`;
