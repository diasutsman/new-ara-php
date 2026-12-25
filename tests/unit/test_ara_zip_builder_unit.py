import json
import subprocess
import unittest
from pathlib import Path

ROOT_DIR = Path(__file__).resolve().parents[2]
PHP_EXE = r"D:\xampp\php\php.exe"


class TestAraZipBuilderUnit(unittest.TestCase):
    """Layer 1 Unit Tests for Ara_zip_builder sanitization & directory ordering."""

    def _run_php(self, snippet: str) -> str:
        code = (
            f"define('BASEPATH', '{ROOT_DIR.as_posix()}/system/'); "
            "class FakeCI {} "
            "function &get_instance() { static $ci; if (!$ci) $ci = new FakeCI(); return $ci; } "
            f"require '{ROOT_DIR.as_posix()}/application/libraries/Ara_zip_builder.php'; "
            "$b = new Ara_zip_builder(); "
            + snippet
        )
        proc = subprocess.run(
            [PHP_EXE, "-r", code],
            capture_output=True,
            text=True,
            check=True,
        )
        return proc.stdout.strip()

    def test_php_lint_screenshot_zip_files(self):
        targets = [
            "application/libraries/Ara_zip_builder.php",
            "application/controllers/Screenshot.php",
            "application/views/Screenshot_view.php",
            "application/controllers/Exam.php",
            "application/config/routes.php",
        ]
        for rel in targets:
            proc = subprocess.run(
                [PHP_EXE, "-l", str(ROOT_DIR / rel)],
                capture_output=True,
                text=True,
            )
            self.assertEqual(proc.returncode, 0, f"PHP lint failed for {rel}: {proc.stdout} {proc.stderr}")

    def test_build_user_folder_sanitizes_titles_and_illegal_chars(self):
        out = self._run_php(
            "echo json_encode(array("
            "  'u1' => $b->build_user_folder('Ade Adhitya Suryadana, S.TP., M.Sc.', 'BGN_2108_001', '40814'),"
            "  'u2' => $b->build_user_folder(\"Khoirunisa' Ayu Yuliasih, S.S.\", 'BGN_2108_032', '40845'),"
            "  'u3' => $b->build_user_folder('CON', 'user/bad:name*', '999')"
            "));"
        )
        res = json.loads(out)
        self.assertEqual(res["u1"], "Ade Adhitya Suryadana, S.TP., M.Sc (BGN_2108_001)")
        self.assertEqual(res["u2"], "Khoirunisa' Ayu Yuliasih, S.S (BGN_2108_032)")
        self.assertFalse(any(ch in res["u3"] for ch in r'\/:*?"<>|'))

    def test_build_room_folder_and_disambiguation(self):
        out = self._run_php(
            "echo json_encode(array("
            "  'r1' => $b->build_room_folder('Room A/B:C?*', '12', false),"
            "  'r2' => $b->build_room_folder('Room A/B:C?*', '12', true)"
            "));"
        )
        res = json.loads(out)
        self.assertEqual(res["r1"], "Room A-B-C")
        self.assertEqual(res["r2"], "Room A-B-C (Room_12)")

    def test_collect_parent_dirs_shallow_to_deep(self):
        out = self._run_php(
            "echo json_encode($b->collect_parent_dirs(array("
            "  'Room B/User 3/sub/003.png',"
            "  'Room A/User 2/002.jpg',"
            "  'Room A/User 1/001.jpg'"
            ")));"
        )
        dirs = json.loads(out)
        self.assertEqual(
            dirs,
            [
                "Room A/",
                "Room B/",
                "Room A/User 1/",
                "Room A/User 2/",
                "Room B/User 3/",
                "Room B/User 3/sub/",
            ],
        )


if __name__ == "__main__":
    unittest.main()
