<!--Modal Dialog -->
<div class="modal fade" id="answer-dialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document" style="width: 800px">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="glyphicon glyphicon-pencil"></span> &nbsp; <strong>Dialog Jawaban</strong></h4>
      </div>
      <!-- <div class="modal-body" id="divAjaxPopUpRetur"></div> -->
      <div class="modal-body">
        <table class="table">
          <tr>
            <td width="160px"><strong>Teks Jawaban</strong></td>
            <td><textarea class="form-control" id="answerText" name="answerText"></textarea></td>
          </tr>
          <tr>
            <td><strong>Score Value</strong></td>
            <td><input type="text" class="form-control" id="scoreVal" name="scoreVal" /></td>
          </tr>
          <tr>
            <td><strong>Score Int</strong></td>
            <td><input type="number" class="form-control" id="scoreInt" name="scoreInt" /></td>
          </tr>
          <tr>
            <td><strong>Benar?</strong></td>
            <td><input type="checkbox" value="1" id="isRightAnswer" name="isRightAnswer" /></td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="button" id="btSaveAns"><span class="fa fa-floppy-o"></span> &nbsp;Simpan Data</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->