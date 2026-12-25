<div class="modal fade enroll-modal" id="enroll-dialog" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-enroll-dialog" role="document">
    <div class="modal-content modal-enroll-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title">
          <span class="glyphicon glyphicon-envelope"></span>
          &nbsp; <strong>Browse Permohonan Lembaga Pengguna</strong>
        </h4>
      </div>

      <div class="modal-body modal-enroll-body">
        <div class="ara-table-scroll-x">
        <table class="table table-bordered table-hover table-stock" id="StockTable" style="width:100%;">
          <thead>
            <tr>
              <th width="30px" class="text-center">No.</th>
              <th>Username</th>
              <th>Nama Peserta</th>
              <th>Jenis Kelamin</th>
              <th width="100px">Tgl Lahir</th>
              <th width="130px">NIP</th>
              <th width="160px">Jabatan</th>
              <th width="160px">Unit Kerja</th>
              <th width="90px" class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              $i = 1;
              if (sizeof($list) > 0) {
                foreach ($list as $l) : 
            ?>
              <tr>
                <td align="center"><?php echo $i ?>.</td>
                <td><?php echo $l->username ?></td>
                <td><?php echo $l->employee_name ?></td>
                <td><?php echo $l->gender == "M" ? "Pria" : "Wanita" ?></td>
                <td><?php echo ($l->birthDt == null) ? "-" : date('d M Y', strtotime($l->birthDt)) ?></td>
                <td><?php echo $l->nip ?></td>
                <td><?php echo $l->jabatan ?></td>
                <td><?php echo $l->unker ?></td>
                <td align="center">
                  <a href="<?php echo base_url() ?>Classroom/enroll_user?classID=<?php echo $req ?>&userID=<?php echo $l->userID ?>" class="btn btn-primary btn-xs choose">
                    <span class="fa fa-plus"></span> Pilih
                  </a>
                </td>
              </tr>
            <?php 
                $i++;
                endforeach; 
              }
            ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>
</div>