<?php $sa = isset($sidebar_active) ? $sidebar_active : 'dashboard'; ?>
<style>
  .sidebar-link {
    transition: all 0.2s ease;
  }

  .sidebar-link:hover {
    color: #0ea5e9;
  }

  .sidebar-link.active {
    background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);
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

  .sidebar-link:not(.active) {
    color: #D0CECE;
  }

  .sidebar-link:not(.active) svg path {
    fill: #D0CECE !important;
  }

  .sidebar-link.download-link:not(.active) {
    color: #A02E2E;
  }

  .app-sidebar {
    scrollbar-color: #bae6fd transparent;
    scrollbar-width: thin;
  }

  .app-sidebar::-webkit-scrollbar,
  .master-menu-scroll::-webkit-scrollbar {
    width: 8px;
  }

  .app-sidebar::-webkit-scrollbar-track,
  .master-menu-scroll::-webkit-scrollbar-track {
    background: transparent;
  }

  .app-sidebar::-webkit-scrollbar-thumb,
  .master-menu-scroll::-webkit-scrollbar-thumb {
    background: #bae6fd;
    border: 2px solid #ffffff;
    border-radius: 999px;
  }

  .app-sidebar::-webkit-scrollbar-thumb:hover,
  .master-menu-scroll::-webkit-scrollbar-thumb:hover {
    background: #7dd3fc;
  }

  .master-menu-item {
    border-radius: 8px;
    display: block;
    font-size: 13px;
    font-weight: 800;
    min-height: 37px;
    padding: 10px 14px;
    transition: all 0.2s ease;
  }

  .master-menu-item:not(.active) {
    background: #e9e9e9;
    color: #6b6b6b;
  }

  .master-menu-item:not(.active):hover {
    background: #dedede;
    color: #4f4f4f;
    text-decoration: none;
  }

  .master-menu-item.active {
    background: #08aeea;
    box-shadow: none;
    color: #ffffff;
  }

  .master-menu-item.active:hover {
    color: #ffffff;
    text-decoration: none;
  }

  .sidebar-drawer-open {
    transform: translateX(0px) !important;
  }
  .sidebar-drawer-closed {
    transform: translateX(-280px) !important;
  }
</style>
<!-- Mobile Sidebar Backdrop Overlay -->
<div x-show="sidebarOpen" 
     x-transition:enter="transition-opacity ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false"
     class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 lg:hidden"
     x-cloak>
</div>

