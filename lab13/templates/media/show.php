<?php
declare(strict_types=1);

use App\Support\Csrf;

/** @var array<string, mixed> $item */
?>
<h1><?= e((string) $item['title']) ?></h1>

<p><strong>Инвентарный номер:</strong> <?= e((string) $item['catalog_no']) ?></p>
<p><strong>Тип:</strong> <?= e((string) $item['type']) ?></p>
<p><strong>Статус:</strong> <?= !empty($item['available']) ? 'Доступно' : 'Выдано' ?></p>

<div style="display: flex; gap: 0.75rem; align-items: center; margin-top: 1.25rem;">
    <a href="/media/<?= (int) $item['id'] ?>/edit">Редактировать</a>

    <form method="post" action="/media/<?= (int) $item['id'] ?>/delete" onsubmit="return confirm('Удалить позицию?');">
        <input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">
        <button type="submit" class="danger">Удалить</button>
    </form>

    <a href="/media">Назад к списку</a>
</div>