<div class="modal fade" id="uploadExamDialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="frmImport" action="<?php echo base_url() ?>exam/upload" method="POST" enctype="multipart/form-data">
        <div class="modal-header" style="padding-top:0px; padding-bottom:0px;">
          <h3>
            <span class="fa fa-upload"></span> &nbsp;Import From Excel
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          </h3>
        </div>
        <div class="modal-body" style="overflow-y:hidden;">
          <input type="hidden" id="examID" name="examID" value="<?php echo $req ?>" />
          <table width="95%" class="table no-border no-margin">
            <tr>
              <td valign="top"><strong>File Data</strong></td>
              <td><input type="file" id="fnImport" name="fnImport" required accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" /></td>
            </tr>
            <tr>
              <td valign="top"><strong>Tipe Pertanyaan</strong></td>
              <td>
                <select class="form-control" id="type" name="type">
                  <option value="mmpi">Agree/Not</option>
                  <option value="lmkm">LM/KM</option>
                  <option value="answer">Answer Format</option>
                  <option value="survey">Team Leader Survey</option>
                  <option value="listen">Learning to Listen</option>
                  <option value="nego">Negotiating Style</option>
                  <option value="team">Team Accountability</option>
                  <option value="prinsip">Prinsip &amp; Keyakinan</option>
                  <option value="tpa">Tes Potensi Akademik</option>
                  <option value="deret">Soal Deret</option>
                </select>
              </td>
            </tr>
            <tr id="row-progress" class="d_none">
              <td colspan="2">
                <div class="progress">
                  <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                  </div>
                </div>
              </td>
            </tr>
            <tr >
              <td align="center" colspan="2" id="error_send" style="color:red;font-weight:bold;font-size:9pt;padding:5px"></td>
            </tr>
          </table>
          
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Import Data</button>
        </div>
      </form>
    </div>
  </div>
</div>