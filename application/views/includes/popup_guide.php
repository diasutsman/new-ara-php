<!-- Modal Dialog -->
<div class="modal fade" id="dialog-guide" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document" style="width: 630px">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="fa fa-newspaper-o"></span> &nbsp; <strong>Panduan Ujian ss</strong></h4>
      </div>
      <div class="modal-body">
        <table class="table">
          <tr>
            <td>
              <?php echo $request->description2 ?>
            </td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" id="btmulai" data-id="<?php echo $req ?>" class="btn btn-success"><span class="fa fa-play"></span> &nbsp; OK</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->