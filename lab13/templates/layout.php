<?php
declare(strict_types=1);

use App\Support\Flash;

if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

$flashes = Flash::consume();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= e((string) ($title ?? 'Медиатека')) ?></title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; background: #0f172a; color: #e2e8f0; }
        a { color: #38bdf8; text-decoration: none; }
        a:hover { text-decoration: underline; }
        nav { display: flex; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 1px solid #334155; }
        .flash-success { background: #14532d; border: 1px solid #22c55e; padding: 0.75rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .flash-error { background: #7f1d1d; border: 1px solid #ef4444; padding: 0.75rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .error { color: #f87171; font-size: 0.9rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border-bottom: 1px solid #334155; padding: 0.6rem; text-align: left; }
        input, select, button { padding: 0.45rem 0.7rem; border-radius: 6px; border: 1px solid #475569; background: #1e293b; color: #f8fafc; }
        button { cursor: pointer; background: #0284c7; border-color: #0284c7; }
        button.danger { background: #dc2626; border-color: #dc2626; }
    </style>
</head>
<body>
    <nav>
        <a href="/media">Каталог медиатеки</a>
        <a href="/media/create">Добавить позицию</a>
    </nav>

    <?php foreach ($flashes['success'] ?? [] as $msg): ?>
        <div class="flash-success"><?= e((string) $msg) ?></div>
    <?php endforeach; ?>

    <?php foreach ($flashes['error'] ?? [] as $msg): ?>
        <div class="flash-error"><?= e((string) $msg) ?></div>
    <?php endforeach; ?>

    <main>
        <?= $content ?? '' ?>
    </main>
</body>
</html>