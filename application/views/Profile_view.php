<?php
  $is_kyc_verified = (
      isset($user) &&
      $user->Position == 'Peserta' &&
      $user->ktp_status == 'verified' && 
      !empty($user->ktp_path) && 
      !empty($user->selfie_path)
  );
  $ktp_img_url = (!empty($user->ktp_path)) ? base_url() . 'uploads/' . $user->ktp_path : '';
  $selfie_img_url = (!empty($user->selfie_path)) ? base_url() . 'uploads/' . $user->selfie_path : '';

  $kyc_meta = [];
  if (!empty($user->kyc_meta)) {
      $decoded_kyc_meta = json_decode($user->kyc_meta, true);
      if (is_array($decoded_kyc_meta)) {
          $kyc_meta = $decoded_kyc_meta;
      }
  }
  if ($is_kyc_verified && empty($kyc_meta)) {
      $is_manual_kyc = !empty($user->kyc_error) && stripos($user->kyc_error, 'manual') !== false;
      $has_numeric_score = $user->kyc_score !== null && $user->kyc_score !== '' && (float)$user->kyc_score > 0;
      $inferred_face_source = $is_manual_kyc ? 'manual' : ($has_numeric_score ? 'faceapi' : 'openai');
      $inferred_ocr_source = $is_manual_kyc ? 'manual' : 'openai';
      $verified_nik = $user->ktp_ocr_nik ?: ($user->nip ?: '-');
      $kyc_meta = [
          'mode'                => $is_manual_kyc ? 'manual' : 'auto',
          'ocr_source'          => $inferred_ocr_source,
          'ocr_nik'             => $verified_nik,
          'ocr_confidence'      => 'high',
          'ocr_elapsed_ms'      => null,
          'ocr_note'            => $is_manual_kyc ? $user->kyc_error : '',
          'check_nik_text'      => 'NIK memiliki 16 digit.',
          'check_ocr_text'      => $is_manual_kyc ? 'Disetujui manual (KTP usang).' : 'NIK input sama dengan hasil pembacaan AI.',
          'check_ktp_face_text' => $is_manual_kyc ? 'Disetujui manual (KTP usang).' : ($inferred_face_source === 'openai' ? 'Wajah pada foto KTP terlihat jelas (AI).' : 'Wajah KTP terdeteksi dan descriptor tersedia.'),
          'check_selfie_text'   => $is_manual_kyc ? 'Foto selfie wajah live tersimpan.' : ($inferred_face_source === 'openai' ? 'Selfie live dengan satu wajah (AI).' : 'Wajah pada foto kamera berhasil diproses.'),
          'result_nik_input'    => $user->nip ?: '-',
          'result_nik_ocr'      => $verified_nik,
          'result_distance'     => $is_manual_kyc ? 'Manual' : ($has_numeric_score ? number_format((float)$user->kyc_score, 4, '.', '') : 'AI'),
          'result_face_match'   => $is_manual_kyc ? 'MANUAL (KTP USANG)' : ($inferred_face_source === 'openai' ? 'MATCH (AI)' : 'MATCH (face-api)'),
          'face_source'         => $inferred_face_source,
          'face_ok'             => true,
          'face_decision'       => 'match',
          'face_live'           => true,
          'face_confidence'     => 'high',
          'face_reason'         => $is_manual_kyc
              ? 'Identitas diluluskan secara manual karena kondisi fisik KTP usang/pudar.'
              : ($inferred_face_source === 'openai'
                  ? 'Struktur wajah pada foto KTP dan selfie live telah terverifikasi cocok oleh AI.'
                  : 'Wajah pada KTP dan selfie cocok berdasarkan perhitungan descriptor face-api.'),
          'final_title'         => $is_manual_kyc ? 'VERIFIKASI BERHASIL (MANUAL / KTP USANG)' : 'VERIFIKASI BERHASIL',
          'final_message'       => $is_manual_kyc
              ? 'Identitas berhasil diluluskan secara manual karena kondisi fisik KTP usang/pudar. Foto KTP dan foto selfie wajah Anda telah tersimpan ke sistem untuk arsip pengawas ujian. Anda dapat langsung melanjutkan ke ujian assessment.'
              : ('Identitas NIK dan foto wajah sesuai dengan data pada foto KTP. Data validasi telah tersimpan ke sistem. NIK: ' . $verified_nik . '. ' . ($inferred_face_source === 'openai' ? 'Wajah dicocokkan oleh AI.' : ('Face distance: ' . number_format((float)$user->kyc_score, 4, '.', '') . '.')) . ' Anda dapat langsung melanjutkan ke ujian.')
      ];
  }
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Profile</title>
  <?php include "includes/include_js_css.php"; ?>
  <?php if ($user->Position == 'Peserta') : ?>
  <!-- Preload Local MediaPipe Runtime & Model agar Detektor Wajah Instan (0ms Network Delay) -->
  <link rel="modulepreload" href="<?= base_url() ?>models/mediapipe/vision_bundle.mjs">
  <link rel="preload" href="<?= base_url() ?>models/mediapipe/blaze_face_short_range.tflite" as="fetch" crossorigin="anonymous">
  <!-- Face API & Tesseract OCR (fallback; NIK utama dibaca OpenAI via home/ocr_ktp_ai) for Peserta KTP Identity Verification -->
  <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.15/dist/face-api.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
  <?php endif; ?>
  <style>
    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    }

    [x-cloak] {
      display: none !important;
    }

    .sidebar-link {
      transition: all 0.2s ease;
    }

    .sidebar-link:hover {
      color: #0ea5e9;
    }

    .sidebar-link.active {
      background: linear-gradient(to right, #67e8f9, #0ea5e9);
      color: white;
      border-radius: 16px;
      box-shadow: 0 4px 4px rgba(0, 0, 0, 0.25);
    }

    .sidebar-link.active svg path {
      fill: white !important;
    }

    .sidebar-link.active span {
      color: white !important;
    }

    .btn-next-assessment{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:10px;

      padding:12px 24px;
      border:none;
      border-radius:14px;

      background:linear-gradient(90deg,#53D0FF 0%,#01A7E6 100%);
      color:#fff;

      font-size:13px;
      font-weight:700;

      box-shadow:0 8px 20px rgba(1,167,230,.25);

      transition:all .25s ease;
      cursor:pointer;
    }

    .btn-next-assessment:hover{
      transform:translateY(-2px);
      box-shadow:0 12px 28px rgba(1,167,230,.35);
    }

    .btn-next-assessment:active{
      transform:translateY(0);
    }

    .btn-next-assessment .fa{
      font-size:16px;
    }

    @keyframes araModalShake {
      0%, 100% { transform: translateX(0); }
      20%, 60% { transform: translateX(-8px); }
      40%, 80% { transform: translateX(8px); }
    }
    .ara-shake {
      animation: araModalShake 0.4s ease-in-out;
    }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ 
  sidebarOpen: (localStorage.getItem('ara_sidebar_open') !== null ? (localStorage.getItem('ara_sidebar_open') === 'true') : (window.innerWidth >= 1024)), 
  kycVerified: <?= $is_kyc_verified ? 'true' : 'false' ?>,
  currentStep: (<?= $is_kyc_verified ? '4' : 'parseInt(localStorage.getItem(\'ara_profile_step\') || \'1\')' ?>) 
}" @ara-kyc-change.window="kycVerified = $event.detail.verified" x-init="$watch('currentStep', val => { localStorage.setItem('ara_profile_step', val); if (window.onProfileStepChange) window.onProfileStepChange(val); }); $watch('sidebarOpen', val => localStorage.setItem('ara_sidebar_open', val)); setTimeout(() => { if (window.onProfileStepChange) window.onProfileStepChange(currentStep); }, 250)">

  <!-- Header -->
  <?php $this->load->view('includes/new_header'); ?>

  <!-- Global Navigation Sidebar -->
  <?php $sidebar_active = 'profile'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[85px] sm:pt-[95px] lg:pt-[105px] pb-24 min-h-screen transition-all duration-300" :class="sidebarOpen ? 'lg:ml-[260px]' : ''">
    <div class="p-3 sm:p-6 lg:p-8 max-w-5xl mx-auto">

      <div class="bg-zinc-100 rounded-2xl sm:rounded-[20px] p-3.5 sm:p-6">
        <h3 class="text-sky-500 text-lg sm:text-xl font-bold mb-4 sm:mb-6">Profile</h3>

        <?php if ($user->Position == 'Peserta' && $user->bypass != 1) : ?>
        <!-- Stepper Navigation Wizard (FE Step Controller) -->
        <div class="mb-6 bg-white rounded-2xl p-3.5 sm:p-5 border border-sky-100 shadow-xs">
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3">
            <!-- Step 1 Indicator -->
            <button type="button" @click="currentStep = 1"
              class="p-2.5 sm:p-3 rounded-xl border text-left transition flex items-center gap-3 cursor-pointer"
              :class="currentStep === 1 ? 'bg-sky-50 border-sky-400 text-sky-700 shadow-xs' : (currentStep > 1 || kycVerified ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-slate-50 border-slate-200 text-slate-500')">
              <div class="w-8 h-8 rounded-xl font-bold flex items-center justify-center text-xs shrink-0 transition"
                :class="currentStep === 1 ? 'bg-sky-500 text-white shadow-xs' : (currentStep > 1 || kycVerified ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600')">
                <template x-if="currentStep > 1 || kycVerified">
                  <i class="fa fa-check"></i>
                </template>
                <template x-if="currentStep <= 1 && !kycVerified">
                  <span>1</span>
                </template>
              </div>
              <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider block opacity-75">Langkah 1</span>
                <span class="text-xs font-bold block truncate">Data Profile</span>
              </div>
            </button>

            <!-- Step 2 Indicator -->
            <button type="button" @click="if (kycVerified || window.validateStep1()) currentStep = 2"
              class="p-2.5 sm:p-3 rounded-xl border text-left transition flex items-center gap-3 cursor-pointer"
              :class="currentStep === 2 ? 'bg-sky-50 border-sky-400 text-sky-700 shadow-xs' : (currentStep > 2 || kycVerified ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-slate-50 border-slate-200 text-slate-500')">
              <div class="w-8 h-8 rounded-xl font-bold flex items-center justify-center text-xs shrink-0 transition"
                :class="currentStep === 2 ? 'bg-sky-500 text-white shadow-xs' : (currentStep > 2 || kycVerified ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600')">
                <template x-if="currentStep > 2 || kycVerified">
                  <i class="fa fa-check"></i>
                </template>
                <template x-if="currentStep <= 2 && !kycVerified">
                  <span>2</span>
                </template>
              </div>
              <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider block opacity-75">Langkah 2</span>
                <span class="text-xs font-bold block truncate">Foto KTP</span>
              </div>
            </button>

            <!-- Step 3 Indicator -->
            <button type="button" @click="if (kycVerified || (window.validateStep1() && window.validateStep2())) currentStep = 3"
              class="p-2.5 sm:p-3 rounded-xl border text-left transition flex items-center gap-3 cursor-pointer"
              :class="currentStep === 3 ? 'bg-sky-50 border-sky-400 text-sky-700 shadow-xs' : (currentStep > 3 || kycVerified ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-slate-50 border-slate-200 text-slate-500')">
              <div class="w-8 h-8 rounded-xl font-bold flex items-center justify-center text-xs shrink-0 transition"
                :class="currentStep === 3 ? 'bg-sky-500 text-white shadow-xs' : (currentStep > 3 || kycVerified ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600')">
                <template x-if="currentStep > 3 || kycVerified">
                  <i class="fa fa-check"></i>
                </template>
                <template x-if="currentStep <= 3 && !kycVerified">
                  <span>3</span>
                </template>
              </div>
              <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider block opacity-75">Langkah 3</span>
                <span class="text-xs font-bold block truncate">Foto Wajah</span>
              </div>
            </button>

            <!-- Step 4 Indicator -->
            <button type="button" @click="if (kycVerified || (window.validateStep1() && window.validateStep2() && window.validateStep3())) { window.syncStep4Previews(); currentStep = 4; }"
              class="p-2.5 sm:p-3 rounded-xl border text-left transition flex items-center gap-3 cursor-pointer"
              :class="currentStep === 4 ? 'bg-sky-50 border-sky-400 text-sky-700 shadow-xs' : (kycVerified ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-slate-50 border-slate-200 text-slate-500')">
              <div class="w-8 h-8 rounded-xl font-bold flex items-center justify-center text-xs shrink-0 transition"
                :class="currentStep === 4 ? 'bg-sky-500 text-white shadow-xs' : (kycVerified ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600')">
                <template x-if="kycVerified">
                  <i class="fa fa-check"></i>
                </template>
                <template x-if="!kycVerified">
                  <span>4</span>
                </template>
              </div>
              <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider block opacity-75">Langkah 4</span>
                <span class="text-xs font-bold block truncate">Verifikasi</span>
              </div>
            </button>
          </div>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 md:p-8 shadow-xs">
          <form action="<?= base_url() ?>home/save_profile" method="post" enctype="multipart/form-data">

            <?php if ($this->session->flashdata('success')): ?>
              <div class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-700 px-4 py-3 rounded-xl text-xs sm:text-sm font-medium">
                <?php echo $this->session->flashdata('success'); ?>
              </div>
            <?php endif; ?> 

            <!-- Photo Profile -->
            <div class="flex justify-center mb-6 sm:mb-8">
              <div class="relative">
                <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full bg-zinc-200 overflow-hidden flex items-center justify-center shadow-inner">
                  <?php if (isset($user->photo) && $user->photo): ?>
                    <img id="previewPhoto" src="<?= base_url() ?>uploads/<?= $user->photo ?>" class="w-full h-full object-cover">
                  <?php else: ?>
                    <img id="previewPhoto" src="" class="w-full h-full object-cover hidden">
                    <div id="defaultInitial" class="w-full h-full flex items-center justify-center text-white text-4xl sm:text-5xl font-bold bg-sky-400">
                      <?= strtoupper(substr($user->employee_name, 0, 1)) ?>
                    </div>
                  <?php endif; ?>
                </div>
                <label class="absolute bottom-0 right-0 w-9 h-9 bg-white rounded-full border border-gray-200 shadow-md flex items-center justify-center cursor-pointer hover:bg-gray-50 active:scale-95 transition" title="Ubah Foto">
                  <svg class="w-4 h-4 text-neutral-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                  </svg>
                  <input type="file" name="photo" id="photoInput" accept="image/*" class="hidden">
                </label>
              </div>
            </div>

            <!-- STEP 1: FORM DATA PROFILE (Form 1 Lama) -->
            <div x-show="currentStep === 1 || '<?= $user->Position ?>' !== 'Peserta' || '<?= $user->bypass ?>' == '1' ">
              <div class="max-w-3xl mx-auto space-y-4 sm:space-y-5">
                <?php if ($user->Position == 'Peserta') : ?>
                  <div id="step1VerifiedBanner" x-show="kycVerified" x-cloak class="bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-300 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-lg shrink-0">
                        <i class="fa fa-check-circle"></i>
                      </div>
                      <div>
                        <h4 class="text-sm font-bold text-emerald-900">Validasi Identitas & Wajah Telah Selesai ✓</h4>
                        <p class="text-xs text-emerald-700">Data NIK dan wajah Anda sudah valid dan tersimpan di sistem.</p>
                      </div>
                    </div>
                    <?php if ($user->bypass != 1) { ?>
                      <button type="button" @click="currentStep = 4" class="h-10 px-5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition flex items-center justify-center gap-2 shrink-0 cursor-pointer shadow-xs">
                        <span>Lihat Verifikasi & Lanjut Ujian</span>
                        <i class="fa fa-arrow-right"></i>
                      </button>
                    <?php } ?>
                  </div>
                <?php endif; ?>
                <!-- NIP / NIK -->
                <div class="bg-sky-50/70 border border-sky-200 rounded-2xl p-3.5 sm:p-5 shadow-xs">
                  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 mb-2">
                    <label class="text-neutral-700 text-xs font-bold block">
                      NIK* :
                    </label>
                    <span class="inline-flex items-center gap-1 text-[10px] sm:text-[11px] font-bold text-sky-700 bg-sky-100/80 px-2.5 py-1 rounded-lg">
                      <i class="fa fa-info-circle text-sky-500"></i> Wajib 16 digit sesuai KTP untuk verifikasi
                    </span>
                  </div>
                  <div class="relative">
                    <input type="text" name="nip" id="nikInput" value="<?= htmlspecialchars($user->nip) ?>" maxlength="16" inputmode="numeric" placeholder="Masukkan 16 digit NIK Anda di sini"
                      class="w-full h-12 sm:h-14 bg-white border border-sky-300 rounded-xl sm:rounded-2xl px-4 sm:px-5 text-neutral-700 text-xs sm:text-sm font-bold outline-none focus:ring-2 focus:ring-sky-400 transition placeholder:text-neutral-400 placeholder:font-normal shadow-xs">
                    <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-sky-500 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                    </svg>
                  </div>
                  <p class="text-[10px] sm:text-[11px] text-neutral-500 mt-2 leading-relaxed">
                    <i class="fa fa-arrow-circle-up text-sky-500"></i> <strong>Penting:</strong> Masukkan 16 digit NIK pada kolom di atas. Angka ini otomatis dicocokkan dengan hasil OCR foto KTP pada Langkah 4.
                  </p>
                </div>

                <!-- Nama Peserta -->
                <div>
                  <label class="text-neutral-500 text-xs font-bold mb-1 block">Nama Peserta* :</label>
                  <div class="relative">
                    <input type="text" name="name" value="<?= htmlspecialchars($user->employee_name) ?>"
                      class="w-full h-12 sm:h-14 bg-gray-200 rounded-xl sm:rounded-2xl px-4 sm:px-5 text-neutral-600 text-xs font-bold outline-none focus:ring-2 focus:ring-sky-300 transition">
                    <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-neutral-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                    </svg>
                  </div>
                </div>

                <!-- Posisi -->
                <div>
                  <label class="text-neutral-500 text-xs font-bold mb-1 block">Posisi :</label>
                  <div class="relative">
                    <input type="text" readonly value="<?= ucfirst($user->Position) ?>"
                      class="w-full h-12 sm:h-14 bg-gray-200 rounded-xl sm:rounded-2xl px-4 sm:px-5 text-neutral-600 text-xs font-bold outline-none">
                  </div>
                </div>

                <!-- Username -->
                <div>
                  <label class="text-neutral-500 text-xs font-bold mb-1 block">Username* :</label>
                  <div class="relative">
                    <input type="text" readonly value="<?= $user->username ?>"
                      class="w-full h-12 sm:h-14 bg-gray-200 rounded-xl sm:rounded-2xl px-4 sm:px-5 text-neutral-600 text-xs font-bold outline-none">
                  </div>
                </div>

                <?php if ($user->Position == 'Peserta') : ?>
                  <!-- Gender -->
                  <div>
                    <label class="text-neutral-500 text-xs font-bold mb-1 block">Jenis Kelamin* :</label>
                    <div class="relative">
                      <select name="gender" class="w-full h-12 sm:h-14 bg-gray-200 rounded-xl sm:rounded-2xl px-4 sm:px-5 text-neutral-600 text-xs font-bold outline-none focus:ring-2 focus:ring-sky-300 transition appearance-none">
                        <option value="M" <?= ($user->gender == "M") ? "selected" : "" ?>>Pria</option>
                        <option value="F" <?= ($user->gender == "F") ? "selected" : "" ?>>Wanita</option>
                      </select>
                    </div>
                  </div>

                  <!-- Birth Date -->
                  <div>
                    <label class="text-neutral-500 text-xs font-bold mb-1 block">Tanggal Lahir* :</label>
                    <div class="relative">
                      <input type="date" name="birthDt" value="<?= ($user->birthDt == null) ? "" : date('Y-m-d', strtotime($user->birthDt)) ?>"
                        class="w-full h-12 sm:h-14 bg-gray-200 rounded-xl sm:rounded-2xl px-4 sm:px-5 text-neutral-600 text-xs font-bold outline-none focus:ring-2 focus:ring-sky-300 transition">
                      <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-neutral-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                      </svg>
                    </div>
                  </div>

                  <!-- Assessment Room -->
                  <div>
                    <label class="text-neutral-500 text-xs font-bold mb-1 block">Assessment Room :</label>
                    <div class="relative">
                      <input type="text" readonly value="<?= $user->classNm != '' ? $user->classNm : '- Tidak ada -' ?>"
                        class="w-full h-12 sm:h-14 bg-gray-200 rounded-xl sm:rounded-2xl px-4 sm:px-5 text-neutral-600 text-xs font-bold outline-none">
                    </div>
                  </div>

                  <!-- Jabatan -->
                  <div>
                    <label class="text-neutral-500 text-xs font-bold mb-1 block">Jabatan :</label>
                    <div class="relative">
                      <input type="text" name="jabatan" value="<?= htmlspecialchars($user->jabatan) ?>"
                        class="w-full h-12 sm:h-14 bg-gray-200 rounded-xl sm:rounded-2xl px-4 sm:px-5 text-neutral-600 text-xs font-bold outline-none focus:ring-2 focus:ring-sky-300 transition">
                      <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-neutral-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                      </svg>
                    </div>
                  </div>
                <?php endif; ?>

                <!-- Unit Kerja -->
                <div>
                  <label class="text-neutral-500 text-xs font-bold mb-1 block">Unit Kerja :</label>
                  <div class="relative">
                    <input type="text" name="unker" value="<?= htmlspecialchars($user->unker) ?>"
                      class="w-full h-12 sm:h-14 bg-gray-200 rounded-xl sm:rounded-2xl px-4 sm:px-5 text-neutral-600 text-xs font-bold outline-none focus:ring-2 focus:ring-sky-300 transition">
                    <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-neutral-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                    </svg>
                  </div>
                </div>

                <?php
                $class_dynamic_fields = [];
                $user_dynamic_values  = [];

                if (!empty($user->dynamic_fields)) {
                    $decoded = json_decode($user->dynamic_fields, true);
                    if (is_array($decoded)) {
                        $class_dynamic_fields = $decoded;
                    }
                }

                if (!empty($user->dynamic_fields_value)) {
                    $decodedValue = json_decode($user->dynamic_fields_value, true);
                    if (is_array($decodedValue)) {
                        $user_dynamic_values = $decodedValue;
                    }
                }
                ?>

                <?php if (!empty($class_dynamic_fields)) { ?>
                  <div class="pt-4">
                    <h4 class="text-sky-500 text-sm sm:text-base font-bold mb-4">Data Tambahan</h4>

                    <?php foreach ($class_dynamic_fields as $field) { 
                      $field_name  = isset($field['name']) ? $field['name'] : '';
                      $field_label = isset($field['label']) ? $field['label'] : '';
                      $field_type  = isset($field['type']) ? $field['type'] : 'text';
                      $is_required = isset($field['required']) && $field['required'] == 1;
                      $value       = isset($user_dynamic_values[$field_name]) ? $user_dynamic_values[$field_name] : '';
                    ?>

                      <div class="mb-4 sm:mb-5">
                        <label class="text-neutral-500 text-xs font-bold mb-1 block">
                          <?= htmlspecialchars($field_label) ?>
                          <?= $is_required ? '<span class="text-red-500">*</span>' : '' ?>
                        </label>

                        <?php if ($field_type == 'textarea') { ?>

                          <textarea
                              name="dynamic_fields[<?= htmlspecialchars($field_name) ?>]"
                              data-dynamic-required="<?= $is_required ? 1 : 0 ?>"
                              data-label="<?= htmlspecialchars($field_label) ?>"
                              class="dynamic-input w-full min-h-[100px] sm:min-h-[120px] bg-gray-200 rounded-xl sm:rounded-2xl px-4 sm:px-5 py-3 sm:py-4 text-neutral-600 text-xs font-bold outline-none focus:ring-2 focus:ring-sky-300 transition"><?= htmlspecialchars($value) ?></textarea>

                          <small class="dynamic-error text-red-500 text-xs mt-1 hidden"></small>

                        <?php } else { ?>

                          <input
                              type="<?= htmlspecialchars($field_type) ?>"
                              name="dynamic_fields[<?= htmlspecialchars($field_name) ?>]"
                              value="<?= htmlspecialchars($value) ?>"
                              data-dynamic-required="<?= $is_required ? 1 : 0 ?>"
                              data-label="<?= htmlspecialchars($field_label) ?>"
                              class="dynamic-input w-full h-12 sm:h-14 bg-gray-200 rounded-xl sm:rounded-2xl px-4 sm:px-5 text-neutral-600 text-xs font-bold outline-none focus:ring-2 focus:ring-sky-300 transition">

                          <small class="dynamic-error text-red-500 text-xs mt-1 hidden"></small>

                        <?php } ?>
                      </div>

                    <?php } ?>
                  </div>
                <?php } ?>

                <!-- Form Step 1 Action Buttons -->
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 pt-6 border-t border-gray-100">
                  <?php if ($this->session->userdata("position") != POSITION_PESERTA) { ?>
                    <a href="<?= base_url() ?>home/profile" class="w-full sm:w-auto h-12 sm:h-14 px-6 flex items-center justify-center rounded-xl sm:rounded-2xl text-zinc-600 text-xs font-bold transition-all shadow-sm hover:brightness-95 active:scale-98" style="background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);">
                      Kembali
                    </a>
                  <?php } ?>
                  
                  <button type="submit" class="w-full sm:w-auto h-12 sm:h-14 px-8 rounded-xl sm:rounded-2xl text-white text-xs font-bold transition-all shadow-md hover:shadow-lg hover:brightness-105 active:scale-98 cursor-pointer" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">
                    <i class="fa fa-save mr-1"></i> SIMPAN PROFILE
                  </button>

                  <?php if ($user->bypass != 1 && $user->Position == 'Peserta') : ?>
                    <?php if ($is_kyc_verified) : ?>
                      <button type="button" @click="currentStep = 4" class="w-full sm:w-auto h-12 sm:h-14 px-6 rounded-xl sm:rounded-2xl text-emerald-700 bg-emerald-100 hover:bg-emerald-200 border border-emerald-300 text-xs font-bold transition-all shadow-xs active:scale-98 cursor-pointer flex items-center justify-center gap-2">
                        <i class="fa fa-check-circle"></i>
                        <span>Lanjut ke Verifikasi / Assessment (Langkah 4)</span>
                      </button>
                    <?php endif; ?>
                    <button type="button" @click="if (window.validateStep1()) { if (typeof window.validateAndAdvanceStep1 === 'function') { window.validateAndAdvanceStep1(2); } currentStep = 2; }" class="w-full sm:w-auto h-12 sm:h-14 px-8 rounded-xl sm:rounded-2xl text-white text-xs font-bold transition-all shadow-md hover:shadow-lg hover:brightness-105 active:scale-98 cursor-pointer flex items-center justify-center gap-2" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">
                      <span>Lanjut ke Validasi KTP</span>
                      <i class="fa fa-arrow-right"></i>
                    </button>
                  <?php endif; ?>

                  <?php if ($user->bypass == 1 && $user->Position == 'Peserta') : ?>
                    <button
                        type="button"
                        id="btNext"
                        data-class="<?php echo $user->classID ?>"
                        data-rule="<?php echo htmlentities(str_replace("[unker]", $user->unker, str_replace("[jabatan]", $user->jabatan, str_replace("[nip]", $user->nip, str_replace("[nama]",$user->employee_name, $user->agreement))))) ?>"
                        data-agrmnt="<?php echo $user->agrmntID ?>"
                        data-exam="<?php echo $user->examID ?>"
                        class="btn-next-assessment w-full sm:w-auto h-12 sm:h-14 px-6 justify-center">

                        <span class="fa fa-check-circle"></span>
                        <span>Data Sudah Benar, Lanjutkan</span>

                    </button>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <?php if ($user->Position == 'Peserta' && $user->bypass != 1) : ?>
            <!-- STEP 2: VALIDASI FOTO KTP (Form 2) -->
            <div x-show="currentStep === 2" x-cloak>
              <div class="max-w-3xl mx-auto bg-white rounded-2xl p-4 sm:p-6 border border-sky-100 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-sky-100 pb-3">
                  <div>
                    <span class="text-xs font-bold text-sky-600 uppercase tracking-wider block">Langkah 2 dari 4</span>
                    <h4 class="text-neutral-800 text-sm sm:text-base font-bold">Upload Foto KTP Asli</h4>
                  </div>
                  <span class="text-xs font-bold text-sky-700 bg-sky-100/90 px-3 py-1 rounded-lg self-start sm:self-auto">
                    NIP / NIK: <span id="step2NikBadge" class="font-mono text-sky-900"><?= htmlspecialchars($user->nip ?: '-') ?></span>
                  </span>
                </div>

                <p class="text-neutral-500 text-xs leading-relaxed">
                  Upload foto bagian depan KTP Anda. Sistem AI akan membaca 16 digit NIK dan mendeteksi area foto wajah KTP secara otomatis.
                </p>
                <p class="text-[11px] text-neutral-400 leading-relaxed flex items-start gap-1.5">
                  <i class="fa fa-lock text-sky-500 mt-0.5"></i>
                  <span>Dengan melanjutkan, Anda menyetujui foto KTP<?= !empty($face_ai_enabled) ? ' dan foto wajah' : '' ?> Anda diproses oleh layanan AI pihak ketiga (OpenAI) khusus untuk verifikasi identitas.</span>
                </p>

                <!-- Upload KTP Card / Dropzone -->
                <div class="bg-sky-50/30 rounded-2xl p-4 border border-sky-100">
                  <label id="dropzone" for="ktpValidationInput" class="border-2 border-dashed border-sky-200 hover:border-sky-400 rounded-2xl p-4 sm:p-6 flex flex-col items-center justify-center text-center cursor-pointer transition bg-white hover:bg-sky-50/50 min-h-[160px] sm:min-h-[180px] relative overflow-hidden">
                    <input id="ktpValidationInput" type="file" accept="image/*" class="hidden">
                    
                    <div id="uploadEmpty" class="space-y-1 <?= (!empty($ktp_img_url)) ? 'hidden' : '' ?>" style="<?= (!empty($ktp_img_url)) ? 'display:none;' : '' ?>">
                      <div class="w-12 h-12 mx-auto rounded-full bg-sky-100 text-sky-500 flex items-center justify-center text-lg sm:text-xl mb-1">
                        <i class="fa fa-cloud-upload"></i>
                      </div>
                      <strong class="text-xs sm:text-sm text-neutral-700 block font-bold">Klik atau drag & drop foto KTP ke sini</strong>
                      <span class="text-[10px] sm:text-[11px] text-neutral-400 block">Format JPG, PNG, WEBP (Maks 5MB)</span>
                    </div>

                    <img id="ktpPreview" alt="Preview KTP" src="<?= $ktp_img_url ?>" class="<?= (!empty($ktp_img_url)) ? '' : 'hidden' ?> max-h-[180px] sm:max-h-[200px] w-auto max-w-full rounded-xl object-contain shadow-xs border border-gray-100" style="<?= (!empty($ktp_img_url)) ? 'display:block;' : '' ?>">
                  </label>

                  <!-- Progress Bar -->
                  <div id="ocrProgress" class="hidden mt-3 w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                    <div id="ocrProgressBar" class="bg-gradient-to-r from-cyan-400 to-sky-500 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                  </div>

                  <!-- Status Alert -->
                  <div id="ktpStatus" class="mt-3 p-3 rounded-xl text-xs <?= (!empty($ktp_img_url)) ? 'bg-emerald-50 border border-emerald-300 text-emerald-800' : 'bg-slate-50 border border-slate-200 text-slate-600' ?> font-medium break-words">
                    <?= (!empty($ktp_img_url)) ? '✓ Foto KTP telah tersimpan' . ($is_kyc_verified ? ' & terverifikasi' : '') . ' (NIK: ' . htmlspecialchars($user->ktp_ocr_nik ?: $user->nip) . ').' : 'Belum ada KTP yang di-upload.' ?>
                  </div>

                  <!-- Ringkasan hasil pembacaan NIK (AI / OCR lokal) -->
                  <div id="ocrSummary" class="hidden mt-3 grid grid-cols-2 sm:grid-cols-4 gap-2" style="display:none;">
                    <div class="rounded-xl bg-white border border-sky-100 px-3 py-2 min-w-0">
                      <span class="text-[10px] font-bold uppercase tracking-wide text-neutral-400 block">Sumber</span>
                      <span id="ocrSumSource" class="text-xs font-bold text-neutral-800 block truncate">-</span>
                    </div>
                    <div class="rounded-xl bg-white border border-sky-100 px-3 py-2 min-w-0">
                      <span class="text-[10px] font-bold uppercase tracking-wide text-neutral-400 block">NIK Terbaca</span>
                      <span id="ocrSumNik" class="text-xs font-bold font-mono text-sky-900 block break-all">-</span>
                    </div>
                    <div class="rounded-xl bg-white border border-sky-100 px-3 py-2 min-w-0">
                      <span class="text-[10px] font-bold uppercase tracking-wide text-neutral-400 block">Keyakinan</span>
                      <span id="ocrSumConfidence" class="text-xs font-bold text-neutral-800 block truncate">-</span>
                    </div>
                    <div class="rounded-xl bg-white border border-sky-100 px-3 py-2 min-w-0">
                      <span class="text-[10px] font-bold uppercase tracking-wide text-neutral-400 block">Waktu Proses</span>
                      <span id="ocrSumTime" class="text-xs font-bold text-neutral-800 block truncate">-</span>
                    </div>
                  </div>
                  <p id="ocrSumNote" class="hidden mt-2 text-[11px] text-neutral-500 leading-relaxed break-words" style="display:none;"></p>

                  <?php if (ENVIRONMENT === 'development'): ?>
                  <!-- Detail teknis mentah (hanya ENVIRONMENT = development) -->
                  <details id="ocrDebugWrap" class="hidden mt-2" style="display:none;">
                    <summary class="text-[11px] text-neutral-400 cursor-pointer select-none">Detail teknis (development)</summary>
                    <div id="ocrText" class="mt-2 p-3 bg-slate-900 text-sky-200 font-mono text-[11px] rounded-xl overflow-auto max-h-36 whitespace-pre-wrap"></div>
                  </details>
                  <?php endif; ?>
                </div>

                <!-- Step 2 Navigation Buttons -->
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 border-t border-gray-100">
                  <button type="button" @click="currentStep = 1" class="w-full sm:w-auto h-12 sm:h-14 px-6 rounded-xl sm:rounded-2xl text-zinc-600 text-xs font-bold transition-all shadow-sm hover:brightness-95 active:scale-98 flex items-center justify-center gap-2 cursor-pointer" style="background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);">
                    <i class="fa fa-arrow-left"></i>
                    <span>Kembali ke Data Profile</span>
                  </button>

                  <button type="button" @click="if (window.validateStep2()) currentStep = 3" class="w-full sm:w-auto h-12 sm:h-14 px-8 rounded-xl sm:rounded-2xl text-white text-xs font-bold transition-all shadow-md hover:shadow-lg hover:brightness-105 active:scale-98 cursor-pointer flex items-center justify-center gap-2" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">
                    <span>Lanjut ke Foto Wajah</span>
                    <i class="fa fa-arrow-right"></i>
                  </button>
                </div>
              </div>
            </div>

            <!-- STEP 3: VALIDASI FOTO WAJAH (Form 3) -->
            <div x-show="currentStep === 3" x-cloak>
              <div class="max-w-2xl mx-auto bg-white rounded-2xl p-3.5 sm:p-5 border border-sky-100 shadow-xs space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 border-b border-sky-100 pb-2.5">
                  <div>
                    <span class="text-[11px] font-bold text-sky-600 uppercase tracking-wider block">Langkah 3 dari 4</span>
                    <h4 class="text-neutral-800 text-sm sm:text-base font-bold">Ambil Foto Wajah (Selfie Live)</h4>
                  </div>
                  <span class="text-xs font-bold text-sky-700 bg-sky-100/90 px-3 py-1 rounded-lg self-start sm:self-auto">
                    <i class="fa fa-camera mr-1"></i> Live Camera
                  </span>
                </div>

                <p class="text-neutral-500 text-xs leading-relaxed text-center">
                  Posisikan wajah di tengah kotak kamera, lalu tekan tombol <strong>"Ambil Foto Wajah Sekarang"</strong> tepat di bawah kamera.
                </p>

                <!-- Compact Camera Box (Pas di layar kecil & mudah dijangkau tombolnya) -->
                <div class="max-w-[310px] sm:max-w-[330px] mx-auto bg-neutral-900 rounded-2xl p-2.5 shadow-md border border-slate-800">
                  <div class="relative w-full aspect-square max-h-[270px] sm:max-h-[290px] mx-auto rounded-xl overflow-hidden bg-black">
                    <video id="profileCameraVideo" autoplay playsinline muted title="Klik untuk langsung mengambil foto" class="<?= !empty($selfie_img_url) ? 'hidden' : '' ?> w-full h-full object-cover cursor-pointer" style="transform: scaleX(-1); <?= !empty($selfie_img_url) ? 'display:none;' : '' ?>"></video>
                    <canvas id="profileCameraCanvas" class="hidden w-full h-full object-cover"></canvas>
                    <canvas id="faceOverlay" class="absolute inset-0 w-full h-full pointer-events-none <?= !empty($selfie_img_url) ? 'hidden' : '' ?>" style="transform: scaleX(-1); <?= !empty($selfie_img_url) ? 'display:none;' : '' ?>"></canvas>
                    
                    <?php if (!empty($selfie_img_url)): ?>
                      <img id="savedSelfieImg" src="<?= $selfie_img_url ?>" alt="Foto Selfie Tersimpan" class="w-full h-full object-cover">
                    <?php else: ?>
                      <img id="savedSelfieImg" src="" alt="Foto Selfie Tersimpan" class="hidden w-full h-full object-cover">
                    <?php endif; ?>

                    <!-- Camera Guide Overlay (Oval) -->
                    <div id="cameraGuideOverlay" class="absolute inset-0 pointer-events-none flex items-center justify-center <?= !empty($selfie_img_url) ? 'hidden' : '' ?>" style="<?= !empty($selfie_img_url) ? 'display:none;' : '' ?>">
                      <div class="w-[58%] h-[74%] rounded-[48%] border-2 border-dashed border-white/65 shadow-[0_0_0_999px_rgba(0,0,0,0.22)]"></div>
                    </div>

                    <!-- Camera Label Badges (Di bagian atas agar bagian bawah fokus untuk tombol Ambil Foto) -->
                    <div class="absolute top-2 left-2 right-2 flex justify-between gap-1 pointer-events-none z-10">
                      <span id="cameraState" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-900/80 text-white backdrop-blur-sm shadow-xs truncate border border-white/15">
                        <?= !empty($selfie_img_url) ? 'Foto Tersimpan' : 'Kamera belum aktif' ?>
                      </span>
                      <span id="faceState" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/95 text-neutral-800 backdrop-blur-sm shadow-xs truncate">
                        <?= $is_kyc_verified ? 'Wajah: Terverifikasi' : (!empty($selfie_img_url) ? 'Wajah: Tersimpan' : 'Wajah: belum dicek') ?>
                      </span>
                    </div>
                  </div>

                  <!-- Tombol Utama Ambil Foto (Besar, Jelas, Tepat di Bawah Kamera) -->
                  <div class="mt-2.5 space-y-2">
                    <button type="button" id="captureProfilePhotoBtn" disabled class="w-full h-12 sm:h-13 px-4 rounded-xl text-xs sm:text-sm font-extrabold text-zinc-600 flex items-center justify-center gap-2 transition shadow-md active:scale-98 cursor-not-allowed" style="background:linear-gradient(90deg,#FCFCFC 0%,#E0E0E0 100%)">
                      <i class="fa fa-camera text-base"></i> <span>Ambil Foto Wajah Sekarang</span>
                    </button>

                    <div class="grid grid-cols-3 gap-1.5">
                      <button type="button" id="startProfileCameraBtn" class="h-10 px-2 rounded-xl text-white text-[11px] font-bold flex items-center justify-center gap-1 transition shadow-xs hover:brightness-105 active:scale-95 cursor-pointer" style="background:linear-gradient(90deg,#53D0FF 0%,#01A7E6 100%)">
                        <i class="fa fa-video-camera"></i> <span><?= !empty($selfie_img_url) ? 'Kamera' : 'Buka' ?></span>
                      </button>
                      <button type="button" id="retakeProfilePhotoBtn" <?= !empty($selfie_img_url) ? '' : 'disabled' ?> class="h-10 px-2 rounded-xl text-[11px] font-bold text-zinc-600 flex items-center justify-center gap-1 transition shadow-xs disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer" style="background:linear-gradient(90deg,#FCFCFC 0%,#E0E0E0 100%)">
                        <i class="fa fa-refresh"></i> <span>Foto Ulang</span>
                      </button>
                      <button type="button" id="stopProfileCameraBtn" disabled class="h-10 px-2 rounded-xl text-[11px] font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 flex items-center justify-center gap-1 transition disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                        <i class="fa fa-stop-circle"></i> <span>Tutup</span>
                      </button>
                    </div>
                  </div>
                </div>

                <div id="profileCameraStatus" class="p-3 rounded-xl text-xs <?= !empty($selfie_img_url) ? 'bg-emerald-50 border border-emerald-300 text-emerald-800' : 'bg-slate-50 border border-slate-200 text-slate-600' ?> font-medium break-words">
                  <?= !empty($selfie_img_url) ? '✓ Foto wajah selfie telah tersimpan' . ($is_kyc_verified ? ' & terverifikasi.' : '.') : 'Aktifkan kamera untuk mengambil foto selfie.' ?>
                </div>

                <!-- Step 3 Navigation Buttons -->
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 border-t border-gray-100">
                  <button type="button" @click="currentStep = 2" class="w-full sm:w-auto h-12 sm:h-14 px-6 rounded-xl sm:rounded-2xl text-zinc-600 text-xs font-bold transition-all shadow-sm hover:brightness-95 active:scale-98 flex items-center justify-center gap-2 cursor-pointer" style="background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);">
                    <i class="fa fa-arrow-left"></i>
                    <span>Kembali ke Foto KTP</span>
                  </button>

                  <button type="button" @click="if (window.validateStep3()) { window.syncStep4Previews(); currentStep = 4; }" class="w-full sm:w-auto h-12 sm:h-14 px-8 rounded-xl sm:rounded-2xl text-white text-xs font-bold transition-all shadow-md hover:shadow-lg hover:brightness-105 active:scale-98 cursor-pointer flex items-center justify-center gap-2" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">
                    <span>Lanjut ke Verifikasi</span>
                    <i class="fa fa-arrow-right"></i>
                  </button>
                </div>
              </div>
            </div>

            <!-- STEP 4: RINGKASAN VERIFIKASI & OUTPUT (Form 4) -->
            <div x-show="currentStep === 4" x-cloak>
              <div class="max-w-3xl mx-auto bg-white rounded-2xl p-4 sm:p-6 border border-sky-100 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-sky-100 pb-3">
                  <div>
                    <span class="text-xs font-bold text-sky-600 uppercase tracking-wider block">Langkah 4 dari 4</span>
                    <h4 class="text-neutral-800 text-sm sm:text-base font-bold">Ringkasan Verifikasi & Output Matching</h4>
                  </div>
                  <span id="overallBadge" class="self-start sm:self-auto px-3 py-1 text-xs font-bold rounded-full <?= $is_kyc_verified ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-200' ?> shrink-0">
                    <?= $is_kyc_verified ? 'Terverifikasi ✓' : 'Belum Terverifikasi' ?>
                  </span>
                </div>

                <!-- Side-by-Side Visual Comparison Box -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 sm:p-5">
                  <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                      <div class="w-7 h-7 rounded-lg bg-sky-500 text-white flex items-center justify-center text-xs font-bold">
                        <i class="fa fa-picture-o"></i>
                      </div>
                      <h6 class="text-xs sm:text-sm font-bold text-neutral-800">Preview Perbandingan KTP & Foto Wajah</h6>
                    </div>
                    <span class="text-[11px] font-bold text-sky-700 bg-sky-100 px-2.5 py-0.5 rounded-full">Visual Matching</span>
                  </div>
                  
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- KTP Preview Box -->
                    <div class="bg-white rounded-xl p-3 border border-slate-200 shadow-xs flex flex-col items-center">
                      <span class="text-[11px] font-bold text-neutral-500 uppercase tracking-wider mb-2 self-start flex items-center gap-1.5">
                        <i class="fa fa-id-card-o text-sky-500"></i> Foto KTP (Langkah 2)
                      </span>
                      <div class="w-full h-44 sm:h-48 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center p-1 relative">
                        <img id="step4KtpImg" <?= !empty($ktp_img_url) ? 'src="' . htmlspecialchars($ktp_img_url) . '"' : '' ?> alt="Preview KTP" class="<?= !empty($ktp_img_url) ? '' : 'hidden' ?> w-full h-full object-contain" style="<?= !empty($ktp_img_url) ? 'display:block;' : 'display:none;' ?>">
                        <div id="step4KtpEmpty" class="<?= !empty($ktp_img_url) ? 'hidden' : 'flex' ?> flex-col items-center justify-center text-slate-400 text-xs gap-1.5" style="<?= !empty($ktp_img_url) ? 'display:none;' : 'display:flex;' ?>">
                          <i class="fa fa-id-card-o text-2xl opacity-50"></i>
                          <span>Belum ada foto KTP</span>
                        </div>
                      </div>
                    </div>

                    <!-- Selfie Preview Box -->
                    <div class="bg-white rounded-xl p-3 border border-slate-200 shadow-xs flex flex-col items-center">
                      <span class="text-[11px] font-bold text-neutral-500 uppercase tracking-wider mb-2 self-start flex items-center gap-1.5">
                        <i class="fa fa-camera text-sky-500"></i> Foto Wajah Selfie (Langkah 3)
                      </span>
                      <div class="w-full h-44 sm:h-48 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center p-1 relative">
                        <img id="step4SelfieImg" <?= !empty($selfie_img_url) ? 'src="' . htmlspecialchars($selfie_img_url) . '"' : '' ?> alt="Preview Selfie" class="<?= !empty($selfie_img_url) ? '' : 'hidden' ?> w-full h-full object-cover rounded-md" style="<?= !empty($selfie_img_url) ? 'display:block;' : 'display:none;' ?>">
                        <div id="step4SelfieEmpty" class="<?= !empty($selfie_img_url) ? 'hidden' : 'flex' ?> flex-col items-center justify-center text-slate-400 text-xs gap-1.5" style="<?= !empty($selfie_img_url) ? 'display:none;' : 'display:flex;' ?>">
                          <i class="fa fa-user-circle-o text-2xl opacity-50"></i>
                          <span>Belum ada foto wajah</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Verification Action Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-sky-50/50 p-4 rounded-2xl border border-sky-100">
                  <div>
                    <h5 class="text-neutral-800 text-xs sm:text-sm font-bold">Proses Verifikasi AI & OCR</h5>
                    <p class="text-neutral-500 text-[11px] sm:text-xs">Klik tombol di kanan untuk memulai pemeriksaan kesesuaian NIK & Wajah.</p>
                    <p class="text-neutral-400 text-[10px] sm:text-[11px] mt-1 flex items-start gap-1.5">
                      <i class="fa fa-lock text-sky-500 mt-0.5"></i>
                      <span>Foto KTP<?= !empty($face_ai_enabled) ? ' dan foto wajah' : '' ?> Anda diproses oleh layanan AI pihak ketiga (OpenAI) khusus untuk verifikasi identitas.</span>
                    </p>
                  </div>
                  <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                    <button type="button" id="verifyBtn" <?= $is_kyc_verified ? '' : 'disabled' ?> class="flex-1 sm:flex-initial h-11 px-4 sm:px-6 rounded-xl text-xs font-bold <?= $is_kyc_verified ? 'text-white' : 'text-zinc-600 cursor-not-allowed' ?> flex items-center justify-center gap-2 shadow-xs transition cursor-pointer" style="<?= $is_kyc_verified ? 'background:linear-gradient(90deg,#53D0FF 0%,#01A7E6 100%)' : 'background:linear-gradient(90deg,#FCFCFC 0%,#E0E0E0 100%)' ?>">
                      <i class="fa <?= $is_kyc_verified ? 'fa-check-circle' : 'fa-shield' ?>"></i> <span><?= $is_kyc_verified ? 'Terverifikasi ✓' : 'Verifikasi Sekarang' ?></span>
                    </button>
                    <button type="button" id="manualPassBtn" class="h-11 px-3 sm:px-4 rounded-xl text-xs font-bold text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-300 flex items-center justify-center gap-1.5 transition active:scale-95 cursor-pointer" title="Luluskan Verifikasi jika fisik KTP sudah usang / pudar / rusak">
                      <i class="fa fa-id-card-o"></i> <span>KTP Usang (Luluskan Manual)</span>
                    </button>
                    <button type="button" id="resetBtn" class="h-11 px-3 sm:px-4 rounded-xl text-xs font-bold text-neutral-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 flex items-center justify-center gap-1.5 transition active:scale-95 cursor-pointer" title="Reset Data Validasi">
                      <i class="fa fa-undo"></i> <span>Reset Validasi</span>
                    </button>
                  </div>
                </div>

                <!-- 4 Checks Grid -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
                  <div class="border border-slate-200 rounded-xl p-2.5 sm:p-3 bg-slate-50/50 flex flex-col justify-between">
                    <div class="flex items-center gap-2 mb-1.5">
                      <div id="checkNikIcon" class="w-5 h-5 sm:w-6 sm:h-6 rounded-full <?= $is_kyc_verified ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?> flex items-center justify-center text-xs font-bold shrink-0">
                        <?= $is_kyc_verified ? '✓' : '?' ?>
                      </div>
                      <strong class="text-[11px] sm:text-xs text-neutral-700 truncate">NIK Format</strong>
                    </div>
                    <p id="checkNikText" class="text-[10px] sm:text-[11px] text-neutral-500 leading-tight">
                      <?= $is_kyc_verified ? 'NIK memiliki 16 digit valid.' : 'Belum diperiksa.' ?>
                    </p>
                  </div>

                  <div class="border border-slate-200 rounded-xl p-2.5 sm:p-3 bg-slate-50/50 flex flex-col justify-between">
                    <div class="flex items-center gap-2 mb-1.5">
                      <div id="checkOcrIcon" class="w-5 h-5 sm:w-6 sm:h-6 rounded-full <?= $is_kyc_verified ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?> flex items-center justify-center text-xs font-bold shrink-0">
                        <?= $is_kyc_verified ? '✓' : '?' ?>
                      </div>
                      <strong class="text-[11px] sm:text-xs text-neutral-700 truncate">NIK OCR Match</strong>
                    </div>
                    <p id="checkOcrText" class="text-[10px] sm:text-[11px] text-neutral-500 leading-tight">
                      <?= $is_kyc_verified ? 'NIK sesuai data KTP.' : 'Belum diperiksa.' ?>
                    </p>
                  </div>

                  <div class="border border-slate-200 rounded-xl p-2.5 sm:p-3 bg-slate-50/50 flex flex-col justify-between">
                    <div class="flex items-center gap-2 mb-1.5">
                      <div id="checkKtpFaceIcon" class="w-5 h-5 sm:w-6 sm:h-6 rounded-full <?= $is_kyc_verified ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?> flex items-center justify-center text-xs font-bold shrink-0">
                        <?= $is_kyc_verified ? '✓' : '?' ?>
                      </div>
                      <strong class="text-[11px] sm:text-xs text-neutral-700 truncate">Face pada KTP</strong>
                    </div>
                    <p id="checkKtpFaceText" class="text-[10px] sm:text-[11px] text-neutral-500 leading-tight">
                      <?= $is_kyc_verified ? 'Wajah KTP terverifikasi.' : 'Belum diperiksa.' ?>
                    </p>
                  </div>

                  <div class="border border-slate-200 rounded-xl p-2.5 sm:p-3 bg-slate-50/50 flex flex-col justify-between">
                    <div class="flex items-center gap-2 mb-1.5">
                      <div id="checkSelfieIcon" class="w-5 h-5 sm:w-6 sm:h-6 rounded-full <?= $is_kyc_verified ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?> flex items-center justify-center text-xs font-bold shrink-0">
                        <?= $is_kyc_verified ? '✓' : '?' ?>
                      </div>
                      <strong class="text-[11px] sm:text-xs text-neutral-700 truncate">Face Selfie</strong>
                    </div>
                    <p id="checkSelfieText" class="text-[10px] sm:text-[11px] text-neutral-500 leading-tight">
                      <?= $is_kyc_verified ? 'Wajah selfie terverifikasi.' : 'Belum diperiksa.' ?>
                    </p>
                  </div>
                </div>

                <!-- Result summary pills -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                  <div class="border border-slate-200 rounded-xl p-2 sm:p-2.5 bg-slate-50">
                    <span class="text-[9px] sm:text-[10px] text-neutral-400 font-bold uppercase block truncate">NIK Input</span>
                    <span id="resultNikInput" class="text-xs font-bold text-neutral-800 break-all"><?= htmlspecialchars($user->nip ?: '-') ?></span>
                  </div>
                  <div class="border border-slate-200 rounded-xl p-2 sm:p-2.5 bg-slate-50">
                    <span class="text-[9px] sm:text-[10px] text-neutral-400 font-bold uppercase block truncate">NIK OCR</span>
                    <span id="resultNikOcr" class="text-xs font-bold text-neutral-800 break-all"><?= htmlspecialchars($user->ktp_ocr_nik ?: $user->nip ?: '-') ?></span>
                  </div>
                  <div class="border border-slate-200 rounded-xl p-2 sm:p-2.5 bg-slate-50">
                    <span class="text-[9px] sm:text-[10px] text-neutral-400 font-bold uppercase block truncate">Face Distance</span>
                    <span id="resultDistance" class="text-xs font-bold text-neutral-800"><?= !empty($user->kyc_score) ? number_format((float)$user->kyc_score, 4) : '-' ?></span>
                  </div>
                  <div class="border border-slate-200 rounded-xl p-2 sm:p-2.5 bg-slate-50">
                    <span class="text-[9px] sm:text-[10px] text-neutral-400 font-bold uppercase block truncate">Face Match</span>
                    <span id="resultFaceMatch" class="text-xs font-bold text-neutral-800"><?= $is_kyc_verified ? 'MATCH' : '-' ?></span>
                  </div>
                </div>

                <!-- Pencocokan Wajah (AI / face-api) -->
                <div id="faceSummary" class="hidden border border-sky-100 rounded-2xl p-3 sm:p-4 bg-sky-50/30 space-y-2" style="display:none;">
                  <div class="flex items-center justify-between gap-2">
                    <h6 class="text-xs sm:text-sm font-bold text-neutral-800 flex items-center gap-1.5">
                      <i class="fa fa-user-circle-o text-sky-500"></i> Pencocokan Wajah
                    </h6>
                    <span id="faceSumBadge" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 shrink-0">-</span>
                  </div>
                  <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <div class="rounded-xl bg-white border border-sky-100 px-3 py-2 min-w-0">
                      <span class="text-[10px] font-bold uppercase tracking-wide text-neutral-400 block">Sumber</span>
                      <span id="faceSumSource" class="text-xs font-bold text-neutral-800 block truncate">-</span>
                    </div>
                    <div class="rounded-xl bg-white border border-sky-100 px-3 py-2 min-w-0">
                      <span class="text-[10px] font-bold uppercase tracking-wide text-neutral-400 block">Hasil AI</span>
                      <span id="faceSumResult" class="text-xs font-bold text-neutral-800 block truncate">-</span>
                    </div>
                    <div class="rounded-xl bg-white border border-sky-100 px-3 py-2 min-w-0">
                      <span class="text-[10px] font-bold uppercase tracking-wide text-neutral-400 block">Keaslian Selfie</span>
                      <span id="faceSumLive" class="text-xs font-bold text-neutral-800 block truncate">-</span>
                    </div>
                    <div class="rounded-xl bg-white border border-sky-100 px-3 py-2 min-w-0">
                      <span class="text-[10px] font-bold uppercase tracking-wide text-neutral-400 block">Keyakinan</span>
                      <span id="faceSumConfidence" class="text-xs font-bold text-neutral-800 block truncate">-</span>
                    </div>
                  </div>
                  <p id="faceSumReason" class="text-[11px] text-neutral-500 leading-relaxed break-words"></p>
                  <?php if (ENVIRONMENT === 'development'): ?>
                  <details id="faceDebugWrap" class="hidden" style="display:none;">
                    <summary class="text-[11px] text-neutral-400 cursor-pointer select-none">Detail teknis (development)</summary>
                    <div id="faceDebugText" class="mt-2 p-3 bg-slate-900 text-sky-200 font-mono text-[11px] rounded-xl overflow-auto max-h-36 whitespace-pre-wrap"></div>
                  </details>
                  <?php endif; ?>
                </div>

                <!-- Final Result Alert -->
                <div id="finalResult" class="<?= $is_kyc_verified ? '' : 'hidden' ?> p-3.5 sm:p-4 rounded-xl border text-xs font-bold leading-relaxed bg-emerald-50 border-emerald-300 text-emerald-800" style="<?= $is_kyc_verified ? 'display:block;' : '' ?>">
                  <h6 id="finalTitle" class="font-bold text-xs sm:text-sm mb-1">
                    <?= $is_kyc_verified ? 'VERIFIKASI BERHASIL' : '-' ?>
                  </h6>
                  <p id="finalMessage" class="text-[11px] sm:text-xs font-normal text-inherit opacity-90 break-words">
                    <?= $is_kyc_verified ? 'Data identitas NIK dan foto wajah Anda telah terverifikasi dan tersimpan' . (!empty($user->kyc_verified_at) ? ' pada ' . date('d M Y H:i', strtotime($user->kyc_verified_at)) . ' WIB' : '') . '. Anda dapat langsung melanjutkan ke ujian assessment tanpa perlu validasi ulang.' : '-' ?>
                  </p>
                  <div id="manualPassCallout" class="hidden mt-3 pt-3 border-t border-red-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="text-[11px] text-red-800 font-normal">
                      <i class="fa fa-info-circle text-amber-500 mr-1"></i> Fisik KTP Anda sudah usang, pudar, atau rusak sehingga sulit dibaca oleh sistem AI?
                    </div>
                    <button type="button" id="btnCalloutManualPass" class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-amber-900 bg-amber-200 hover:bg-amber-300 border border-amber-300 transition shadow-2xs cursor-pointer flex items-center justify-center gap-1.5 shrink-0">
                      <i class="fa fa-check-circle"></i> <span>Luluskan Verifikasi (KTP Usang)</span>
                    </button>
                  </div>
                </div>

                <!-- Step 4 Navigation Buttons -->
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 border-t border-gray-100">
                  <button type="button" @click="currentStep = 3" class="w-full sm:w-auto h-12 sm:h-14 px-6 rounded-xl sm:rounded-2xl text-zinc-600 text-xs font-bold transition-all shadow-sm hover:brightness-95 active:scale-98 flex items-center justify-center gap-2 cursor-pointer" style="background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);">
                    <i class="fa fa-arrow-left"></i>
                    <span>Kembali ke Foto Wajah</span>
                  </button>

                  <?php if ($this->session->userdata("position") == POSITION_PESERTA): ?>
                    <?php if (empty($user->birthDt)): ?>
                      <div class="flex items-center gap-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 px-4 py-2.5 rounded-xl">
                        <i class="fa fa-exclamation-circle text-amber-500 text-sm"></i>
                        <span>Tanggal Lahir belum diisi. Harap <button type="button" @click="currentStep = 1" class="font-bold underline text-amber-800 hover:text-amber-900 cursor-pointer">lengkapi Tanggal Lahir pada Langkah 1</button> agar dapat melanjutkan ke ujian.</span>
                      </div>
                    <?php elseif (!empty($user->classNm)): ?>
                      <button
                          type="button"
                          id="btNext"
                          data-class="<?php echo $user->classID ?>"
                          data-rule="<?php echo htmlentities(str_replace("[unker]", $user->unker, str_replace("[jabatan]", $user->jabatan, str_replace("[nip]", $user->nip, str_replace("[nama]",$user->employee_name, $user->agreement))))) ?>"
                          data-agrmnt="<?php echo $user->agrmntID ?>"
                          data-exam="<?php echo $user->examID ?>"
                          class="btn-next-assessment w-full sm:w-auto h-12 sm:h-14 px-6 justify-center">

                          <span class="fa fa-check-circle"></span>
                          <span>Data Sudah Benar, Lanjutkan</span>

                      </button>
                    <?php else: ?>
                      <div class="text-xs text-neutral-500 bg-neutral-100 px-4 py-2.5 rounded-xl">
                        <span>Jadwal ujian / kelas belum ditentukan.</span>
                      </div>
                    <?php endif; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <?php endif; ?>

          </form>
        </div>
      </div>
    </div>
  </main>

  <?php if ($user->Position == 'Peserta') : ?>
  <!-- Modal Konfirmasi Luluskan Verifikasi Manual (KTP Usang) -->
  <div id="manualPassModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs hidden">
    <div class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl max-w-md w-full p-5 sm:p-7 border border-slate-100 transform transition-all animate-in fade-in zoom-in duration-200">
      <div class="flex items-center gap-3.5 mb-4">
        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl shrink-0">
          <i class="fa fa-id-card-o"></i>
        </div>
        <div>
          <h4 class="text-base sm:text-lg font-bold text-neutral-800 leading-tight">Luluskan Verifikasi (KTP Usang)</h4>
          <p class="text-xs text-neutral-400">Persetujuan Khusus KTP Pudar / Aus</p>
        </div>
      </div>

      <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 sm:p-4 text-xs text-amber-900 mb-5 leading-relaxed space-y-2.5">
        <p class="font-bold"><i class="fa fa-info-circle mr-1"></i> Informasi Kebijakan:</p>
        <p>Opsi ini digunakan khusus jika fisik KTP Anda <strong>sudah usang, pudar, buram, atau terkelupas</strong> sehingga NIK atau foto wajah tidak dapat dideteksi secara otomatis oleh sistem AI.</p>
        <div class="bg-white/80 p-2.5 rounded-lg border border-amber-200 space-y-1 text-[11px]">
          <p>✓ NIK Input: <strong id="manualPassNikLabel" class="font-mono text-sky-900">-</strong></p>
          <p>✓ Foto KTP dan foto selfie wajah Anda tetap disimpan ke sistem sebagai arsip peninjauan pengawas ujian.</p>
        </div>
        <p class="text-[11px] text-amber-800 font-semibold">Dengan menyetujui, Anda menyatakan bahwa foto KTP dan foto wajah yang diunggah adalah sah milik Anda.</p>
      </div>

      <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5">
        <button type="button" id="btnCancelManualPass" class="w-full sm:w-auto h-11 px-5 rounded-xl text-xs font-bold text-neutral-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition active:scale-95 cursor-pointer" style="background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);">
          Batal
        </button>
        <button type="button" id="btnConfirmManualPass" class="w-full sm:w-auto h-11 px-6 rounded-xl text-xs font-bold text-white transition shadow-xs active:scale-95 flex items-center justify-center gap-2 cursor-pointer" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">
          <i class="fa fa-check"></i> <span>Ya, Luluskan Verifikasi</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Reset Validasi Identitas -->
  <div id="resetValidationModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs hidden">
    <div class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl max-w-md w-full p-5 sm:p-7 border border-slate-100 transform transition-all animate-in fade-in zoom-in duration-200">
      <div class="flex items-center gap-3.5 mb-4">
        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl shrink-0">
          <i class="fa fa-exclamation-triangle"></i>
        </div>
        <div>
          <h4 class="text-base sm:text-lg font-bold text-neutral-800 leading-tight">Konfirmasi Reset Validasi</h4>
          <p class="text-xs text-neutral-400">Peringatan Penghapusan Data Validasi</p>
        </div>
      </div>

      <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 sm:p-4 text-xs text-amber-900 mb-5 leading-relaxed space-y-2">
        <p class="font-bold"><i class="fa fa-warning mr-1"></i> Perhatian:</p>
        <p>Apakah Anda yakin ingin mereset data validasi identitas?</p>
        <p class="text-amber-800">Setelah direset, <strong>foto KTP, foto selfie wajah, dan status verifikasi yang tersimpan akan dihapus</strong>. Anda harus mengunggah ulang KTP dan memverifikasi wajah dari awal untuk dapat mengikuti ujian.</p>
      </div>

      <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5">
        <button type="button" id="btnCancelReset" class="w-full sm:w-auto h-11 px-5 rounded-xl text-xs font-bold text-neutral-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition active:scale-95 cursor-pointer" style="background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);">
          Batal
        </button>
        <button type="button" id="btnConfirmReset" class="w-full sm:w-auto h-11 px-6 rounded-xl text-xs font-bold text-white bg-rose-500 hover:bg-rose-600 transition shadow-xs active:scale-95 flex items-center justify-center gap-2 cursor-pointer">
          <i class="fa fa-trash"></i> <span>Ya, Reset Validasi</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Modal Wajib Izin Akses Kamera (Muncul Berulang sampai Kamera Diizinkan) -->
  <div id="cameraPermissionModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-xs hidden">
    <div id="cameraPermissionCard" class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl max-w-md w-full p-5 sm:p-7 border border-sky-100 transform transition-all animate-in fade-in zoom-in duration-200">
      <div class="flex items-start justify-between gap-3 mb-4">
        <div class="flex items-center gap-3.5">
          <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa fa-video-camera"></i>
          </div>
          <div>
            <h4 class="text-base sm:text-lg font-bold text-neutral-800 leading-tight">Izin Akses Kamera Diperlukan</h4>
            <p class="text-xs text-neutral-400">Langkah 3 — Foto Selfie Wajah Peserta</p>
          </div>
        </div>
        <span id="cameraPermAttemptBadge" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300 shrink-0">
          Wajib Aktif
        </span>
      </div>

      <div id="cameraPermErrorBox" class="bg-rose-50 border border-rose-200 rounded-xl p-3 text-xs text-rose-800 mb-3.5 font-medium leading-relaxed">
        Akses kamera belum disetujui atau tidak sengaja tertutup. Harap izinkan kamera agar dapat mengambil foto wajah.
      </div>

      <div class="bg-sky-50/80 border border-sky-200 rounded-xl p-3.5 text-xs text-slate-700 mb-5 leading-relaxed space-y-2">
        <p class="font-bold text-sky-900"><i class="fa fa-hand-pointer-o mr-1 text-sky-600"></i> Cara Mengizinkan Kamera:</p>
        <ol class="list-decimal pl-4 space-y-1.5 text-[11px] sm:text-xs">
          <li>Jika muncul popup izin di <strong>pojok kiri atas browser</strong>, klik tombol <strong>"Allow"</strong> atau <strong>"Izinkan"</strong>.</li>
          <li>Jika tidak sengaja kepencet <em>Block / Silang (X)</em>, klik ikon <strong>Gembok / Pengaturan (🔒)</strong> di sebelah kiri alamat website (URL bar atas), lalu ubah <strong>Camera / Kamera</strong> menjadi <strong>Allow / Izinkan</strong>.</li>
          <li>Setelah itu, klik tombol <strong>"Minta Izin & Buka Kamera Lagi"</strong> di bawah ini.</li>
        </ol>
      </div>

      <div class="flex flex-col gap-2.5">
        <button type="button" id="btnRetryCameraPermission" class="w-full h-12 px-5 rounded-xl text-xs sm:text-sm font-bold text-white transition shadow-md hover:brightness-105 active:scale-98 flex items-center justify-center gap-2 cursor-pointer" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">
          <i class="fa fa-video-camera"></i> <span>Minta Izin & Buka Kamera Lagi</span>
        </button>
        <button type="button" id="btnReloadForCamera" class="w-full h-11 px-4 rounded-xl text-xs font-bold text-neutral-700 border border-slate-200 transition hover:brightness-95 active:scale-98 flex items-center justify-center gap-2 cursor-pointer" style="background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);">
          <i class="fa fa-refresh"></i> <span>Muat Ulang Halaman (Munculkan Popup Browser)</span>
        </button>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- FOOTER -->
  <?php include "includes/footer3.php" ?>
  <div class="bootstrap-stuff">
    <?php include "includes/class/popup_rule.php"; ?>
  </div>
</body>

</html>
<?php if ($user->countdown != "") { ?>
  <script type="text/javascript">
    var seconds2 = <?php echo $user->countdown ?>;
  </script>
<?php } ?>
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/profile.js?t=<?php echo time() ?>"></script>
<?php if ($user->Position == 'Peserta') : ?>
<script type="module">
  import {
    FaceDetector,
    FilesetResolver
  } from "<?= base_url() ?>models/mediapipe/vision_bundle.mjs";

  const MODEL_URL = "<?= base_url() ?>models/face-api";
  const MEDIAPIPE_MODEL_PATH = "<?= base_url() ?>models/mediapipe/blaze_face_short_range.tflite";
  const OCR_VERSION = "Tesseract.js 5";
  const SHOW_OCR_DEBUG = <?= (ENVIRONMENT === 'development') ? 'true' : 'false' ?>;
  const AI_TIMEOUT_MS = 35000;
  // Pencocokan wajah: false = face-api (default), true = OpenAI (atur openai_face_enabled di config/openai.php)
  const FACE_AI_ENABLED = <?= !empty($face_ai_enabled) ? 'true' : 'false' ?>;
  const CONFIDENCE_LABEL = { high: "Tinggi", medium: "Sedang", low: "Rendah" };
  const FALLBACK_LABEL = {
    disabled: "AI belum diaktifkan",
    rate_limited: "batas pembacaan AI tercapai",
    error: "layanan AI tidak tersedia",
    network: "koneksi ke layanan AI gagal",
    no_selfie: "selfie belum tersedia"
  };
  const MEDIAPIPE_VERSION = "0.10.35";
  const FACE_MISSING_DELAY = 500;
  const MIN_DETECTION_CONFIDENCE = 0.20;
  const FACE_MATCH_THRESHOLD = 0.70;

  const state = {
    stream: null,
    ktpFile: null,
    ktpImage: null,
    selfieBlob: null,
    selfieDataUrl: null,
    savedKtpUrl: <?= json_encode($ktp_img_url) ?>,
    savedSelfieUrl: <?= json_encode($selfie_img_url) ?>,
    kycMeta: <?= json_encode(!empty($kyc_meta) ? $kyc_meta : null) ?>,
    ktpDescriptor: null,
    selfieDescriptor: null,
    ocrText: "",
    ocrNik: "<?= !empty($user->ktp_ocr_nik) ? htmlspecialchars($user->ktp_ocr_nik) : (!empty($user->nip) ? htmlspecialchars($user->nip) : '') ?>",
    ocrRawNik: null,
    ocrCorrected: false,
    ocrCandidates: [],
    ocrSource: null,          // 'openai' | 'tesseract' | null
    aiIsKtp: null,
    aiConfidence: null,
    aiNote: "",
    aiFallbackReason: null,
    ocrElapsedMs: null,
    faceSource: null,         // 'openai' | 'faceapi' | null
    faceAi: null,             // respons home/face_match_ai (status ok)
    faceFallbackReason: null,
    processingKtp: false,
    ocrWorker: null,
    ocrReady: false,
    mediaPipeImageDetector: null,
    mediaPipeVideoDetector: null,
    mediaPipeReady: false,
    faceApiReady: false,
    lastVideoTime: -1,
    faceMissingSince: null,
    cameraLoopRunning: false,
    isVerified: <?= ($is_kyc_verified || (!empty($user->bypass) && $user->bypass == 1)) ? 'true' : 'false' ?>
  };

  const $ = (id) => document.getElementById(id);

  function hasValidImgSrc(el) {
    if (!el || el.classList.contains("hidden") || el.style.display === "none") return false;
    const raw = (el.getAttribute("src") || "").trim();
    return raw.length > 5 && raw !== window.location.href;
  }

  const ktpInput = $("ktpValidationInput");
  const dropzone = $("dropzone");
  const uploadEmpty = $("uploadEmpty");
  const ktpPreview = $("ktpPreview");
  const nikInput = $("nikInput");
  const video = $("profileCameraVideo");
  const selfieCanvas = $("profileCameraCanvas");
  const faceOverlay = $("faceOverlay");
  const faceOverlayCtx = faceOverlay ? faceOverlay.getContext("2d") : null;
  const form = document.querySelector('form[action*="save_profile"]');
  const btnNext = $("btNext");

  window.syncStep4Previews = function() {
    const ktp4Img = $("step4KtpImg");
    const ktp4Empty = $("step4KtpEmpty");
    const selfie4Img = $("step4SelfieImg");
    const selfie4Empty = $("step4SelfieEmpty");

    let ktpSrc = "";
    if (state.ktpImage && state.ktpImage.src) {
      ktpSrc = state.ktpImage.src;
    } else if (hasValidImgSrc(ktpPreview)) {
      ktpSrc = ktpPreview.getAttribute("src");
    } else if (state.savedKtpUrl) {
      ktpSrc = state.savedKtpUrl;
    }

    if (ktp4Img) {
      if (ktpSrc) {
        ktp4Img.src = ktpSrc;
        ktp4Img.classList.remove("hidden");
        ktp4Img.style.display = "block";
        if (ktp4Empty) {
          ktp4Empty.classList.add("hidden");
          ktp4Empty.style.display = "none";
        }
      } else {
        ktp4Img.removeAttribute("src");
        ktp4Img.classList.add("hidden");
        ktp4Img.style.display = "none";
        if (ktp4Empty) {
          ktp4Empty.classList.remove("hidden");
          ktp4Empty.style.display = "flex";
        }
      }
    }

    let selfieSrc = "";
    const savedSelfie = $("savedSelfieImg");
    if (state.selfieDataUrl) {
      selfieSrc = state.selfieDataUrl;
    } else if (hasValidImgSrc(savedSelfie)) {
      selfieSrc = savedSelfie.getAttribute("src");
    } else if (selfieCanvas && selfieCanvas.toDataURL && selfieCanvas.width > 1 && !selfieCanvas.classList.contains("hidden")) {
      selfieSrc = selfieCanvas.toDataURL("image/jpeg", 0.92);
    } else if (state.savedSelfieUrl) {
      selfieSrc = state.savedSelfieUrl;
    }

    if (selfie4Img) {
      if (selfieSrc) {
        selfie4Img.src = selfieSrc;
        selfie4Img.classList.remove("hidden");
        selfie4Img.style.display = "block";
        if (selfie4Empty) {
          selfie4Empty.classList.add("hidden");
          selfie4Empty.style.display = "none";
        }
      } else {
        selfie4Img.removeAttribute("src");
        selfie4Img.classList.add("hidden");
        selfie4Img.style.display = "none";
        if (selfie4Empty) {
          selfie4Empty.classList.remove("hidden");
          selfie4Empty.style.display = "flex";
        }
      }
    }
  };

  window.validateStep1 = function() {
    const nikVal = normalizeDigits(nikInput ? nikInput.value : "");
    if (!/^\d{16}$/.test(nikVal)) {
      alert("NIP / NIK wajib diisi dengan 16 digit angka yang valid sesuai KTP.");
      if (nikInput) {
        nikInput.scrollIntoView({ behavior: "smooth", block: "center" });
        nikInput.focus();
      }
      return false;
    }

    const nameInput = document.querySelector('input[name="name"]');
    if (nameInput && nameInput.value.trim() === "") {
      alert("Nama Peserta wajib diisi.");
      nameInput.focus();
      return false;
    }

    let dynValid = true;
    document.querySelectorAll(".dynamic-input").forEach(field => {
      if (field.dataset.dynamicRequired == "1" && field.value.trim() == "") {
        dynValid = false;
        field.classList.add("border-red-500", "ring-2", "ring-red-300");
      } else {
        field.classList.remove("border-red-500", "ring-2", "ring-red-300");
      }
    });

    if (!dynValid) {
      alert("Harap lengkapi seluruh kolom Data Tambahan yang wajib diisi (*).");
      return false;
    }

    const step2NikBadge = $("step2NikBadge");
    if (step2NikBadge) {
      step2NikBadge.textContent = nikVal;
    }

    return true;
  };

  window.validateAndAdvanceStep1 = function(targetStep) {
    if (!window.validateStep1()) return false;
    // Asynchronously auto-save Step 1 profile form to server
    try {
      const formEl = document.querySelector('form[action*="save_profile"]');
      if (formEl) {
        const formData = new FormData(formEl);
        fetch("<?= base_url() ?>home/save_profile_ajax", {
          method: "POST",
          body: formData
        }).then(res => res.json()).then(data => {
          console.log("Auto-save profile response:", data);
        }).catch(err => {
          console.warn("Auto-save profile warning:", err);
        });
      }
    } catch (e) {
      console.warn("Auto-save exception:", e);
    }
    return true;
  };

  window.validateStep2 = function() {
    const hasKtp = !!(
      state.ktpFile ||
      (state.ktpImage && state.ktpImage.src) ||
      hasValidImgSrc(ktpPreview) ||
      state.isVerified ||
      state.savedKtpUrl
    );

    if (!hasKtp) {
      alert("Harap upload foto KTP bagian depan terlebih dahulu pada Langkah 2.");
      return false;
    }
    return true;
  };

  window.validateStep3 = function() {
    const savedSelfie = document.getElementById("savedSelfieImg");
    const hasSelfie = !!(
      state.selfieBlob ||
      state.selfieDataUrl ||
      (selfieCanvas && selfieCanvas.width > 1 && !selfieCanvas.classList.contains("hidden")) ||
      hasValidImgSrc(savedSelfie) ||
      state.isVerified ||
      state.savedSelfieUrl
    );

    if (!hasSelfie) {
      alert("Harap ambil foto wajah (selfie live) terlebih dahulu pada Langkah 3.");
      return false;
    }
    return true;
  };

  function setPrimaryBtn(btn, enabled) {
    if (!btn) return;
    btn.disabled = !enabled;
    if (enabled) {
      btn.style.background = "linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%)";
      btn.style.color = "#ffffff";
      btn.style.cursor = "pointer";
    } else {
      btn.style.background = "linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%)";
      btn.style.color = "#71717a";
      btn.style.cursor = "not-allowed";
    }
  }

  function setStatus(id, message, type = "") {
    const el = $(id);
    if (!el) return;
    el.textContent = message;
    let baseClass = "mt-3 p-3 rounded-xl text-xs font-medium ";
    if (type === "success") {
      el.className = baseClass + "bg-emerald-50 border border-emerald-300 text-emerald-800";
    } else if (type === "error") {
      el.className = baseClass + "bg-red-50 border border-red-300 text-red-800";
    } else if (type === "warning") {
      el.className = baseClass + "bg-amber-50 border border-amber-300 text-amber-800";
    } else {
      el.className = baseClass + "bg-slate-50 border border-slate-200 text-slate-600";
    }
  }

  function setCheck(prefix, ok, text) {
    const iconEl = $(prefix + "Icon");
    const textEl = $(prefix + "Text");
    if (iconEl) {
      iconEl.textContent = ok ? "✓" : "×";
      iconEl.style.background = ok ? "#dcfce7" : "#fee2e2";
      iconEl.style.color = ok ? "#166534" : "#991b1b";
    }
    if (textEl) {
      textEl.textContent = text;
    }
  }

  function normalizeDigits(value) {
    return (value || "").replace(/\D/g, "");
  }

  function cleanOcrDigits(value) {
    return (value || "")
      .toUpperCase()
      .replace(/[|]/g, "1")
      .replace(/[IL]/g, "1")
      .replace(/O/g, "0")
      .replace(/Q/g, "0")
      .replace(/D/g, "0")
      .replace(/Z/g, "2")
      .replace(/S/g, "5")
      .replace(/G/g, "6")
      .replace(/B/g, "8")
      .replace(/[^0-9]/g, "");
  }

  function distance(a, b) {
    let sum = 0;
    const len = Math.min(a.length, b.length);
    for (let i = 0; i < len; i++) {
      const d = a[i] - b[i];
      sum += d * d;
    }
    return Math.sqrt(sum);
  }

  function boxFromPoly(poly) {
    if (!Array.isArray(poly) || poly.length < 4) return null;
    const xs = poly.map(p => Number(p[0]));
    const ys = poly.map(p => Number(p[1]));
    return {
      left: Math.min(...xs),
      top: Math.min(...ys),
      right: Math.max(...xs),
      bottom: Math.max(...ys),
      cx: (Math.min(...xs) + Math.max(...xs)) / 2,
      cy: (Math.min(...ys) + Math.max(...ys)) / 2,
      width: Math.max(...xs) - Math.min(...xs),
      height: Math.max(...ys) - Math.min(...ys)
    };
  }

  function createImageFromCanvas(canvas) {
    return new Promise((resolve, reject) => {
      const img = new Image();
      img.onload = () => resolve(img);
      img.onerror = reject;
      img.src = canvas.toDataURL("image/jpeg", 0.94);
    });
  }

  function makeFastOcrCanvas(img) {
    const rawW = img.naturalWidth || img.width;
    const rawH = img.naturalHeight || img.height;

    const sx = Math.floor(rawW * 0.195);
    const sy = Math.floor(rawH * 0.125);
    const sw = Math.floor(rawW * 0.525);
    const sh = Math.floor(rawH * 0.115);

    const targetScale = 2.0;
    const maxWidth = 1800;
    const scale = Math.min(targetScale, maxWidth / Math.max(1, sw));

    const canvas = document.createElement('canvas');
    canvas.width = Math.max(1000, Math.round(sw * scale));
    canvas.height = Math.max(200, Math.round(sh * scale));

    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    ctx.drawImage(img, sx, sy, sw, sh, 0, 0, canvas.width, canvas.height);

    const image = ctx.getImageData(0, 0, canvas.width, canvas.height);
    const d = image.data;
    for (let i = 0; i < d.length; i += 4) {
      const r = d[i];
      const g = d[i + 1];
      const b = d[i + 2];
      let gray = 0.299 * r + 0.587 * g + 0.114 * b;
      gray = (gray - 128) * 1.55 + 128;
      gray = Math.max(0, Math.min(255, gray));
      d[i] = gray;
      d[i + 1] = gray;
      d[i + 2] = gray;
    }
    ctx.putImageData(image, 0, 0);

    return canvas;
  }

  function makeLastNikDigitCanvas(img) {
    const rawW = img.naturalWidth || img.width;
    const rawH = img.naturalHeight || img.height;
    const sx = Math.floor(rawW * 0.195 + rawW * 0.525 * 0.88);
    const sy = Math.floor(rawH * 0.115);
    const sw = Math.max(12, Math.floor(rawW * 0.525 * 0.12));
    const sh = Math.floor(rawH * 0.135);
    const canvas = document.createElement('canvas');
    canvas.width = 240;
    canvas.height = 300;
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    ctx.fillStyle = '#fff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(img, sx, sy, sw, sh, 20, 10, 200, 280);
    return canvas;
  }

  function rankNikCandidates(text) {
    const candidates = [];
    const raw = String(text || '').toUpperCase();
    const normalized = cleanOcrDigits(raw);

    for (let i = 0; i <= normalized.length - 16; i++) {
      const nik = normalized.slice(i, i + 16);
      if (/^\d{16}$/.test(nik)) {
        candidates.push({ nik, score: 1.0, source: '16-digit-run' });
      }
    }

    const digitChunks = raw.match(/[0-9ILODQZSBG|]{3,}/g) || [];
    for (const chunk of digitChunks) {
      const digits = cleanOcrDigits(chunk);
      for (let i = 0; i <= digits.length - 16; i++) {
        const nik = digits.slice(i, i + 16);
        if (/^\d{16}$/.test(nik)) {
          candidates.push({ nik, score: 0.95, source: 'digit-chunk' });
        }
      }
    }

    const grouped = new Map();
    for (const item of candidates) {
      const current = grouped.get(item.nik) || {
        nik: item.nik,
        count: 0,
        score: 0,
        sources: new Set()
      };
      current.count++;
      current.score += item.score;
      current.sources.add(item.source);
      grouped.set(item.nik, current);
    }

    return [...grouped.values()]
      .map(x => ({
        nik: x.nik,
        count: x.count,
        averageScore: x.score / Math.max(1, x.count),
        bestScore: x.score,
        sources: [...x.sources]
      }))
      .sort((a, b) => {
        if (b.averageScore !== a.averageScore) return b.averageScore - a.averageScore;
        if (b.bestScore !== a.bestScore) return b.bestScore - a.bestScore;
        return b.count - a.count;
      });
  }

  function digitDistance(a, b) {
    const left = normalizeDigits(a);
    const right = normalizeDigits(b);
    if (left.length !== 16 || right.length !== 16) return Infinity;

    let diff = 0;
    for (let i = 0; i < 16; i++) {
      if (left[i] !== right[i]) diff++;
    }
    return diff;
  }

  function selectNikUsingUserInput(rawBest, ranked) {
    // Hasil OpenAI dipakai apa adanya: tidak ada koreksi 1 digit berdasarkan input peserta.
    if (state.ocrSource === "openai") {
      return { nik: rawBest || null, corrected: false, distance: null };
    }

    const inputNik = normalizeDigits(nikInput ? nikInput.value : "");

    if (!/^\d{16}$/.test(inputNik)) {
      return { nik: rawBest || null, corrected: false, distance: null };
    }

    const candidates = (ranked || [])
      .filter(x => /^\d{16}$/.test(x.nik))
      .map(x => ({ ...x, distance: digitDistance(x.nik, inputNik) }))
      .sort((a, b) => a.distance - b.distance || b.count - a.count || b.averageScore - a.averageScore);

    if (candidates.length && candidates[0].distance === 0) {
      return { nik: inputNik, corrected: false, distance: 0 };
    }

    const nearest = candidates[0];
    if (nearest && nearest.distance === 1) {
      return { nik: inputNik, corrected: true, distance: 1 };
    }

    return { nik: rawBest || null, corrected: false, distance: candidates.length ? candidates[0].distance : null };
  }

  function refreshNikSelectionFromInput() {
    if (state.ocrSource === "tesseract") {
      const selection = selectNikUsingUserInput(state.ocrRawNik, state.ocrCandidates);
      state.ocrNik = selection.nik;
      state.ocrCorrected = selection.corrected;
    }

    renderOcrSummary();

    if ($('resultNikOcr')) {
      $('resultNikOcr').textContent = state.ocrNik || '-';
    }

    if (state.ocrSource && !state.processingKtp) {
      showKtpReadingStatus();
    }

    updateVerifyButton();
  }

  function resetOcrState() {
    state.ocrText = "";
    state.ocrNik = null;
    state.ocrRawNik = null;
    state.ocrCorrected = false;
    state.ocrCandidates = [];
    state.ocrSource = null;
    state.aiIsKtp = null;
    state.aiConfidence = null;
    state.aiNote = "";
    state.aiFallbackReason = null;
    state.ocrElapsedMs = null;
  }

  function toggleEl(id, show, display = "block") {
    const el = $(id);
    if (!el) return;
    el.classList.toggle("hidden", !show);
    el.style.display = show ? display : "none";
  }

  // Kartu ringkasan untuk peserta + detail mentah (khusus development).
  function renderOcrSummary() {
    if (!state.ocrSource) {
      toggleEl("ocrSummary", false);
      toggleEl("ocrSumNote", false);
      toggleEl("ocrDebugWrap", false);
      if ($("ocrText")) $("ocrText").textContent = "";
      return;
    }

    const isAi = state.ocrSource === "openai";
    toggleEl("ocrSummary", true, "grid");
    if ($("ocrSumSource")) $("ocrSumSource").textContent = isAi ? "AI (OpenAI)" : "OCR lokal";
    if ($("ocrSumNik")) {
      $("ocrSumNik").textContent = state.ocrNik
        || (isAi && state.aiIsKtp === false ? "Bukan foto KTP" : "Tidak terbaca");
    }
    if ($("ocrSumConfidence")) {
      $("ocrSumConfidence").textContent = isAi
        ? (CONFIDENCE_LABEL[state.aiConfidence] || "-")
        : (state.ocrCorrected ? "Dikoreksi 1 digit" : "-");
    }
    if ($("ocrSumTime")) {
      $("ocrSumTime").textContent = (state.ocrElapsedMs !== null && state.ocrElapsedMs !== undefined)
        ? `${(state.ocrElapsedMs / 1000).toFixed(1)} detik`
        : "-";
    }

    let note = "";
    if (isAi) {
      note = state.aiNote || "";
    } else if (state.aiFallbackReason) {
      note = `AI tidak dipakai (${FALLBACK_LABEL[state.aiFallbackReason] || state.aiFallbackReason}), NIK dibaca dengan OCR lokal di browser.`;
    }
    if ($("ocrSumNote")) $("ocrSumNote").textContent = note;
    toggleEl("ocrSumNote", !!note);

    if (SHOW_OCR_DEBUG && $("ocrText")) {
      let debug = "";
      if (isAi) {
        debug = `SUMBER: OpenAI\n${state.ocrText}`;
      } else {
        const correctionNote = state.ocrCorrected
          ? `\n\nAUTO-CORRECTION: OCR = ${state.ocrRawNik}, NIK input = ${state.ocrNik}. Selisih tepat 1 digit.`
          : '';
        debug =
          `SUMBER: Tesseract${state.aiFallbackReason ? ` (fallback: ${state.aiFallbackReason})` : ''}\n\n` +
          (state.ocrNik ? `Kandidat NIK terbaik: ${state.ocrNik}\n\n` : 'Kandidat NIK terbaik: tidak ditemukan.\n\n') +
          'Kandidat lain:\n' +
          ((state.ocrCandidates || []).length
            ? state.ocrCandidates.slice(0, 10)
                .map(x => `${x.nik} | count=${x.count} | avg=${x.averageScore.toFixed(3)} | best=${x.bestScore.toFixed(3)} | ${x.sources.join(', ')}`)
                .join('\n')
            : '(tidak ada)') +
          `\n\n----- RAW TESSERACT OCR -----\n${state.ocrText}${correctionNote}`;
      }
      $("ocrText").textContent = debug;
      toggleEl("ocrDebugWrap", true);
    }
  }

  // Pesan status di bawah foto KTP berdasarkan hasil pembacaan terakhir.
  function showKtpReadingStatus() {
    const inputNik = normalizeDigits(nikInput ? nikInput.value : "");

    if (state.ocrSource === "openai") {
      if (state.aiIsKtp === false) {
        return setStatus("ktpStatus", "Foto yang diupload tidak terdeteksi sebagai KTP. Silakan upload foto sisi depan KTP.", "error");
      }
      if (!state.ocrNik) {
        return setStatus("ktpStatus", "NIK pada foto KTP tidak terbaca jelas. Silakan upload foto KTP yang lebih terang dan tajam (tidak silau atau terpotong).", "warning");
      }
      if (/^\d{16}$/.test(inputNik) && inputNik !== state.ocrNik) {
        return setStatus(
          "ktpStatus",
          `NIK terbaca dari KTP: ${state.ocrNik}, NIK yang Anda isi: ${inputNik}. Periksa kembali NIK di Langkah 1 atau upload foto KTP yang lebih jelas.`,
          "warning"
        );
      }
      return setStatus(
        "ktpStatus",
        `Foto KTP berhasil dibaca AI. NIK: ${state.ocrNik}${inputNik === state.ocrNik ? " (cocok dengan NIK yang Anda isi)" : ""}.`,
        "success"
      );
    }

    if (state.ocrCorrected && state.ocrRawNik) {
      return setStatus(
        "ktpStatus",
        `OCR membaca ${state.ocrRawNik}. Berbeda 1 digit dari NIK input, dikoreksi menjadi ${state.ocrNik}.`,
        "success"
      );
    }
    setStatus(
      "ktpStatus",
      state.ocrNik
        ? `Foto KTP berhasil di-upload. OCR membaca NIK: ${state.ocrNik}.`
        : `Foto KTP berhasil di-upload. Silakan lanjutkan ke langkah berikutnya.`,
      "success"
    );
  }

  // Perkecil foto KTP (sisi terpanjang maks 1200px) agar ringan & cepat di perangkat berspesifikasi rendah.
  function resizeForAi(img, maxSide = 1200) {
    const w = img.naturalWidth || img.width;
    const h = img.naturalHeight || img.height;
    const scale = Math.min(1, maxSide / Math.max(1, w, h));
    const canvas = document.createElement("canvas");
    canvas.width = Math.max(1, Math.round(w * scale));
    canvas.height = Math.max(1, Math.round(h * scale));
    const ctx = canvas.getContext("2d");
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = "medium";
    ctx.fillStyle = "#ffffff";
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
    return canvas.toDataURL("image/jpeg", 0.85);
  }

  // Kirim foto ke server (home/ocr_ktp_ai). API key OpenAI hanya ada di server.
  async function performNikAI(img) {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), AI_TIMEOUT_MS);
    try {
      const formData = new FormData();
      formData.append("ktp_image", resizeForAi(img));
      const res = await fetch("<?= base_url() ?>home/ocr_ktp_ai", {
        method: "POST",
        body: formData,
        signal: controller.signal
      });
      return await res.json();
    } catch (error) {
      console.warn("OpenAI KTP request gagal, fallback ke Tesseract", error);
      return { status: "fallback", reason: "network" };
    } finally {
      clearTimeout(timer);
    }
  }

  // Alur utama: OpenAI dulu, otomatis fallback ke Tesseract jika AI tidak tersedia.
  async function runKtpNikReading(img) {
    resetOcrState();
    renderOcrSummary();

    toggleEl("ocrProgress", true);
    if ($("ocrProgressBar")) $("ocrProgressBar").style.width = "25%";
    setStatus("ktpStatus", "AI sedang membaca NIK dari foto KTP...", "warning");

    try {
      const ai = await performNikAI(img);

      if (ai && ai.status === "error") {
        throw new Error(ai.message || "Gagal membaca foto KTP.");
      }

      if (ai && ai.status === "ok") {
        state.ocrSource = "openai";
        state.aiIsKtp = !!ai.is_ktp;
        state.aiConfidence = ai.confidence || null;
        state.aiNote = ai.note || "";
        state.ocrElapsedMs = (typeof ai.elapsed_ms === "number") ? ai.elapsed_ms : null;
        state.ocrRawNik = ai.nik || null;
        state.ocrNik = state.aiIsKtp ? (ai.nik || null) : null;
        state.ocrText = `model=${ai.model}\nelapsedMs=${ai.elapsed_ms}\n\n${ai.debug || ""}`;
        if ($("ocrProgressBar")) $("ocrProgressBar").style.width = "100%";
        return;
      }

      state.aiFallbackReason = (ai && ai.reason) || "error";
      if (ai && ai.message) console.warn("OpenAI fallback:", ai.message);

      state.ocrSource = "tesseract";
      const ready = await initTesseract();
      if (!ready) throw new Error("OCR lokal (Tesseract) gagal dimuat.");

      const nikResult = await performNikOCR(img);
      state.ocrText = nikResult.rawText || "";
      state.ocrRawNik = nikResult.rawNik || null;
      state.ocrNik = nikResult.nik || null;
      state.ocrCorrected = !!nikResult.corrected;
      state.ocrCandidates = nikResult.ranked || [];
      state.ocrElapsedMs = (typeof nikResult.elapsedMs === "number") ? nikResult.elapsedMs : null;
    } finally {
      toggleEl("ocrProgress", false);
      if ($("ocrProgressBar")) $("ocrProgressBar").style.width = "0%";
    }
  }

  // ===== Pencocokan wajah AI (OpenAI via home/face_match_ai) =====
  const FACE_RESULT_LABEL = {
    match: "Sama",
    mismatch: "Beda",
    uncertain: "Ragu",
    not_live: "Bukan foto langsung",
    no_face: "Wajah tidak jelas"
  };

  function resizeDataUrl(dataUrl, maxSide = 1024) {
    return new Promise(resolve => {
      const img = new Image();
      img.onload = () => {
        try { resolve(resizeForAi(img, maxSide)); } catch (e) { resolve(dataUrl); }
      };
      img.onerror = () => resolve(dataUrl);
      img.src = dataUrl;
    });
  }

  function getSelfieDataUrl() {
    if (state.selfieDataUrl) return state.selfieDataUrl;
    // Canvas default berukuran 300x150 walau kosong; hanya pakai jika sedang ditampilkan (hasil capture).
    if (selfieCanvas && selfieCanvas.width > 1 && !selfieCanvas.classList.contains("hidden")) {
      return selfieCanvas.toDataURL("image/jpeg", 0.92);
    }
    return null;
  }

  // Kirim selfie (+ KTP cadangan) ke server. Server memakai foto KTP yang dibaca AI bila tersedia.
  async function performFaceAI() {
    const selfieUrl = getSelfieDataUrl();
    if (!selfieUrl) return { status: "fallback", reason: "no_selfie" };

    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), AI_TIMEOUT_MS);
    try {
      const formData = new FormData();
      formData.append("selfie_image", await resizeDataUrl(selfieUrl, 1024));
      if (state.ktpImage) formData.append("ktp_image", resizeForAi(state.ktpImage));
      const res = await fetch("<?= base_url() ?>home/face_match_ai", {
        method: "POST",
        body: formData,
        signal: controller.signal
      });
      return await res.json();
    } catch (error) {
      console.warn("OpenAI face request gagal, fallback ke face-api", error);
      return { status: "fallback", reason: "network" };
    } finally {
      clearTimeout(timer);
    }
  }

  function resetFaceState() {
    state.faceSource = null;
    state.faceAi = null;
    state.faceFallbackReason = null;
    renderFaceSummary(null);
  }

  // Kartu "Pencocokan Wajah" di Langkah 4.
  function renderFaceSummary(info) {
    if (!$("faceSummary")) return;
    if (!info || !FACE_AI_ENABLED) {
      toggleEl("faceSummary", false);
      toggleEl("faceDebugWrap", false);
      return;
    }

    const ai = state.faceAi;
    toggleEl("faceSummary", true);

    if ($("faceSumSource")) {
      $("faceSumSource").textContent = info.source === "openai"
        ? "AI (OpenAI)"
        : (ai ? "face-api (AI ragu)" : "face-api (lokal)");
    }
    if ($("faceSumResult")) $("faceSumResult").textContent = ai ? (FACE_RESULT_LABEL[ai.decision] || "-") : "-";
    if ($("faceSumLive")) $("faceSumLive").textContent = ai ? (ai.selfie_is_live ? "Live" : "Tidak live") : "-";
    if ($("faceSumConfidence")) $("faceSumConfidence").textContent = ai ? (CONFIDENCE_LABEL[ai.confidence] || "-") : "-";

    let reason = "";
    if (ai) {
      reason = ai.reason || "";
      if (ai.decision === "uncertain") {
        reason += (reason ? " " : "") + "AI ragu, keputusan diambil dari pencocokan face-api.";
      }
    } else if (state.faceFallbackReason) {
      reason = `AI tidak dipakai (${FALLBACK_LABEL[state.faceFallbackReason] || state.faceFallbackReason}), wajah dicocokkan dengan face-api di browser.`;
    }
    if ($("faceSumReason")) $("faceSumReason").textContent = reason;

    const badge = $("faceSumBadge");
    if (badge) {
      badge.textContent = info.ok ? "Cocok" : "Tidak Cocok";
      badge.className = "px-2.5 py-0.5 rounded-full text-[10px] font-bold border shrink-0 " +
        (info.ok ? "bg-emerald-50 text-emerald-700 border-emerald-200" : "bg-red-50 text-red-700 border-red-200");
    }

    if (SHOW_OCR_DEBUG && $("faceDebugText")) {
      $("faceDebugText").textContent = ai
        ? `SUMBER: OpenAI\nmodel=${ai.model}\nelapsedMs=${ai.elapsed_ms}\ndecision=${ai.decision}\n\n${ai.debug || ""}`
        : `SUMBER: face-api${state.faceFallbackReason ? ` (fallback: ${state.faceFallbackReason})` : ""}`;
      toggleEl("faceDebugWrap", true);
    }
  }

  async function initTesseract() {
    if (state.ocrReady && state.ocrWorker) return true;

    setStatus('ktpStatus', `Menyiapkan OCR ringan (${OCR_VERSION})...`, 'warning');

    try {
      if (!window.Tesseract) {
        throw new Error('Tesseract.js belum termuat.');
      }

      state.ocrWorker = await Tesseract.createWorker('eng', 1, {
        logger: message => {
          const pct = Math.round((Number(message?.progress) || 0) * 100);
          if (message?.status) {
            setStatus('ktpStatus', `OCR: ${message.status} ${pct ? `(${pct}%)` : ''}`, 'warning');
          }
        }
      });

      await state.ocrWorker.setParameters({
        tessedit_pageseg_mode: '7',
        tessedit_char_whitelist: '0123456789',
        preserve_interword_spaces: '0'
      });

      state.ocrReady = true;
      return true;
    } catch (error) {
      console.error('Tesseract init error', error);
      state.ocrWorker = null;
      state.ocrReady = false;
      setStatus('ktpStatus', 'Gagal memuat OCR. ' + (error?.message || String(error)), 'error');
      return false;
    }
  }

  async function performNikOCR(img) {
    const ready = await initTesseract();
    if (!ready) throw new Error('Tesseract OCR belum siap.');

    const canvas = makeFastOcrCanvas(img);
    if ($('ocrProgress')) {
      $('ocrProgress').classList.remove("hidden");
      $('ocrProgress').style.display = 'block';
    }
    if ($('ocrProgressBar')) $('ocrProgressBar').style.width = '10%';
    setStatus('ktpStatus', 'OCR membaca crop NIK...', 'warning');

    const started = performance.now();
    const result = await state.ocrWorker.recognize(canvas);
    if ($('ocrProgressBar')) $('ocrProgressBar').style.width = '90%';

    const rawText = result?.data?.text || '';
    const ranked = rankNikCandidates(rawText);
    const rawBest = ranked.length ? ranked[0].nik : null;

    const inputNik = normalizeDigits(nikInput ? nikInput.value : "");
    const needsLastDigitRefinement =
      /^\d{16}$/.test(rawBest || '') &&
      /^\d{16}$/.test(inputNik) &&
      digitDistance(rawBest, inputNik) === 1;
    if (needsLastDigitRefinement) {
      await state.ocrWorker.setParameters({
        tessedit_pageseg_mode: '10',
        tessedit_char_whitelist: '0123456789'
      });
      const digitResult = await state.ocrWorker.recognize(makeLastNikDigitCanvas(img));
      const digitText = cleanOcrDigits(digitResult?.data?.text || '');
      const digitConfidence = Number(digitResult?.data?.confidence ?? 0);
      if (digitText.length === 1 && digitConfidence >= 35) {
        const digitCandidate = rawBest.slice(0, 15) + digitText;
        if (digitCandidate !== rawBest) {
          ranked.push({
            nik: digitCandidate,
            count: 1,
            averageScore: Math.min(0.99, digitConfidence / 100),
            bestScore: Math.min(0.99, digitConfidence / 100),
            sources: ['last-digit-pass']
          });
          ranked.sort((a, b) => b.averageScore - a.averageScore || b.count - a.count);
        }
      }
    }

    await state.ocrWorker.setParameters({
      tessedit_pageseg_mode: '7',
      tessedit_char_whitelist: '0123456789'
    });
    const selection = selectNikUsingUserInput(rawBest, ranked);
    const elapsedMs = Math.round(performance.now() - started);

    if ($('ocrProgressBar')) $('ocrProgressBar').style.width = '100%';

    return {
      nik: selection.nik,
      rawNik: rawBest,
      corrected: selection.corrected,
      distance: selection.distance,
      ranked,
      elapsedMs,
      rawText: `elapsedMs=${elapsedMs}\n\n${rawText}`
    };
  }

  let mediaPipeInitPromise = null;
  let cachedProfileModelBytes = null;

  async function getCachedProfileModelBuffer(url) {
    if (cachedProfileModelBytes) return cachedProfileModelBytes;
    try {
      if ("caches" in window) {
        const cache = await caches.open("ara-mediapipe-cache-v1");
        let resp = await cache.match(url);
        if (!resp) {
          resp = await fetch(url, { cache: "force-cache" });
          if (resp && resp.ok) {
            await cache.put(url, resp.clone());
          }
        }
        if (resp && resp.ok) {
          cachedProfileModelBytes = new Uint8Array(await resp.arrayBuffer());
          return cachedProfileModelBytes;
        }
      }
      const fallbackResp = await fetch(url, { cache: "force-cache" });
      if (fallbackResp && fallbackResp.ok) {
        cachedProfileModelBytes = new Uint8Array(await fallbackResp.arrayBuffer());
        return cachedProfileModelBytes;
      }
    } catch (e) {}
    return null;
  }

  async function initMediaPipe() {
    if (state.mediaPipeReady && state.mediaPipeVideoDetector) {
      return true;
    }
    if (mediaPipeInitPromise) return mediaPipeInitPromise;

    mediaPipeInitPromise = (async () => {
      try {
        const localWasmRoot = "<?= base_url() ?>models/mediapipe/wasm";
        const [vision, modelBuffer] = await Promise.all([
          FilesetResolver.forVisionTasks(localWasmRoot),
          getCachedProfileModelBuffer(MEDIAPIPE_MODEL_PATH)
        ]);

        const baseOptsGpu = modelBuffer
          ? { modelAssetBuffer: modelBuffer, delegate: "GPU" }
          : { modelAssetPath: MEDIAPIPE_MODEL_PATH, delegate: "GPU" };
        const baseOptsCpu = modelBuffer
          ? { modelAssetBuffer: modelBuffer, delegate: "CPU" }
          : { modelAssetPath: MEDIAPIPE_MODEL_PATH, delegate: "CPU" };

        try {
          state.mediaPipeVideoDetector = await FaceDetector.createFromOptions(vision, {
            baseOptions: baseOptsGpu,
            runningMode: "VIDEO",
            minDetectionConfidence: MIN_DETECTION_CONFIDENCE
          });
        } catch (videoGpuError) {
          console.warn("MediaPipe VIDEO GPU init failed, retrying CPU", videoGpuError);
          state.mediaPipeVideoDetector = await FaceDetector.createFromOptions(vision, {
            baseOptions: baseOptsCpu,
            runningMode: "VIDEO",
            minDetectionConfidence: MIN_DETECTION_CONFIDENCE
          });
        }

        try {
          state.mediaPipeImageDetector = await FaceDetector.createFromOptions(vision, {
            baseOptions: baseOptsCpu,
            runningMode: "IMAGE",
            minDetectionConfidence: MIN_DETECTION_CONFIDENCE
          });
        } catch (imageErr) {
          console.warn("MediaPipe IMAGE detector skipped on this device:", imageErr);
        }

        state.mediaPipeReady = true;
        return true;
      } catch (error) {
        console.warn("MediaPipe tidak didukung di perangkat ini (tetap bisa ambil foto tanpa lag):", error);
        state.mediaPipeImageDetector = null;
        state.mediaPipeVideoDetector = null;
        state.mediaPipeReady = false;
        if (state.stream && $("faceState")) {
          $("faceState").textContent = "Wajah: Kamera siap ✓";
        }
        return false;
      } finally {
        mediaPipeInitPromise = null;
      }
    })();

    return mediaPipeInitPromise;
  }

  function normalizeDetectionBox(box, sourceWidth, sourceHeight) {
    if (!box) return null;
    return {
      originX: Number(box.originX || 0),
      originY: Number(box.originY || 0),
      width: Number(box.width || 0),
      height: Number(box.height || 0),
      sourceWidth,
      sourceHeight
    };
  }

  async function detectFaceWithMediaPipeImage(source) {
    if (!state.mediaPipeReady) {
      const ready = await initMediaPipe();
      if (!ready) return [];
    }

    if (!state.mediaPipeImageDetector) return [];

    const result = state.mediaPipeImageDetector.detect(source);
    return result?.detections || [];
  }

  function updateCameraOverlayResolution() {
    if (!faceOverlay || !video) return;
    const width = video.videoWidth || 640;
    const height = video.videoHeight || 480;
    faceOverlay.width = width;
    faceOverlay.height = height;
  }

  function clearFaceOverlay() {
    if (!faceOverlayCtx || !faceOverlay) return;
    faceOverlayCtx.clearRect(0, 0, faceOverlay.width, faceOverlay.height);
  }

  function drawMediaPipeDetections(detections) {
    if (!faceOverlayCtx || !faceOverlay) return;
    clearFaceOverlay();

    for (const detection of detections || []) {
      const box = detection?.boundingBox;
      if (!box) continue;

      faceOverlayCtx.strokeStyle = "#00ff00";
      faceOverlayCtx.lineWidth = 4;
      faceOverlayCtx.strokeRect(
        box.originX,
        box.originY,
        box.width,
        box.height
      );
    }
  }

  function processCameraFaces(result) {
    const detections = result?.detections || [];

    drawMediaPipeDetections(detections);

    if (detections.length === 0) {
      if (state.faceMissingSince === null) {
        state.faceMissingSince = performance.now();
      }

      const missingTime = performance.now() - state.faceMissingSince;
      if (missingTime >= FACE_MISSING_DELAY) {
        if ($("faceState")) $("faceState").textContent = "Wajah: posisikan di tengah";
      }
      return;
    }

    state.faceMissingSince = null;

    if (detections.length === 1) {
      if ($("faceState")) $("faceState").textContent = "Wajah: terdeteksi ✓";
    } else {
      if ($("faceState")) $("faceState").textContent = `${detections.length} wajah ditemukan`;
    }
  }

  // 4 FPS (setiap 250ms) agar sangat ringan & tidak membuat lag di HP/laptop spek rendah
  const CAMERA_FPS = 4;
  const FRAME_INTERVAL = 1000 / CAMERA_FPS;
  let lastCameraDetectTime = 0;

  function cameraDetectLoop(timestamp) {
    if (!state.cameraLoopRunning || !state.stream || !video) return;

    if (!state.mediaPipeVideoDetector) {
      requestAnimationFrame(cameraDetectLoop);
      return;
    }

    if (!timestamp) timestamp = performance.now();
    const elapsed = timestamp - lastCameraDetectTime;

    if (elapsed >= FRAME_INTERVAL) {
      lastCameraDetectTime = timestamp;
      if (video.readyState >= 2 && video.currentTime !== state.lastVideoTime) {
        try {
          const result = state.mediaPipeVideoDetector.detectForVideo(
            video,
            timestamp
          );
          processCameraFaces(result);
          state.lastVideoTime = video.currentTime;
        } catch (error) {
          console.warn("MediaPipe camera detection warning", error);
        }
      }
    }

    requestAnimationFrame(cameraDetectLoop);
  }

  let faceApiInitPromise = null;

  async function initFaceApi() {
    if (state.faceApiReady) return true;
    if (faceApiInitPromise) return faceApiInitPromise;

    faceApiInitPromise = (async () => {
      try {
        await Promise.all([
          faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
          faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
          faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
        ]);

        state.faceApiReady = true;
        return true;
      } catch (error) {
        console.warn("face-api init warning:", error);
        state.faceApiReady = false;
        return false;
      } finally {
        faceApiInitPromise = null;
      }
    })();

    return faceApiInitPromise;
  }

  function yieldToUi() {
    return new Promise(resolve => setTimeout(resolve, 20));
  }

  function makeSmallCanvas(source, maxDim = 320) {
    const rawW = source.naturalWidth || source.videoWidth || source.width || 320;
    const rawH = source.naturalHeight || source.videoHeight || source.height || 320;
    const scale = Math.min(1, maxDim / Math.max(1, rawW, rawH));
    const canvas = document.createElement("canvas");
    canvas.width = Math.max(1, Math.round(rawW * scale));
    canvas.height = Math.max(1, Math.round(rawH * scale));
    const ctx = canvas.getContext("2d");
    ctx.drawImage(source, 0, 0, canvas.width, canvas.height);
    return canvas;
  }

  // Crop area pas foto KTP Indonesia (sisi kanan kartu sekitar x: 46%-100%, y: 8%-96%), ukuran ringan (maks 280x340)
  function makeKtpFaceCropCanvas(img) {
    const rawW = img.naturalWidth || img.width;
    const rawH = img.naturalHeight || img.height;

    const sx = Math.floor(rawW * 0.46);
    const sy = Math.floor(rawH * 0.08);
    const sw = Math.floor(rawW * 0.54);
    const sh = Math.floor(rawH * 0.88);

    const canvas = document.createElement("canvas");
    canvas.width = 256;
    canvas.height = 320;

    const ctx = canvas.getContext("2d", { willReadFrequently: true });
    ctx.imageSmoothingEnabled = true;
    ctx.drawImage(img, sx, sy, sw, sh, 0, 0, canvas.width, canvas.height);
    return canvas;
  }

  // Peningkatan kontras ringan pada kanvas kecil (256x320) tanpa membuat CPU lag
  function makeEnhancedCanvas(sourceCanvas) {
    const canvas = document.createElement("canvas");
    canvas.width = sourceCanvas.width;
    canvas.height = sourceCanvas.height;
    const ctx = canvas.getContext("2d", { willReadFrequently: true });
    ctx.drawImage(sourceCanvas, 0, 0);

    const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
    const d = imgData.data;
    for (let i = 0; i < d.length; i += 4) {
      for (let c = 0; c < 3; c++) {
        let val = d[i + c];
        val = (val - 128) * 1.35 + 128;
        d[i + c] = Math.max(0, Math.min(255, val));
      }
    }
    ctx.putImageData(imgData, 0, 0);
    return canvas;
  }

  // Pipeline ringan & tidak nge-lag untuk fallback lokal pencarian wajah pada KTP
  async function findKtpFaceDescriptor(img) {
    if (!img) return null;
    const ready = await initFaceApi();
    if (!ready) return null;

    await yieldToUi();

    // 1. Coba pada crop area pas foto KTP (ukuran 256x320 sangat cepat & akurat untuk KTP dekat maupun jauh)
    let cropCanvas = null;
    try {
      cropCanvas = makeKtpFaceCropCanvas(img);
      let res = await faceapi
        .detectSingleFace(cropCanvas, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.14 }))
        .withFaceLandmarks()
        .withFaceDescriptor();
      if (res && res.descriptor) return res.descriptor;
    } catch (e) {
      console.warn("KTP crop pass warning:", e);
    }

    await yieldToUi();

    // 2. Coba pada gambar penuh yang diperkecil (320px) untuk KTP yang difoto miring/jauh
    try {
      const smallFull = makeSmallCanvas(img, 320);
      let res = await faceapi
        .detectSingleFace(smallFull, new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.14 }))
        .withFaceLandmarks()
        .withFaceDescriptor();
      if (res && res.descriptor) return res.descriptor;
    } catch (e) {
      console.warn("KTP small full pass warning:", e);
    }

    await yieldToUi();

    // 3. Coba pada crop yang ditingkatkan kontrasnya (menembus silau / pantulan hologram)
    try {
      if (cropCanvas) {
        const enhancedCrop = makeEnhancedCanvas(cropCanvas);
        let res = await faceapi
          .detectSingleFace(enhancedCrop, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.10 }))
          .withFaceLandmarks()
          .withFaceDescriptor();
        if (res && res.descriptor) return res.descriptor;
      }
    } catch (e) {
      console.warn("KTP enhanced crop pass warning:", e);
    }

    return null;
  }

  // Pipeline pencarian wajah selfie yang ringan & bebas lag untuk fallback lokal
  async function findSelfieFaceDescriptor(canvas) {
    if (!canvas || canvas.width <= 1) return null;
    const ready = await initFaceApi();
    if (!ready) return null;

    await yieldToUi();

    try {
      const smallSelfie = makeSmallCanvas(canvas, 320);
      let res = await faceapi
        .detectSingleFace(smallSelfie, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.15 }))
        .withFaceLandmarks()
        .withFaceDescriptor();
      if (res && res.descriptor) return res.descriptor;

      await yieldToUi();

      res = await faceapi
        .detectSingleFace(smallSelfie, new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.12 }))
        .withFaceLandmarks()
        .withFaceDescriptor();
      if (res && res.descriptor) return res.descriptor;
    } catch (e) {
      console.warn("Selfie face pass warning:", e);
    }

    return null;
  }

  async function getFaceDescriptor(source) {
    return await findSelfieFaceDescriptor(source);
  }

  async function processKtp(file) {
    if (state.processingKtp) return;
    state.processingKtp = true;

    state.ktpFile = file;
    state.ktpImage = null;
    state.ktpDescriptor = null;
    resetOcrState();
    resetFaceState();
    state.isVerified = false;

    const url = URL.createObjectURL(file);
    if (ktpPreview) {
      ktpPreview.src = url;
      ktpPreview.classList.remove("hidden");
      ktpPreview.style.display = "block";
    }
    if (uploadEmpty) {
      uploadEmpty.classList.add("hidden");
      uploadEmpty.style.display = "none";
    }

    const img = new Image();

    img.onload = async () => {
      state.ktpImage = img;

      try {
        await runKtpNikReading(img);
        renderOcrSummary();
        if ($("resultNikOcr")) $("resultNikOcr").textContent = state.ocrNik || "-";
        showKtpReadingStatus();
      } catch (error) {
        console.error("KTP processing error", error);
        setStatus(
          "ktpStatus",
          "Gagal memproses KTP.\n" + (error?.message || String(error)),
          "error"
        );
      } finally {
        if ($("ocrProgress")) {
          $("ocrProgress").classList.add("hidden");
          $("ocrProgress").style.display = "none";
        }
        if ($("ocrProgressBar")) $("ocrProgressBar").style.width = "0%";
        state.processingKtp = false;
        updateVerifyButton();
        if (typeof window.syncStep4Previews === "function") window.syncStep4Previews();
      }
    };

    img.onerror = () => {
      setStatus("ktpStatus", "Gagal membaca file gambar.", "error");
      state.processingKtp = false;
    };

    img.src = url;
  }

  // ===== Kamera & Sistem Popup Paksa Izin Kamera (Selalu Muncul sampai Diizinkan) =====
  let cameraPermissionAttempts = 0;
  let isRequestingCamera = false;
  let currentActiveStep = <?= $is_kyc_verified ? '4' : 'parseInt(localStorage.getItem(\'ara_profile_step\') || \'1\')' ?>;
  let cameraEnforceInterval = null;

  function hasCapturedSelfie() {
    const savedSelfie = $("savedSelfieImg");
    return !!(
      state.selfieBlob ||
      state.selfieDataUrl ||
      (selfieCanvas && selfieCanvas.width > 1 && !selfieCanvas.classList.contains("hidden")) ||
      hasValidImgSrc(savedSelfie) ||
      state.isVerified ||
      state.savedSelfieUrl
    );
  }

  function openCameraPermissionModal(errMessage = "") {
    cameraPermissionAttempts++;
    const modal = $("cameraPermissionModal");
    const card = $("cameraPermissionCard");
    const badge = $("cameraPermAttemptBadge");
    const errBox = $("cameraPermErrorBox");

    if (badge) {
      badge.textContent = cameraPermissionAttempts > 1 ? `Percobaan #${cameraPermissionAttempts}` : "Wajib Diizinkan";
    }
    if (errBox) {
      errBox.textContent = errMessage || (
        cameraPermissionAttempts > 1
          ? `Akses kamera masih belum disetujui (Percobaan ke-${cameraPermissionAttempts}). Pastikan Anda klik "Allow / Izinkan" pada popup browser atau ikon Gembok (🔒) di sebelah alamat URL.`
          : "Akses kamera belum diizinkan atau tidak sengaja tertutup. Harap berikan izin kamera untuk mengambil foto wajah Anda."
      );
    }
    if (modal) {
      modal.classList.remove("hidden");
      modal.style.display = "flex";
    }
    if (card && cameraPermissionAttempts > 1) {
      card.classList.remove("ara-shake");
      void card.offsetWidth;
      card.classList.add("ara-shake");
    }
  }

  function closeCameraPermissionModal() {
    const modal = $("cameraPermissionModal");
    if (modal) {
      modal.classList.add("hidden");
      modal.style.display = "none";
    }
  }

  async function getProfileCameraPermissionState() {
    if (!navigator.permissions || typeof navigator.permissions.query !== "function") {
      return "unknown";
    }
    try {
      const status = await navigator.permissions.query({ name: "camera" });
      return status && status.state ? status.state : "unknown"; // 'granted' | 'prompt' | 'denied'
    } catch (e) {
      return "unknown";
    }
  }

  async function acquireProfileCameraStream() {
    const constraintsList = [
      { video: { facingMode: "user", width: { ideal: 640 }, height: { ideal: 480 } }, audio: false },
      { video: { facingMode: "user" }, audio: false },
      { video: true, audio: false }
    ];
    let lastErr = null;

    for (let i = 0; i < constraintsList.length; i++) {
      try {
        return await navigator.mediaDevices.getUserMedia(constraintsList[i]);
      } catch (err) {
        lastErr = err;
        if (err && (err.name === "NotAllowedError" || err.name === "PermissionDeniedError")) {
          throw err;
        }
      }
    }

    if (navigator.mediaDevices && typeof navigator.mediaDevices.enumerateDevices === "function") {
      try {
        const devices = await navigator.mediaDevices.enumerateDevices();
        const videoInputs = devices.filter(d => d.kind === "videoinput" && d.deviceId);
        for (let j = 0; j < videoInputs.length; j++) {
          try {
            return await navigator.mediaDevices.getUserMedia({
              video: { deviceId: { exact: videoInputs[j].deviceId } },
              audio: false
            });
          } catch (devErr) {
            lastErr = devErr;
          }
        }
      } catch (enumErr) {}
    }

    throw lastErr || new Error("Tidak dapat mengakses perangkat kamera");
  }

  async function startCamera(options = {}) {
    if (isRequestingCamera) return;
    const hasLiveStream = state.stream && state.stream.getTracks && state.stream.getTracks().some(t => t.readyState === "live");
    if (hasLiveStream) {
      closeCameraPermissionModal();
      return;
    }

    isRequestingCamera = true;

    // Cek permission secara non-blocking agar pembukaan kamera tidak tertunda
    getProfileCameraPermissionState().then(initialPerm => {
      if (initialPerm === "granted") {
        closeCameraPermissionModal();
      }
    });

    const retryBtn = $("btnRetryCameraPermission");
    const origRetryHtml = retryBtn ? retryBtn.innerHTML : "";
    if (retryBtn && options.fromModal) {
      retryBtn.disabled = true;
      retryBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> <span>Menghubungkan Kamera...</span>';
    }

    try {
      const savedSelfie = $("savedSelfieImg");
      if (savedSelfie) {
        savedSelfie.classList.add("hidden");
        savedSelfie.style.display = "none";
      }
      if (video) {
        video.classList.remove("hidden");
        video.style.display = "block";
      }
      if (faceOverlay) {
        faceOverlay.classList.remove("hidden");
        faceOverlay.style.display = "block";
      }
      const guide = $("cameraGuideOverlay");
      if (guide) {
        guide.classList.remove("hidden");
        guide.style.display = "flex";
      }

      setStatus("profileCameraStatus", "Menghubungkan ke kamera...", "warning");

      // 1. Minta stream kamera dengan fallback multi-stage (tanpa menunggu model AI)
      const stream = await acquireProfileCameraStream();

      state.stream = stream;
      video.srcObject = stream;
      try {
        video.play().catch(() => {});
      } catch (playErr) {}

      if (video.videoWidth > 0) {
        updateCameraOverlayResolution();
      } else {
        video.onloadedmetadata = () => {
          updateCameraOverlayResolution();
        };
      }

      // Kamera berhasil aktif -> tutup modal peringatan izin kamera
      cameraPermissionAttempts = 0;
      closeCameraPermissionModal();

      // Pantau jika kamera tiba-tiba diputus di tengah jalan
      const videoTrack = stream.getVideoTracks()[0];
      if (videoTrack) {
        videoTrack.addEventListener("ended", () => {
          state.stream = null;
          if (currentActiveStep === 3 && !hasCapturedSelfie() && !document.hidden) {
            startCamera({ auto: true });
          }
        });
      }

      updateCameraOverlayResolution();
      state.lastVideoTime = -1;
      state.faceMissingSince = null;

      if ($("cameraState")) $("cameraState").textContent = "Kamera aktif";
      if ($("faceState")) $("faceState").textContent = "Wajah: Kamera siap ✓";

      // Langsung aktifkan tombol Ambil Foto tanpa menunggu MediaPipe agar perangkat spek rendah langsung bisa foto!
      setPrimaryBtn($("startProfileCameraBtn"), false);
      setPrimaryBtn($("captureProfilePhotoBtn"), true);
      setPrimaryBtn($("retakeProfilePhotoBtn"), false);
      if ($("stopProfileCameraBtn")) $("stopProfileCameraBtn").disabled = false;

      setStatus(
        "profileCameraStatus",
        "Kamera aktif. Posisikan wajah di dalam frame, lalu klik tombol 'Ambil Foto Wajah Sekarang'.",
        "success"
      );

      updateVerifyButton();

      // 2. Muat detektor wajah MediaPipe secara asinkron di background (non-blocking)
      state.cameraLoopRunning = true;
      initMediaPipe().then(mpReady => {
        if (mpReady && state.cameraLoopRunning && state.stream) {
          lastCameraDetectTime = 0;
          cameraDetectLoop(performance.now());
        }
      }).catch(console.warn);

    } catch (error) {
      const permNow = await getProfileCameraPermissionState();
      const isDenied =
        permNow !== "granted" &&
        (permNow === "denied" ||
         permNow === "prompt" ||
         (error && (error.name === "NotAllowedError" || error.name === "PermissionDeniedError" || error.name === "SecurityError")));

      // JIKA PERMISSION SUDAH GRANTED ('Allowed'), JANGAN MINTA LAGI!
      if (!isDenied || permNow === "granted") {
        console.warn("Permission kamera sudah Allowed, namun kamera sedang digunakan aplikasi/tab lain:", error);
        closeCameraPermissionModal();
        setStatus("profileCameraStatus", "Menghubungkan ke perangkat kamera...", "warning");
      } else {
        console.warn("Camera access denied or dismissed:", error);
        const msg = "Izin akses kamera belum diberikan atau tidak sengaja tertutup/ditolak. Harap klik 'Allow / Izinkan' pada browser Anda untuk melanjutkan.";
        setStatus("profileCameraStatus", msg, "error");
        openCameraPermissionModal(msg);
      }
    } finally {
      isRequestingCamera = false;
      if (retryBtn) {
        retryBtn.disabled = false;
        retryBtn.innerHTML = origRetryHtml || '<i class="fa fa-video-camera"></i> <span>Minta Izin & Buka Kamera Lagi</span>';
      }
    }
  }

  async function takePhoto() {
    if (!state.stream || !video) return;
    if (video.readyState < 2) {
      setStatus("profileCameraStatus", "Video kamera belum siap.", "warning");
      return;
    }

    const savedSelfie = $("savedSelfieImg");
    if (savedSelfie) {
      savedSelfie.classList.add("hidden");
      savedSelfie.style.display = "none";
    }

    const width = video.videoWidth || 640;
    const height = video.videoHeight || 480;

    selfieCanvas.width = width;
    selfieCanvas.height = height;

    const ctx = selfieCanvas.getContext("2d");
    ctx.save();
    ctx.translate(width, 0);
    ctx.scale(-1, 1);
    ctx.drawImage(video, 0, 0, width, height);
    ctx.restore();

    selfieCanvas.classList.remove("hidden");
    selfieCanvas.style.display = "block";
    video.style.display = "none";
    if (faceOverlay) faceOverlay.style.display = "none";

    // Hentikan loop detektor wajah dan lepaskan stream hardware kamera agar hemat baterai & tidak mengunci kamera saat masuk halaman ujian!
    state.cameraLoopRunning = false;
    if (state.stream) {
      state.stream.getTracks().forEach(track => track.stop());
      state.stream = null;
    }
    if (video) video.srcObject = null;
    clearFaceOverlay();
    const guide = $("cameraGuideOverlay");
    if (guide) {
      guide.classList.add("hidden");
      guide.style.display = "none";
    }

    if ($("cameraState")) $("cameraState").textContent = "Foto wajah tersimpan";
    if ($("faceState")) $("faceState").textContent = "Wajah: Foto berhasil diambil ✓";
    setPrimaryBtn($("captureProfilePhotoBtn"), false);
    setPrimaryBtn($("retakeProfilePhotoBtn"), true);
    setPrimaryBtn($("startProfileCameraBtn"), true);
    if ($("stopProfileCameraBtn")) $("stopProfileCameraBtn").disabled = true;

    const blob = await new Promise(resolve => selfieCanvas.toBlob(resolve, "image/jpeg", 0.92));
    state.selfieBlob = blob;
    state.selfieDataUrl = selfieCanvas.toDataURL("image/jpeg", 0.92);
    state.selfieDescriptor = null; // Dihitung saat klik Verifikasi Sekarang

    setStatus("profileCameraStatus", "✓ Foto selfie berhasil diambil! Wajah siap diverifikasi.", "success");

    updateVerifyButton();
    if (typeof window.syncStep4Previews === "function") window.syncStep4Previews();
  }

  async function retakePhoto() {
    if (!video) return;

    selfieCanvas.classList.add("hidden");
    selfieCanvas.style.display = "none";
    video.style.display = "block";
    if (faceOverlay) faceOverlay.style.display = "block";
    const guide = $("cameraGuideOverlay");
    if (guide) {
      guide.classList.remove("hidden");
      guide.style.display = "flex";
    }

    state.selfieBlob = null;
    state.selfieDataUrl = null;
    state.selfieDescriptor = null;
    state.faceMissingSince = null;
    state.isVerified = false;

    updateVerifyButton();
    if (typeof window.syncStep4Previews === "function") window.syncStep4Previews();

    if (!state.stream) {
      await startCamera({ fromUser: true });
      return;
    }

    if ($("cameraState")) $("cameraState").textContent = "Kamera aktif";
    if ($("faceState")) $("faceState").textContent = "Wajah: mencari...";
    setPrimaryBtn($("captureProfilePhotoBtn"), true);
    setPrimaryBtn($("retakeProfilePhotoBtn"), false);

    // Hidupkan kembali loop deteksi kamera
    state.cameraLoopRunning = true;
    state.lastVideoTime = -1;
    requestAnimationFrame(cameraDetectLoop);

    setStatus("profileCameraStatus", "Siap mengambil foto ulang. Posisikan wajah di dalam frame kamera.", "success");
  }

  function stopCamera() {
    state.cameraLoopRunning = false;

    if (state.stream) {
      state.stream.getTracks().forEach(track => track.stop());
      state.stream = null;
    }

    if (video) video.srcObject = null;
    clearFaceOverlay();

    if ($("cameraState")) $("cameraState").textContent = "Kamera mati";
    if ($("stopProfileCameraBtn")) $("stopProfileCameraBtn").disabled = true;
    setPrimaryBtn($("startProfileCameraBtn"), true);
    setPrimaryBtn($("captureProfilePhotoBtn"), false);

    setStatus("profileCameraStatus", "Kamera dimatikan.");
    updateVerifyButton();
  }

  function updateVerifyButton() {
    window.dispatchEvent(new CustomEvent("ara-kyc-change", { detail: { verified: !!state.isVerified } }));

    if (btnNext) {
      if (state.isVerified) {
        btnNext.style.background = "linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%)";
        btnNext.style.color = "#ffffff";
        btnNext.style.borderColor = "transparent";
        btnNext.style.cursor = "pointer";
        btnNext.style.opacity = "1";
        btnNext.innerHTML = '<span class="fa fa-check-circle"></span> <span>Data Sudah Benar, Lanjutkan</span>';
      } else {
        btnNext.style.background = "linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%)";
        btnNext.style.color = "#71717a";
        btnNext.style.borderColor = "#e4e4e7";
        btnNext.style.cursor = "not-allowed";
        btnNext.style.boxShadow = "none";
        btnNext.innerHTML = '<span class="fa fa-lock"></span> <span>Selesaikan Verifikasi Dahulu</span>';
      }
    }

    const verifyBtn = $("verifyBtn");
    if (!verifyBtn) return;

    if (state.isVerified) {
      setPrimaryBtn(verifyBtn, true);
      verifyBtn.innerHTML = '<i class="fa fa-check-circle"></i> <span>Terverifikasi ✓</span>';
      return;
    }

    const nikOk = /^\d{16}$/.test(normalizeDigits(nikInput ? nikInput.value : ""));
    const hasKtp = !!(state.ktpImage || state.ktpFile || hasValidImgSrc(ktpPreview) || state.savedKtpUrl);
    const savedSelfie = $("savedSelfieImg");
    const hasSelfie = !!(state.selfieBlob || state.selfieDataUrl || (selfieCanvas && selfieCanvas.width > 1 && !selfieCanvas.classList.contains("hidden")) || hasValidImgSrc(savedSelfie) || state.savedSelfieUrl);
    const ready = !state.processingKtp && nikOk && hasKtp && hasSelfie;
    setPrimaryBtn(verifyBtn, ready);
    verifyBtn.innerHTML = '<i class="fa fa-shield"></i> <span>Verifikasi Sekarang</span>';
  }

  function buildCurrentKycMeta(inputNik, faceDistance, isManual = false) {
    if (isManual) {
      return {
        manual_override: true,
        ocr: {
          source: "manual",
          nik: inputNik,
          is_ktp: true,
          confidence: "high",
          note: "KTP fisik usang/pudar (diluluskan manual)."
        },
        face: {
          source: "manual",
          decision: "match",
          selfie_is_live: true,
          ktp_has_face: true,
          selfie_has_one_face: true,
          confidence: "high",
          reason: "Disetujui secara manual karena kondisi fisik KTP usang/pudar."
        },
        checks: {
          nik_text: "NIK 16 digit terkonfirmasi.",
          ocr_text: "Disetujui manual (KTP usang).",
          ktp_face_text: "Disetujui manual (KTP usang).",
          selfie_text: "Foto selfie wajah live tersimpan."
        },
        pills: {
          nik_input: inputNik,
          nik_ocr: inputNik,
          face_distance: "Manual",
          face_match: "MANUAL (KTP USANG)"
        },
        final_title: "VERIFIKASI BERHASIL (MANUAL / KTP USANG)",
        final_message: "Identitas berhasil diluluskan secara manual karena kondisi fisik KTP usang/pudar. Foto KTP dan foto selfie wajah Anda telah tersimpan ke sistem untuk arsip pengawas ujian. Anda dapat langsung melanjutkan ke ujian assessment."
      };
    }

    const srcLabel = state.ocrSource === "openai" ? "hasil pembacaan AI" : "hasil OCR";
    const fa = state.faceAi || {};
    const isAiFace = state.faceSource === "openai";
    const distStr = faceDistance !== null && faceDistance !== undefined ? Number(faceDistance).toFixed(4) : (isAiFace ? "AI" : "-");
    const matchStr = FACE_AI_ENABLED ? `MATCH (${isAiFace ? "AI" : "face-api"})` : "MATCH";

    return {
      manual_override: false,
      ocr: {
        source: state.ocrSource || "openai",
        nik: state.ocrNik || inputNik,
        raw_nik: state.ocrRawNik || state.ocrNik || inputNik,
        corrected: !!state.ocrCorrected,
        is_ktp: state.aiIsKtp !== false,
        confidence: state.aiConfidence || "high",
        note: state.aiNote || "",
        elapsed_ms: state.ocrElapsedMs,
        fallback_reason: state.aiFallbackReason || null
      },
      face: {
        source: state.faceSource || "openai",
        decision: fa.decision || "match",
        selfie_is_live: fa.selfie_is_live !== false,
        ktp_has_face: fa.ktp_has_face !== false,
        selfie_has_one_face: fa.selfie_has_one_face !== false,
        confidence: fa.confidence || "high",
        reason: fa.reason || "",
        elapsed_ms: fa.elapsed_ms || null,
        distance: faceDistance !== null && faceDistance !== undefined ? Number(Number(faceDistance).toFixed(4)) : null,
        fallback_reason: state.faceFallbackReason || null
      },
      checks: {
        nik_text: "NIK memiliki 16 digit.",
        ocr_text: state.ocrCorrected ? "NIK cocok setelah koreksi satu digit yang didukung kandidat OCR." : `NIK input sama dengan ${srcLabel}.`,
        ktp_face_text: isAiFace ? "Wajah pada foto KTP terlihat jelas (AI)." : "Wajah KTP terdeteksi dan descriptor tersedia.",
        selfie_text: isAiFace ? "Selfie live dengan satu wajah (AI)." : "Wajah pada foto kamera berhasil diproses."
      },
      pills: {
        nik_input: inputNik,
        nik_ocr: state.ocrNik || inputNik,
        face_distance: distStr,
        face_match: matchStr
      },
      final_title: "VERIFIKASI BERHASIL",
      final_message: `Identitas NIK dan foto wajah sesuai dengan data pada foto KTP. Data validasi telah tersimpan ke sistem. NIK: ${state.ocrNik || inputNik}. ${isAiFace ? "Wajah dicocokkan oleh AI." : (faceDistance !== null ? `Face distance: ${Number(faceDistance).toFixed(4)}.` : "")} Anda dapat langsung melanjutkan ke ujian.`
    };
  }

  function applySavedKycMeta(meta) {
    if (!meta || typeof meta !== "object") return;

    const inputNik = (meta.pills && meta.pills.nik_input) || normalizeDigits(nikInput ? nikInput.value : "");
    const ocrNik = (meta.pills && meta.pills.nik_ocr) || (meta.ocr && meta.ocr.nik) || state.ocrNik || inputNik;

    // 1. Hydrate Step 2 OCR Summary
    if (meta.ocr && meta.ocr.source && meta.ocr.source !== "manual") {
      state.ocrSource = meta.ocr.source;
      state.ocrNik = meta.ocr.nik || ocrNik;
      state.ocrRawNik = meta.ocr.raw_nik || state.ocrNik;
      state.ocrCorrected = !!meta.ocr.corrected;
      state.aiIsKtp = meta.ocr.is_ktp !== false;
      state.aiConfidence = meta.ocr.confidence || "high";
      state.aiNote = meta.ocr.note || "";
      state.ocrElapsedMs = (meta.ocr.elapsed_ms !== undefined) ? meta.ocr.elapsed_ms : null;
      state.aiFallbackReason = meta.ocr.fallback_reason || null;
      renderOcrSummary();
    }

    // 2. Hydrate Step 4 Check Cards
    const checks = meta.checks || {};
    setCheck("checkNik", true, checks.nik_text || "NIK memiliki 16 digit.");
    setCheck("checkOcr", true, checks.ocr_text || "NIK input sama dengan hasil pembacaan AI.");
    setCheck("checkKtpFace", true, checks.ktp_face_text || "Wajah pada foto KTP terlihat jelas (AI).");
    setCheck("checkSelfie", true, checks.selfie_text || "Selfie live dengan satu wajah (AI).");

    // 3. Hydrate Step 4 Result Pills
    const pills = meta.pills || {};
    if ($("resultNikInput")) $("resultNikInput").textContent = pills.nik_input || inputNik || "-";
    if ($("resultNikOcr")) $("resultNikOcr").textContent = pills.nik_ocr || ocrNik || "-";
    if ($("resultDistance")) $("resultDistance").textContent = pills.face_distance || "AI";
    if ($("resultFaceMatch")) $("resultFaceMatch").textContent = pills.face_match || "MATCH (AI)";

    // 4. Hydrate Step 4 Pencocokan Wajah Box (#faceSummary)
    if (meta.face && meta.face.source && meta.face.source !== "manual") {
      state.faceSource = meta.face.source;
      state.faceFallbackReason = meta.face.fallback_reason || null;
      if (meta.face.source === "openai") {
        state.faceAi = {
          status: "ok",
          decision: meta.face.decision || "match",
          selfie_is_live: meta.face.selfie_is_live !== false,
          ktp_has_face: meta.face.ktp_has_face !== false,
          selfie_has_one_face: meta.face.selfie_has_one_face !== false,
          confidence: meta.face.confidence || "high",
          reason: meta.face.reason || "",
          elapsed_ms: meta.face.elapsed_ms || null
        };
      } else {
        state.faceAi = null;
      }
      renderFaceSummary({ ok: true, source: meta.face.source });
    }

    // 5. Hydrate Final Banner Title & Message
    if (meta.final_title || meta.final_message) {
      setFinal(
        true,
        meta.final_title || "VERIFIKASI BERHASIL",
        meta.final_message || `Identitas NIK dan foto wajah sesuai dengan data pada foto KTP. Data validasi telah tersimpan ke sistem. NIK: ${ocrNik}. Anda dapat langsung melanjutkan ke ujian.`
      );
    }
  }

  function setFinal(pass, title, message) {
    const box = $("finalResult");
    if (!box) return;
    box.className = "p-4 rounded-xl border text-xs font-bold leading-relaxed " +
      (pass ? "bg-emerald-50 border-emerald-300 text-emerald-800" : "bg-red-50 border-red-300 text-red-800");
    box.classList.remove("hidden");
    box.style.display = "block";
    if ($("finalTitle")) $("finalTitle").textContent = title;
    if ($("finalMessage")) $("finalMessage").textContent = message;

    const badge = $("overallBadge");
    if (badge) {
      if (pass) {
        badge.className = "px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300 shrink-0";
        badge.textContent = "Terverifikasi ✓";
      } else {
        badge.className = "px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 border border-red-300 shrink-0";
        badge.textContent = "Verifikasi Gagal ✕";
      }
    }

    const manualCallout = $("manualPassCallout");
    if (manualCallout) {
      if (!pass && title !== "Sedang Memverifikasi Identitas...") {
        manualCallout.classList.remove("hidden");
        manualCallout.style.display = "flex";
      } else {
        manualCallout.classList.add("hidden");
        manualCallout.style.display = "none";
      }
    }
  }

  async function saveVerificationDataToServer(nik, ocrNik, kycScore, kycMetaObj = null) {
    try {
      const formData = new FormData();
      formData.append("nik", nik);
      formData.append("ocr_nik", ocrNik || nik);
      formData.append("kyc_score", (kycScore !== null && kycScore !== undefined) ? kycScore : "");
      if (kycMetaObj) {
        formData.append("kyc_meta", JSON.stringify(kycMetaObj));
      }

      if (state.ktpFile) {
        formData.append("ktp_file", state.ktpFile);
      } else if (state.ktpImage && state.ktpImage.src && state.ktpImage.src.startsWith("data:image")) {
        formData.append("ktp_image", state.ktpImage.src);
      }

      if (state.selfieBlob) {
        formData.append("selfie_file", state.selfieBlob, "selfie.jpg");
      } else if (state.selfieDataUrl) {
        formData.append("selfie_image", state.selfieDataUrl);
      }

      const res = await fetch("<?= base_url() ?>home/save_kyc_verification", {
        method: "POST",
        body: formData
      });

      const json = await res.json();
      if (json.status === "success") {
        if (json.ktp_url) state.savedKtpUrl = json.ktp_url;
        if (json.selfie_url) state.savedSelfieUrl = json.selfie_url;
        if (json.kyc_meta) state.kycMeta = json.kyc_meta;
        console.log("KYC verification data successfully saved:", json);
        return { ok: true, data: json };
      } else {
        console.error("KYC verification save failed:", json.message);
        return { ok: false, message: json.message };
      }
    } catch (e) {
      console.error("Error saving KYC verification to server:", e);
      return { ok: false, message: "Gagal terhubung ke server saat menyimpan data validasi." };
    }
  }

  async function verify() {
    const verifyBtn = $("verifyBtn");
    if (!verifyBtn) return;

    // Jika sudah terverifikasi, jangan lakukan verifikasi ulang yang dapat merusak status
    if (state.isVerified) {
      alert("Identitas Anda sudah berhasil diverifikasi ✓\nData validasi tersimpan di sistem. Silakan klik tombol 'Data Sudah Benar, Lanjutkan' di bawah untuk melanjutkan ke ujian assessment.");
      return;
    }

    verifyBtn.disabled = true;
    verifyBtn.style.background = "linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%)";
    verifyBtn.style.color = "#ffffff";
    verifyBtn.style.cursor = "wait";
    verifyBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses Verifikasi...';

    setFinal(false, "Sedang Memverifikasi Identitas...", "Mohon tunggu, sistem sedang memeriksa kesesuaian data NIK dan wajah...");

    // Beri jeda 60ms agar browser sempat merender state loading spinner pada UI
    await new Promise(resolve => setTimeout(resolve, 60));

    try {
      const inputNik = normalizeDigits(nikInput ? nikInput.value : "");
      const nikFormatOk = /^\d{16}$/.test(inputNik);
      setCheck("checkNik", nikFormatOk, nikFormatOk ? "NIK memiliki 16 digit." : "NIK harus terdiri dari 16 digit.");

      if ($("resultNikInput")) $("resultNikInput").textContent = inputNik || "-";

      if (!nikFormatOk) {
        state.isVerified = false;
        setFinal(false, "VERIFIKASI GAGAL", "Format NIK tidak valid (harus 16 digit angka).");
        return;
      }

      // 1. Pembacaan NIK (OpenAI, fallback Tesseract)
      if (!state.ocrSource && state.ktpImage) {
        await runKtpNikReading(state.ktpImage);
        renderOcrSummary();
      } else if (state.ktpImage && state.ocrSource === "tesseract") {
        const nikSelection = selectNikUsingUserInput(state.ocrRawNik, state.ocrCandidates);
        state.ocrNik = nikSelection.nik;
        state.ocrCorrected = nikSelection.corrected;
      }

      if ($("resultNikOcr")) $("resultNikOcr").textContent = state.ocrNik || "-";

      const ocrMatch = !!state.ocrNik && state.ocrNik === inputNik;
      const srcLabel = state.ocrSource === "openai" ? "hasil pembacaan AI" : "hasil OCR";
      setCheck(
        "checkOcr",
        ocrMatch,
        state.ocrNik
          ? (ocrMatch
              ? (state.ocrCorrected ? "NIK cocok setelah koreksi satu digit yang didukung kandidat OCR." : `NIK input sama dengan ${srcLabel}.`)
              : `NIK input berbeda dengan ${srcLabel} (${state.ocrNik}).`)
          : (state.ocrSource === "openai" && state.aiIsKtp === false
              ? "Foto yang diupload tidak terdeteksi sebagai KTP."
              : "NIK 16 digit pada foto KTP belum terbaca.")
      );

      // 2. Pencocokan wajah AI terlebih dahulu (jika aktif) agar browser tidak perlu menjalankan model berat face-api jika AI sudah berhasil!
      const ai = (FACE_AI_ENABLED && ocrMatch) ? await performFaceAI() : null;
      if (ai && ai.status === "error") {
        throw new Error(ai.message || "Gagal mencocokkan wajah.");
      }
      state.faceAi = (ai && ai.status === "ok") ? ai : null;
      state.faceFallbackReason = (ai && ai.status === "fallback") ? (ai.reason || "error") : null;
      if (ai && ai.status === "fallback" && ai.message) console.warn("OpenAI face fallback:", ai.message);

      const decision = state.faceAi ? state.faceAi.decision : null;
      const aiHasFinalDecision = decision === "match" || decision === "mismatch" || decision === "not_live" || decision === "no_face";

      // 3. Hanya jalankan face-api lokal jika AI dinonaktifkan atau ragu/fallback (bebas lag!)
      let ktpFaceOk = false;
      let selfieFaceOk = false;
      let faceApiMatch = false;
      let faceDistance = null;

      if (!aiHasFinalDecision) {
        try {
          if (!state.ktpDescriptor && state.ktpImage) {
            state.ktpDescriptor = await findKtpFaceDescriptor(state.ktpImage);
          }

          if (!state.selfieDescriptor && selfieCanvas) {
            state.selfieDescriptor = await findSelfieFaceDescriptor(selfieCanvas);
          }
        } catch (faceApiError) {
          console.warn("face-api processing error", faceApiError);
        }

        ktpFaceOk = !!state.ktpDescriptor;
        selfieFaceOk = !!state.selfieDescriptor;

        if (ktpFaceOk && selfieFaceOk) {
          faceDistance = faceapi.euclideanDistance(state.ktpDescriptor, state.selfieDescriptor);
          faceApiMatch = faceDistance < FACE_MATCH_THRESHOLD;
        }
      }
      if ($("resultDistance")) $("resultDistance").textContent = faceDistance !== null ? faceDistance.toFixed(4) : (aiHasFinalDecision ? "AI" : "-");

      // 4. Keputusan akhir wajah: AI menentukan, kecuali ragu / tidak tersedia => face-api.
      let faceOk = false;
      let faceSource = "faceapi";
      let faceReason = "";

      if (decision === "match") {
        faceOk = true;
        faceSource = "openai";
      } else if (decision === "mismatch") {
        faceSource = "openai";
        faceReason = "AI menilai wajah pada selfie tidak sesuai dengan foto KTP. Silakan ambil selfie ulang atau upload foto KTP yang lebih jelas.";
      } else if (decision === "not_live") {
        faceSource = "openai";
        faceReason = "Selfie terdeteksi bukan foto langsung (foto dari layar, foto cetak, atau foto dokumen). Silakan ambil selfie ulang langsung dari kamera.";
      } else if (decision === "no_face") {
        faceSource = "openai";
        faceReason = "Wajah pada selfie tidak terdeteksi dengan jelas. Silakan ambil selfie ulang.";
      } else {
        // AI ragu atau fallback => face-api yang menentukan.
        faceOk = ktpFaceOk && selfieFaceOk && faceApiMatch;
        if (!faceOk) {
          faceReason = !ktpFaceOk
            ? "Wajah pada foto KTP tidak berhasil dideteksi."
            : (!selfieFaceOk
                ? "Wajah pada foto selfie tidak berhasil dideteksi. Harap ambil foto ulang."
                : `Wajah selfie tidak cukup mirip dengan wajah KTP. Distance ${faceDistance.toFixed(4)} dengan threshold ${FACE_MATCH_THRESHOLD}.`);
        }
      }
      state.faceSource = faceSource;

      if (faceSource === "openai") {
        const fa = state.faceAi;
        setCheck(
          "checkKtpFace",
          !!fa.ktp_has_face,
          fa.ktp_has_face ? "Wajah pada foto KTP terlihat jelas (AI)." : "Wajah pada foto KTP kurang jelas (AI)."
        );
        const selfieOkAi = !!fa.selfie_is_live && !!fa.selfie_has_one_face;
        setCheck(
          "checkSelfie",
          selfieOkAi,
          !fa.selfie_is_live
            ? "Selfie terdeteksi bukan foto langsung (AI)."
            : (!fa.selfie_has_one_face ? "Wajah pada selfie tidak jelas (AI)." : "Selfie live dengan satu wajah (AI).")
        );
      } else {
        setCheck(
          "checkKtpFace",
          ktpFaceOk,
          ktpFaceOk ? "Wajah KTP terdeteksi dan descriptor tersedia." : "Wajah pada foto KTP tidak terdeteksi atau tidak jelas."
        );
        setCheck(
          "checkSelfie",
          selfieFaceOk,
          selfieFaceOk ? "Wajah pada foto kamera berhasil diproses." : "Wajah pada foto kamera tidak terdeteksi dengan jelas. Silakan ambil foto ulang."
        );
      }

      if ($("resultFaceMatch")) {
        $("resultFaceMatch").textContent = faceOk
          ? (FACE_AI_ENABLED ? `MATCH (${faceSource === "openai" ? "AI" : "face-api"})` : "MATCH")
          : "NO MATCH";
      }
      renderFaceSummary(ocrMatch ? { ok: faceOk, source: faceSource } : null);

      const allPass = nikFormatOk && ocrMatch && faceOk;
      state.isVerified = allPass;

      if (allPass) {
        const metaPayload = buildCurrentKycMeta(inputNik, faceDistance, false);
        state.kycMeta = metaPayload;

        verifyBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan Hasil Validasi...';
        const saveRes = await saveVerificationDataToServer(inputNik, state.ocrNik, faceDistance, metaPayload);
        if (!saveRes.ok) {
          state.isVerified = false;
          setFinal(false, "VERIFIKASI GAGAL", saveRes.message || "Data validasi gagal disimpan ke server. Silakan coba lagi.");
          return;
        }

        setFinal(
          true,
          metaPayload.final_title,
          metaPayload.final_message
        );
        setStatus("ktpStatus", `✓ Foto KTP & NIK (${state.ocrNik}) berhasil diverifikasi dan tersimpan.`, "success");
        setStatus("profileCameraStatus", "✓ Foto wajah selfie berhasil diverifikasi dan tersimpan.", "success");
        if (typeof window.syncStep4Previews === "function") window.syncStep4Previews();
      } else {
        let reason = "Ada pemeriksaan yang belum sesuai.";
        if (!ocrMatch) reason = state.ocrNik
          ? `NIK yang Anda isi (${inputNik}) tidak sama dengan NIK terbaca dari KTP (${state.ocrNik}). Periksa kembali NIK di Langkah 1 atau upload foto KTP yang lebih jelas.`
          : (state.ocrSource === "openai" && state.aiIsKtp === false
              ? "Foto yang diupload tidak terdeteksi sebagai KTP. Silakan upload foto sisi depan KTP."
              : "NIK 16 digit pada foto KTP tidak berhasil dibaca. Silakan upload foto KTP yang lebih jelas.");
        else if (!faceOk) reason = faceReason || "Wajah selfie tidak sesuai dengan foto KTP.";

        setFinal(false, "VERIFIKASI GAGAL", reason);
      }
    } catch (err) {
      console.error("Verification processing error", err);
      setFinal(false, "VERIFIKASI GAGAL", "Terjadi kesalahan saat verifikasi: " + (err?.message || String(err)));
    } finally {
      updateVerifyButton();
    }
  }

  function resetAll() {
    stopCamera();

    state.ktpFile = null;
    state.ktpImage = null;
    state.selfieBlob = null;
    state.selfieDataUrl = null;
    state.savedKtpUrl = "";
    state.savedSelfieUrl = "";
    state.kycMeta = null;
    state.ktpDescriptor = null;
    state.selfieDescriptor = null;
    resetOcrState();
    resetFaceState();
    state.processingKtp = false;
    state.isVerified = false;

    if (ktpInput) ktpInput.value = "";
    if (ktpPreview) {
      ktpPreview.removeAttribute("src");
      ktpPreview.classList.add("hidden");
      ktpPreview.style.display = "none";
    }
    if (uploadEmpty) {
      uploadEmpty.classList.remove("hidden");
      uploadEmpty.style.display = "block";
    }

    const savedSelfie = $("savedSelfieImg");
    if (savedSelfie) {
      savedSelfie.removeAttribute("src");
      savedSelfie.classList.add("hidden");
      savedSelfie.style.display = "none";
    }

    if (selfieCanvas) {
      selfieCanvas.width = 1;
      selfieCanvas.height = 1;
      selfieCanvas.classList.add("hidden");
      selfieCanvas.style.display = "none";
    }
    if (faceOverlay) {
      faceOverlay.classList.remove("hidden");
      faceOverlay.style.display = "block";
    }
    if (video) {
      video.classList.remove("hidden");
      video.style.display = "block";
    }
    const guide = $("cameraGuideOverlay");
    if (guide) {
      guide.classList.remove("hidden");
      guide.style.display = "flex";
    }

    // Reset Step 3 buttons to clean uncaptured state
    const startCamBtn = $("startProfileCameraBtn");
    if (startCamBtn) {
      setPrimaryBtn(startCamBtn, true);
      startCamBtn.innerHTML = '<i class="fa fa-video-camera"></i> <span>Buka</span>';
    }
    setPrimaryBtn($("captureProfilePhotoBtn"), false);
    setPrimaryBtn($("retakeProfilePhotoBtn"), false);
    if ($("stopProfileCameraBtn")) $("stopProfileCameraBtn").disabled = true;

    renderOcrSummary();
    renderFaceSummary(null);
    if ($("ocrProgress")) {
      $("ocrProgress").classList.add("hidden");
      $("ocrProgress").style.display = "none";
    }
    if ($("ocrProgressBar")) $("ocrProgressBar").style.width = "0%";

    ["checkNikIcon", "checkOcrIcon", "checkKtpFaceIcon", "checkSelfieIcon"].forEach(id => {
      const el = $(id);
      if (el) {
        el.textContent = "?";
        el.className = "w-6 h-6 rounded-full flex items-center justify-center text-xs font-extrabold bg-slate-200 text-slate-600";
        el.style.background = "";
        el.style.color = "";
      }
    });

    ["checkNikText", "checkOcrText", "checkKtpFaceText", "checkSelfieText"].forEach(id => {
      if ($(id)) $(id).textContent = "Belum diperiksa.";
    });

    const inputNik = normalizeDigits(nikInput ? nikInput.value : "");
    if ($("resultNikInput")) $("resultNikInput").textContent = inputNik || "-";
    if ($("resultNikOcr")) $("resultNikOcr").textContent = "-";
    if ($("resultDistance")) $("resultDistance").textContent = "-";
    if ($("resultFaceMatch")) $("resultFaceMatch").textContent = "-";
    if ($("finalResult")) {
      $("finalResult").classList.add("hidden");
      $("finalResult").style.display = "none";
    }
    if ($("manualPassCallout")) {
      $("manualPassCallout").classList.add("hidden");
      $("manualPassCallout").style.display = "none";
    }

    const badge = $("overallBadge");
    if (badge) {
      badge.className = "self-start sm:self-auto px-3 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-800 border border-amber-200 shrink-0";
      badge.textContent = "Belum Terverifikasi";
    }

    if ($("cameraState")) $("cameraState").textContent = "Kamera belum aktif";
    if ($("faceState")) $("faceState").textContent = "Wajah: belum dicek";

    if (typeof window.syncStep4Previews === "function") window.syncStep4Previews();

    setStatus("ktpStatus", "Belum ada KTP yang di-upload.");
    setStatus("profileCameraStatus", "Aktifkan kamera untuk mengambil foto selfie.");
    updateVerifyButton();
  }

  function openResetModal() {
    const modal = $("resetValidationModal");
    if (modal) {
      modal.classList.remove("hidden");
      modal.style.display = "flex";
    }
  }

  function closeResetModal() {
    const modal = $("resetValidationModal");
    if (modal) {
      modal.classList.add("hidden");
      modal.style.display = "none";
    }
  }

  // Event Listeners
  if (ktpInput) {
    ktpInput.addEventListener("change", () => {
      const file = ktpInput.files?.[0];
      if (file && file.type.startsWith("image/")) processKtp(file);
    });
  }

  if (dropzone) {
    ["dragenter", "dragover"].forEach(name => {
      dropzone.addEventListener(name, event => {
        event.preventDefault();
        dropzone.classList.add("border-sky-500", "bg-sky-50");
      });
    });

    ["dragleave", "drop"].forEach(name => {
      dropzone.addEventListener(name, event => {
        event.preventDefault();
        dropzone.classList.remove("border-sky-500", "bg-sky-50");
      });
    });

    dropzone.addEventListener("drop", event => {
      const file = event.dataTransfer?.files?.[0];
      if (!file) return;

      if (!file.type.startsWith("image/")) {
        setStatus("ktpStatus", "File harus berupa gambar.", "error");
        return;
      }

      processKtp(file);
    });
  }

  if (nikInput) {
    nikInput.addEventListener("input", () => {
      nikInput.value = normalizeDigits(nikInput.value).slice(0, 16);
      const step2Badge = $("step2NikBadge");
      if (step2Badge) step2Badge.textContent = nikInput.value || "-";
      const resultNik = $("resultNikInput");
      if (resultNik) resultNik.textContent = nikInput.value || "-";
      refreshNikSelectionFromInput();
    });
  }

  $("startProfileCameraBtn")?.addEventListener("click", () => startCamera({ fromUser: true }));
  $("captureProfilePhotoBtn")?.addEventListener("click", takePhoto);
  $("retakeProfilePhotoBtn")?.addEventListener("click", retakePhoto);
  $("stopProfileCameraBtn")?.addEventListener("click", stopCamera);
  $("verifyBtn")?.addEventListener("click", verify);
  // Pre-warm detektor wajah MediaPipe dari cache lokal sejak awal
  initMediaPipe();

  // Event listener popup wajib izin kamera
  $("btnRetryCameraPermission")?.addEventListener("click", () => {
    startCamera({ fromModal: true });
  });
  $("btnReloadForCamera")?.addEventListener("click", () => {
    localStorage.setItem("ara_profile_step", "3");
    window.location.reload();
  });

  // Otomatis paksa buka & minta izin kamera saat berada di Langkah 3, dan matikan kamera saat pindah langkah agar hemat CPU/RAM
  window.onProfileStepChange = function(stepNum) {
    currentActiveStep = Number(stepNum) || 1;

    if (cameraEnforceInterval) {
      clearInterval(cameraEnforceInterval);
      cameraEnforceInterval = null;
    }

    if (currentActiveStep === 3) {
      if (!hasCapturedSelfie() && !state.stream) {
        startCamera({ auto: true });
      }

      // Cek berkala setiap 3.5 detik selama di Langkah 3: jika permission belum ada, minta; jika sudah ada, munculkan kamera tanpa popup
      cameraEnforceInterval = setInterval(() => {
        if (document.hidden) return;
        if (currentActiveStep === 3 && !state.stream && !hasCapturedSelfie() && !isRequestingCamera) {
          startCamera({ auto: true });
        }
      }, 3500);
    } else {
      closeCameraPermissionModal();
      if (state.stream) {
        stopCamera();
      }
    }
  };

  // Lepaskan kamera jika tab Profile berada di background agar tidak mengunci kamera saat peserta membuka tab Ujian (Exam/Take)
  document.addEventListener("visibilitychange", () => {
    if (document.hidden && state.stream) {
      stopCamera();
    } else if (!document.hidden && currentActiveStep === 3 && !state.stream && !hasCapturedSelfie() && !isRequestingCamera) {
      startCamera({ auto: true });
    }
  });

  // Jika user baru saja mengubah pengaturan izin kamera di address bar browser lalu kembali ke halaman, langsung coba buka kamera otomatis
  window.addEventListener("focus", () => {
    if (currentActiveStep === 3 && !state.stream && !hasCapturedSelfie() && !isRequestingCamera) {
      startCamera({ auto: true });
    }
  });

  // Pantau perubahan status permission kamera browser secara real-time
  if (navigator.permissions && typeof navigator.permissions.query === "function") {
    navigator.permissions.query({ name: "camera" }).then(permStatus => {
      if (permStatus.state === "granted") {
        closeCameraPermissionModal();
      }
      permStatus.onchange = () => {
        if (permStatus.state === "granted") {
          closeCameraPermissionModal();
          if (currentActiveStep === 3 && !state.stream && !hasCapturedSelfie()) {
            startCamera({ auto: true });
          }
        } else if (permStatus.state === "denied" && currentActiveStep === 3 && !state.stream && !hasCapturedSelfie()) {
          openCameraPermissionModal("Akses kamera terdeteksi diblokir (Blocked) pada browser. Silakan klik ikon Gembok (🔒) di sebelah alamat URL atas dan ubah Camera menjadi Allow / Izinkan.");
        }
      };
    }).catch(() => {});
  }

  function openManualPassModal() {
    const inputNik = normalizeDigits(nikInput ? nikInput.value : "");
    if (!/^\d{16}$/.test(inputNik)) {
      alert("Harap masukkan 16 digit NIK yang valid pada Langkah 1 terlebih dahulu.");
      return;
    }

    const hasKtp = !!(state.ktpFile || (state.ktpImage && state.ktpImage.src) || hasValidImgSrc(ktpPreview) || state.isVerified || state.savedKtpUrl);
    if (!hasKtp) {
      alert("Harap upload foto KTP terlebih dahulu pada Langkah 2.");
      return;
    }

    const savedSelfie = $("savedSelfieImg");
    const hasSelfie = !!(state.selfieBlob || state.selfieDataUrl || (selfieCanvas && selfieCanvas.width > 1 && !selfieCanvas.classList.contains("hidden")) || hasValidImgSrc(savedSelfie) || state.isVerified || state.savedSelfieUrl);
    if (!hasSelfie) {
      alert("Harap ambil foto selfie wajah terlebih dahulu pada Langkah 3.");
      return;
    }

    const nikLabel = $("manualPassNikLabel");
    if (nikLabel) {
      nikLabel.textContent = inputNik;
    }

    const modal = $("manualPassModal");
    if (modal) {
      modal.classList.remove("hidden");
      modal.style.display = "flex";
    }
  }

  function closeManualPassModal() {
    const modal = $("manualPassModal");
    if (modal) {
      modal.classList.add("hidden");
      modal.style.display = "none";
    }
  }

  async function confirmManualPass() {
    const btn = $("btnConfirmManualPass");
    const origHtml = btn ? btn.innerHTML : "";
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
    }

    try {
      const inputNik = normalizeDigits(nikInput ? nikInput.value : "");
      const formData = new FormData();
      formData.append("nik", inputNik);
      formData.append("reason", "KTP fisik usang/pudar");

      if (state.ktpFile) {
        formData.append("ktp_file", state.ktpFile);
      } else if (state.ktpImage && state.ktpImage.src && state.ktpImage.src.startsWith("data:image")) {
        formData.append("ktp_image", state.ktpImage.src);
      }

      if (state.selfieBlob) {
        formData.append("selfie_file", state.selfieBlob, "selfie.jpg");
      } else if (state.selfieDataUrl) {
        formData.append("selfie_image", state.selfieDataUrl);
      }

      const res = await fetch("<?= base_url() ?>home/save_kyc_manual_override", {
        method: "POST",
        body: formData
      });
      const data = await res.json();

      if (data.status === "success") {
        closeManualPassModal();
        state.isVerified = true;
        state.ocrNik = inputNik;
        if (data.ktp_url) state.savedKtpUrl = data.ktp_url;
        if (data.selfie_url) state.savedSelfieUrl = data.selfie_url;
        state.kycMeta = data.kyc_meta || buildCurrentKycMeta(inputNik, null, true);

        applySavedKycMeta(state.kycMeta);

        setStatus("ktpStatus", "✓ Foto KTP (usang) disetujui secara manual.", "success");
        setStatus("profileCameraStatus", "✓ Foto wajah selfie tersimpan & terverifikasi.", "success");

        if (typeof window.syncStep4Previews === "function") window.syncStep4Previews();
        updateVerifyButton();
        alert("Verifikasi identitas berhasil diluluskan secara manual (KTP Usang) ✓\nSilakan klik tombol 'Data Sudah Benar, Lanjutkan' di bawah untuk menuju ke ujian.");
      } else {
        alert("Gagal meluluskan verifikasi manual: " + (data.message || "Terjadi kesalahan"));
      }
    } catch (err) {
      console.error("Manual override error", err);
      alert("Terjadi kesalahan jaringan saat menyimpan persetujuan manual.");
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = origHtml;
      }
    }
  }

  window.openManualPassModal = openManualPassModal;

  $("manualPassBtn")?.addEventListener("click", openManualPassModal);
  $("btnCalloutManualPass")?.addEventListener("click", openManualPassModal);
  $("btnCancelManualPass")?.addEventListener("click", closeManualPassModal);
  $("btnConfirmManualPass")?.addEventListener("click", confirmManualPass);
  $("manualPassModal")?.addEventListener("click", (e) => {
    if (e.target === $("manualPassModal")) {
      closeManualPassModal();
    }
  });

  $("resetBtn")?.addEventListener("click", openResetModal);
  $("btnCancelReset")?.addEventListener("click", closeResetModal);
  $("resetValidationModal")?.addEventListener("click", (e) => {
    if (e.target === $("resetValidationModal")) {
      closeResetModal();
    }
  });

  $("btnConfirmReset")?.addEventListener("click", async () => {
    const btn = $("btnConfirmReset");
    const origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mereset...';

    try {
      const res = await fetch("<?= base_url() ?>home/reset_kyc_verification", {
        method: "POST"
      });
      const data = await res.json();
      if (data.status === "success") {
        closeResetModal();
        resetAll();
        alert(data.message || "Data validasi identitas berhasil direset. Silakan validasi kembali dari awal.");
      } else {
        alert("Gagal mereset data: " + (data.message || "Terjadi kesalahan"));
      }
    } catch (err) {
      console.error("Reset error", err);
      alert("Terjadi kesalahan koneksi saat mereset data validasi.");
    } finally {
      btn.disabled = false;
      btn.innerHTML = origHtml;
    }
  });

  window.addEventListener("beforeunload", stopCamera);

  // // Form submission check
  // form?.addEventListener("submit", (e) => {
  //   if (!state.isVerified) {
  //     e.preventDefault();
  //     const valSection = document.getElementById("overallBadge");
  //     if (valSection) {
  //       valSection.scrollIntoView({ behavior: "smooth", block: "center" });
  //     }
  //     alert("Harap selesaikan validasi identitas KTP dan Wajah Peserta terlebih dahulu hingga berstatus 'VERIFIKASI BERHASIL' sebelum menyimpan data profile.");
  //   }
  // });

  // Next assessment button check
  btnNext?.addEventListener("click", (e) => {
    if ("<?php echo $user->bypass ?>" == "1")
      state.isVerified = true;
    if (!state.isVerified) {
      e.stopImmediatePropagation();
      e.preventDefault();
      const valSection = document.getElementById("overallBadge");
      if (valSection) {
        valSection.scrollIntoView({ behavior: "smooth", block: "center" });
      }
      alert("Harap selesaikan validasi identitas KTP dan Wajah Peserta terlebih dahulu sebelum melanjutkan ke assessment.");
    }
  }, true);

  // Initial check & full KYC state hydration on load
  if (state.isVerified) {
    if (state.kycMeta) {
      applySavedKycMeta(state.kycMeta);
    } else {
      setCheck("checkNik", true, "NIK memiliki 16 digit.");
      setCheck("checkOcr", true, "NIK input sama dengan hasil pembacaan AI.");
      setCheck("checkKtpFace", true, "Wajah pada foto KTP terlihat jelas (AI).");
      setCheck("checkSelfie", true, "Selfie live dengan satu wajah (AI).");
    }
  }
  updateVerifyButton();
  if (typeof window.syncStep4Previews === "function") window.syncStep4Previews();

  // Jika user sudah memiliki foto KTP tersimpan, simpan referensinya secara ringan tanpa menjalankan model berat di awal
  if (state.savedKtpUrl) {
    const savedKtpImg = new Image();
    savedKtpImg.crossOrigin = "anonymous";
    savedKtpImg.onload = () => {
      if (!state.ktpImage) state.ktpImage = savedKtpImg;
    };
    savedKtpImg.src = state.savedKtpUrl;
  }
</script>
<?php endif; ?>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector('form[action*="save_profile"]');

    if (!form) return;

    form.addEventListener("submit", function (e) {

        let valid = true;

        document.querySelectorAll(".dynamic-input").forEach(function(field){

            field.classList.remove("border-red-500","ring-2","ring-red-300");

            const error = field.parentElement.querySelector(".dynamic-error");

            error.innerHTML = "";
            error.classList.add("hidden");

            if(
                field.dataset.dynamicRequired == "1" &&
                field.value.trim() == ""
            ){

                valid = false;

                field.classList.add(
                    "border-red-500",
                    "ring-2",
                    "ring-red-300"
                );

                error.innerHTML = field.dataset.label + " wajib diisi.";
                error.classList.remove("hidden");

            }

        });

        if(!valid){

            e.preventDefault();

            const first = document.querySelector(".dynamic-error:not(.hidden)");

            if(first){
                first.scrollIntoView({
                    behavior:"smooth",
                    block:"center"
                });
            }

        }

    });

});
</script>