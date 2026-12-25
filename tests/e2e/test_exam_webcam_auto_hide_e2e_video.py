import json
import os
import shutil
import subprocess
import sys
import tempfile
from datetime import datetime
from pathlib import Path
from playwright.sync_api import sync_playwright

ROOT_DIR = Path(__file__).resolve().parents[2]
sys.path.insert(0, str(ROOT_DIR / "tests"))
from _ara_test_helpers import resolve_local_account

BASE_URL = "http://localhost/new_ara/"
CHROME_EXE = r"C:\Program Files\Google\Chrome\Application\chrome.exe"
PHP_EXE = r"D:\xampp\php\php.exe"
VIDEO_DIR = ROOT_DIR / "playwright_videos" / f"{datetime.now().strftime('%Y%m%d')}_exam_webcam_auto_hide"

passed = 0
failed = 0
failures = []


def check(name, cond, detail=""):
    global passed, failed
    if cond:
        passed += 1
        print(f"  [PASS] {name}" + (f" ({detail})" if detail else ""))
    else:
        failed += 1
        msg = f"  [FAIL] {name}" + (f" -> {detail}" if detail else "")
        failures.append(msg)
        print(msg)


def run_db_snapshot_or_cleanup(action: str, max_violation_id: int = 0, removed_png_names=None):
    removed_json = json.dumps(list(removed_png_names or []))
    php_code = (
        f"define('BASEPATH', '{ROOT_DIR.as_posix()}/system/'); "
        "define('ENVIRONMENT', 'development'); "
        "$_SERVER['HTTP_HOST'] = 'localhost'; "
        "function log_message($l, $m) {} "
        f"require '{ROOT_DIR.as_posix()}/application/config/config.php'; "
        f"require '{ROOT_DIR.as_posix()}/application/config/database.php'; "
        "$dbc = $db[$active_group]; "
        "$conn = new mysqli($dbc['hostname'], $dbc['username'], $dbc['password'], $dbc['database']); "
        f"$act = '{action}'; "
        "if ($act === 'snapshot') { "
        "  $r = $conn->query('SELECT COALESCE(MAX(violationID), 0) AS max_id FROM assessment_violation_log')->fetch_assoc(); "
        "  echo json_encode(array('max_violation_id' => (int)$r['max_id'])); "
        "} else { "
        f"  $maxId = (int){max_violation_id}; "
        "  $stmt = $conn->prepare('SELECT snapshot_image FROM assessment_violation_log WHERE violationID > ? AND userID = 40814'); "
        "  $stmt->bind_param('i', $maxId); $stmt->execute(); "
        "  $res = $stmt->get_result(); "
        "  while ($row = $res->fetch_assoc()) { "
        "    if (!empty($row['snapshot_image'])) { "
        f"      $fp = '{ROOT_DIR.as_posix()}/' . ltrim($row['snapshot_image'], '/'); "
        "      if (is_file($fp)) @unlink($fp); "
        "    } "
        "  } "
        "  $del = $conn->prepare('DELETE FROM assessment_violation_log WHERE violationID > ? AND userID = 40814'); "
        "  $del->bind_param('i', $maxId); $del->execute(); "
        f"  $pngs = json_decode('{removed_json}', true); "
        "  if (is_array($pngs)) { "
        "    $delRec = $conn->prepare('DELETE FROM classroom_exam_response_records WHERE file_path = ?'); "
        "    foreach ($pngs as $fn) { $delRec->bind_param('s', $fn); $delRec->execute(); } "
        "  } "
        "  echo json_encode(array('deleted' => $del->affected_rows)); "
        "}"
    )
    proc = subprocess.run([PHP_EXE, "-r", php_code], capture_output=True, text=True, check=True)
    return json.loads(proc.stdout.strip())


