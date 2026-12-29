<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

$setupConfig = is_array($deploymentConfig['setup'] ?? null) ? $deploymentConfig['setup'] : [];
$setupToken = getenv('SETUP_TOKEN') ?: ($setupConfig['token'] ?? '');
$providedToken = $_GET['token'] ?? ($_SERVER['HTTP_X_SETUP_TOKEN'] ?? '');
if (PHP_SAPI !== 'cli' && (!$setupToken || !is_string($providedToken) || !hash_equals($setupToken, $providedToken))) {
    http_response_code(403);
    echo 'Database setup is disabled.';
    exit;
}
if (PHP_SAPI !== 'cli' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Database setup must use POST.';
    exit;
}
$adminEmail = trim((string)(getenv('ADMIN_EMAIL') ?: ($setupConfig['admin_email'] ?? '')));
$adminPassword = (string)(getenv('ADMIN_PASSWORD') ?: ($setupConfig['admin_password'] ?? ''));
if ($adminEmail === '' || $adminPassword === '' || strlen($adminPassword) < 12) {
    http_response_code(422);
    echo 'Set ADMIN_EMAIL and an ADMIN_PASSWORD of at least 12 characters before setup.';
    exit;
}

$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $schema = file_get_contents(__DIR__ . '/../database.sql');
    if ($schema === false) throw new RuntimeException('Database schema file is unavailable.');
    $schema = preg_replace('/^CREATE DATABASE IF NOT EXISTS[^;]*;\s*USE\s+[^;]+;\s*/i', '', $schema, 1);
    foreach (preg_split('/;\s*(?:\r?\n|$)/', (string)$schema) as $statement) {
        if (trim($statement) !== '') $pdo->exec($statement);
    }
    $columnQuery = $pdo->prepare('SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=? AND TABLE_NAME=?');
    $columnQuery->execute([DB_NAME, 'blogs']);
    $columns = $columnQuery->fetchAll(PDO::FETCH_COLUMN);
    $blogColumnSql = [
        'excerpt' => 'ADD COLUMN excerpt TEXT NULL AFTER slug',
        'author' => "ADD COLUMN author VARCHAR(120) NOT NULL DEFAULT 'Ambika Industries Team' AFTER image",
        'read_time' => 'ADD COLUMN read_time VARCHAR(30) NULL AFTER author',
        'tags' => 'ADD COLUMN tags TEXT NULL AFTER read_time',
    ];
    foreach ($blogColumnSql as $column => $sql) {
        if (!in_array($column, $columns, true)) $pdo->exec('ALTER TABLE blogs ' . $sql);
    }

    $passwordHash = password_hash($adminPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO admins (name,email,password_hash,phone) VALUES ('Administrator',?, ?, '+91 85019 82460') ON DUPLICATE KEY UPDATE name=VALUES(name)");
    $stmt->execute([strtolower($adminEmail), $passwordHash]);

    $seedSql = "
      INSERT IGNORE INTO categories (id,name,slug,description,status) VALUES
      (1,'Pipes & Tubes','pipes-tubes','Stainless steel pipe and tube products','active'),
      (2,'Sheets & Decorative','sheets-decorative','Mirror finish and decorative sheets','active'),
      (3,'Slotted & Railing','slotted-railing','Slotted railing and glass support pipes','active'),
      (4,'Bars & Structurals','bars-structurals','Bars, angles and flat sections','active');
      INSERT IGNORE INTO products (id,category_id,name,slug,price,moq,specifications,description,image,status) VALUES
      (1,1,'Stainless Steel Square Pipe','stainless-steel-square-pipe','Rs. 185/kg onwards','100 kg','Grade: SS 202 / SS 304\nSize: 12x12 mm to 75x75 mm\nThickness: 0.30 to 2.00 mm\nFinish: Glossy / Matt / Satin','Precision-welded square pipe for railings, furniture frames and structural fabrication.','assets/images/products/ss-round-pipe.jpg','active'),
      (2,1,'Stainless Steel Round Pipe','stainless-steel-round-pipe','Rs. 180/kg onwards','100 kg','Grade: SS 202 / SS 304\nDiameter: 12 to 75 mm\nThickness: 0.30 to 2.00 mm\nFinish: Glossy / Matt','High-finish round pipe for railings, curtain rods and industrial utility use.','assets/images/products/ss-round-pipe.jpg','active'),
      (3,3,'S.S. Round Slotted Pipe','ss-round-slotted-pipe','Rs. 215/kg onwards','100 kg','Grade: SS 202 / SS 304\nDiameter: 38 / 50.8 mm\nGlass: 8 to 12 mm\nFinish: Mirror / Satin','Precision-slotted round pipe for frameless glass railing systems.','assets/images/products/ss-round-slotted.jpg','active'),
      (4,3,'S.S. Square Slotted Pipe','ss-square-slotted-pipe','Rs. 225/kg onwards','100 kg','Grade: SS 202 / SS 304\nSize: 25x25 to 50x50 mm\nGlass: 8 to 12 mm\nFinish: Mirror / Satin','Clean-edged square slotted pipe for modern glass railing systems.','assets/images/products/ss-round-slotted.jpg','active'),
      (5,3,'PVD Gold & Rose Gold Slotted Pipe','pvd-gold-rose-gold-slotted-pipe','Rs. 350/kg onwards','50 kg','Base: SS 202 / SS 304\nCoating: PVD Gold / Rose Gold\nProfiles: Round / Square\nFinish: Mirror / Hairline','Premium PVD-coated slotted pipe for luxury railings and interiors.','assets/images/products/ss-round-slotted.jpg','active');
      INSERT IGNORE INTO gallery (title,category,image) VALUES
      ('Stainless Steel Round Pipe','Products','assets/images/products/ss-round-pipe.jpg'),
      ('Mirror Finish Sheet','Products','assets/images/products/mirror-finish-sheet.jpg'),
      ('Round Slotted Railing Pipe','Products','assets/images/products/ss-round-slotted.jpg');
    ";
    foreach (preg_split('/;\\s*(?:\\r?\\n|$)/', $seedSql) as $statement) {
        if (trim($statement) !== '') $pdo->exec($statement);
    }

    echo "Database created and seeded.";
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Setup failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
