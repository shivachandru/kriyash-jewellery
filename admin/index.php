<?php
require_once __DIR__ . '/common.php';
$message=''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_valid_csrf();
    try {
        $action=$_POST['action'] ?? '';
        if ($action==='save_product') {
            $id=(int)($_POST['id'] ?? 0); $slug=strtolower(trim($_POST['slug'] ?? ''));
            $slug=preg_replace('/[^a-z0-9-]+/','-',trim($slug,'-'));
            if ($slug==='') $slug=substr(hash('sha256',($_POST['name'] ?? '').microtime()),0,20);
            $name=trim($_POST['name'] ?? ''); $category=trim($_POST['category'] ?? ''); $description=trim($_POST['description'] ?? '');
            $image=trim($_POST['image_url'] ?? ''); $uploaded=store_uploaded_image('image_file'); if ($uploaded) $image=$uploaded;
            if (!$name || !$category || !$description || !$image) throw new RuntimeException('Name, category, description and an image URL or upload are required.');
            if (!preg_match('~^(https?://|/?assets/|/?uploads/)~i', $image)) throw new RuntimeException('Use an http(s) image URL or an image in the assets/uploads folder.');
            $tags=array_values(array_filter(array_map('trim',explode(',',$_POST['tags'] ?? ''))));
            $values=[$slug,$name,$category,trim($_POST['collection'] ?? '') ?: 'The Kriyash Collection',trim($_POST['price'] ?? '') ?: 'Enquire for price',$image,trim($_POST['alt'] ?? $name),$description,json_encode($tags),isset($_POST['featured'])?1:0,isset($_POST['is_active'])?1:0,(int)($_POST['sort_order'] ?? 0)];
            if ($id) { $values[]=$id; db()->prepare('UPDATE products SET slug=?,name=?,category=?,collection=?,price=?,image=?,alt=?,description=?,tags=?,featured=?,is_active=?,sort_order=? WHERE id=?')->execute($values); }
            else db()->prepare('INSERT INTO products (slug,name,category,collection,price,image,alt,description,tags,featured,is_active,sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')->execute($values);
            $message='Product saved.';
        } elseif ($action==='delete_product') {
            db()->prepare('DELETE FROM products WHERE id=?')->execute([(int)$_POST['id']]); $message='Product deleted.';
        } elseif ($action==='save_settings') {
            $keys=['phone','phone_digits','email','address','whatsapp_enabled','whatsapp_digits','instagram_url','facebook_url','youtube_url','pinterest_url','background_color','about_lead','about_text','story_text','about_image','story_image'];
            foreach ($keys as $key) {
                if ($key==='about_image' || $key==='story_image') { $upload=store_uploaded_image($key.'_file'); if ($upload) { save_setting($key,$upload); continue; } }
                $value=trim((string)($_POST[$key] ?? ''));
                if (in_array($key,['instagram_url','facebook_url','youtube_url','pinterest_url'],true) && $value!=='') {
                    $scheme=strtolower((string)parse_url($value,PHP_URL_SCHEME));
                    if (!filter_var($value,FILTER_VALIDATE_URL) || !in_array($scheme,['https','http'],true)) throw new RuntimeException('Social links must be complete http or https URLs.');
                }
                if (in_array($key,['about_image','story_image'],true) && !preg_match('~^(https?://|/?assets/|/?uploads/)~i',$value)) throw new RuntimeException('Use an http(s) image URL or a path in assets/uploads.');
                if ($key==='background_color' && !preg_match('/^#[0-9a-fA-F]{6}$/',$value)) throw new RuntimeException('Background color must be a six-digit hex value such as #07101b.');
                if (in_array($key,['phone_digits','whatsapp_digits'],true)) $value=preg_replace('/\D/','',$value);
                save_setting($key,$value);
            }
            $message='Site settings updated.';
        } elseif ($action==='change_admin') {
            $username=trim($_POST['username'] ?? ''); $password=(string)($_POST['password'] ?? '');
            if (strlen($username)<3) throw new RuntimeException('Admin username must be at least 3 characters.');
            if ($password!=='' && strlen($password)<12) throw new RuntimeException('New password must be at least 12 characters.');
            if ($password==='') db()->prepare('UPDATE admins SET username=? WHERE id=?')->execute([$username,$_SESSION['admin_id']]);
            else db()->prepare('UPDATE admins SET username=?,password_hash=? WHERE id=?')->execute([$username,password_hash($password,PASSWORD_DEFAULT),$_SESSION['admin_id']]);
            $_SESSION['admin_name']=$username; $message='Admin account updated.';
        } elseif ($action==='enquiry_status') {
            db()->prepare("UPDATE enquiries SET status=? WHERE id=?")->execute([in_array($_POST['status'] ?? '',['new','contacted','closed'],true)?$_POST['status']:'new',(int)$_POST['id']]); $message='Enquiry updated.';
        }
    } catch (Throwable $exception) { $error=$exception instanceof PDOException && (string)$exception->getCode()==='23000' ? 'That product URL name is already in use.' : $exception->getMessage(); }
}
$editing=null;
if (!empty($_GET['edit'])) { $stmt=db()->prepare('SELECT * FROM products WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $editing=$stmt->fetch() ?: null; if ($editing) $editing['tags']=json_decode($editing['tags'] ?: '[]',true) ?: []; }
$products=db()->query('SELECT id,name,category,image,price,is_active,featured FROM products ORDER BY sort_order,id DESC')->fetchAll();
$settings=site_settings();
$enquiries=db()->query('SELECT * FROM enquiries ORDER BY created_at DESC LIMIT 100')->fetchAll();
admin_header('Dashboard');
if($message):?><p class="notice"><?=h($message)?></p><?php endif;?><?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?>
<section class="panel" id="products"><h2><?= $editing?'Edit product':'Add a product' ?></h2><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="save_product"><input type="hidden" name="id" value="<?=h((string)($editing['id']??''))?>"><div class="grid">
<label>Product name<input name="name" required value="<?=h($editing['name']??'')?>"></label><label>URL name (optional)<input name="slug" value="<?=h($editing['slug']??'')?>" placeholder="emerald-pendant"></label>
<label>Category<input name="category" list="categories" required value="<?=h($editing['category']??'')?>" placeholder="Rings, Necklaces, Pendants…"><datalist id="categories"><option>Necklaces</option><option>Earrings</option><option>Bangles</option><option>Rings</option><option>Pendants</option><option>Bridal</option></datalist></label>
<label>Price / price note<input name="price" value="<?=h($editing['price']??'Enquire for price')?>"></label><label>Collection<input name="collection" value="<?=h($editing['collection']??'The Kriyash Collection')?>"></label><label>Sort order<input name="sort_order" type="number" value="<?=h((string)($editing['sort_order']??0))?>"></label></div>
<label>Product photo (JPG, PNG or WebP; max 5 MB)<input type="file" name="image_file" accept="image/jpeg,image/png,image/webp"></label><label>Or image URL / existing image path<input name="image_url" value="<?=h($editing['image']??'')?>" placeholder="assets/photo.jpg or https://…"></label>
<label>Image description<input name="alt" value="<?=h($editing['alt']??'')?>"></label><label>Product description<textarea name="description" required><?=h($editing['description']??'')?></textarea></label><label>Tags (comma separated)<input name="tags" value="<?=h(implode(', ',$editing['tags']??[]))?>"></label>
<label><input type="checkbox" name="featured" <?=!empty($editing['featured'])?'checked':''?>> Show in homepage featured carousel</label><label><input type="checkbox" name="is_active" <?=!isset($editing['is_active'])||$editing['is_active']?'checked':''?>> Visible on website</label><button>Save product</button><?php if($editing):?> <a class="btn secondary" href="index.php#products">Cancel edit</a><?php endif;?></form></section>
<section class="panel"><h2>Products (<?=count($products)?>)</h2><table class="table"><thead><tr><th>Photo</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php foreach($products as $product):?><tr><td><img class="thumb" src="<?=h(admin_image_url($product['image']))?>" alt=""></td><td><?=h($product['name'])?></td><td><?=h($product['category'])?></td><td><?=h($product['price'])?></td><td><?=$product['is_active']?'Visible':'Hidden'?><?=$product['featured']?' · Featured':''?></td><td><div class="row"><a class="btn secondary" href="?edit=<?=(int)$product['id']?>#products">Edit</a><form method="post" onsubmit="return confirm('Delete this product?')"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="delete_product"><input type="hidden" name="id" value="<?=(int)$product['id']?>"><button class="danger">Delete</button></form></div></td></tr><?php endforeach;?></tbody></table></section>
<section class="panel" id="settings"><h2>Contact, social, story and appearance</h2><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="save_settings"><div class="grid">
<?php foreach(['phone'=>'Phone display','phone_digits'=>'Phone digits for tel: link','email'=>'Email address','address'=>'Contact address','whatsapp_digits'=>'WhatsApp number, country code + digits','instagram_url'=>'Instagram URL','facebook_url'=>'Facebook URL','youtube_url'=>'YouTube URL','pinterest_url'=>'Pinterest URL','background_color'=>'Background color (hex, e.g. #07101b)','about_lead'=>'About heading / lead'] as $key=>$label):?><label><?=h($label)?><input name="<?=h($key)?>" value="<?=h($settings[$key]??'')?>"></label><?php endforeach;?></div>
<label><input type="checkbox" name="whatsapp_enabled" value="1" <?=($settings['whatsapp_enabled']??'1')==='1'?'checked':''?>> Show WhatsApp contact buttons</label><label>About us content<textarea name="about_text"><?=h($settings['about_text']??'')?></textarea></label><label>Our story content<textarea name="story_text"><?=h($settings['story_text']??'')?></textarea></label>
<?php foreach(['about_image'=>'About photo','story_image'=>'Our story / hero photo'] as $key=>$label):?><label><?=h($label)?> — upload replacement (JPG, PNG, WebP; max 5 MB)<input type="file" name="<?=h($key)?>_file" accept="image/jpeg,image/png,image/webp"></label><label><?=h($label)?> — or image URL/path<input name="<?=h($key)?>" value="<?=h($settings[$key]??'')?>"></label><?php endforeach;?><button>Save site settings</button></form></section>
<section class="panel"><h2>Admin account</h2><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="change_admin"><label>Username<input name="username" required minlength="3" value="<?=h($_SESSION['admin_name']??'')?>"></label><label>New password (leave blank to keep current; 12+ characters)<input name="password" type="password" minlength="12" autocomplete="new-password"></label><button>Update admin account</button></form></section>
<section class="panel" id="enquiries"><h2>Customer enquiries</h2><?php if(!$enquiries):?><p class="muted">No enquiries have been submitted yet.</p><?php else:?><table class="table"><thead><tr><th>Date</th><th>Name / contact</th><th>Category</th><th>Message</th><th>Status</th></tr></thead><tbody><?php foreach($enquiries as $enquiry):?><tr><td><?=h($enquiry['created_at'])?></td><td><?=h($enquiry['name'])?><br><?=h($enquiry['phone'])?><br><?=h($enquiry['email']??'')?></td><td><?=h($enquiry['category'])?></td><td><?=h($enquiry['message'])?></td><td><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="enquiry_status"><input type="hidden" name="id" value="<?=(int)$enquiry['id']?>"><select name="status" onchange="this.form.submit()"><option value="new" <?=$enquiry['status']==='new'?'selected':''?>>New</option><option value="contacted" <?=$enquiry['status']==='contacted'?'selected':''?>>Contacted</option><option value="closed" <?=$enquiry['status']==='closed'?'selected':''?>>Closed</option></select></form></td></tr><?php endforeach;?></tbody></table><?php endif;?></section>
<?php admin_footer(); ?>
