import csv
import io
import os
import shutil
import sys
import tempfile
import zipfile
from datetime import datetime
from pathlib import Path
from playwright.sync_api import sync_playwright

ROOT_DIR = Path(__file__).resolve().parents[2]
sys.path.insert(0, str(ROOT_DIR / "tests"))
from _ara_test_helpers import resolve_local_account

BASE_URL = "http://localhost/new_ara/"
CHROME_EXE = r"C:\Program Files\Google\Chrome\Application\chrome.exe"
VIDEO_DIR = ROOT_DIR / "playwright_videos" / f"{datetime.now().strftime('%Y%m%d')}_screenshot_per_room_zip"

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


def inspect_zip(zip_path: Path):
    with zipfile.ZipFile(zip_path, "r") as zf:
        bad = zf.testzip()
        files = [n for n in zf.namelist() if not n.endswith("/")]
        data = {n: zf.read(n) for n in files}
    return bad, files, data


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


def main():
    VIDEO_DIR.mkdir(parents=True, exist_ok=True)
    tmp_dir = Path(tempfile.mkdtemp(prefix="ara_e2e_ss_zip_"))
    raw_video_dir = tmp_dir / "raw_videos"
    raw_video_dir.mkdir(parents=True, exist_ok=True)
    seeded_files = []
    http_500_errors = []
    page_errors = []

    try:
        # Temporarily seed a 2nd participant in Room 802 (Thommi Harton, responseID 14761)
        src_png = ROOT_DIR / "uploads" / "screenshot" / "screenshot_14845_awal_1794283312.png"
        ss_u2_awal = ROOT_DIR / "uploads" / "screenshot" / "screenshot_14761_awal_1795000001.png"
        ss_u2_tengah = ROOT_DIR / "uploads" / "screenshot" / "screenshot_14761_tengah_1795000002.png"
        shutil.copyfile(src_png, ss_u2_awal)
        shutil.copyfile(src_png, ss_u2_tengah)
        seeded_files.extend([ss_u2_awal, ss_u2_tengah])

        with sync_playwright() as p:
            browser = p.chromium.launch(
                headless=True,
                slow_mo=120,
                executable_path=CHROME_EXE if os.path.exists(CHROME_EXE) else None,
            )

            # 1. Admin E2E flow with .webm Video Recording
            ctx = browser.new_context(
                accept_downloads=True,
                viewport={"width": 1366, "height": 768},
                record_video_dir=str(raw_video_dir),
                record_video_size={"width": 1366, "height": 768},
            )
            page = ctx.new_page()
            page.on("pageerror", lambda err: page_errors.append(str(err)))
            page.on("response", lambda r: http_500_errors.append(f"{r.status} {r.url}") if r.status >= 500 else None)

            # Login Admin
            admin_u, admin_p = resolve_local_account("ARA_TEST_ADMIN", "operag")
            page.goto(BASE_URL + "Admin", wait_until="networkidle")
            page.fill('input[name="username"]', admin_u)
            page.fill('input[name="password"]', admin_p)
            page.locator('button[type="submit"], input[type="submit"]').first.click()
            page.wait_for_url("**/Home**", timeout=15000)

            # Open /Screenshot
            page.goto(BASE_URL + "Screenshot", wait_until="networkidle")
            page.wait_for_timeout(400)

            banner_btn = page.locator("#btnDownloadScreenshotZip")
            check("Banner ZIP button visible", banner_btn.is_visible())
            check("Banner unfiltered label shows Semua Room (5 File)", "Semua Room" in banner_btn.inner_text() and "5 File" in banner_btn.inner_text())

            # Download All-Rooms ZIP
            with page.expect_download() as dl_info:
                banner_btn.click()
            dl_all = dl_info.value
            all_path = tmp_dir / dl_all.suggested_filename
            dl_all.save_as(str(all_path))
            bad, files, data = inspect_zip(all_path)
            pngs = [f for f in files if f.endswith(".png")]
            check("All-rooms ZIP valid with 5 PNGs & Rekap_Screenshot.csv", bad is None and len(pngs) == 5 and "Rekap_Screenshot.csv" in files)

            # Switch to Tab Rekap Per Room + 1-click Room 802 ZIP
            page.locator("#tabBtnScreenshotRooms").click()
            page.wait_for_timeout(400)
            row_802 = page.locator("#screenshotRoomTable tbody tr", has_text="BGN 21 Agustus Kel 1-3")
            check("Rekap Per Room shows Room 802 (2 peserta, 3 file)", "2 peserta" in row_802.inner_text() and "3 file" in row_802.inner_text())

            with page.expect_download() as dl_info:
                row_802.locator("a", has_text="Download ZIP Room").click()
            dl_room = dl_info.value
            room_path = tmp_dir / dl_room.suggested_filename
            dl_room.save_as(str(room_path))
            r_bad, r_files, r_data = inspect_zip(room_path)
            r_pngs = [f for f in r_files if f.endswith(".png")]
            folders = sorted({f.split("/")[0] for f in r_pngs})
            check(
                "Per-room ZIP directly grouped by 2 user folders at root",
                r_bad is None
                and len(r_pngs) == 3
                and folders == [
                    "Ade Adhitya Suryadana, S.TP., M.Sc (BGN_2108_001)",
                    "Thommi Harton (BGN_2108_012)",
                ],
                str(folders),
            )
            csv_rows = list(csv.DictReader(io.StringIO(r_data["Rekap_Screenshot.csv"].decode("utf-8-sig"))))
            check("Per-room CSV manifest matches ZIP entries", len(csv_rows) == 3 and all(r["Path File di ZIP"] in r_pngs for r in csv_rows))

            # Filter by Room 802
            page.select_option("#ssFilterClassID", "802")
            page.locator('#screenshotFilterForm button[type="submit"]').click()
            page.wait_for_load_state("networkidle")
            page.wait_for_timeout(400)
            check("Filtered banner updates to Download ZIP Room Ini (Per Folder User) (3 File)", "Download ZIP Room Ini (Per Folder User)" in page.locator("#btnDownloadScreenshotZip").inner_text())
            check("Filter-bar quick Download ZIP Room Ini visible", page.locator("#btnFilterDownloadRoomZip").is_visible())

            page.locator("#tabBtnScreenshotGallery").click()
            page.wait_for_timeout(400)
            check("Gallery card shows ZIP Room Ini alongside Download ZIP Sesi Ini", page.locator("a", has_text="ZIP Room Ini").first.is_visible() and page.locator("a", has_text="Download ZIP Sesi Ini").first.is_visible())

            # Responsive zero-overflow verification across all 3 views
            page.goto(BASE_URL + "Screenshot", wait_until="networkidle")
            assert_no_horizontal_overflow(page, "Screenshot Gallery")
            page.set_viewport_size({"width": 1366, "height": 768})
            page.locator("#tabBtnScreenshotRooms").click()
            assert_no_horizontal_overflow(page, "Screenshot Rooms")
            page.set_viewport_size({"width": 1366, "height": 768})
            page.locator("#tabBtnScreenshotTable").click()
            assert_no_horizontal_overflow(page, "Screenshot Table")

            # Verify /Violation untouched
            page.set_viewport_size({"width": 1366, "height": 768})
            resp_v = page.goto(BASE_URL + "Violation", wait_until="networkidle")
            check("/Violation untouched (HTTP 200, no Rekap Per Room tab)", resp_v.status == 200 and page.locator("#tabBtnByRoom").count() == 0)

            check("Zero HTTP >= 500 responses", len(http_500_errors) == 0, str(http_500_errors))
            check("Zero uncaught JS pageerrors", len(page_errors) == 0, str(page_errors))

            video_obj = page.video
            ctx.close()
            if video_obj:
                out_video = VIDEO_DIR / f"{datetime.now().strftime('%H%M%S')}_screenshot_per_room_zip_e2e.webm"
                shutil.copyfile(video_obj.path(), out_video)
                check("Playwright .webm video recorded", out_video.exists() and out_video.stat().st_size > 10000, str(out_video))

            # 2. Peserta RBAC check
            peserta_u, peserta_p = resolve_local_account("ARA_TEST_PESERTA", "BGN_2108_001")
            p_ctx = browser.new_context(viewport={"width": 1280, "height": 720})
            p_page = p_ctx.new_page()
            p_page.goto(BASE_URL + "Login", wait_until="domcontentloaded")
            p_page.fill('input[name="username"]', peserta_u)
            p_page.fill('input[name="password"]', peserta_p)
            with p_page.expect_navigation(wait_until="domcontentloaded", timeout=15000):
                p_page.locator('button[type="submit"], input[type="submit"]').first.click()
            check("Peserta blocked (HTTP 403) on Screenshot/download_zip", p_ctx.request.get(BASE_URL + "Screenshot/download_zip?classID=802").status == 403)
            check("Peserta blocked (HTTP 403) on Exam/ExportScreenshot", p_ctx.request.get(BASE_URL + "Exam/ExportScreenshot?r=14845").status == 403)
            p_ctx.close()
            browser.close()
    finally:
        for fp in seeded_files:
            if fp.exists():
                fp.unlink()
        shutil.rmtree(tmp_dir, ignore_errors=True)

    print(f"\nE2E SUMMARY: {passed} PASSED, {failed} FAILED")
    if failures:
        for f in failures:
            print(f)
        sys.exit(1)


if __name__ == "__main__":
    main()
