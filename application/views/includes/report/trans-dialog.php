<!-- Modal Dialog -->
<div class="modal fade" id="dialog-trans" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="glyphicon glyphicon-file"></span> &nbsp; <strong>Report Parameter</strong></h4>
      </div>
      <div class="modal-body">
        <table class="table">
          <tr>
            <td width="40%"><strong>Lembaga Pengguna</strong></td>
            <td>
              <select id="cblvlk" name="cblvlk" class="form-control">
                <option value="%">Semua Lembaga</option>
                <?php foreach ($users as $u) : ?>
                    <option value="<?php echo $u->typeID ?>"><?php echo $u->typeNm ?></option>
                <?php endforeach; ?>
              </select>
            </td>
          </tr>
          <tr>
            <td width="40%"><strong>Status</strong></td>
            <td>
              <select id="cbstatus" name="cbstatus" class="form-control">
                <option value="%">Semua</option>
                <option value="A">Approved</option>
                <option value="C">Canceled</option>
                <option value="R">Rejected</option>
                <option value="P">On Progress</option>
              </select>
            </td>
          </tr>
          <tr>
              <td width="40%"><strong>From Date</strong></td>
              <td>
                <input id="txtsd" type="text" readonly class="date form-control" />
              </td>
          </tr>
          <tr>
              <td><strong>To Date</strong></td>
              <td>
                <input id="txted" type="text" readonly class="date form-control" />
              </td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" id="btprint" class="btn btn-success"><span class="glyphicon glyphicon-print"></span> &nbsp; Print Data</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->