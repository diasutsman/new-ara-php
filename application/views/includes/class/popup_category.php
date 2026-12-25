<!-- Modal Dialog -->
<div class="modal fade" id="dialog-copy-cate" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="glyphicon glyphicon-paste"></span> &nbsp; <strong>Copy Category <span id="copyTitle2"></span></strong></h4>
      </div>
      <div class="modal-body">
        <table class="table">
          <tr>
            <td width="40%"><strong>Assessment Room</strong></td>
            <td>
              <select id="copyCategoryID" name="copyCategoryID" class="form-control">
                <?php foreach ($destinations as $d) : 
                    if ($d->classID != $req) { ?>
                    <option value="<?php echo $d->classID ?>"><?php echo $d->classNm ?></option>
                <?php 
                    }
                    endforeach; ?>
              </select>
            </td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <strong class="d_none" id="loadingBarCate">Loading...</strong>
        <button type="button" id="btConfirmCopyCate" class="btn btn-success"><span class="glyphicon glyphicon-ok"></span> &nbsp; Copy Data</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->