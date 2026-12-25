
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar">
    <!-- search form -->
    
    <!-- /.search form -->
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu">
      <li class="header">MAIN NAVIGATION</li>

      <?php if ($this->session->userdata("position") == POSITION_PESERTA) { ?>
        <li class="treeview">
          <a id="mn-dashboard" href="<?php echo base_url(); ?>home/profile">
            <i class="fa fa-edit"></i> <span>Profil Saya</span>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
      <?php } else { ?>
        <li class="treeview">
          <a id="mn-dashboard" href="<?php echo base_url(); ?>home">
            <i class="fa fa-home"></i> <span>Beranda</span>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
      <?php } ?>
      
      <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
        <li class="treeview">
        <a id="mn-stats" href="<?php echo base_url(); ?>timeline">
          <i class="fa fa-line-chart"></i> <span>Dashboard Timeline</span>
          <span class="pull-right-container">
          </span>
        </a>
      <!-- </li>
        <li class="treeview">
        <a id="mn-gis" href="<?php echo base_url(); ?>gis">
          <i class="fa fa-globe"></i> <span>Dashboard WEB-GIS</span>
          <span class="pull-right-container">
          </span>
        </a>
      </li> -->
        <li class="treeview">
          <a id="mn-user" href="<?php echo base_url(); ?>user">
            <i class="fa fa-user"></i>
            <span>User Account</span>
            <span class="pull-right-container">
            </span>
          </a>
        </li>
        
      <?php endif; ?>

      <?php if ($this->session->userdata("position") != POSITION_PESERTA) : ?>
      <li class="treeview">
        <a id="mn-project" href="<?php echo base_url(); ?>classroom">
          <i class="fa fa-fort-awesome"></i>
          <span>Assessment Room</span>
        </a>
      </li>
      <?php endif; ?>

      <li class="treeview">
        <a id="mn-violation" href="<?php echo base_url(); ?>Violation">
          <i class="fa fa-exclamation-triangle"></i>
          <span>Log Pelanggaran</span>
        </a>
      </li>

      <!-- <li class="treeview">
        <a id="mn-api" href="<?php echo base_url(); ?>log">
          <i class="fa fa-list"></i>
          <span>API Log</span>
        </a>
      </li> -->

      <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
      <li class="treeview">
        <a id="mn-master" href="#">
          <i class="fa fa-cubes"></i>
          <span>Master Data</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul id="group-master" class="treeview-menu">
          <!-- <li><a id="mn-type" href="<?php echo base_url(); ?>cert_type"><i class="fa fa-circle-o"></i> Lembaga Pengguna</a></li>
          <li><a id="mn-expense" href="<?php echo base_url(); ?>business_type"><i class="fa fa-circle-o"></i> Lembaga Produsen</a></li> -->
          <li><a id="mn-faq" href="<?php echo base_url(); ?>question_type"><i class="fa fa-circle-o"></i> Jenis Pertanyaan</a></li>
          <li><a id="mn-group" href="<?php echo base_url(); ?>duration_type"><i class="fa fa-circle-o"></i> Jenis Durasi</a></li>
          <li><a id="mn-dictionary-category" href="<?php echo base_url(); ?>dictionary/dictionary_category"><i class="fa fa-circle-o"></i> Kategori Kamus</a></li>
          <li><a id="mn-dictionary" href="<?php echo base_url(); ?>dictionary"><i class="fa fa-circle-o"></i> Kamus</a></li>
          <li><a id="mn-lsq" href="<?php echo base_url(); ?>lsq"><i class="fa fa-circle-o"></i> Kamus LSQ</a></li>
          <li><a id="mn-mbti" href="<?php echo base_url(); ?>mbti"><i class="fa fa-circle-o"></i> Kamus MBTI</a></li>
          <li><a id="mn-tls" href="<?php echo base_url(); ?>tls"><i class="fa fa-circle-o"></i> Kamus TLS</a></li>
          <li><a id="mn-tkd" href="<?php echo base_url(); ?>tkd"><i class="fa fa-circle-o"></i> Kamus TKD</a></li>
          <li><a id="mn-spm" href="<?php echo base_url(); ?>spm"><i class="fa fa-circle-o"></i> Kamus SPM</a></li>
          <li><a id="mn-epps" href="<?php echo base_url(); ?>epps"><i class="fa fa-circle-o"></i> Kamus EPPS</a></li>
        </ul>
      </li>
      <?php endif; ?>
      <li class="treeview">
        <a id="mn-faqs" href="<?php echo base_url(); ?>Rule">
          <i class="fa fa-server"></i>
          <span>Rule Engine</span>
          <span class="pull-right-container">
          </span>
        </a>
      </li>
      <li class="treeview">
        <a id="mn-blast" href="<?php echo base_url(); ?>Blast">
          <i class="fa fa-envelope"></i>
          <span>Blast Message</span>
          <span class="pull-right-container">
          </span>
        </a>
      </li>
      <?php // if ($this->session->userdata("position") == POSITION_ADMIN ) : ?>
      <!-- <li class="treeview">
        <a id="mn-finance" href="<?php echo base_url(); ?>report">
          <i class="fa fa-bar-chart"></i>
          <span>Reports</span>
          <span class="pull-right-container">
          </span>
        </a>
      </li> -->
      <?php // endif; ?>

      <?php // if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
       <!-- <li class="treeview">
          <a id="mn-settings" href="javascript:void(0)">
            <i class="fa fa-wrench"></i>
            <span>Configuration</span>
            <span class="pull-right-container">
            </span>
          </a>
        </li> -->
      <?php // endif; ?>

     
       <!--<li class="treeview">
          <a href="<?php echo base_url() ?>dist/manual/Manual Online Assessment_v1.1.0.pdf" target="_blank">
            <i class="fa fa-book"></i>
            <span>Manual</span>
            <span class="pull-right-container">
            </span>
          </a>
        </li>-->
    
    </ul>
  </section>
  <!-- /.sidebar -->
</aside>