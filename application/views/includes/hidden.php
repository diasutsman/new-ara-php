<!-- Hidden Values -->
<input type="hidden" id="hid_position"  name="hid_position" value="<?php echo $this->session->userdata('position') ?>" />
<input type="hidden" id="hid_elapsed"  name="hid_elapsed" value="<?php echo (!isset($autosave)) ? "0" : $autosave->elapsed ?>" />
<input type="hidden" id="hid_limit_time"  name="hid_limit_time" value="<?php echo (!isset($request)) ? "" : $request->limit_time ?>" />
<input type="hidden" id="hid_limit_grace"  name="hid_limit_grace" value="<?php echo (!isset($request)) ? "" : $request->limit_grace ?>" />
<input type="hidden" id="hid_limit_pauli"  name="hid_limit_pauli" value="<?php echo (!isset($request)) ? "" : $request->limit_pauli ?>" />
<input type="hidden" id="hid_recording"  name="hid_recording" value="<?php echo (!isset($request)) ? "" : $request->recording ?>" />
<input type="hidden" id="hid_user_id" value="<?= $this->session->userdata('userID') ?>">
<input type="hidden" id="hid_exam_id" value="<?= $request->examID ?>">
<input type="hidden" id="hid_class_id" value="<?= $request->classID ?>">

<input type="hidden" id="hid_limit_grace_text"  name="hid_limit_grace_text" value="<?php echo (!isset($request)) ? "" : $request->graceDuration." ".$request->graceDurationNm ?>" />
<input type="hidden" id="hid_mandatory"  name="hid_mandatory" value="<?php echo (!isset($request)) ? "" : $request->mandatory ?>" />

<input type="hidden" id="hid_response" name="hid_response" value="<?php echo (!isset($autosave)) ? "" : $autosave->responseID ?>" />