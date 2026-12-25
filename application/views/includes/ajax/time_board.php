<!-- Timeline Section -->
<div class="timeline-card">
  <div class="timeline-inner">
    <div class="timeline-header">
      <div class="timeline-icon">
        <span class="fa fa-line-chart"></span>
      </div>

      <div>
        <div class="timeline-subtitle">
          Timeline Assessment Room
        </div>

        <div class="timeline-title">
          &quot;<?php echo htmlspecialchars($classrooms->classNm, ENT_QUOTES, 'UTF-8'); ?>&quot;
        </div>
      </div>
    </div>

    <div class="timeline-wrap">

      <!-- Tombol kiri tanpa animasi -->
      <button
        type="button"
        class="timeline-arrow left"
        onclick="
          var track = document.getElementById('timeline-track');
          if (track) {
            track.scrollLeft -= 260;
          }
        ">
        <span class="fa fa-chevron-left"></span>
      </button>

      <div class="timeline-line"></div>

      <div class="timeline-track" id="timeline-track">
        <?php
          $jum = 0;

          foreach ($classrooms->exams as $exam):

            $is_complete = ((int) $exam->jml_user_real > 0);

            $is_active = (
              (int) $exam->jml_user > 0 ||
              (int) $jum > 0
            );

            $state = $is_complete
              ? 'complete'
              : ($is_active ? 'active' : 'locked');

            $is_open = ($is_complete || $is_active);

            $jum = (int) $exam->jml_user_real;
        ?>

          <div class="timeline-item">

            <div class="timeline-dot <?php echo $state; ?>">
              <?php if ($is_complete): ?>

                <span class="fa fa-check"></span>

              <?php elseif ($is_active): ?>

                <span class="fa fa-clock-o"></span>

              <?php else: ?>

                <span class="fa fa-lock"></span>

              <?php endif; ?>
            </div>

            <div
              class="timeline-label"
              title="<?php echo htmlspecialchars($exam->examTitle, ENT_QUOTES, 'UTF-8'); ?>">

              <?php echo htmlspecialchars($exam->examTitle, ENT_QUOTES, 'UTF-8'); ?>
            </div>

            <div class="timeline-badge <?php echo $is_open ? 'open' : 'locked'; ?>">

              <span class="fa <?php echo $is_open ? 'fa-check' : 'fa-lock'; ?>"></span>

              <?php echo $is_open ? 'Open' : 'Locked'; ?>
            </div>

            <?php if ((int) $exam->stopGap === 1): ?>

              <label class="timeline-stopgap">

                <input
                  type="checkbox"
                  value="1"
                  class="chkStopGap"
                  data-id="<?php echo htmlspecialchars($exam->examID, ENT_QUOTES, 'UTF-8'); ?>"
                  <?php echo ((int) $exam->proceed === 1) ? 'checked' : ''; ?>
                />

                Proceed
              </label>

            <?php endif; ?>

            <div class="timeline-counts">

              <?php if ((int) $exam->jml_user_real > 0): ?>

                <a
                  href="javascript:void(0)"
                  class="btnTags"
                  data-title="<?php echo htmlspecialchars($exam->examTitle, ENT_QUOTES, 'UTF-8'); ?>"
                  data-exam="<?php echo htmlspecialchars($exam->examID, ENT_QUOTES, 'UTF-8'); ?>">

                  <span class="timeline-count done">
                    <?php echo (int) $exam->jml_user_real; ?>
                  </span>
                </a>

              <?php endif; ?>

              <?php if ((int) $exam->jml_user > 0): ?>

                <a
                  href="javascript:void(0)"
                  class="btnProgress"
                  data-title="<?php echo htmlspecialchars($exam->examTitle, ENT_QUOTES, 'UTF-8'); ?>"
                  data-exam="<?php echo htmlspecialchars($exam->examID, ENT_QUOTES, 'UTF-8'); ?>">

                  <span class="timeline-count progress">
                    <?php echo (int) $exam->jml_user; ?>
                  </span>
                </a>

              <?php endif; ?>

            </div>
          </div>

        <?php endforeach; ?>
      </div>

      <!-- Tombol kanan tanpa animasi -->
      <button
        type="button"
        class="timeline-arrow right"
        onclick="
          var track = document.getElementById('timeline-track');
          if (track) {
            track.scrollLeft += 260;
          }
        ">
        <span class="fa fa-chevron-right"></span>
      </button>

    </div>
  </div>
</div>


