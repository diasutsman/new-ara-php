<!-- Modal Dialog -->
<div class="modal fade" id="dialog-peserta" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="glyphicon glyphicon-paste"></span> &nbsp; <strong>Filter Peserta <span id="copyTitle"></span></strong></h4>
      </div>
      <div class="modal-body">
        <table class="table">
          <tr>
            <td width="40%"><strong>Assessment Room</strong></td>
            <td>
              <select id="classID" name="classID" class="form-control">
                <option value="">Semua Assessment Room</option>
                <option value="-1">Belum Diassign</option>
                <?php foreach ($destinations as $d) : 
                    if ($d->classID != $req) { ?>
                    <option value="<?php echo $d->classID ?>"><?php echo $d->classNm ?></option>
                <?php 
                    }
                    endforeach; ?>
              </select>
            </td>
          </tr>
          <tr>
            <td width="40%"><strong>Organisasi</strong></td>
            <td>
              <select id="contractID" name="contractID" class="form-control">
                <option value="">Semua Organisasi</option>
                <option value="-1">Non Organisasi</option>
                <?php foreach($contracts as $c){ ?>
                    <option value="<?= $c->contract_no ?>">
                        <?= htmlspecialchars($c->nama_organisasi)." (".$c->contract_no.")" ?>
                    </option>
                <?php } ?>
              </select>
            </td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <strong class="d_none" id="loadingBar">Loading...</strong>
        <button type="button" id="btConfirmFilter" class="btn btn-success"><span class="glyphicon glyphicon-filter"></span> &nbsp; Filter Data</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->