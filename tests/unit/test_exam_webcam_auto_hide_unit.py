import subprocess
import unittest
from pathlib import Path

ROOT_DIR = Path(__file__).resolve().parents[2]
PHP_EXE = r"D:\xampp\php\php.exe"


class TestExamWebcamAutoHideUnit(unittest.TestCase):
    """Layer 1 Unit Tests: PHP syntax lint + static contracts for hiding exam camera when no webcam is connected."""

    def test_php_lint_take_assessment_view(self):
        target = ROOT_DIR / "application" / "views" / "Take_assessment_view.php"
        proc = subprocess.run(
            [PHP_EXE, "-l", str(target)],
            capture_output=True,
            text=True,
        )
        self.assertEqual(proc.returncode, 0, f"PHP lint failed: {proc.stdout} {proc.stderr}")

    def test_take_assessment_view_does_not_force_camera_visible_before_webcam_check(self):
        view_path = ROOT_DIR / "application" / "views" / "Take_assessment_view.php"
        content = view_path.read_text(encoding="utf-8", errors="replace")

        # Must have CSS rule hiding .camera-float when not .is-visible or when .is-hidden-no-webcam is set
        self.assertIn("is-hidden-no-webcam", content)
        self.assertIn("__araNoWebcamConnected", content)
        self.assertIn("__araIsNoWebcamError", content)
        self.assertIn("__araHasVideoInputHardware", content)
        self.assertIn("__araHasLiveVideoTrack", content)
        self.assertIn('id="cameraFloat" class="camera-float" aria-label="Window Kamera" aria-hidden="true"', content)

        # Protective anti-regression comment required by AGENTS.md
        self.assertIn("IMPORTANT (DO NOT OVERWRITE", content)

        # Must listen to devicechange so hot-unplugging / hot-plugging USB webcams updates visibility
        self.assertIn("devicechange", content)

        # Early pre-boot script must NOT unconditionally add is-visible before getUserMedia resolves
        early_boot_start = content.find("window.__araEarlyCameraPromise")
        self.assertGreater(early_boot_start, 0, "Expected window.__araEarlyCameraPromise in Take_assessment_view.php")
        pre_promise_slice = content[max(0, early_boot_start - 2200):early_boot_start]
        self.assertNotIn(
            "camEl.classList.add('is-visible')",
            pre_promise_slice,
            "#cameraFloat must stay hidden before confirming webcam availability",
        )

        # Early pre-boot catch must short-circuit on NotFoundError without retrying getUserMedia twice
        early_catch_slice = content[early_boot_start:early_boot_start + 900]
        self.assertIn("NotFoundError", early_catch_slice)
        self.assertIn("DevicesNotFoundError", early_catch_slice)

        # Startup must gate early MediaPipe FaceDetector initialization on hardware detection
        self.assertIn("hasVideoInputHardware().then(function (hasHw)", content)

        # captureCameraSnapshot must short-circuit when no webcam is connected
        snap_idx = content.find("window.captureCameraSnapshot")
        self.assertGreater(snap_idx, 0)
        self.assertIn("if (window.__araNoWebcamConnected)", content[snap_idx:snap_idx + 260])

    def test_take_js_skips_camera_overlay_when_no_webcam_connected(self):
        take_js_path = ROOT_DIR / "dist" / "js" / "take.js"
        content = take_js_path.read_text(encoding="utf-8", errors="replace")

        self.assertIn("__araNoWebcamConnected", content)
        self.assertIn("is-hidden-no-webcam", content)
        self.assertIn("isCamHiddenNoWebcam", content)
        self.assertIn("if (camFloat && !isCamHiddenNoWebcam && (isCamVisible || hasLiveVideo))", content)


if __name__ == "__main__":
    unittest.main()
