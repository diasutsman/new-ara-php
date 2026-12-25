<!-- Modal Dialog -->
<div class="modal fade" id="dialog-notes" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="glyphicon glyphicon-file"></span> &nbsp; <strong>Report Parameter</strong></h4>
      </div>
      <div class="modal-body">
        <input type="hidden" id="prop_id" name="prop_id" />
        <input type="hidden" id="propNm" name="propNm" />
        <table class="table">
          <tr>
            <td width="135px"><strong>Keterangan</strong></td>
            <td>
              <span id="spket"></span>
              <textarea class="form-control" id="ket" name="ket" placeholder="Keterangan..." style="min-height: 150px"></textarea>
            </td>
          </tr>
          <tr>
              <td><strong>Status</strong></td>
              <td>
                <span id="spstats"></span>
                <select id="stats" name="stats" class="form-control">
                  <option value="-1">Tidak Diterapkan</option>
                  <option value="0">Tidak Memenuhi</option>
                  <option value="1">Memenuhi</option>
                </select>
              </td>
          </tr>
          <tr>
            <td colspan="2" class="error" id="error" align="center"></td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" id="btsave" class="btn btn-success"><span class="glyphicon glyphicon-floppy-disk"></span> &nbsp; Simpan Data</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->