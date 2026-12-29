<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false,'error'=>'Method not allowed']);
    exit;
}
if (!verifyCsrf()) {
    http_response_code(403);
    echo json_encode(['success'=>false,'error'=>'Invalid CSRF token']);
    exit;
}

$pdo = getDatabaseConnection();
if (!$pdo) {
    http_response_code(503);
    echo json_encode(['success'=>false,'error'=>'Database unavailable. Run database/setup.php first.']);
    exit;
}

function slugifyValue(string $value): string
{
    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $value), '-'));
    return $slug ?: 'item';
}

function uploadImage(array $file, string $folder): ?string
{
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) return null;
    $allowed = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp'];
    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mime])) throw new RuntimeException('Invalid image type.');
    if ($file['size'] > 5 * 1024 * 1024) throw new RuntimeException('Image exceeds 5 MB.');
    $dir = __DIR__ . '/../assets/uploads/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException('Upload folder unavailable.');
    $name = bin2hex(random_bytes(12)) . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Upload failed.');
    return 'assets/uploads/' . $folder . '/' . $name;
}

function uniqueBlogSlug(PDO $pdo, string $title, int $id = 0): string
{
    $base = slugifyValue($title);
    $slug = $base;
    $number = 2;
    while (true) {
        $stmt = $pdo->prepare('SELECT id FROM blogs WHERE slug=? AND id<>? LIMIT 1');
        $stmt->execute([$slug,$id]);
        if (!$stmt->fetch()) return $slug;
        $slug = $base . '-' . $number++;
    }
}

$entity = $_POST['entity'] ?? '';
$action = $_POST['action'] ?? '';
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if (!in_array($action, ['create','update','delete'], true)) throw new RuntimeException('Invalid action.');