CAMERA_MOCK_INIT_SCRIPT = """
(function () {
  var cfg = window.__INITIAL_CAM_MOCK_CFG || { mode: 'no_webcam', permState: 'prompt' };
  var listeners = {};
  var activeTracks = [];
  var drawTimer = null;
  var getUserMediaCalls = 0;

  function makeDomException(message, name) {
    try {
      return new DOMException(message, name);
    } catch (e) {
      var err = new Error(message);
      err.name = name;
      return err;
    }
  }

  function createLiveCanvasStream() {
    var c = document.createElement('canvas');
    c.width = 320;
    c.height = 240;
    var ctx = c.getContext('2d');
    var tick = 0;
    if (drawTimer) clearInterval(drawTimer);
    var paint = function () {
      tick++;
      ctx.fillStyle = '#0ea5e9';
      ctx.fillRect(0, 0, 320, 240);
      ctx.fillStyle = '#ffffff';
      ctx.font = 'bold 18px sans-serif';
      ctx.fillText('SIMULATED WEBCAM #' + tick, 32, 120);
    };
    paint();
    drawTimer = setInterval(paint, 100);
    var stream = c.captureStream(15);
    stream.getTracks().forEach(function (t) { activeTracks.push(t); });
    return stream;
  }

  var permStatusObj = {
    state: cfg.permState || 'prompt',
    onchange: null
  };

  if (navigator.permissions && typeof navigator.permissions.query === 'function') {
    var origQuery = navigator.permissions.query.bind(navigator.permissions);
    navigator.permissions.query = function (desc) {
      if (desc && desc.name === 'camera') {
        return Promise.resolve(permStatusObj);
      }
      return origQuery(desc);
    };
  }

  var mockMediaDevices = {
    enumerateDevices: function () {
      if (cfg.mode === 'no_webcam' || cfg.mode === 'no_webcam_blocked_perm') {
        return Promise.resolve([
          { deviceId: 'default-mic', kind: 'audioinput', label: 'Microphone', groupId: 'g1' }
        ]);
      }
      return Promise.resolve([
        {
          deviceId: cfg.permState === 'granted' || cfg.mode === 'connected_live' ? 'usb-webcam-01' : '',
          kind: 'videoinput',
          label: cfg.permState === 'granted' || cfg.mode === 'connected_live' ? 'HD USB Webcam' : '',
          groupId: 'cam-group-1'
        }
      ]);
    },
    getUserMedia: function (constraints) {
      getUserMediaCalls++;
      if (cfg.mode === 'no_webcam') {
        return Promise.reject(makeDomException('Requested device not found', 'NotFoundError'));
      }
      if (cfg.mode === 'no_webcam_blocked_perm') {
        return Promise.reject(makeDomException('Permission denied', 'NotAllowedError'));
      }
      if (cfg.mode === 'connected_permission_denied') {
        return Promise.reject(makeDomException('Permission denied by user', 'NotAllowedError'));
      }
      permStatusObj.state = 'granted';
      return Promise.resolve(createLiveCanvasStream());
    },
    addEventListener: function (type, cb) {
      listeners[type] = listeners[type] || [];
      listeners[type].push(cb);
    },
    removeEventListener: function (type, cb) {
      if (!listeners[type]) return;
      listeners[type] = listeners[type].filter(function (fn) { return fn !== cb; });
    },
    dispatchEvent: function (ev) {
      var list = listeners[ev.type] || [];
      list.forEach(function (fn) {
        try { fn(ev); } catch (e) {}
      });
      return true;
    }
  };

  Object.defineProperty(navigator, 'mediaDevices', {
    value: mockMediaDevices,
    configurable: true,
    writable: true
  });

  window.__araTestCameraController = {
    getCallCount: function () {
      return getUserMediaCalls;
    },
    setMode: function (newMode, newPermState) {
      cfg.mode = newMode;
      if (newPermState) {
        permStatusObj.state = newPermState;
      }
      if (newMode === 'no_webcam' || newMode === 'no_webcam_blocked_perm') {
        if (drawTimer) {
          clearInterval(drawTimer);
          drawTimer = null;
        }
        while (activeTracks.length > 0) {
          var t = activeTracks.pop();
          try { t.stop(); } catch (e) {}
          try { t.dispatchEvent(new Event('ended')); } catch (e) {}
        }
      }
      mockMediaDevices.dispatchEvent(new Event('devicechange'));
    }
  };
})();
"""


