<?php
declare(strict_types=1);

use App\Support\Csrf;

/** @var string $mode */
/** @var string $action */
/** @var array<string, string> $errors */
/** @var array<string, mixed> $item */
/** @var list<string> $types */
?>
<h1><?= $mode === 'edit' ? 'Редактирование позиции' : 'Добавление позиции' ?></h1>

<form method="post" action="<?= e($action) ?>">
    <input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">

    <div style="margin-bottom: 0.9rem;">
        <label for="catalog_no">Инвентарный номер (catalog_no)</label><br>
        <input id="catalog_no" name="catalog_no" type="text" value="<?= e((string) ($item['catalog_no'] ?? '')) ?>">
        <?php if (isset($errors['catalog_no'])): ?>
            <div class="error"><?= e($errors['catalog_no']) ?></div>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 0.9rem;">
        <label for="title">Название</label><br>
        <input id="title" name="title" type="text" value="<?= e((string) ($item['title'] ?? '')) ?>">
        <?php if (isset($errors['title'])): ?>
            <div class="error"><?= e($errors['title']) ?></div>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 0.9rem;">
        <label for="type">Тип</label><br>
        <select id="type" name="type">
            <?php $currentType = (string) ($item['type'] ?? 'book'); ?>
            <?php foreach ($types as $t): ?>
                <option value="<?= e($t) ?>" <?= $currentType === $t ? 'selected' : '' ?>>
                    <?= e($t) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['type'])): ?>
            <div class="error"><?= e($errors['type']) ?></div>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 1rem;">
        <label>
            <input type="checkbox" name="available" value="1" <?= !empty($item['available']) ? 'checked' : '' ?>>
            Доступно для выдачи
        </label>
    </div>

    <button type="submit"><?= $mode === 'edit' ? 'Сохранить изменения' : 'Создать' ?></button>
    <a href="/media" style="margin-left: 0.75rem;">Отмена</a>
</form>