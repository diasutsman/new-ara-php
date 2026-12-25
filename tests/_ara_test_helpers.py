import os
import json
import subprocess
from pathlib import Path

ROOT_DIR = Path(__file__).resolve().parents[1]
PHP_EXE = r"D:\xampp\php\php.exe"


def resolve_local_account(role_env_prefix: str, default_username: str):
    """Resolve test credentials from env vars or local XAMPP onlinetestdb2.user_web (no secrets hardcoded in git)."""
    env_user = os.environ.get(f"{role_env_prefix}_USER", "").strip()
    env_pass = os.environ.get(f"{role_env_prefix}_PASS", "").strip()
    if env_user and env_pass:
        return env_user, env_pass

    target_user = env_user or default_username
    php_code = (
        f"define('BASEPATH', '{ROOT_DIR.as_posix()}/system/'); "
        "define('ENVIRONMENT', 'development'); "
        "$_SERVER['HTTP_HOST'] = 'localhost'; "
        "function log_message($l, $m) {} "
        f"require '{ROOT_DIR.as_posix()}/application/config/config.php'; "
        f"require '{ROOT_DIR.as_posix()}/application/config/database.php'; "
        f"require '{ROOT_DIR.as_posix()}/system/libraries/Encryption.php'; "
        "$enc = new CI_Encryption(array('key' => $config['encryption_key'])); "
        "$dbc = $db[$active_group]; "
        "$conn = new mysqli($dbc['hostname'], $dbc['username'], $dbc['password'], $dbc['database']); "
        "$stmt = $conn->prepare('SELECT username, password FROM user_web WHERE username = ? LIMIT 1'); "
        f"$u = '{target_user}'; "
        "$stmt->bind_param('s', $u); "
        "$stmt->execute(); "
        "$row = $stmt->get_result()->fetch_assoc(); "
        "echo json_encode(array('u' => $row['username'], 'p' => $enc->decrypt($row['password'])));"
    )
    proc = subprocess.run([PHP_EXE, "-r", php_code], capture_output=True, text=True, check=True)
    payload = json.loads(proc.stdout.strip())
    return payload["u"], payload["p"]
