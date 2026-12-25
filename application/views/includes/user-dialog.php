<!--Modal Dialog -->
<div class="modal fade" id="user-dialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="fa fa-users"></span> &nbsp; <strong>Daftar User</strong> <strong>(<span id="spTitleX"></span>)</strong></h4>
      </div>
      <!-- <div class="modal-body" id="divAjaxPopUpRetur"></div> -->
      <div class="modal-body">
      	<table class="table table-bordered table-stock" id="StockTable">
          <thead>
            <tr>
                <th width="30px"><center>No.</center></th>
                <th><center>Username</center></th>
                <th><center>Nama User</center></th>
                <th><center>Position</center></th>
                <th width="160px"><center>Operasi</center></th>
            </tr>
          </thead>
          <tbody id="tbod-user">
          </tbody>
        </table>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->