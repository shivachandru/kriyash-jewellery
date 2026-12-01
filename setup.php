<?php
declare(strict_types=1);
session_start();
$configPath = __DIR__ . '/config.php';
$configured = is_file($configPath);
if ($configured) {
    require_once $configPath;
    try {
        $existingPdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        if ((int)$existingPdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0) {
            header('Location: admin/login.php');
            exit;
        }
    } catch (Throwable $exception) {
        // Let the form report connection or missing-schema errors with editable credentials.
    }
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim($_POST['db_host'] ?? '');
    $name = trim($_POST['db_name'] ?? '');
    $user = trim($_POST['db_user'] ?? '');
    $pass = (string)($_POST['db_pass'] ?? '');
    $admin = trim($_POST['admin_user'] ?? '');
    $password = (string)($_POST['admin_pass'] ?? '');
    if (!$host || !$name || !$user || strlen($admin) < 3 || strlen($password) < 12) {
        $error = 'Enter the database details, an admin name of at least 3 characters, and a password of at least 12 characters.';
    } else {
        try {
            $pdo = new PDO("mysql:host={$host};dbname={$name};charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $schema = file_get_contents(__DIR__ . '/database/schema.sql');
            foreach (array_filter(array_map('trim', explode(';', $schema))) as $statement) $pdo->exec($statement);

            $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
            $stmt->execute([$admin, password_hash($password, PASSWORD_DEFAULT)]);

            $defaults = [
                'phone' => '+91 92821 46274', 'phone_digits' => '919282146274',
                'email' => 'rajensmith@gmail.com', 'address' => '32 Second Street, Anandam Nagar, Ramapuram, Chennai 600089',
                'whatsapp_enabled' => '1', 'whatsapp_digits' => '919282146274',
                'instagram_url' => 'https://www.instagram.com/', 'facebook_url' => 'https://www.facebook.com/',
                'youtube_url' => '', 'pinterest_url' => '', 'background_color' => '#07101b',
                'about_lead' => 'At Kriyash Jewels, every creation begins with you.',
                'about_text' => 'Founded by Rajensmith Rajendran, our studio is guided by a simple belief: the most beautiful jewellery is the piece that carries your story. We bring thoughtful craftsmanship, a designer’s eye, and personal attention to every detail—from the first conversation to the finishing touch.',
                'story_text' => 'For celebrations, for heirlooms, and for the feeling you want to keep close. Your vision finds its form here.',
                'about_image' => 'https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?auto=format&fit=crop&w=1000&q=85',
                'story_image' => 'assets/hero-necklace.webp',
            ];
            $setting = $pdo->prepare('INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)');
            foreach ($defaults as $key => $value) $setting->execute([$key, $value]);

            $products = [];
            $source = file_get_contents(__DIR__ . '/catalog-data.js');
            $source = preg_replace('/^\s*window\.KriyashProducts\s*=\s*/', '', $source);
            $source = preg_replace('/;\s*$/', '', trim($source));
            $source = preg_replace('/(?<=[{,])\s*(id|name|category|collection|price|image|alt|description|tags):/', '"$1":', $source);
            $source = preg_replace_callback("/'((?:\\\\.|[^'\\\\])*)'/s", static function ($match) {
                $value = stripcslashes($match[1]);
                return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            }, $source);
            $decoded = json_decode($source, true);
            if (is_array($decoded)) $products = $decoded;
            $insert = $pdo->prepare('INSERT IGNORE INTO products (slug,name,category,collection,price,image,alt,description,tags,featured,sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
            foreach ($products as $index => $product) {
                $insert->execute([$product['id'], $product['name'], $product['category'], $product['collection'], $product['price'], $product['image'], $product['alt'], $product['description'], json_encode($product['tags'] ?? []), $index < 6 ? 1 : 0, $index]);
            }

            $config = "<?php\ndefine('DB_HOST', " . var_export($host, true) . ");\ndefine('DB_NAME', " . var_export($name, true) . ");\ndefine('DB_USER', " . var_export($user, true) . ");\ndefine('DB_PASS', " . var_export($pass, true) . ");\n";
            if (file_put_contents($configPath, $config, LOCK_EX) === false) throw new RuntimeException('Cannot write config.php. Check the hosting file permissions and try again.');
            @chmod($configPath, 0600);
            header('Location: admin/login.php?installed=1'); exit;
        } catch (Throwable $exception) {
            if (!$configured && is_file($configPath)) @unlink($configPath);
            $error = 'Setup failed: ' . $exception->getMessage();
        }
    }
}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Kriyash Jewels setup</title>
<style>body{font:16px Arial,sans-serif;background:#0b1421;color:#f4eee2;margin:0;padding:32px}.box{max-width:620px;margin:auto;background:#142234;padding:28px;border:1px solid #aa8955}label{display:block;margin:14px 0}input{box-sizing:border-box;width:100%;padding:11px;margin-top:6px}button{padding:12px 18px;background:#c8a86a;border:0;cursor:pointer}.error{color:#ffb4a9}</style>
<main class="box"><h1>Set up Kriyash Jewels</h1><p>Enter the MySQL database details from your hosting control panel and create the first admin login. This installs the tables and imports the current product catalogue.</p><?php if($error): ?><p class="error"><?=htmlspecialchars($error, ENT_QUOTES, 'UTF-8')?></p><?php endif; ?>
<form method="post"><h2>MySQL database</h2><label>Database host<input name="db_host" required value="<?=htmlspecialchars($_POST['db_host'] ?? ($configured ? DB_HOST : 'localhost'), ENT_QUOTES, 'UTF-8')?>"></label><label>Database name<input name="db_name" required value="<?=htmlspecialchars($_POST['db_name'] ?? ($configured ? DB_NAME : ''), ENT_QUOTES, 'UTF-8')?>"></label><label>Database username<input name="db_user" required value="<?=htmlspecialchars($_POST['db_user'] ?? ($configured ? DB_USER : ''), ENT_QUOTES, 'UTF-8')?>"></label><label>Database password<input name="db_pass" type="password"></label><h2>First admin login</h2><label>Admin username<input name="admin_user" required minlength="3" value="<?=htmlspecialchars($_POST['admin_user'] ?? '', ENT_QUOTES, 'UTF-8')?>"></label><label>Admin password (12+ characters)<input name="admin_pass" type="password" required minlength="12"></label><button type="submit">Install site</button></form></main></html>
