<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />
  <title><?php echo APP_NAME; ?> | Register</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="<?php echo base_url(); ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>
    @media (max-width: 1023px) {
      .register-illustration {
        display: none;
      }
    }

    @media (min-width: 1024px) {
      .register-illustration {
        display: flex !important;
      }
    }

    .form-label {
      font-size: 18px;
      line-height: 26px;
      font-weight: 700;
      color: #000;
      margin-bottom: 8px;
      display: block;
    }

    .form-input {
      width: 100%;
      background: transparent;
      border-bottom: 1px solid #000;
      padding-bottom: 12px;
      font-size: 18px;
      line-height: 28px;
      color: #374151;
      outline: none;
      transition: border-color 0.2s ease;
    }

    .form-input::placeholder {
      color: #9ca3af;
      font-size: 16px;
    }

    .form-input:focus {
      border-color: #0ea5e9;
    }

    .text-warning {
      font-size: 13px;
      margin-top: 4px;
      display: block;
    }

    .choice-card {
      width: 100%;
      max-width: 230px;
      height: 110px;
      border-radius: 14px;
      font-size: 18px;
      font-weight: 800;
      color: #fff;
      text-align: center;
      line-height: 24px;

      background: linear-gradient(90deg, #BDBDBD 0%, #9E9E9E 100%);
      box-shadow: 0 15px 30px rgba(0,0,0,.12);

      transition: all .25s ease;
    }

    .choice-card:hover {
      background: linear-gradient(90deg, #16C7F3 0%, #01A7E6 100%);
      transform: translateY(-4px);
      box-shadow: 0 20px 35px rgba(1,167,230,.30);
    }

    .choice-card.active {
      background: linear-gradient(90deg, #16C7F3 0%, #01A7E6 100%);
      box-shadow: 0 20px 35px rgba(1,167,230,.30);
    }
  </style>
</head>

<body class="min-h-screen bg-white">

  <div
    x-data="registerPage()"
    class="flex flex-col"
    style="
      min-height: 100vh;
      background-image: url('<?php echo base_url(); ?>dist/img/bg-login.png');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    "
  >

    <div class="flex-1 flex flex-col lg:flex-row">

      <div class="w-full lg:w-5/12 relative px-6 sm:px-16 py-10 sm:py-12 flex flex-col justify-center lg:pl-[120px] sm:pl-16 lg:pt-[70px]">

        <div class="mb-10">
          <a href="<?php echo base_url() ?>">
            <img src="<?php echo base_url(); ?>dist/img/logo.png" alt="Logo" class="h-10 w-auto">
          </a>
        </div>

        <!-- PILIH JENIS PESERTA -->
        <div x-show="step === 'pilih'" x-transition>
          <h1 class="text-3xl sm:text-6xl font-bold text-black mb-3">Register</h1>

          <p class="text-gray-500 text-base leading-6 mb-12">
            Pilih jenis peserta terlebih dahulu.
          </p>

          <div class="flex flex-col sm:flex-row gap-6">
            <button
              type="button"
              class="choice-card flex items-center justify-center"
              :class="jenisPeserta === 'individu' ? 'active' : ''"
              @click="chooseType('individu')">

              PESERTA<br>INDIVIDU

            </button>

            <button
              type="button"
              class="choice-card flex items-center justify-center"
              :class="jenisPeserta === 'organisasi' ? 'active' : ''"
              @click="chooseType('organisasi')">

              PESERTA<br>DARI ORGANISASI

            </button>
          </div>

          <p class="text-gray-500 text-base leading-6 mt-10">
            Already have an account?
            <a href="<?php echo base_url() ?>login" class="text-sky-500 hover:underline font-semibold">LOGIN</a>
          </p>
        </div>

        <!-- FORM REGISTER -->
        <div x-show="step === 'form'" x-transition>
          <button type="button" @click="backToChoose()" class="mb-6 text-sky-500 font-bold text-base hover:underline">
            &larr; Ganti Jenis Peserta
          </button>

          <h1 class="text-3xl sm:text-5xl font-bold text-black mb-3">Create an account</h1>

          <p class="text-gray-500 text-base leading-6 mb-4">
            Jenis peserta:
            <span class="font-bold text-sky-500" x-text="jenisPeserta === 'individu' ? 'Peserta Individu' : 'Peserta dari Organisasi'"></span>
          </p>

          <p class="text-gray-500 text-base leading-6 mb-10">
            Already have an account?
            <a href="<?php echo base_url() ?>login" class="text-sky-500 hover:underline font-semibold">LOGIN</a>
          </p>

          <?php if ($this->session->flashdata('success')): ?>
            <div class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-700 px-4 py-3 rounded-lg text-base">
              <?php echo $this->session->flashdata('success'); ?>
            </div>
          <?php endif; ?>

          <?php if (isset($err) && $err): ?>
            <div class="mb-6 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-base">
              <?php echo $err; ?>
            </div>
          <?php endif; ?>

          <form action="<?php echo base_url() ?>Login/save_register"
            id="form-register"
            method="post"
            @submit="validateBeforeSubmit"
            x-data="{ showPassword: false }"
            class="w-full max-w-lg">

            <input type="hidden" name="jenis_peserta" id="jenis_peserta" x-model="jenisPeserta" required>

            <div data-row="1" id="row1" class="grid gap-7">

              <div>
                <label class="form-label">Nama User*</label>
                <input data-row="1" type="text" required class="nama textbox form-input" name="nama" id="nama" autocomplete="off" placeholder="Nama User..">
                <span class="text-warning text-amber-600"></span>
              </div>

              <!-- <div>
                <label class="form-label">Username*</label>
                <input data-row="1" type="text" required class="username textbox form-input" name="username" id="username" autocomplete="off" placeholder="Username..">
                <span class="text-warning text-red-600" id="txtusername_warning"></span>
              </div> -->

              <!-- <div>
                <label class="form-label">
                  Password* <span class="text-base font-semibold text-red-500">(min. 6 chars)</span>
                </label>

                <div class="relative">
                  <input data-row="1" :type="showPassword ? 'text' : 'password'" pattern=".{6,}" required class="pemrakarsa textbox form-input pr-10" name="password" id="password" autocomplete="off" placeholder="Password..">

                  <button type="button" @click="showPassword = !showPassword" class="absolute right-0 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600" aria-label="Toggle password visibility">
                    <svg x-show="!showPassword" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>

                    <svg x-show="showPassword" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                  </button>
                </div>

                <span class="text-warning text-amber-600"></span>
              </div> -->

              <div x-show="jenisPeserta === 'organisasi'" x-transition>
                <label class="form-label">Nama Lembaga*</label>
                <input type="text" name="nama_lembaga" :required="jenisPeserta === 'organisasi'" id="nama_lembaga" class="lembaga textbox form-input" autocomplete="off" placeholder="Nama Lembaga..">
                <span class="text-warning text-amber-600"></span>
              </div>

              <div x-show="jenisPeserta === 'organisasi'" x-transition>
                <label class="form-label">ID Organisasi*</label>
                <input
                    type="text"
                    name="kode_organisasi"
                    id="kode_organisasi"
                    :required="jenisPeserta === 'organisasi'"
                    class="kode_organisasi textbox form-input"
                    autocomplete="off"
                    placeholder="No. Kontrak..">

                <span class="text-warning text-red-600" id="txtcontract_warning"></span>
              </div>

              <div>
                <label class="form-label">Jabatan*</label>
                <input type="text" class="alamat textbox form-input" required name="alamat" autocomplete="off" placeholder="Jabatan..">
                <span class="text-warning text-amber-600"></span>
              </div>

              <div>
                <label class="form-label">Kota*</label>
                <input type="text" name="kota" id="kota" required class="kota textbox form-input" autocomplete="off" placeholder="Kota..">
                <span class="text-warning text-amber-600"></span>
              </div>

              <div>
                <label class="form-label">Provinsi*</label>
                <input type="text" name="provinsi" required id="provinsi" class="provinsi textbox form-input" autocomplete="off" placeholder="Provinsi..">
                <span class="text-warning text-amber-600"></span>
              </div>

              <div>
                <label class="form-label">E-mail*</label>
                <input data-id="1"
                  type="email"
                  required
                  class="email textbox form-input"
                  autocomplete="off"
                  placeholder="Email"
                  name="email"
                  id="email1">

                <span class="text-warning text-red-600" id="txtemail_warning"></span>
              </div>

              <div>
                <label class="form-label">Nomor Telepon*</label>
                <input data-id="1" type="tel" required class="notelp textbox form-input" autocomplete="off" placeholder="No Telp / Hp" name="notelp" id="notelp1">
                <span class="text-warning text-amber-600"></span>
              </div>

              <!-- TERMS & AGREEMENT -->
              <div class="pt-3 space-y-4">
                <label class="flex items-start gap-3 text-sm text-gray-700 leading-6">
                  <input
                    type="checkbox"
                    name="agree_terms"
                    id="agree_terms"
                    value="1"
                    class="mt-1 w-5 h-5 accent-sky-500"
                    required>
                  <span>
                    Saya telah membaca, memahami, dan menyetujui
                    <button type="button" onclick="openTermsModal('terms')" class="text-sky-500 font-bold underline">
                      Syarat & Ketentuan
                    </button>
                    serta
                    <button type="button" onclick="openTermsModal('privacy')" class="text-sky-500 font-bold underline">
                      Kebijakan Privasi
                    </button>
                    ARA Online Assessment.
                  </span>
                </label>

                <label class="flex items-start gap-3 text-sm text-gray-700 leading-6">
                  <input
                    type="checkbox"
                    name="agree_privacy"
                    id="agree_privacy"
                    value="1"
                    class="mt-1 w-5 h-5 accent-sky-500"
                    required>
                  <span>
                    Saya memberikan persetujuan kepada PT ARA Indonesia untuk mengumpulkan,
                    menyimpan, dan memproses data pribadi saya — termasuk jawaban dan hasil asesmen —
                    untuk tujuan penyelenggaraan asesmen sebagaimana dijelaskan dalam Kebijakan Privasi.
                  </span>
                </label>
              </div>

              <div class="flex flex-col gap-4 pt-3 sm:flex-row sm:items-center sm:justify-between">
                <a href="<?php echo base_url() ?>login"
                  style="background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);"
                  class="inline-flex w-full sm:w-44 h-14 items-center justify-center rounded-[10px] text-base font-bold text-gray-700 shadow-sm transition-all duration-200 hover:shadow-md"
                  id="btn-login">
                  KEMBALI
                </a>

                <button type="submit"
                  style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);"
                  class="w-full sm:w-60 h-14 text-white font-bold text-lg rounded-[10px] hover:opacity-90 transition-all duration-200 shadow-md hover:shadow-lg disabled:opacity-40 disabled:cursor-not-allowed"
                  id="btn-simpan"
                  disabled>
                  DAFTARKAN
                </button>
              </div>

            </div>
          </form>
        </div>
      </div>

      <div class="register-illustration lg:w-7/12 items-start justify-center p-8 lg:pt-[92px]">
        <img src="<?php echo base_url(); ?>dist/img/login_illustration.svg"
          alt="Login Illustration"
          class="w-full h-auto object-contain">
      </div>
    </div>

    <?php include "includes/footer2.php" ?>
    <div class="bootstrap-stuff">
      <!-- MODAL TERMS -->
      <div id="termsModal"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 px-4">

        <div class="bg-white w-full max-w-4xl max-h-[85vh] rounded-2xl shadow-2xl overflow-hidden">
          <div class="flex items-center justify-between px-6 py-4 border-b">
            <h2 id="termsModalTitle" class="text-xl font-bold text-gray-900">
              Syarat & Ketentuan
            </h2>

            <button type="button"
              onclick="closeTermsModal()"
              class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold">
              ×
            </button>
          </div>

          <div id="termsContent" class="p-6 overflow-y-auto max-h-[65vh] text-sm leading-7 text-gray-700"></div>

          <div class="px-6 py-4 border-t flex justify-end">
            <button type="button"
              onclick="closeTermsModal()"
              class="px-6 py-3 rounded-lg bg-sky-500 text-white font-bold hover:opacity-90">
              Saya Mengerti
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function registerPage() {
      return {
        step: 'pilih',
        jenisPeserta: '',

        chooseType(type) {
          this.jenisPeserta = type;

          setTimeout(() => {
            this.step = 'form';
            const jenis = document.getElementById('jenis_peserta');
            if (jenis) jenis.value = type;
          }, 300);
        }, 

        backToChoose() {
          this.step = 'pilih';
          this.jenisPeserta = '';
        },

        validateBeforeSubmit(e) {
          if (!this.jenisPeserta) {
            e.preventDefault();
            alert('Silakan pilih jenis peserta terlebih dahulu.');
            this.step = 'pilih';
            return false;
          }

          const password = document.getElementById('password');
          if (password && password.value.length < 6) {
            e.preventDefault();
            alert('Password minimal 6 karakter.');
            password.focus();
            return false;
          }

          if (this.jenisPeserta === 'organisasi') {
            const namaLembaga = document.getElementById('nama_lembaga');
            if (!namaLembaga || namaLembaga.value.trim() === '') {
              e.preventDefault();
              alert('Nama Lembaga wajib diisi untuk peserta dari organisasi.');
              namaLembaga.focus();
              return false;
            }
          }

          return true;
        }
      }
    }
  </script>

  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/register.js"></script>
</body>

</html>
<script>
var emailValid = false;

$(document).ready(function () {

  $("#email1").on("blur keyup", function () {
    var email = $.trim($(this).val());

    $("#txtemail_warning").removeClass("text-emerald-600 text-red-600").html("");
    emailValid = false;

    if (email === "") {
      $("#txtemail_warning").addClass("text-red-600").html("Email wajib diisi.");
      return;
    }

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
      $("#txtemail_warning").addClass("text-red-600").html("Format email tidak valid.");
      return;
    }

    $.ajax({
      url: "<?php echo base_url(); ?>Login/check_email_register",
      type: "POST",
      dataType: "json",
      data: {
        email: email
      },
      success: function (res) {
        if (res.valid) {
          emailValid = true;
          $("#txtemail_warning")
            .removeClass("text-red-600")
            .addClass("text-emerald-600")
            .html(res.message);
        } else {
          emailValid = false;
          $("#txtemail_warning")
            .removeClass("text-emerald-600")
            .addClass("text-red-600")
            .html(res.message);
        }
      },
      error: function () {
        emailValid = false;
        $("#txtemail_warning")
          .addClass("text-red-600")
          .html("Gagal mengecek email.");
      }
    });
  });

  $("#form-register").on("submit", function (e) {
    var passwordOk = validatePasswordField();

    if (!passwordOk) {
      e.preventDefault();
      $("#password").focus();
      return false;
    }

    if (!emailValid) {
      e.preventDefault();
      $("#email1").focus();
      $("#txtemail_warning")
        .removeClass("text-emerald-600")
        .addClass("text-red-600")
        .html("Pastikan email valid dan belum digunakan.");
      return false;
    }

    if ($("#jenis_peserta").val() == "organisasi") {
        if (!contractValid) {

            e.preventDefault();

            $("#kode_organisasi").focus();

            $("#txtcontract_warning")
                .removeClass("text-emerald-600")
                .addClass("text-red-600")
                .html("Nomor kontrak belum valid.");

            return false;
        }

    }

    return true;
  });

  var contractValid = false;
  $("#kode_organisasi").on("keyup blur", function () {

      var contract = $.trim($(this).val());

      contractValid = false;

      $("#txtcontract_warning")
          .removeClass("text-red-600 text-emerald-600")
          .html("");

      if (contract == "") {
          $("#txtcontract_warning")
              .addClass("text-red-600")
              .html("Nomor kontrak wajib diisi.");
          return;
      }

      $.ajax({
          url: "<?php echo base_url(); ?>Login/check_contract",
          type: "POST",
          dataType: "json",
          data: {
              contract_no: contract
          },
          success: function(res){

              if(res.valid){

                  contractValid = true;

                  $("#txtcontract_warning")
                      .removeClass("text-red-600")
                      .addClass("text-emerald-600")
                      .html(res.message);

              }else{

                  contractValid = false;

                  $("#txtcontract_warning")
                      .removeClass("text-emerald-600")
                      .addClass("text-red-600")
                      .html(res.message);

              }

          },
          error:function(){

              contractValid = false;

              $("#txtcontract_warning")
                  .removeClass("text-emerald-600")
                  .addClass("text-red-600")
                  .html("Gagal mengecek nomor kontrak.");

          }
      });

  });

});
</script>
<script>
const termsHtml = `
  <h3 class="text-lg font-bold mb-2">SYARAT & KETENTUAN PENGGUNAAN</h3>
  <p><b>ARA Online Assessment — PT ARA Indonesia</b></p>
  <p>Versi 1.00 — Berlaku sejak 20 Juni 2026</p>

  <h4 class="font-bold mt-5">1. Definisi</h4>
  <p>Platform adalah situs dan aplikasi ARA Online Assessment. Penyelenggara adalah PT ARA Indonesia. Pengguna adalah individu yang mendaftar dan/atau menggunakan layanan.</p>

  <h4 class="font-bold mt-5">2. Penerimaan Ketentuan</h4>
  <p>Dengan mendaftar, mengakses, atau menggunakan layanan, pengguna menyatakan telah membaca, memahami, dan menyetujui Syarat & Ketentuan serta Kebijakan Privasi.</p>

  <h4 class="font-bold mt-5">3. Kelayakan Pengguna</h4>
  <p>Layanan ditujukan bagi pengguna berusia minimal 18 tahun. Pengguna di bawah usia tersebut wajib mendapat persetujuan orang tua/wali.</p>

  <h4 class="font-bold mt-5">4. Pendaftaran & Keamanan Akun</h4>
  <ul class="list-disc pl-6">
    <li>Pengguna wajib memberikan data benar, akurat, dan terkini.</li>
    <li>Pengguna bertanggung jawab menjaga kerahasiaan akun.</li>
    <li>Satu akun digunakan untuk satu orang.</li>
  </ul>

  <h4 class="font-bold mt-5">5. Penggunaan Layanan</h4>
  <p>Pengguna dilarang menggunakan layanan untuk tujuan yang melanggar hukum atau ketentuan platform.</p>

  <h4 class="font-bold mt-5">6. Integritas Asesmen</h4>
  <ul class="list-disc pl-6">
    <li>Dilarang mengerjakan asesmen atas nama orang lain.</li>
    <li>Dilarang menyalin, merekam, memotret, mengunduh, atau menyebarkan soal.</li>
    <li>Dilarang melakukan kecurangan atau manipulasi sistem.</li>
  </ul>

  <h4 class="font-bold mt-5">7. Hak Kekayaan Intelektual</h4>
  <p>Seluruh konten, instrumen, soal, metodologi, dan laporan merupakan milik PT ARA Indonesia dan/atau pemberi lisensinya.</p>

  <h4 class="font-bold mt-5">8. Hasil Asesmen</h4>
  <p>Hasil asesmen bersifat sebagai informasi dan alat bantu pengambilan keputusan, bukan jaminan mutlak atas kemampuan atau kelayakan peserta.</p>

  <h4 class="font-bold mt-5">9. Kontak</h4>
  <p>Pertanyaan dapat disampaikan ke arakhusus@gmail.com atau +6281578001777.</p>
`;

const privacyHtml = `
  <h3 class="text-lg font-bold mb-2">KEBIJAKAN PRIVASI</h3>
  <p><b>ARA Online Assessment — PT ARA Indonesia</b></p>
  <p>Versi 1.00 — Berlaku sejak 20 Juni 2026</p>

  <h4 class="font-bold mt-5">1. Pendahuluan</h4>
  <p>PT ARA Indonesia menghormati dan melindungi data pribadi pengguna sesuai UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.</p>

  <h4 class="font-bold mt-5">2. Data yang Dikumpulkan</h4>
  <ul class="list-disc pl-6">
    <li>Data identitas dan kontak: nama, email, NIK/NIP, nomor telepon, jabatan, dan instansi.</li>
    <li>Data akun: username dan password terenkripsi.</li>
    <li>Data asesmen: jawaban, durasi, hasil, dan skor.</li>
    <li>Data teknis: IP address, perangkat, browser, dan log aktivitas.</li>
  </ul>

  <h4 class="font-bold mt-5">3. Tujuan Pemrosesan</h4>
  <ul class="list-disc pl-6">
    <li>Menyelenggarakan dan memproses asesmen.</li>
    <li>Menghitung skor dan menyusun laporan hasil.</li>
    <li>Mengelola akun dan autentikasi pengguna.</li>
    <li>Menjaga keamanan dan mencegah kecurangan.</li>
  </ul>

  <h4 class="font-bold mt-5">4. Pengungkapan Data</h4>
  <p>Data dapat dibagikan kepada organisasi yang menugaskan asesmen, penyedia layanan pendukung, atau pihak berwenang apabila diwajibkan hukum.</p>

  <h4 class="font-bold mt-5">5. Keamanan Data</h4>
  <p>PT ARA Indonesia menerapkan langkah teknis dan organisasi yang wajar, termasuk enkripsi password, pembatasan akses, dan pemantauan keamanan.</p>

  <h4 class="font-bold mt-5">6. Retensi Data</h4>
  <p>Data disimpan selama diperlukan untuk tujuan pemrosesan, atau selama 12 bulan setelah asesmen selesai, atau sesuai ketentuan hukum/kesepakatan organisasi.</p>

  <h4 class="font-bold mt-5">7. Hak Pengguna</h4>
  <ul class="list-disc pl-6">
    <li>Mengakses data pribadi.</li>
    <li>Memperbaiki data yang tidak akurat.</li>
    <li>Menarik persetujuan.</li>
    <li>Menghapus atau memusnahkan data sesuai ketentuan.</li>
    <li>Mengajukan keberatan atas pemrosesan tertentu.</li>
  </ul>

  <h4 class="font-bold mt-5">8. Kontak</h4>
  <p>Permohonan hak data pribadi atau pengaduan dapat dikirim ke arakhusus@gmail.com atau +6281578001777.</p>
`;

function openTermsModal(type) {
  const modal = document.getElementById("termsModal");
  const title = document.getElementById("termsModalTitle");
  const content = document.getElementById("termsContent");

  if (type === "privacy") {
    title.innerHTML = "Kebijakan Privasi";
    content.innerHTML = privacyHtml;
  } else {
    title.innerHTML = "Syarat & Ketentuan";
    content.innerHTML = termsHtml;
  }

  modal.classList.remove("hidden");
  modal.classList.add("flex");
}

function closeTermsModal() {
  const modal = document.getElementById("termsModal");
  modal.classList.add("hidden");
  modal.classList.remove("flex");
}

function toggleRegisterButton() {
  const agreeTerms = document.getElementById("agree_terms");
  const agreePrivacy = document.getElementById("agree_privacy");
  const btn = document.getElementById("btn-simpan");

  if (!agreeTerms || !agreePrivacy || !btn) return;

  btn.disabled = !(agreeTerms.checked && agreePrivacy.checked);
}

document.addEventListener("DOMContentLoaded", function () {

    const agreeTerms = document.getElementById("agree_terms");
    const agreePrivacy = document.getElementById("agree_privacy");
    const form = document.getElementById("form-register");

    if (agreeTerms) {
        agreeTerms.addEventListener("change", toggleRegisterButton);
    }

    if (agreePrivacy) {
        agreePrivacy.addEventListener("change", toggleRegisterButton);
    }

    if (form) {
        form.addEventListener("submit", function (e) {

            if (
                !agreeTerms.checked ||
                !agreePrivacy.checked
            ) {
                e.preventDefault();

                alert("Silakan centang persetujuan Syarat & Ketentuan dan Kebijakan Privasi terlebih dahulu.");

                return false;
            }
        });
    }

    toggleRegisterButton();
});
</script>