<!-- Progress Table Section -->
<div class="bg-zinc-100 rounded-[20px] p-6">

  <!-- Table Header -->
  <div class="flex items-center gap-2 mb-6">

    <svg
      class="w-8 h-8 text-sky-400"
      fill="none"
      stroke="currentColor"
      stroke-width="1.5"
      viewBox="0 0 24 24">

      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0112 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125">
      </path>
    </svg>

    <div>
      <div class="text-sky-400 text-xs">
        Tabel Progress Assessment Room
      </div>

      <div class="text-sky-400 text-xl font-bold">
        "<?php echo htmlspecialchars($classrooms->classNm, ENT_QUOTES, 'UTF-8'); ?>"
      </div>
    </div>

  </div>


  <!-- Legend -->
  <div class="flex flex-wrap items-center gap-4 mb-4 text-xs font-bold text-neutral-600">

    <div class="flex items-center gap-2">
      <span class="inline-block w-4 h-4 rounded bg-green-500"></span>
      Sudah ada waktu
    </div>

    <div class="flex items-center gap-2">
      <span class="inline-block w-4 h-4 rounded bg-amber-500"></span>
      Sudah mulai
    </div>

    <div class="flex items-center gap-2">
      <span class="inline-block w-4 h-4 rounded bg-zinc-300"></span>
      Belum mulai
    </div>

    <div class="flex items-center gap-2">
      <span class="inline-block w-4 h-4 rounded bg-red-500"></span>
      Timer dinonaktifkan
    </div>

  </div>


  <!-- Progress Table -->
  <div class="progress-table-container ara-table-scroll-x">

    <table class="w-full text-xs" id="userTable">

      <thead>
        <tr>

          <th
            class="text-left text-neutral-500 font-bold py-3 px-3"
            style="width:30px">
            No.
          </th>

          <th class="text-left text-neutral-500 font-bold py-3 px-3 w-40">
            Nama User

            <svg
              class="w-3 h-3 inline ml-1 text-stone-300"
              fill="currentColor"
              viewBox="0 0 16 14">

              <path d="M3 5l5-5 5 5H3zM3 9l5 5 5-5H3z"></path>
            </svg>
          </th>

          <?php foreach ($classrooms->exams as $exam): ?>

            <th class="text-center text-neutral-500 font-bold py-3 px-1 w-24">

              <?php echo htmlspecialchars($exam->examTitle, ENT_QUOTES, 'UTF-8'); ?>

              <svg
                class="w-3 h-3 inline ml-0.5 text-stone-300"
                fill="currentColor"
                viewBox="0 0 16 14">

                <path d="M3 5l5-5 5 5H3zM3 9l5 5 5-5H3z"></path>
              </svg>

            </th>

          <?php endforeach; ?>

        </tr>
      </thead>


      <tbody>

        <?php
          $this->load->helper("my_time_helper");

          $i = 0;

          if (isset($view_user)):
            foreach ($view_user as $value):
              $i++;
        ?>

          <tr class="bg-white rounded-xl">

            <td
              class="py-2 px-3 rounded-l-xl text-neutral-500 font-bold"
              style="width:30px">

              <?php echo $i; ?>
            </td>

            <td class="py-2 px-3 text-neutral-500 font-bold">

              <?php echo htmlspecialchars($value->employee_name, ENT_QUOTES, 'UTF-8'); ?>
            </td>


            <?php foreach ($classrooms->exams as $exam): ?>

              <?php
                $has_response = isset(
                  $response[$value->userID][$exam->examID]
                );

                $response_data = $has_response
                  ? $response[$value->userID][$exam->examID]
                  : null;

                $is_disabled = (
                  $has_response &&
                  isset($response_data->timerDisabled) &&
                  (int) $response_data->timerDisabled === 1
                );

                $elapsed = (
                  $has_response &&
                  isset($response_data->elapsed) &&
                  $response_data->elapsed !== null
                )
                  ? (int) $response_data->elapsed
                  : 0;

                $duration = (
                  isset($exam->duration) &&
                  (int) $exam->duration > 0
                )
                  ? (int) $exam->duration * (int) $exam->toSeconds
                  : 0;


                /*
                 * Penentuan warna elapsed:
                 *
                 * Merah  : timerDisabled = 1
                 * Hijau  : elapsed > 0
                 * Kuning : response sudah ada tetapi elapsed masih 0
                 * Abu    : belum ada response
                 */
                if ($is_disabled) {

                  $elapsed_class = 'bg-red-500';
                  $elapsed_icon  = 'fa-ban';
                  $elapsed_title = 'Timer dinonaktifkan';

                } elseif ($elapsed > 0) {

                  $elapsed_class = 'bg-green-500';
                  $elapsed_icon  = 'fa-check-circle';
                  $elapsed_title = 'Sudah ada waktu pengerjaan';

                } elseif ($has_response) {

                  $elapsed_class = 'bg-amber-500';
                  $elapsed_icon  = 'fa-clock-o';
                  $elapsed_title = 'Sudah mulai, waktu masih nol';

                } else {

                  $elapsed_class = 'bg-zinc-300';
                  $elapsed_icon  = 'fa-minus-circle';
                  $elapsed_title = 'Belum mulai';
                }
              ?>

              <td class="py-1 px-1">

                <!-- Durasi maksimal -->
                <div
                  class="bg-zinc-500 text-white text-xs font-bold text-center py-1.5 rounded-sm"
                  title="Durasi maksimal">

                  <span class="fa fa-hourglass-end"></span>
                  &nbsp;

                  <?php
                    echo ($duration > 0)
                      ? time_from_seconds($duration)
                      : "-";
                  ?>
                </div>


                <!-- Waktu pengerjaan -->
                <div
                  class="label-elapsed <?php echo $elapsed_class; ?> text-white text-xs font-bold text-center py-1.5 rounded-sm mt-0.5"
                  role="button"
                  tabindex="0"
                  data-user="<?php echo htmlspecialchars($value->userID, ENT_QUOTES, 'UTF-8'); ?>"
                  data-exam="<?php echo htmlspecialchars($exam->examID, ENT_QUOTES, 'UTF-8'); ?>"
                  data-timer="<?php echo $is_disabled ? 1 : 0; ?>"
                  data-exists="<?php echo $has_response ? 1 : 0; ?>"
                  title="<?php echo htmlspecialchars(
                    $is_disabled
                      ? 'Klik untuk mengaktifkan kembali timer'
                      : ($has_response
                        ? 'Klik untuk menghentikan timer'
                        : 'Peserta belum memulai tahap ini'),
                    ENT_QUOTES,
                    'UTF-8'
                  ); ?>">

                  <span class="fa <?php echo $elapsed_icon; ?>"></span>
                  &nbsp;

                  <?php
                    if ($duration <= 0 && !$has_response) {
                      echo "-";
                    } else {
                      echo time_from_seconds($elapsed);
                    }
                  ?>

                </div>

              </td>

            <?php endforeach; ?>

          </tr>

        <?php
            endforeach;
          endif;
        ?>

      </tbody>
    </table>

  </div>
</div>