<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) $error='Session expired. Refresh and try again.';
    else {
        $stmt=db()->prepare('SELECT id, username, password_hash FROM admins WHERE username=?'); $stmt->execute([trim($_POST['username'] ?? '')]); $admin=$stmt->fetch();
        $password=(string)($_POST['password'] ?? '');
        $valid=$admin && password_verify($password,(string)$admin['password_hash']);
        // Older installs stored the password directly. Accept that value once,
        // then replace it with a password_hash before creating the session.
        if ($admin && !$valid && hash_equals((string)$admin['password_hash'],$password)) {
            $valid=true;
            $upgrade=db()->prepare('UPDATE admins SET password_hash=? WHERE id=? AND password_hash=?');
            $upgrade->execute([password_hash($password,PASSWORD_DEFAULT),$admin['id'],$admin['password_hash']]);
        }
        if ($valid) { session_regenerate_id(true); $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['username']; header('Location: index.php'); exit; }
        $error='The username or password is incorrect.';
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin login — Kriyash Jewels</title><style>body{margin:0;background:#0b1421;color:#eee8dc;font:16px Arial;display:grid;place-items:center;min-height:100vh}.box{width:min(420px,90vw);padding:30px;background:#132236;border:1px solid #b59254}label{display:block;margin:16px 0}input{display:block;width:100%;box-sizing:border-box;margin-top:6px;padding:11px;background:#091320;color:white;border:1px solid #536178}button{padding:12px 18px;background:#c4a263;border:0;cursor:pointer;font-weight:bold}.error{color:#ffaaaa}</style></head><body><main class="box"><h1>Kriyash Jewels Admin</h1><?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?><?php if(isset($_GET['installed'])):?><p>Setup complete. Sign in with the admin account you created.</p><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input name="password" type="password" required autocomplete="current-password"></label><button>Sign in</button></form></main></body></html>
