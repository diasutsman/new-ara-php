<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Informasi Ruang Kelas</title>
  <?php include "includes/include_js_css.php"; ?>
  
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'assessment_room'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <!-- Informasi Ruang Kelas Banner -->
      <div class="relative rounded-[20px] overflow-hidden mb-6
            bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white
            shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]" style="box-shadow: 0px 4px 5.5px rgba(0, 0, 0, 0.13);border-radius: 20px;">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?php echo base_url(); ?>dist/img/bg-banner-all.png"
            alt=""
            class="w-full h-full object-cover object-center"
            onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-6 sm:p-8">
          <h2 class="text-white text-xl font-bold">Informasi Ruang Kelas</h2>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">
        <div class="bg-white rounded-2xl p-4 sm:p-6">

          <?php if (isset($request)) { ?>
          <form method="POST" action="<?= base_url() ?>classroom/update" class="space-y-5">
            <input type="hidden" id="reqID" name="reqID" value="<?= $req ?>" />

            <!-- Nama Kelas -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Nama Kelas</label>
              <input type="text" required name="classNm" id="classNm"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                placeholder="Nama Kelas..."
                value="<?= $request->classNm ?>" />
            </div>

            <!-- Tgl Mulai -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Tgl Mulai</label>
              <input type="text" required readonly name="startDt" id="startDt"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 datetime"
                value="<?= ($request->startDt == null) ? '' : date('Y-m-d',strtotime($request->startDt)) ?>" />
            </div>

            <!-- Tgl Selesai -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Tgl Selesai</label>
              <input type="text" required readonly name="endDt" id="endDt"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 datetime"
                value="<?= ($request->endDt == null) ? '' : date('Y-m-d',strtotime($request->endDt)) ?>" />
            </div>

            <!-- Aktif -->
            <div>
              <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="active" id="active"
                  <?= ($request->active == 1) ? "checked" : "" ?>
                  value="1"
                  class="w-5 h-5 accent-sky-500" />
                <span class="text-xs font-bold text-zinc-600">Aktif</span>
              </label>
            </div>

            <!-- Deskripsi - CKEditor -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Deskripsi</label>
              <textarea id="info" name="info" class="form-control" placeholder="Deskripsi.."><?= $request->info ?></textarea>
            </div>

            <!-- Perjanjian - CKEditor -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Perjanjian</label>
              <textarea id="agreement" name="agreement" class="form-control" placeholder="Perjanjian.."><?= $request->agreement ?></textarea>
            </div>

            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Countdown (detik)</label>
              <input type="number" required name="countdown" id="countdown"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                placeholder="Countdown..." value="<?= $request->countdown ?>" />
            </div>

            <?php
            $dynamic_fields = array();

            if (isset($request) && !empty($request->dynamic_fields)) {
                $decoded = json_decode($request->dynamic_fields, true);
                if (is_array($decoded)) {
                    $dynamic_fields = $decoded;
                }
            }
            ?>

            <div class="mt-6">
              <div class="flex items-center justify-between mb-3">
                <label class="block text-neutral-500 text-xs font-bold">Field Input Dinamis</label>

                <button type="button"
                  onclick="addDynamicField()"
                  class="px-4 py-2 bg-sky-500 text-white text-xs font-bold rounded-xl">
                  + Tambah Field
                </button>
              </div>

              <div id="dynamicFieldWrapper" class="space-y-3"></div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
              <button type="submit"
                name="sbmtBttn"
                id="sbmtBttn"
                class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                Update Data Kelas
              </button>
            </div>
          </form>

          <?php } else { ?>

          <form method="POST" action="<?= base_url() ?>classroom/save" class="space-y-5">

            <!-- Nama Kelas -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Nama Kelas</label>
              <input type="text" required name="classNm" id="classNm"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                placeholder="Nama Kelas..." />
            </div>

            <!-- Tgl Mulai -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Tgl Mulai</label>
              <input type="text" required readonly name="startDt" id="startDt"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 datetime" />
            </div>

            <!-- Tgl Selesai -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Tgl Selesai</label>
              <input type="text" required readonly name="endDt" id="endDt"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 datetime" />
            </div>

            <!-- Aktif -->
            <div>
              <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="active" id="active" value="1" checked
                  class="w-5 h-5 accent-sky-500" />
                <span class="text-xs font-bold text-zinc-600">Aktif</span>
              </label>
            </div>

            <!-- Deskripsi - CKEditor -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Deskripsi</label>
              <textarea id="info" name="info" class="form-control" placeholder="Deskripsi.."></textarea>
            </div>

            <!-- Perjanjian - CKEditor -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Perjanjian</label>
              <textarea id="agreement" name="agreement" class="form-control" placeholder="Perjanjian.."></textarea>
            </div>

            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Countdown (detik)</label>
              <input type="number" required value="15" name="countdown" id="countdown"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                placeholder="Countdown..." />
            </div>

            <div class="mt-6">
              <div class="flex items-center justify-between mb-3">
                <label class="block text-neutral-500 text-xs font-bold">Field Input Dinamis</label>

                <button type="button"
                  onclick="addDynamicField()"
                  class="px-4 py-2 bg-sky-500 text-white text-xs font-bold rounded-xl">
                  + Tambah Field
                </button>
              </div>

              <div id="dynamicFieldWrapper" class="space-y-3"></div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
              <button type="submit"
                name="sbmtBttn"
                id="sbmtBttn"
                class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                Submit Data Kelas
              </button>
            </div>
          </form>

          <?php } ?>

        </div>
      </div>

    </div>
  </main>

  <script type="text/javascript" src="<?= base_url() ?>dist/js/insert_class.js"></script>
  <script type="text/javascript">
    // Initialize CKEditor
    CKEDITOR.replace('info', {
      height: 200,
      toolbar: [
        ['Source'],
        ['Cut','Copy','Paste','PasteText','PasteFromWord','-','Print','SpellChecker'],
        ['Undo','Redo','-','Find','Replace','-','SelectAll','RemoveFormat'],
        ['Bold','Italic','Underline','Strike','-','Subscript','Superscript'],
        ['NumberedList','BulletedList','-','Outdent','Indent','Blockquote'],
        ['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock'],
        ['Link','Unlink','Anchor'],
        ['Image','Table','HorizontalRule','SpecialChar'],
        ['Styles','Format','Font','FontSize'],
        ['TextColor','BGColor'],
        ['Maximize','ShowBlocks']
      ]
    });

    CKEDITOR.replace('agreement', {
      height: 200,
      toolbar: [
        ['Source'],
        ['Cut','Copy','Paste','PasteText','PasteFromWord','-','Print','SpellChecker'],
        ['Undo','Redo','-','Find','Replace','-','SelectAll','RemoveFormat'],
        ['Bold','Italic','Underline','Strike','-','Subscript','Superscript'],
        ['NumberedList','BulletedList','-','Outdent','Indent','Blockquote'],
        ['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock'],
        ['Link','Unlink','Anchor'],
        ['Image','Table','HorizontalRule','SpecialChar'],
        ['Styles','Format','Font','FontSize'],
        ['TextColor','BGColor'],
        ['Maximize','ShowBlocks']
      ]
    });

    $(document).ready(function(e) {
      $("#usePassword").change(function(e) {
        var show = $(this).prop("checked");
        if (show)
          $(".usePassword").show();
        else
          $(".usePassword").hide();
      });
    });

    let dynamicFields = <?= json_encode($dynamic_fields) ?>;

    function renderDynamicFields() {
      const wrapper = document.getElementById('dynamicFieldWrapper');
      wrapper.innerHTML = '';

      dynamicFields.forEach((field, index) => {
        wrapper.innerHTML += `
          <div class="bg-gray-100 rounded-2xl p-4 border border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Label Field</label>
                <input type="text"
                  name="dynamic_label[]"
                  value="${field.label || ''}"
                  onkeyup="updateField(${index}, 'label', this.value)"
                  class="w-full h-12 bg-white rounded-xl px-4 text-xs font-bold outline-none"
                  placeholder="Contoh: Nama Peserta">
              </div>

              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Nama Variable</label>
                <input type="text"
                  name="dynamic_name[]"
                  value="${field.name || ''}"
                  onkeyup="updateField(${index}, 'name', this.value)"
                  class="w-full h-12 bg-white rounded-xl px-4 text-xs font-bold outline-none"
                  placeholder="contoh: nama_peserta">
              </div>

              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Tipe Input</label>
                <select name="dynamic_type[]"
                  onchange="updateField(${index}, 'type', this.value)"
                  class="w-full h-12 bg-white rounded-xl px-4 text-xs font-bold outline-none">
                  <option value="text" ${field.type === 'text' ? 'selected' : ''}>Text</option>
                  <option value="number" ${field.type === 'number' ? 'selected' : ''}>Number</option>
                  <option value="date" ${field.type === 'date' ? 'selected' : ''}>Date</option>
                  <option value="email" ${field.type === 'email' ? 'selected' : ''}>Email</option>
                  <option value="textarea" ${field.type === 'textarea' ? 'selected' : ''}>Textarea</option>
                  <option value="file" ${field.type === 'file' ? 'selected' : ''}>File Upload</option>
                </select>
              </div>

              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Wajib?</label>
                <div class="flex items-center gap-3 h-12">
                  <input type="checkbox"
                    name="dynamic_required[]"
                    value="1"
                    ${parseInt(field.required) === 1 ? 'checked' : ''}
                    onchange="updateField(${index}, 'required', this.checked ? 1 : 0)"
                    class="w-5 h-5 accent-sky-500">

                  <button type="button"
                    onclick="removeDynamicField(${index})"
                    class="ml-auto px-3 py-2 bg-red-500 text-white rounded-lg text-xs font-bold">
                    Hapus
                  </button>
                </div>
              </div>
            </div>
          </div>
        `;
      });
    }

    function addDynamicField() {
      dynamicFields.push({
        label: '',
        name: '',
        type: 'text',
        required: 0
      });

      renderDynamicFields();
    }

    function removeDynamicField(index) {
      dynamicFields.splice(index, 1);
      renderDynamicFields();
    }

    function updateField(index, key, value) {
      dynamicFields[index][key] = value;
    }

    document.addEventListener('DOMContentLoaded', renderDynamicFields);
  </script>

  <!-- FOOTER -->
  <?php include "includes/footer3.php" ?>
</body>
</html>

