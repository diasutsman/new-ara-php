<div class="modal fade" id="recording-dialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document" style="width: 900px">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">
          <span class="fa fa-video-camera"></span>
          &nbsp;<strong>Screen Recording</strong>
        </h4>
      </div>

      <div class="modal-body">
        <div id="recordingInfo" style="margin-bottom:10px;font-weight:bold"></div>

        <video id="recordingPlayer"
               controls
               style="width:100%;background:#000;border-radius:10px;">
        </video>

        <div style="margin-top:10px">
         <!--  <button type="button" class="btn btn-default" id="btnPrevChunk">
            <span class="fa fa-arrow-left"></span> Prev
          </button> -->

         <!--  <button type="button" class="btn btn-primary" id="btnReplayRecording">
            <span class="fa fa-refresh"></span> Replay
          </button> -->

        <!--   <button type="button" class="btn btn-default" id="btnNextChunk">
            Next <span class="fa fa-arrow-right"></span>
          </button> -->
        </div>
      </div>
    </div>
  </div>
</div>