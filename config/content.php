<?php
declare(strict_types=1);
require_once __DIR__ . '/database.php';

function dbCategories(): array
{
    $pdo = getDatabaseConnection();
    if (!$pdo) return [];
    return $pdo->query("SELECT * FROM categories WHERE status='active' ORDER BY name")->fetchAll();
}

function dbProducts(): array
{
    $pdo = getDatabaseConnection();
    if (!$pdo) return [];
    $stmt = $pdo->query("SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.status='active' ORDER BY p.id");
    return $stmt->fetchAll();
}

function dbBlogs(): array
{
    $pdo = getDatabaseConnection();
    if (!$pdo) return [];
    $stmt = $pdo->query("SELECT b.*, c.name AS category_name, c.slug AS category_slug FROM blogs b LEFT JOIN categories c ON c.id=b.category_id WHERE b.status='published' ORDER BY COALESCE(b.published_at, b.created_at) DESC");
    return $stmt->fetchAll();
}

function dbBlogBySlug(string $slug): ?array
{
    $pdo = getDatabaseConnection();
    if (!$pdo) return null;
    $stmt = $pdo->prepare("SELECT b.*, c.name AS category_name, c.slug AS category_slug FROM blogs b LEFT JOIN categories c ON c.id=b.category_id WHERE b.status='published' AND b.slug=? LIMIT 1");
    $stmt->execute([$slug]);
    $blog = $stmt->fetch();
    return $blog ?: null;
}

function dbGallery(): array
{
    $pdo = getDatabaseConnection();
    if (!$pdo) return [];
    return $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll();
}
