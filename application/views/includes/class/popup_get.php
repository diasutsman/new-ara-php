<!--Modal Dialog -->
<div class="modal fade" id="get-dialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document" style="width: 780px">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="fa fa-credit-card"></span> &nbsp; <strong>Browse Assessment Response <span id="spNameGet"></span></strong></h4>
      </div>
      <!-- <div class="modal-body" id="divAjaxPopUpRetur"></div> -->
      <div class="modal-body">
        <button type="button" id="btGetAllReports" class="btn btn-success pull-right" style="margin-bottom: 10px"><span class="fa fa-file"></span> &nbsp;Get All Reports</button>
        <strong id="spLoadingGet" class="d_none pull-right">Getting Report..</strong>
      	<table class="table table-bordered table-stock" id="StockTable">
          <thead>
            <tr>
                <th width="30px"><center>No.</center></th>
                <th width="170px"><center>Nama Peserta</center></th>
                <th><center>Nama Exam</center></th>
                <th width="140px"><center>Tgl Input</center></th>
                <th></th>
            </tr>
          </thead>
          <tbody id="tbody_get">
          </tbody>
        </table>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->