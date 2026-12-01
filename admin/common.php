<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
function admin_header(string $title): void { ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($title)?> — Kriyash Admin</title><style>
*{box-sizing:border-box}body{margin:0;background:#0b1421;color:#eee8dc;font:15px Arial,sans-serif}header{background:#111f30;padding:16px 5vw;display:flex;gap:20px;align-items:center;justify-content:space-between;border-bottom:1px solid #b59254}header a,.button-link{color:#e9cc8e;text-decoration:none}nav{display:flex;gap:18px;flex-wrap:wrap}.wrap{max-width:1180px;margin:28px auto;padding:0 20px}h1,h2{font-family:Georgia,serif;font-weight:400}h1{font-size:34px}.panel{background:#132236;border:1px solid #29384b;padding:22px;margin:18px 0}label{display:block;margin:12px 0;color:#ddcfb2}input,textarea,select{display:block;width:100%;margin-top:6px;padding:10px;background:#091320;color:#fff;border:1px solid #536178;border-radius:2px}textarea{min-height:90px}input[type=checkbox]{display:inline;width:auto}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px}.btn,button{display:inline-block;background:#c4a263;color:#15120b;border:0;padding:10px 15px;text-decoration:none;cursor:pointer;font-weight:bold}.btn.secondary,button.secondary{background:transparent;color:#e8d4a8;border:1px solid #a88a55}.btn.danger,button.danger{background:#8d3b40;color:white}.row{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.notice{padding:12px;background:#204532;color:#c4f4cf}.error{padding:12px;background:#5c292b;color:#ffd0d0}.table{width:100%;border-collapse:collapse}.table td,.table th{text-align:left;padding:10px;border-bottom:1px solid #344054}.thumb{width:70px;height:70px;object-fit:cover}.muted{color:#b9b1a1;font-size:13px}
</style></head><body><header><strong>KRIYASH JEWELS · ADMIN</strong><nav><a href="index.php">Dashboard</a><a href="index.php#products">Products</a><a href="index.php#settings">Site settings</a><a href="index.php#enquiries">Enquiries</a><a href="../index.php" target="_blank">View site ↗</a><a href="logout.php">Log out</a></nav></header><main class="wrap"><h1><?=h($title)?></h1><?php }
function admin_footer(): void { ?></main></body></html><?php }
function store_uploaded_image(string $field): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK || $_FILES[$field]['size'] > 5 * 1024 * 1024) throw new RuntimeException('Image upload failed or exceeds 5 MB.');
    $finfo = new finfo(FILEINFO_MIME_TYPE); $mime = $finfo->file($_FILES[$field]['tmp_name']);
    $extensions = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($extensions[$mime])) throw new RuntimeException('Use a JPG, PNG, or WebP image.');
    $directory = __DIR__ . '/../uploads';
    if (!is_dir($directory) && !mkdir($directory, 0755, true)) throw new RuntimeException('Could not create image upload folder.');
    $filename = bin2hex(random_bytes(18)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $directory . '/' . $filename)) throw new RuntimeException('Could not save uploaded image.');
    return 'uploads/' . $filename;
}
function admin_image_url(string $path): string {
    if (preg_match('~^https?://~i', $path)) return $path;
    return '../' . ltrim($path, '/');
}
