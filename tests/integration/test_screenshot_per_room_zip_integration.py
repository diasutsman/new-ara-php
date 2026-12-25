import csv
import io
import shutil
import sys
import unittest
import urllib.parse
import urllib.request
import http.cookiejar
import zipfile
from pathlib import Path

ROOT_DIR = Path(__file__).resolve().parents[2]
sys.path.insert(0, str(ROOT_DIR / "tests"))
from _ara_test_helpers import resolve_local_account

BASE_URL = "http://localhost/new_ara/"


class _NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None


def _build_session():
    cj = http.cookiejar.CookieJar()
    opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
    return opener, cj


def _login(opener, endpoint, username, password):
    data = urllib.parse.urlencode({"username": username, "password": password}).encode("utf-8")
    req = urllib.request.Request(BASE_URL + endpoint, data=data, method="POST")
    with opener.open(req, timeout=15) as resp:
        return resp.status, resp.geturl()


class TestScreenshotPerRoomZipIntegration(unittest.TestCase):
    """Layer 2 Integration Tests: live HTTP ZIP downloads, PNG bytes, CSV manifest & RBAC."""

    @classmethod
    def setUpClass(cls):
        cls.seeded_files = []
        src_png = ROOT_DIR / "uploads" / "screenshot" / "screenshot_14845_awal_1794283312.png"
        cls.ss_u2_awal = ROOT_DIR / "uploads" / "screenshot" / "screenshot_14761_awal_1795000001.png"
        cls.ss_u2_tengah = ROOT_DIR / "uploads" / "screenshot" / "screenshot_14761_tengah_1795000002.png"
        shutil.copyfile(src_png, cls.ss_u2_awal)
        shutil.copyfile(src_png, cls.ss_u2_tengah)
        cls.seeded_files.extend([cls.ss_u2_awal, cls.ss_u2_tengah])

        admin_u, admin_p = resolve_local_account("ARA_TEST_ADMIN", "operag")
        cls.admin_opener, _ = _build_session()
        status, url = _login(cls.admin_opener, "Admin/confirm", admin_u, admin_p)
        assert status == 200 and "/Home" in url, f"Admin login failed: {status} {url}"

        peserta_u, peserta_p = resolve_local_account("ARA_TEST_PESERTA", "BGN_2108_001")
        cls.peserta_opener, _ = _build_session()
        _login(cls.peserta_opener, "Login/confirm", peserta_u, peserta_p)

    @classmethod
    def tearDownClass(cls):
        for fp in cls.seeded_files:
            if fp.exists():
                fp.unlink()

    def test_per_room_zip_groups_multiple_users_at_root(self):
        with self.admin_opener.open(BASE_URL + "Screenshot/download_zip?classID=802", timeout=20) as resp:
            self.assertEqual(resp.status, 200)
            disp = resp.headers.get("Content-Disposition", "")
            self.assertIn("Screenshot_Room_BGN_21_Agustus_Kel_1-3_", disp)
            raw = resp.read()

        with zipfile.ZipFile(io.BytesIO(raw), "r") as zf:
            self.assertIsNone(zf.testzip())
            files = [n for n in zf.namelist() if not n.endswith("/")]
            pngs = [f for f in files if f.endswith(".png")]
            self.assertEqual(len(pngs), 3)
            folders = sorted({f.split("/")[0] for f in pngs})
            self.assertEqual(
                folders,
                [
                    "Ade Adhitya Suryadana, S.TP., M.Sc (BGN_2108_001)",
                    "Thommi Harton (BGN_2108_012)",
                ],
            )
            for p in pngs:
                self.assertTrue(zf.read(p).startswith(b"\x89PNG\r\n\x1a\n"))
            csv_rows = list(csv.DictReader(io.StringIO(zf.read("Rekap_Screenshot.csv").decode("utf-8-sig"))))
            self.assertEqual(len(csv_rows), 3)
            self.assertTrue(all(r["Path File di ZIP"] in pngs for r in csv_rows))

    def test_all_rooms_zip_nests_room_then_user_folders(self):
        with self.admin_opener.open(BASE_URL + "Screenshot/download_zip", timeout=20) as resp:
            self.assertEqual(resp.status, 200)
            raw = resp.read()

        with zipfile.ZipFile(io.BytesIO(raw), "r") as zf:
            self.assertIsNone(zf.testzip())
            pngs = [n for n in zf.namelist() if n.endswith(".png")]
            self.assertEqual(len(pngs), 5)
            self.assertTrue(any(f.startswith("BGN 21 Agustus Kel 1-3/Ade Adhitya Suryadana, S.TP., M.Sc (BGN_2108_001)/") for f in pngs))
            self.assertEqual(sum(1 for f in pngs if f.startswith("BGN 21 Agustus Kel 1-3/Thommi Harton (BGN_2108_012)/")), 2)
            self.assertEqual(sum(1 for f in pngs if f.startswith("BGN 28 Agustus Kel 1-3/Alif Al-Hajj (BGN_2808_001)/")), 2)

    def test_legacy_export_screenshot_endpoint_works_without_ext_zip(self):
        with self.admin_opener.open(BASE_URL + "Exam/ExportScreenshot?r=14845", timeout=20) as resp:
            self.assertEqual(resp.status, 200)
            raw = resp.read()

        with zipfile.ZipFile(io.BytesIO(raw), "r") as zf:
            self.assertIsNone(zf.testzip())
            pngs = [n for n in zf.namelist() if n.endswith(".png")]
            self.assertTrue(any(f.startswith("Ade Adhitya Suryadana, S.TP., M.Sc (BGN_2108_001)/") for f in pngs))

    def test_peserta_rbac_blocked_with_403(self):
        for ep in ("Screenshot/download_zip?classID=802", "Exam/ExportScreenshot?r=14845"):
            with self.assertRaises(urllib.error.HTTPError) as ctx:
                self.peserta_opener.open(BASE_URL + ep, timeout=15)
            self.assertEqual(ctx.exception.code, 403, f"Expected 403 for Peserta on {ep}")


if __name__ == "__main__":
    unittest.main()
