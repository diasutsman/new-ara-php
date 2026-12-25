<!-- Modal Dialog -->
<div class="modal fade" id="dialog-simple" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="glyphicon glyphicon-file"></span> &nbsp; <strong>Report Parameter</strong></h4>
      </div>
      <div class="modal-body">
        <table class="table">
          <tr>
            <td width="40%"><strong>Lembaga Produsen</strong></td>
            <td>
              <select id="cbpt" name="cbpt" class="form-control">
                <option value="%">Semua Lembaga</option>
                <?php foreach ($users as $u) : ?>
                    <option value="<?php echo $u->businessID ?>"><?php echo $u->businessNm ?></option>
                <?php endforeach; ?>
              </select>
            </td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" id="btsimple" class="btn btn-success"><span class="glyphicon glyphicon-print"></span> &nbsp; Print Data</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->