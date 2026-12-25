<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| OpenAI — Pembacaan NIK dari foto KTP & Pencocokan Wajah (KYC)
|--------------------------------------------------------------------------
| Salin file ini menjadi `openai.php` (folder yang sama) lalu isi api_key.
| File `openai.php` di-ignore oleh Git sehingga API key tidak ikut ter-commit.
*/
$config['openai_api_key']     = '';              // contoh: 'sk-proj-xxxx'
$config['openai_model']       = 'gpt-4o';        // model vision gpt-4o
$config['openai_timeout']     = 30;              // detik, batas waktu request ke OpenAI
$config['openai_rate_limit']  = 100000;          // maks panggilan OCR AI per peserta per window
$config['openai_face_rate_limit'] = 100000;     // maks pencocokan wajah AI per peserta per window
$config['openai_rate_window'] = 3600;            // window rate limit (detik) = 1 jam

// Pencocokan wajah KTP vs selfie:
$config['openai_face_enabled'] = TRUE;
