<!--Modal Dialog -->
<div class="modal fade" id="question-dialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document" style="width: 800px">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><span class="glyphicon glyphicon-edit"></span> &nbsp; <strong>Dialog Pertanyaan</strong></h4>
      </div>
      <!-- <div class="modal-body" id="divAjaxPopUpRetur"></div> -->
      <div class="modal-body">
        <table class="table">
          <tr>
            <td width="160px"><strong>Teks Pertanyaan</strong></td>
            <td><textarea class="form-control" id="questionText" name="questionText"></textarea></td>
          </tr>
          <tr>
            <td><strong>Caption</strong></td>
            <td><input type="text" class="form-control" id="questionCaption" name="questionCaption" /></td>
          </tr>
          <tr>
            <td><strong>Jenis Pertanyaan</strong></td>
            <td>
              <select class="form-control" id="questionTypeID" name="questionTypeID">
                <?php foreach($type as $t) : ?>
                  <option value="<?php echo $t->questionTypeID ?>"><?php echo $t->typeNm ?></option>
                <?php endforeach; ?>
              </select>
            </td>
          </tr>
          <tr>
            <td><strong>Kategori Pertanyaan</strong></td>
            <td>
              <select class="form-control" id="categoryID" name="categoryID">
                <option value="-1">- Tidak ada -</option>
                <?php foreach($category as $c) : ?>
                  <option value="<?php echo $c->categoryID ?>"><?php echo $c->categoryNm ?></option>
                <?php endforeach; ?>
              </select>
            </td>
          </tr>
          <tr>
            <td><strong>Urutan Pertanyaan</strong></td>
            <td><input type="number" class="form-control" id="questionSeq" name="questionSeq" /></td>
          </tr>
          <tr>
            <td><strong>Jawaban hanya angka?</strong></td>
            <td><input type="checkbox" value="1" id="isNumeric" name="isNumeric" /></td>
          </tr>
          <tr>
            <td><strong>Min Value (khusus angka)</strong></td>
            <td><input type="number" class="form-control" id="minVal" name="minVal" /></td>
          </tr>
          <tr>
            <td><strong>Max Value (khusus angka)</strong></td>
            <td><input type="number" class="form-control" id="maxVal" name="maxVal" /></td>
          </tr>
          <tr>
            <td><strong>Multiple Choice ke bawah?</strong></td>
            <td><input type="checkbox" value="1" id="isVertical" name="isVertical" /></td>
          </tr>
          <tr>
            <td><strong>Test Question?</strong></td>
            <td><input type="checkbox" value="1" id="multipleAnswer" name="multipleAnswer" /></td>
          </tr>
          <tr>
            <td><strong>Shuffle Answer?</strong></td>
            <td><input type="checkbox" value="1" id="shuffleAnswer" name="shuffleAnswer" /></td>
          </tr>
         <!--  <tr>
            <td><strong>Maksimum Coba</strong></td>
            <td><input type="number" class="form-control" id="maxTries" name="maxTries" /></td>
          </tr> -->
          <tr>
            <td><strong>Aktif?</strong></td>
            <td><input type="checkbox" value="1" id="active2" name="active2" /></td>
          </tr>
        </table>

        <legend><span class="fa fa-newspaper-o"></span> &nbsp;Daftar Jawaban
          <button class="btn btn-success pull-right" type="button" id="btAddAns"><span class="fa fa-plus"></span> &nbsp;Tambah Jawaban</button>
        </legend>

        <table class="table table-striped table-bordered">
          <thead>
            <tr>
              <th width="30px">No.</th>
              <th>Teks Jawaban</th>
              <th width="80px">Benar?</th>
              <th width="110px">Nilai Jawaban</th>
              <th width="110px">Value Jawaban</th>
              <th width="180px"></th>
            </tr>
          </thead>
          <tbody id="tbod_ans">
            
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="button" id="btSave"><span class="fa fa-floppy-o"></span> &nbsp;Simpan Data</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->