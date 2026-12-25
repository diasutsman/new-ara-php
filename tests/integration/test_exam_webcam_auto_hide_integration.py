import http.cookiejar
import re
import sys
import unittest
import urllib.parse
import urllib.request
from pathlib import Path

ROOT_DIR = Path(__file__).resolve().parents[2]
sys.path.insert(0, str(ROOT_DIR / "tests"))
from _ara_test_helpers import resolve_local_account

BASE_URL = "http://localhost/new_ara/"


def _build_session():
    cj = http.cookiejar.CookieJar()
    opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
    return opener


def _login(opener, endpoint, username, password):
    data = urllib.parse.urlencode({"username": username, "password": password}).encode("utf-8")
    req = urllib.request.Request(BASE_URL + endpoint, data=data, method="POST")
    with opener.open(req, timeout=15) as resp:
        return resp.status, resp.geturl()


class TestExamWebcamAutoHideIntegration(unittest.TestCase):
    """Layer 2 Integration Tests: live HTTP rendering of Exam/Take and static JS assets for Peserta."""

    @classmethod
    def setUpClass(cls):
        peserta_u, peserta_p = resolve_local_account("ARA_TEST_PESERTA", "BGN_2108_001")
        cls.peserta_opener = _build_session()
        status, _ = _login(cls.peserta_opener, "Login/confirm", peserta_u, peserta_p)
        assert status == 200, f"Peserta login failed with status {status}"

    def test_exam_take_renders_camera_hidden_by_default_with_no_webcam_guards(self):
        with self.peserta_opener.open(BASE_URL + "Exam/Take?d=15251", timeout=20) as resp:
            self.assertEqual(resp.status, 200)
            html = resp.read().decode("utf-8", errors="replace")

        # #cameraFloat element must NOT carry 'is-visible' in initial server-rendered HTML and must be aria-hidden
        m = re.search(r'<div[^>]+id="cameraFloat"[^>]*>', html)
        self.assertIsNotNone(m, "Expected #cameraFloat container in Exam/Take HTML")
        self.assertNotIn("is-visible", m.group(0))
        self.assertIn('aria-hidden="true"', m.group(0))

        # No-webcam detection & auto-hide guards must be present in rendered Exam/Take HTML
        self.assertIn("is-hidden-no-webcam", html)
        self.assertIn("window.__araNoWebcamConnected", html)
        self.assertIn("__araHasLiveVideoTrack", html)
        self.assertIn("markNoWebcamConnected", html)

    def test_take_js_served_with_hidden_camera_screenshot_guard(self):
        with self.peserta_opener.open(BASE_URL + "dist/js/take.js", timeout=15) as resp:
            self.assertEqual(resp.status, 200)
            js = resp.read().decode("utf-8", errors="replace")

        self.assertIn("__araNoWebcamConnected", js)
        self.assertIn("is-hidden-no-webcam", js)
        self.assertIn("isCamHiddenNoWebcam", js)


if __name__ == "__main__":
    unittest.main()
