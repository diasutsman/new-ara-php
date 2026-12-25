<!--Modal Dialog -->
<div class="modal fade" id="category-dialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document" style="width: 800px">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="glyphicon glyphicon-folder-open"></span> &nbsp; <strong>Dialog Kategori</strong></h4>
      </div>
      <!-- <div class="modal-body" id="divAjaxPopUpRetur"></div> -->
      <div class="modal-body">
        <table class="table">
          <tr>
            <td width="160px"><strong>Nama Kategori</strong></td>
            <td><input type="text" class="form-control" id="categoryNm" name="categoryNm" /></td>
          </tr>
          <tr>
            <td><strong>Deskripsi</strong></td>
            <td><textarea class="form-control" id="description" name="description"></textarea></td>
          </tr>
          <tr>
            <td><strong>Validate DISC?</strong></td>
            <td><input type="checkbox" value="1" id="validate_papi" name="validate_papi" /></td>
          </tr>
          <tr>
            <td><strong>Active?</strong></td>
            <td><input type="checkbox" value="1" id="active" name="active" /></td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="button" id="btSaveCate"><span class="fa fa-floppy-o"></span> &nbsp;Simpan Data</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->