try {
    if ($action === 'delete') {
        $allowed = ['categories','products','blogs','gallery','enquiries'];
        if (!in_array($entity, $allowed, true) || !$id) throw new RuntimeException('Invalid delete request.');
        $pdo->prepare("DELETE FROM $entity WHERE id = ?")->execute([$id]);
        echo json_encode(['success'=>true]);
        exit;
    }

    if ($entity === 'categories') {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') throw new RuntimeException('Category name is required.');
        $data = [$name, slugifyValue($name), trim((string)($_POST['description'] ?? ''))];
        $image = isset($_FILES['image']) ? uploadImage($_FILES['image'], 'categories') : ($_POST['existing_image'] ?? null);
        $status = strtolower((string)($_POST['status'] ?? 'active'));
        if (!in_array($status, ['active','inactive'], true)) $status = 'active';
        if ($action === 'create') {
            $pdo->prepare('INSERT INTO categories (name,slug,description,image,status) VALUES (?,?,?,?,?)')->execute([...$data,$image,$status]);
        } else {
            $pdo->prepare('UPDATE categories SET name=?,slug=?,description=?,image=?,status=? WHERE id=?')->execute([...$data,$image,$status,$id]);
        }
    } elseif ($entity === 'products') {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') throw new RuntimeException('Product name is required.');
        $categoryId = (int)($_POST['category_id'] ?? 0) ?: null;
        $image = isset($_FILES['image']) ? uploadImage($_FILES['image'], 'products') : ($_POST['existing_image'] ?? null);
        $values = [$categoryId,$name,slugifyValue($name),$_POST['price']??null,$_POST['moq']??null,$_POST['specifications']??null,$_POST['description']??null,$image,strtolower((string)($_POST['status'] ?? 'active'))];
        if ($action === 'create') $pdo->prepare('INSERT INTO products (category_id,name,slug,price,moq,specifications,description,image,status) VALUES (?,?,?,?,?,?,?,?,?)')->execute($values);
        else $pdo->prepare('UPDATE products SET category_id=?,name=?,slug=?,price=?,moq=?,specifications=?,description=?,image=?,status=? WHERE id=?')->execute([...$values,$id]);
    } elseif ($entity === 'blogs') {
        $title = trim((string)($_POST['title'] ?? ''));
        if ($title === '') throw new RuntimeException('Blog title is required.');
        $status = in_array($_POST['status'] ?? 'draft',['draft','published'],true) ? $_POST['status'] : 'draft';
        $image = isset($_FILES['image']) ? uploadImage($_FILES['image'], 'blogs') : ($_POST['existing_image'] ?? null);
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $slug = uniqueBlogSlug($pdo, $title, $action === 'update' ? $id : 0);
        $publishedAt = null;
        if ($status === 'published') {
            if ($action === 'update') {
                $stmt = $pdo->prepare('SELECT published_at,status FROM blogs WHERE id=?');
                $stmt->execute([$id]);
                $existing = $stmt->fetch();
                $publishedAt = ($existing && $existing['status'] === 'published' && $existing['published_at']) ? $existing['published_at'] : date('Y-m-d H:i:s');
            } else {
                $publishedAt = date('Y-m-d H:i:s');
            }
        }
        $values = [$categoryId,$title,$slug,$_POST['excerpt']??null,$_POST['content']??null,$image,$_POST['author']??'Ambika Industries Team',$_POST['read_time']??null,$_POST['tags']??null,$_POST['seo_title']??null,$_POST['meta_description']??null,$status,$publishedAt];
        if ($action === 'create') $pdo->prepare('INSERT INTO blogs (category_id,title,slug,excerpt,content,image,author,read_time,tags,seo_title,meta_description,status,published_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute($values);
        else $pdo->prepare('UPDATE blogs SET category_id=?,title=?,slug=?,excerpt=?,content=?,image=?,author=?,read_time=?,tags=?,seo_title=?,meta_description=?,status=?,published_at=? WHERE id=?')->execute([...$values,$id]);
    } elseif ($entity === 'gallery') {
        $title = trim((string)($_POST['title'] ?? ''));
        if ($title === '') throw new RuntimeException('Photo title is required.');
        $image = isset($_FILES['image']) ? uploadImage($_FILES['image'], 'gallery') : ($_POST['existing_image'] ?? null);
        if (!$image) throw new RuntimeException('Photo image is required.');
        if ($action === 'create') $pdo->prepare('INSERT INTO gallery (title,category,image) VALUES (?,?,?)')->execute([$title,$_POST['category']??'Products',$image]);
        else $pdo->prepare('UPDATE gallery SET title=?,category=?,image=? WHERE id=?')->execute([$title,$_POST['category']??'Products',$image,$id]);
    } elseif ($entity === 'enquiries') {
        $customerName = trim((string)($_POST['customer_name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $status = strtolower(trim((string)($_POST['status'] ?? 'new')));
        if ($customerName === '') throw new RuntimeException('Customer name is required.');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Enter a valid email address.');
        if (!in_array($status, ['new','contacted','converted','closed'], true)) throw new RuntimeException('Invalid lead status.');
        if ($action === 'update' && !$id) throw new RuntimeException('A valid lead is required.');
        $values = [$customerName,trim((string)($_POST['phone']??'')) ?: null,$email ?: null,trim((string)($_POST['product']??'')) ?: null,trim((string)($_POST['quantity']??'')) ?: null,trim((string)($_POST['message']??'')) ?: null,$status];
        if ($action === 'create') $pdo->prepare('INSERT INTO enquiries (customer_name,phone,email,product,quantity,message,status) VALUES (?,?,?,?,?,?,?)')->execute($values);
        else $pdo->prepare('UPDATE enquiries SET customer_name=?,phone=?,email=?,product=?,quantity=?,message=?,status=? WHERE id=?')->execute([...$values,$id]);
    } else {
        throw new RuntimeException('Unknown entity.');
    }
    echo json_encode(['success'=>true]);
} catch (Throwable $e) {
    http_response_code(422);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
