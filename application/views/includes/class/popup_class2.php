<!-- Modal Dialog -->
<div class="modal fade" id="dialog-copy2" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="glyphicon glyphicon-paste"></span> &nbsp; <strong>Copy Exam <span id="copyTitle2"></span></strong></h4>
      </div>
      <div class="modal-body">
        <table class="table">
          <tr>
            <td width="40%"><strong>Server</strong></td>
            <td>
              <select id="copyServerID" name="copyServerID" class="form-control">
                <option value="server_1">Server 1</option>
                <option value="server_2">Server 2</option>
                <option value="server_3">Server 3</option>
                <option value="server_4">Server 4</option>
                <option value="server_5">Server 5</option>
                <option value="server_6">Server 6</option>
                <option value="server_7">Server 7</option>
                <option value="server_8">Server 8</option>
                <option value="server_9">Server 9</option>
                <!-- <option value="server_10">Server 10</option> -->
              </select>
            </td>
          </tr>
          <tr>
            <td><strong>Assessment Room</strong></td>
            <td>
              <select id="copyClassID2" name="copyClassID2" class="form-control">
              </select>
            </td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <strong class="d_none" id="loadingBar2">Loading...</strong>
        <button type="button" id="btConfirmCopy2" class="btn btn-success"><span class="glyphicon glyphicon-ok"></span> &nbsp; Copy Data</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->