def assert_no_horizontal_overflow(page, label, viewports=((1366, 768), (1280, 720), (390, 844))):
    for vw, vh in viewports:
        page.set_viewport_size({"width": vw, "height": vh})
        page.wait_for_timeout(150)
        metrics = page.evaluate("""() => ({
            docScrollW: document.documentElement.scrollWidth,
            innerW: window.innerWidth
        })""")
        check(
            f"No horizontal overflow [{label}] @ {vw}x{vh}",
            metrics["docScrollW"] <= metrics["innerW"] + 1,
            f"docScrollW={metrics['docScrollW']}, innerW={metrics['innerW']}",
        )


def login_peserta(page, username, password):
    page.goto(BASE_URL + "Login", wait_until="domcontentloaded")
    page.fill('input[name="username"]', username)
    page.fill('input[name="password"]', password)
    with page.expect_navigation(wait_until="domcontentloaded", timeout=15000):
        page.locator('button[type="submit"], input[type="submit"]').first.click()


def main():
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    tmp_dir = Path(tempfile.mkdtemp(prefix="ara_e2e_cam_hide_"))
    raw_video_dir = tmp_dir / "raw_videos"
    raw_video_dir.mkdir(parents=True, exist_ok=True)
    http_500_errors = []
    page_errors = []

    snap = run_db_snapshot_or_cleanup("snapshot")
    max_violation_id = snap["max_violation_id"]
    ss_dir = ROOT_DIR / "uploads" / "screenshot"
    existing_screenshots = set(ss_dir.glob("*.png")) if ss_dir.exists() else set()

    try:
        peserta_u, peserta_p = resolve_local_account("ARA_TEST_PESERTA", "BGN_2108_001")

        with sync_playwright() as p:
            browser = p.chromium.launch(
                headless=True,
                slow_mo=100,
                executable_path=CHROME_EXE if os.path.exists(CHROME_EXE) else None,
            )

            # =========================================================================
            # SCENARIO 1 (Recorded .webm): No Webcam Connected -> #cameraFloat Hidden!
            # =========================================================================
            ctx1 = browser.new_context(
                viewport={"width": 1366, "height": 768},
                record_video_dir=str(raw_video_dir),
                record_video_size={"width": 1366, "height": 768},
            )
            ctx1.add_init_script("window.__INITIAL_CAM_MOCK_CFG = { mode: 'no_webcam', permState: 'prompt' };")
            ctx1.add_init_script(CAMERA_MOCK_INIT_SCRIPT)

            violation_requests_s1 = []
            page1 = ctx1.new_page()
            page1.on("pageerror", lambda err: page_errors.append(str(err)))
            page1.on("response", lambda r: http_500_errors.append(f"{r.status} {r.url}") if r.status >= 500 else None)
            page1.on("request", lambda req: violation_requests_s1.append(req.post_data or "") if "Violation/record" in req.url else None)

            login_peserta(page1, peserta_u, peserta_p)
            page1.goto(BASE_URL + "Exam/Take?d=15251", wait_until="networkidle")
            page1.wait_for_timeout(800)

            cam_state_s1 = page1.evaluate("""() => {
                var el = document.getElementById('cameraFloat');
                var modal = document.getElementById('modalFaceAlert');
                var cs = el ? window.getComputedStyle(el) : null;
                var mcs = modal ? window.getComputedStyle(modal) : null;
                return {
                    exists: !!el,
                    display: cs ? cs.display : null,
                    ariaHidden: el ? el.getAttribute('aria-hidden') : null,
                    isVisibleClass: el ? el.classList.contains('is-visible') : false,
                    isHiddenNoWebcamClass: el ? el.classList.contains('is-hidden-no-webcam') : false,
                    noWebcamFlag: !!window.__araNoWebcamConnected,
                    snapshotIsNull: typeof window.captureCameraSnapshot === 'function' ? window.captureCameraSnapshot() === null : true,
                    gumCalls: window.__araTestCameraController ? window.__araTestCameraController.getCallCount() : -1,
                    modalDisplay: mcs ? mcs.display : null,
                    modalOpenClass: modal ? modal.classList.contains('in') : false
                };
            }""")
            check(
                "Scenario 1 [No Webcam + prompt perm]: #cameraFloat is completely hidden (aria-hidden=true, no redundant getUserMedia retry)",
                cam_state_s1["exists"]
                and cam_state_s1["display"] == "none"
                and cam_state_s1["ariaHidden"] == "true"
                and not cam_state_s1["isVisibleClass"]
                and cam_state_s1["isHiddenNoWebcamClass"]
                and cam_state_s1["noWebcamFlag"]
                and cam_state_s1["snapshotIsNull"]
                and cam_state_s1["gumCalls"] == 1,
                str(cam_state_s1),
            )
            check(
                "Scenario 1 [No Webcam]: #modalFaceAlert does NOT block participant",
                cam_state_s1["modalDisplay"] == "none" and not cam_state_s1["modalOpenClass"],
                str(cam_state_s1),
            )
            check(
                "Scenario 1 [No Webcam]: Zero false camera/face violation logged",
                not any("camera_permission_denied" in body or "face_missing" in body for body in violation_requests_s1),
                str(violation_requests_s1),
            )

            # Advance from Guide Page into Question Page if Guide Page is shown
            guide_btn = page1.locator("#btnStartGuide")
            if guide_btn.is_visible():
                page1.wait_for_function("() => !document.getElementById('btnStartGuide').disabled", timeout=8000)
                guide_btn.click()
                page1.wait_for_timeout(500)

            check("Scenario 1: Exam Question Page (#assessmentQuestionPage) is visible & usable", page1.locator("#assessmentQuestionPage").is_visible())

            # Toggle Daftar Isi to verify exam UI interactivity without webcam
            toggle_nav = page1.locator("#btnToggleQuestionNav")
            if toggle_nav.is_visible():
                toggle_nav.click()
                page1.wait_for_timeout(300)
                check("Scenario 1: Daftar Isi opens smoothly", page1.locator(".col-nav").is_visible())
                toggle_nav.click()
                page1.wait_for_timeout(200)

            # Verify compositeCameraOntoCanvas does NOT paint fake black camera box when #cameraFloat is hidden
            ss_pixel_check = page1.evaluate("""() => {
                var src = document.createElement('canvas');
                src.width = 1366;
                src.height = 768;
                var sctx = src.getContext('2d');
                sctx.fillStyle = '#ffffff';
                sctx.fillRect(0, 0, 1366, 768);
                var out = compositeCameraOntoCanvas(src, 'awal');
                var octx = out.getContext('2d');
                // Top-right area where fallback camera box (x = vw - 280..vw - 20, y = 92..325) used to be drawn
                var px = octx.getImageData(1366 - 120, 140, 1, 1).data;
                return { r: px[0], g: px[1], b: px[2] };
            }""")
            check(
                "Scenario 1: Automated screenshot skips fake black camera box when no webcam is connected",
                ss_pixel_check["r"] == 255 and ss_pixel_check["g"] == 255 and ss_pixel_check["b"] == 255,
                str(ss_pixel_check),
            )

            # Responsive zero-overflow check across Desktop, Laptop, and Mobile viewports while camera stays hidden
            assert_no_horizontal_overflow(page1, "Exam/Take (No Webcam)")
            check(
                "Scenario 1: #cameraFloat stays hidden on mobile 390x844 viewport",
                not page1.locator("#cameraFloat").is_visible(),
            )
            page1.set_viewport_size({"width": 1366, "height": 768})
            page1.wait_for_timeout(300)

            # =========================================================================
            # SCENARIO 2 (Same recorded video!): Hot-Plug USB Webcam -> Camera Appears -> Hot-Unplug -> Camera Hides!
            # =========================================================================
            page1.evaluate("() => window.__araTestCameraController.setMode('connected_live', 'granted')")
            page1.wait_for_timeout(900)

            cam_plugged = page1.evaluate("""() => {
                var el = document.getElementById('cameraFloat');
                var vid = document.getElementById('cameraPreview');
                var cs = el ? window.getComputedStyle(el) : null;
                return {
                    display: cs ? cs.display : null,
                    ariaHidden: el ? el.getAttribute('aria-hidden') : null,
                    isVisibleClass: el ? el.classList.contains('is-visible') : false,
                    noWebcamFlag: !!window.__araNoWebcamConnected,
                    videoReady: !!(vid && vid.srcObject)
                };
            }""")
            check(
                "Scenario 2 [Hot-Plug Webcam]: #cameraFloat automatically appears when webcam connects",
                cam_plugged["display"] == "flex"
                and cam_plugged["ariaHidden"] == "false"
                and cam_plugged["isVisibleClass"]
                and not cam_plugged["noWebcamFlag"]
                and cam_plugged["videoReady"],
                str(cam_plugged),
            )

            # Now simulate unplugging the USB webcam mid-exam!
            page1.evaluate("() => window.__araTestCameraController.setMode('no_webcam', 'granted')")
            page1.wait_for_timeout(700)

            cam_unplugged = page1.evaluate("""() => {
                var el = document.getElementById('cameraFloat');
                var modal = document.getElementById('modalFaceAlert');
                var cs = el ? window.getComputedStyle(el) : null;
                var mcs = modal ? window.getComputedStyle(modal) : null;
                return {
                    display: cs ? cs.display : null,
                    ariaHidden: el ? el.getAttribute('aria-hidden') : null,
                    isVisibleClass: el ? el.classList.contains('is-visible') : false,
                    isHiddenNoWebcamClass: el ? el.classList.contains('is-hidden-no-webcam') : false,
                    noWebcamFlag: !!window.__araNoWebcamConnected,
                    snapshotIsNull: typeof window.captureCameraSnapshot === 'function' ? window.captureCameraSnapshot() === null : true,
                    modalDisplay: mcs ? mcs.display : null
                };
            }""")
            check(
                "Scenario 2 [Hot-Unplug Webcam]: #cameraFloat immediately hides & dismisses modal when webcam is unplugged",
                cam_unplugged["display"] == "none"
                and cam_unplugged["ariaHidden"] == "true"
                and not cam_unplugged["isVisibleClass"]
                and cam_unplugged["isHiddenNoWebcamClass"]
                and cam_unplugged["noWebcamFlag"]
                and cam_unplugged["snapshotIsNull"]
                and cam_unplugged["modalDisplay"] == "none",
                str(cam_unplugged),
            )

            video_obj = page1.video
            ctx1.close()
            if video_obj:
                out_video = VIDEO_DIR / f"{datetime.now().strftime('%H%M%S')}_exam_webcam_auto_hide_e2e.webm"
                shutil.copyfile(video_obj.path(), out_video)
                check("Playwright .webm video recorded", out_video.exists() and out_video.stat().st_size > 10000, str(out_video))

            # =========================================================================
            # SCENARIO 3: No Webcam Connected + Site Permission Previously Blocked ('denied') -> Still Hidden!
            # =========================================================================
            ctx2 = browser.new_context(viewport={"width": 1280, "height": 720})
            ctx2.add_init_script("window.__INITIAL_CAM_MOCK_CFG = { mode: 'no_webcam_blocked_perm', permState: 'denied' };")
            ctx2.add_init_script(CAMERA_MOCK_INIT_SCRIPT)
            page2 = ctx2.new_page()
            page2.on("pageerror", lambda err: page_errors.append(str(err)))
            page2.on("response", lambda r: http_500_errors.append(f"{r.status} {r.url}") if r.status >= 500 else None)

            login_peserta(page2, peserta_u, peserta_p)
            page2.goto(BASE_URL + "Exam/Take?d=15251", wait_until="networkidle")
            page2.wait_for_timeout(700)
            check(
                "Scenario 3 [No Webcam + Blocked Site Perm]: #cameraFloat still hidden & modal not shown",
                not page2.locator("#cameraFloat").is_visible() and not page2.locator("#modalFaceAlert").is_visible(),
            )
            ctx2.close()

            # =========================================================================
            # SCENARIO 4: Webcam IS Connected + User Denies Permission -> Warning & Modal Shown!
            # =========================================================================
            ctx3 = browser.new_context(viewport={"width": 1280, "height": 720})
            ctx3.add_init_script("window.__INITIAL_CAM_MOCK_CFG = { mode: 'connected_permission_denied', permState: 'denied' };")
            ctx3.add_init_script(CAMERA_MOCK_INIT_SCRIPT)
            page3 = ctx3.new_page()
            page3.on("pageerror", lambda err: page_errors.append(str(err)))
            page3.on("response", lambda r: http_500_errors.append(f"{r.status} {r.url}") if r.status >= 500 else None)

            login_peserta(page3, peserta_u, peserta_p)
            page3.goto(BASE_URL + "Exam/Take?d=15251", wait_until="networkidle")
            page3.wait_for_timeout(800)
            check(
                "Scenario 4 [Connected Webcam + Permission Denied]: #cameraFloat warning & #modalFaceAlert are shown",
                page3.locator("#cameraFloat").is_visible() and page3.locator("#modalFaceAlert").is_visible(),
            )
            ctx3.close()

            # =========================================================================
            # SCENARIO 5: Browser Without navigator.mediaDevices (e.g. non-HTTPS / LAN HTTP / Old WebView) -> Hidden!
            # =========================================================================
            ctx4 = browser.new_context(viewport={"width": 1280, "height": 720})
            ctx4.add_init_script("""
                Object.defineProperty(navigator, 'mediaDevices', {
                    value: undefined,
                    configurable: true,
                    writable: true
                });
            """)
            page4 = ctx4.new_page()
            page4.on("pageerror", lambda err: page_errors.append(str(err)))
            page4.on("response", lambda r: http_500_errors.append(f"{r.status} {r.url}") if r.status >= 500 else None)

            login_peserta(page4, peserta_u, peserta_p)
            page4.goto(BASE_URL + "Exam/Take?d=15251", wait_until="networkidle")
            page4.wait_for_timeout(700)
            cam_state_s5 = page4.evaluate("""() => {
                var el = document.getElementById('cameraFloat');
                var modal = document.getElementById('modalFaceAlert');
                var cs = el ? window.getComputedStyle(el) : null;
                var mcs = modal ? window.getComputedStyle(modal) : null;
                return {
                    display: cs ? cs.display : null,
                    ariaHidden: el ? el.getAttribute('aria-hidden') : null,
                    isHiddenNoWebcam: el ? el.classList.contains('is-hidden-no-webcam') : false,
                    noWebcamFlag: !!window.__araNoWebcamConnected,
                    modalDisplay: mcs ? mcs.display : null
                };
            }""")
            check(
                "Scenario 5 [No navigator.mediaDevices API]: #cameraFloat hidden & #modalFaceAlert not shown",
                cam_state_s5["display"] == "none"
                and cam_state_s5["ariaHidden"] == "true"
                and cam_state_s5["isHiddenNoWebcam"]
                and cam_state_s5["noWebcamFlag"]
                and cam_state_s5["modalDisplay"] == "none",
                str(cam_state_s5),
            )
            ctx4.close()

            check("Zero HTTP >= 500 responses across all scenarios", len(http_500_errors) == 0, str(http_500_errors))
            check("Zero uncaught JS pageerrors across all scenarios", len(page_errors) == 0, str(page_errors))

            browser.close()
    finally:
        # Clean up any temporary violation rows or screenshots created during E2E
        removed_png_names = []
        if ss_dir.exists():
            for png in ss_dir.glob("*.png"):
                if png not in existing_screenshots:
                    removed_png_names.append(png.name)
                    try:
                        png.unlink()
                    except OSError:
                        pass
        try:
            run_db_snapshot_or_cleanup("cleanup", max_violation_id=max_violation_id, removed_png_names=removed_png_names)
        except Exception as cleanup_err:
            print(f"Warning during DB cleanup: {cleanup_err}")
        shutil.rmtree(tmp_dir, ignore_errors=True)

    print(f"\nE2E SUMMARY: {passed} PASSED, {failed} FAILED")
    if failures:
        for f in failures:
            print(f)
        sys.exit(1)


if __name__ == "__main__":
    main()