<aside class="app-sidebar fixed left-0 top-[72px] sm:top-[80px] lg:top-[80px] bottom-0 w-[260px] bg-white z-50 lg:z-40 overflow-y-auto border-r border-gray-100 shadow-2xl lg:shadow-none transition-transform duration-300 ease-in-out"
  :class="sidebarOpen ? 'sidebar-drawer-open' : 'sidebar-drawer-closed'">
  <div class="py-5 px-4">
    <!-- Mobile Sidebar Close Header -->
    <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-100 lg:hidden">
      <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Menu Navigasi</span>
      <button @click="sidebarOpen = false" type="button" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition" title="Tutup Menu">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <a href="<?php echo base_url(); ?>home" class="sidebar-link <?php echo $sa == 'dashboard' ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 mb-1">
      <svg width="24" height="24" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M15.75 10.125C15.4313 10.125 15.1643 10.017 14.949 9.801C14.7338 9.585 14.6258 9.318 14.625 9V4.5C14.625 4.18125 14.733 3.91425 14.949 3.699C15.165 3.48375 15.432 3.37575 15.75 3.375H22.5C22.8188 3.375 23.0861 3.483 23.3021 3.699C23.5181 3.915 23.6258 4.182 23.625 4.5V9C23.625 9.31875 23.517 9.58613 23.301 9.80213C23.085 10.0181 22.818 10.1258 22.5 10.125H15.75ZM4.5 14.625C4.18125 14.625 3.91425 14.517 3.699 14.301C3.48375 14.085 3.37575 13.818 3.375 13.5V4.5C3.375 4.18125 3.483 3.91425 3.699 3.699C3.915 3.48375 4.182 3.37575 4.5 3.375H11.25C11.5688 3.375 11.8361 3.483 12.0521 3.699C12.2681 3.915 12.3758 4.182 12.375 4.5V13.5C12.375 13.8188 12.267 14.0861 12.051 14.3021C11.835 14.5181 11.568 14.6258 11.25 14.625H4.5ZM15.75 23.625C15.4313 23.625 15.1643 23.517 14.949 23.301C14.7338 23.085 14.6258 22.818 14.625 22.5V13.5C14.625 13.1813 14.733 12.9143 14.949 12.699C15.165 12.4838 15.432 12.3758 15.75 12.375H22.5C22.8188 12.375 23.0861 12.483 23.3021 12.699C23.5181 12.915 23.6258 13.182 23.625 13.5V22.5C23.625 22.8188 23.517 23.0861 23.301 23.3021C23.085 23.5181 22.818 23.6258 22.5 23.625H15.75ZM4.5 23.625C4.18125 23.625 3.91425 23.517 3.699 23.301C3.48375 23.085 3.37575 22.818 3.375 22.5V18C3.375 17.6813 3.483 17.4143 3.699 17.199C3.915 16.9838 4.182 16.8758 4.5 16.875H11.25C11.5688 16.875 11.8361 16.983 12.0521 17.199C12.2681 17.415 12.3758 17.682 12.375 18V22.5C12.375 22.8188 12.267 23.0861 12.051 23.3021C11.835 23.5181 11.568 23.6258 11.25 23.625H4.5Z" fill="<?php echo $sa == 'dashboard' ? 'white' : '#D0CECE'; ?>" />
      </svg>

      <span class="text-xs font-bold">Dashboard</span>
    </a>
    <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
      <a href="<?php echo base_url(); ?>timeline" class="sidebar-link <?php echo $sa == 'timeline' ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 mb-1">
        <svg width="24" height="24" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M22.1667 3.5H5.83333C4.55 3.5 3.5 4.55 3.5 5.83333V22.1667C3.5 23.45 4.55 24.5 5.83333 24.5H22.1667C23.45 24.5 24.5 23.45 24.5 22.1667V5.83333C24.5 4.55 23.45 3.5 22.1667 3.5ZM9.33333 19.8333C8.69167 19.8333 8.16667 19.3083 8.16667 18.6667V12.8333C8.16667 12.1917 8.69167 11.6667 9.33333 11.6667C9.975 11.6667 10.5 12.1917 10.5 12.8333V18.6667C10.5 19.3083 9.975 19.8333 9.33333 19.8333ZM14 19.8333C13.3583 19.8333 12.8333 19.3083 12.8333 18.6667V9.33333C12.8333 8.69167 13.3583 8.16667 14 8.16667C14.6417 8.16667 15.1667 8.69167 15.1667 9.33333V18.6667C15.1667 19.3083 14.6417 19.8333 14 19.8333ZM18.6667 19.8333C18.025 19.8333 17.5 19.3083 17.5 18.6667V16.3333C17.5 15.6917 18.025 15.1667 18.6667 15.1667C19.3083 15.1667 19.8333 15.6917 19.8333 16.3333V18.6667C19.8333 19.3083 19.3083 19.8333 18.6667 19.8333Z" fill="#D0CECE" />
        </svg>

        <span class="text-xs font-bold">Dashboard Timeline</span>
      </a>

      <a href="<?php echo base_url(); ?>user" class="sidebar-link <?php echo $sa == 'user_account' ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 mb-1">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M6.24995 7C6.24995 5.47501 6.85575 4.01247 7.93409 2.93414C9.01242 1.8558 10.475 1.25 12 1.25C13.5249 1.25 14.9875 1.8558 16.0658 2.93414C17.1441 4.01247 17.75 5.47501 17.75 7C17.75 8.52499 17.1441 9.98753 16.0658 11.0659C14.9875 12.1442 13.5249 12.75 12 12.75C10.475 12.75 9.01242 12.1442 7.93409 11.0659C6.85575 9.98753 6.24995 8.52499 6.24995 7ZM11.798 14.261C11.841 14.2545 11.8844 14.2508 11.928 14.25H12.072C12.116 14.25 12.1593 14.2537 12.202 14.261L19.497 15.544L19.535 15.552C20.879 15.862 22.323 16.715 22.604 18.372L22.608 18.401L22.722 19.278V19.28C22.986 21.289 21.393 22.75 19.512 22.75C19.4705 22.7492 19.429 22.7459 19.388 22.74H4.48795C2.60695 22.74 1.01295 21.278 1.27795 19.268L1.39195 18.399L1.39695 18.369C1.67695 16.742 3.13295 15.841 4.47395 15.55L4.50295 15.544L11.798 14.261Z" fill="#D0CECE" />
        </svg>

        <span class="text-xs font-bold">User Account</span>
      </a>

    <?php endif; ?>

    <?php if ($this->session->userdata("position") != POSITION_PESERTA) : ?>
      <a href="<?php echo base_url(); ?>classroom" class="sidebar-link <?php echo $sa == 'assessment_room' ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 mb-1">
        <svg width="24" height="24" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M22.1667 3.5H5.83333C4.55 3.5 3.5 4.55 3.5 5.83333V22.1667C3.5 23.45 4.55 24.5 5.83333 24.5H22.1667C23.45 24.5 24.5 23.45 24.5 22.1667V5.83333C24.5 4.55 23.45 3.5 22.1667 3.5ZM9.33333 19.8333C8.69167 19.8333 8.16667 19.3083 8.16667 18.6667V12.8333C8.16667 12.1917 8.69167 11.6667 9.33333 11.6667C9.975 11.6667 10.5 12.1917 10.5 12.8333V18.6667C10.5 19.3083 9.975 19.8333 9.33333 19.8333ZM14 19.8333C13.3583 19.8333 12.8333 19.3083 12.8333 18.6667V9.33333C12.8333 8.69167 13.3583 8.16667 14 8.16667C14.6417 8.16667 15.1667 8.69167 15.1667 9.33333V18.6667C15.1667 19.3083 14.6417 19.8333 14 19.8333ZM18.6667 19.8333C18.025 19.8333 17.5 19.3083 17.5 18.6667V16.3333C17.5 15.6917 18.025 15.1667 18.6667 15.1667C19.3083 15.1667 19.8333 15.6917 19.8333 16.3333V18.6667C19.8333 19.3083 19.3083 19.8333 18.6667 19.8333Z" fill="#D0CECE" />
        </svg>

        <span class="text-xs font-bold">Assessment Room</span>
      </a>
    <?php endif; ?>
     <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
    <a href="<?php echo base_url(); ?>report_download" class="sidebar-link download-link <?php echo $sa == 'download_reports' ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 mb-1">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 16L7 11L8.4 9.55L11 12.15V4H13V12.15L15.6 9.55L17 11L12 16ZM6 20C5.45 20 4.97933 19.8043 4.588 19.413C4.19667 19.0217 4.00067 18.5507 4 18V15H6V18H18V15H20V18C20 18.55 19.8043 19.021 19.413 19.413C19.0217 19.805 18.5507 20.0007 18 20H6Z" fill="#A02E2E" />
      </svg>

      <span class="text-xs font-bold">Download Data</span>
    </a>
    <?php endif; ?>
    <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
      <?php 
        $master_data_controllers = ['question_type', 'duration_type', 'dictionary', 'lsq', 'mbti', 'tls', 'tkd', 'spm', 'epps', 'rule'];
        $is_master_data_active = $sa == 'master_data' || in_array($this->uri->segment(1), $master_data_controllers);
      ?>
      <div class="relative mb-1" x-data="{ open: <?php echo $is_master_data_active ? 'true' : 'false'; ?> }">
        <a href="javascript:void(0)" @click="open = !open" class="sidebar-link <?php echo $is_master_data_active ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 cursor-pointer select-none">
          <svg width="24" height="24" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.5 9.33335H24.5V6.41669C24.5 5.93058 24.3301 5.51758 23.9902 5.17769C23.6503 4.8378 23.2369 4.66746 22.75 4.66669H5.25C4.76389 4.66669 4.35089 4.83702 4.011 5.17769C3.67111 5.51835 3.50078 5.93135 3.5 6.41669V9.33335ZM3.5 16.3334H24.5V11.6667H3.5V16.3334ZM5.25 23.3334H22.75C23.2361 23.3334 23.6495 23.1634 23.9902 22.8235C24.3308 22.4836 24.5008 22.0702 24.5 21.5834V18.6667H3.5V21.5834C3.5 22.0695 3.67033 22.4829 4.011 22.8235C4.35167 23.1642 4.76467 23.3341 5.25 23.3334ZM5.0015 7.83069C4.77828 7.60746 4.66667 7.33058 4.66667 7.00002C4.66667 6.66946 4.77867 6.39258 5.00267 6.16935C5.22667 5.94613 5.50356 5.83413 5.83333 5.83335C6.16311 5.83258 6.44039 5.94458 6.66517 6.16935C6.88994 6.39413 7.00156 6.67102 7 7.00002C6.99844 7.32902 6.88644 7.6063 6.664 7.83185C6.44156 8.05741 6.16467 8.16902 5.83333 8.16669C5.502 8.16435 5.22394 8.05235 5.0015 7.83069ZM5.00267 14.8307C4.77828 14.6082 4.66667 14.3314 4.66667 14C4.66667 13.6687 4.77867 13.3918 5.00267 13.1694C5.22667 12.9469 5.50356 12.8349 5.83333 12.8334C6.16311 12.8318 6.44039 12.9438 6.66517 13.1694C6.88994 13.3949 7.00156 13.6718 7 14C6.99844 14.3282 6.88644 14.6055 6.664 14.8319C6.44156 15.0582 6.16467 15.1698 5.83333 15.1667C5.502 15.1636 5.22511 15.0516 5.00267 14.8307ZM5.00267 21.8307C4.77828 21.6082 4.66667 21.3314 4.66667 21C4.66667 20.6687 4.77867 20.3918 5.00267 20.1694C5.22667 19.9469 5.50356 19.8349 5.83333 19.8334C6.16311 19.8318 6.44039 19.9438 6.66517 20.1694C6.88994 20.3949 7.00156 20.6718 7 21C6.99844 21.3282 6.88644 21.6055 6.664 21.8319C6.44156 22.0582 6.16467 22.1698 5.83333 22.1667C5.502 22.1636 5.22511 22.0516 5.00267 21.8307Z" fill="#D0CECE" />
          </svg>
          <span class="text-xs font-bold">Master Data</span>
          <svg class="w-4 h-4 ml-auto transition-transform duration-200" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </a>

        <!-- Master Data Submenu (Accordion) -->
        <div x-show="open" 
          x-transition:enter="transition ease-out duration-200"
          x-transition:enter-start="opacity-0 -translate-y-1"
          x-transition:enter-end="opacity-100 translate-y-0"
          x-transition:leave="transition ease-in duration-150"
          x-transition:leave-start="opacity-100 translate-y-0"
          x-transition:leave-end="opacity-0 -translate-y-1"
          class="pt-1.5 pb-2 pl-3 pr-1"
          style="display: none;">
          
          <!-- Menu List -->
          <?php 
            $uri1 = $this->uri->segment(1); 
            $uri2 = $this->uri->segment(2);
          ?>
          <div class="flex flex-col gap-1.5">
            <a href="<?php echo base_url(); ?>question_type" class="master-menu-item <?php echo ($uri1 == 'question_type') ? 'active' : ''; ?>">
              Jenis Pertanyaan
            </a>
            <a href="<?php echo base_url(); ?>duration_type" class="master-menu-item <?php echo ($uri1 == 'duration_type') ? 'active' : ''; ?>">
              Jenis Durasi
            </a>
            <a href="<?php echo base_url(); ?>dictionary/dictionary_category" class="master-menu-item <?php echo ($uri1 == 'dictionary' && strpos($uri2, "category") != false) ? 'active' : ''; ?>">
              Kategori Kamus
            </a>
            <a href="<?php echo base_url(); ?>dictionary" class="master-menu-item <?php echo ($uri1 == 'dictionary' && strpos($uri2, "category") == false) ? 'active' : ''; ?>">
              Kamus
            </a>
            <a href="<?php echo base_url(); ?>lsq" class="master-menu-item <?php echo ($uri1 == 'lsq') ? 'active' : ''; ?>">
              Kamus LSQ
            </a>
            <a href="<?php echo base_url(); ?>mbti" class="master-menu-item <?php echo ($uri1 == 'mbti') ? 'active' : ''; ?>">
              Kamus MBTI
            </a>
            <a href="<?php echo base_url(); ?>tls" class="master-menu-item <?php echo ($uri1 == 'tls') ? 'active' : ''; ?>">
              Kamus TLS
            </a>
            <a href="<?php echo base_url(); ?>tkd" class="master-menu-item <?php echo ($uri1 == 'tkd') ? 'active' : ''; ?>">
              Kamus TKD
            </a>
            <a href="<?php echo base_url(); ?>spm" class="master-menu-item <?php echo ($uri1 == 'spm') ? 'active' : ''; ?>">
              Kamus SPM
            </a>
            <a href="<?php echo base_url(); ?>epps" class="master-menu-item <?php echo ($uri1 == 'epps') ? 'active' : ''; ?>">
              Kamus EPPS
            </a>
            <a href="<?php echo base_url(); ?>rule" class="master-menu-item <?php echo ($uri1 == 'rule') ? 'active' : ''; ?>">
              Rule Engine
            </a>
          </div>
        </div>
      </div>

      <a href="<?php echo base_url(); ?>Contract" class="sidebar-link <?php echo $sa == 'contract' ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 mb-1">
        <svg width="24" height="24" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M6.43254 0.756226C6.38098 0.756226 6.32512 0.756226 6.27355 0.760522C4.81691 0.794897 3.02855 1.22029 0.80707 2.20857V18.1672C3.41527 16.9297 5.3884 16.573 6.99973 16.7449C8.43918 16.8953 9.56496 17.4582 10.5919 18.0855H11.3782C12.4052 17.4582 13.531 16.8953 14.9704 16.7449C16.5818 16.573 18.5583 16.9297 21.1665 18.1672V2.20857C18.945 1.22029 17.1575 0.794897 15.7009 0.760522C15.645 0.760522 15.5935 0.756226 15.5419 0.756226C15.3829 0.756226 15.2239 0.760522 15.0736 0.769116C13.5353 0.855054 12.3794 1.38357 11.3782 2.14412H10.5919C9.59504 1.38357 8.43488 0.855054 6.8966 0.769116C6.74621 0.760522 6.59152 0.756226 6.43254 0.756226ZM10.9958 2.95623C11.1892 2.95623 11.3997 3.00349 11.5458 3.08083L16.5259 5.96404C16.8439 6.14021 16.8439 6.4324 16.5259 6.61716L11.5458 9.49177C11.2364 9.67654 10.7509 9.67654 10.4415 9.49177L5.44855 6.61716C5.13488 6.4324 5.13488 6.14021 5.44855 5.96404L10.4415 3.08083C10.5876 3.00349 10.781 2.95623 10.9958 2.95623ZM7.1716 5.64607C6.24348 5.62888 5.74934 6.2906 6.38957 6.69021C6.80207 6.89646 7.40793 6.87927 7.79465 6.65583C8.17277 6.4281 8.20285 6.06716 7.8591 5.82224C7.67434 5.71482 7.42941 5.65037 7.1716 5.64607ZM14.8458 5.65037C13.9521 5.66755 13.5009 6.31638 14.1454 6.7031C14.5579 6.91365 15.1724 6.90076 15.5634 6.67302C15.9458 6.44529 15.9716 6.07576 15.615 5.83083C15.4345 5.72771 15.1896 5.65896 14.9318 5.65037H14.8458ZM11.0216 5.65037C10.738 5.64607 10.463 5.71482 10.2611 5.83083C9.82277 6.07146 9.81418 6.47966 10.2353 6.72888C10.6607 6.9781 11.3439 6.96951 11.7435 6.7031C12.388 6.31638 11.9411 5.65896 11.0216 5.65037ZM4.96301 7.41208C5.02746 7.41638 5.1091 7.43357 5.20363 7.48083L9.99465 10.2523C10.304 10.4285 10.5489 10.8625 10.5489 11.2191V16.3625C10.5489 16.7191 10.304 16.8652 9.99465 16.689L5.20793 13.9219C4.88996 13.7371 4.64074 13.3117 4.64074 12.9508V7.8074C4.64074 7.54099 4.76965 7.41208 4.96301 7.41208ZM17.0501 7.41208C17.2306 7.41208 17.3595 7.54099 17.3595 7.8074V12.9508C17.3595 13.3117 17.1017 13.7371 16.8009 13.9219L12.0099 16.689C11.7005 16.8652 11.4556 16.7191 11.4556 16.3625V11.2191C11.4556 10.8625 11.7005 10.4285 12.0099 10.2523L16.8009 7.48083C16.8911 7.43357 16.9814 7.41638 17.0501 7.41208ZM9.1009 10.2265H9.05363C8.8259 10.2437 8.6884 10.4328 8.6884 10.725C8.66262 11.1719 8.99777 11.7605 9.41457 12.0054C9.83566 12.2461 10.1708 12.0527 10.1536 11.5801C10.1622 10.9699 9.58215 10.2437 9.1009 10.2265ZM14.7255 11.1633C14.2443 11.1676 13.6599 11.9023 13.6642 12.5125C13.6685 12.9594 13.995 13.1312 14.4032 12.8949C14.8071 12.6586 15.1337 12.1086 15.138 11.6574C15.138 11.3695 14.9962 11.1804 14.7728 11.1633H14.7255ZM5.40559 12.1301C5.17355 12.1429 5.03176 12.332 5.03176 12.6285C5.01027 13.0797 5.34543 13.664 5.76223 13.909C6.18332 14.1453 6.51848 13.9519 6.50129 13.475C6.50129 12.8519 5.89543 12.1086 5.40559 12.1301ZM6.16184 17.5054C4.78684 17.5183 3.07539 17.9265 0.806641 19.0523V20.8785C3.41484 19.641 5.3884 19.2843 6.99973 19.4562C7.79894 19.5422 8.49934 19.7527 9.13957 20.0277C8.93762 20.2898 8.73996 20.5992 8.5423 20.9601H13.5782C13.3204 20.6078 13.0712 20.2984 12.8177 20.032C13.4622 19.7527 14.1669 19.5422 14.9704 19.4562C16.5818 19.2843 18.5583 19.641 21.1665 20.8785V19.0523C18.8849 17.9222 17.1661 17.5097 15.7868 17.5054H15.6536C15.4474 17.5097 15.2497 17.5226 15.0564 17.5441C13.5954 17.6988 12.4954 18.3176 11.3782 19.0222V19.0351C11.0989 18.9492 10.8196 18.932 10.5446 18.9922C9.44895 18.3004 8.35324 17.6945 6.91809 17.5441C6.67746 17.5183 6.42394 17.5054 6.16184 17.5054Z" fill="#D0CECE" />
        </svg>

        <span class="text-xs font-bold">Organisasi</span>
      </a>
    <?php endif; ?>

    <a href="<?php echo base_url(); ?>Violation" class="sidebar-link <?php echo $sa == 'violation_log' ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 mb-1">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2L1 21H23L12 2ZM13 18H11V16H13V18ZM13 14H11V9H13V14Z" fill="<?php echo $sa == 'violation_log' ? 'white' : '#D0CECE'; ?>" />
      </svg>
      <span class="text-xs font-bold">Log Pelanggaran</span>
    </a>

    <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
      <a href="<?php echo base_url(); ?>Screenshot" class="sidebar-link <?php echo $sa == 'exam_screenshots' ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 mb-1">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9 3L7.17 5H4C2.9 5 2 5.9 2 7V19C2 20.1 2.9 21 4 21H20C21.1 21 22 20.1 22 19V7C22 5.9 21.1 5 20 5H16.83L15 3H9ZM12 18C9.24 18 7 15.76 7 13C7 10.24 9.24 8 12 8C14.76 8 17 10.24 17 13C17 15.76 14.76 18 12 18ZM12 10C10.34 10 9 11.34 9 13C9 14.66 10.34 16 12 16C13.66 16 15 14.66 15 13C15 11.34 13.66 10 12 10Z" fill="<?php echo $sa == 'exam_screenshots' ? 'white' : '#D0CECE'; ?>" />
        </svg>
        <span class="text-xs font-bold">Screenshot Ujian</span>
      </a>
    <?php endif; ?>

    <a href="<?php echo base_url(); ?>home/profile" class="sidebar-link <?php echo $sa == 'profile' ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 mb-1">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M6.25 7C6.25 5.475 6.856 4.012 7.934 2.934C9.012 1.856 10.475 1.25 12 1.25C13.525 1.25 14.988 1.856 16.066 2.934C17.144 4.012 17.75 5.475 17.75 7C17.75 8.525 17.144 9.988 16.066 11.066C14.988 12.144 13.525 12.75 12 12.75C10.475 12.75 9.012 12.144 7.934 11.066C6.856 9.988 6.25 8.525 6.25 7Z" fill="<?php echo $sa == 'profile' ? 'white' : '#D0CECE'; ?>" />
        <path d="M11.798 14.261L4.503 15.544C3.133 15.841 1.677 16.742 1.397 18.369L1.392 18.399L1.278 19.268C1.013 21.278 2.607 22.74 4.488 22.74H19.388C19.429 22.746 19.471 22.749 19.512 22.75C21.393 22.75 22.986 21.289 22.722 19.28L22.608 18.401L22.604 18.372C22.323 16.715 20.879 15.862 19.535 15.552L19.497 15.544L12.202 14.261C12.159 14.254 12.116 14.25 12.072 14.25H11.928C11.884 14.25 11.841 14.255 11.798 14.261Z" fill="<?php echo $sa == 'profile' ? 'white' : '#D0CECE'; ?>" />
      </svg>
      <span class="text-xs font-bold">Profile</span>
    </a>

    <a href="<?php echo base_url(); ?>home/changepass" class="sidebar-link <?php echo $sa == 'password' ? 'active' : ''; ?> flex items-center gap-3 px-4 py-3 mb-1">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zM12 17c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1s3.1 1.39 3.1 3.1v2z" fill="<?php echo $sa == 'password' ? 'white' : '#D0CECE'; ?>" />
      </svg>
      <span class="text-xs font-bold">Password</span>
    </a>

    <div class="mt-6 pt-4 border-t border-gray-100">
      <a href="<?php echo base_url(); ?>home/logout" class="sidebar-link flex items-center gap-3 px-4 py-3 hover:text-red-500" style="color:#0ea5e9">
        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" stroke="#0ea5e9" />
        </svg>
        <span class="text-xs font-bold" style="color:#0ea5e9">Logout</span>
      </a>
    </div>
  </div>
</aside>
