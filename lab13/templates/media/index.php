<?php
declare(strict_types=1);
/** @var list<array<string, mixed>> $items */
/** @var string $selectedType */
/** @var list<string> $types */
?>
<h1>Медиатека</h1>

<form method="get" action="/media">
    <label for="type">Фильтр по типу:</label>
    <select id="type" name="type">
        <option value="">Все типы</option>
        <?php foreach ($types as $t): ?>
            <option value="<?= e($t) ?>" <?= $selectedType === $t ? 'selected' : '' ?>>
                <?= e($t) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Применить</button>
    <?php if ($selectedType !== ''): ?>
        <a href="/media">Сбросить</a>
    <?php endif; ?>
</form>

<?php if ($items === []): ?>
    <p>Записей не найдено.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Номер</th>
                <th>Название</th>
                <th>Тип</th>
                <th>Доступность</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e((string) $item['catalog_no']) ?></td>
                    <td>
                        <a href="/media/<?= (int) $item['id'] ?>">
                            <?= e((string) $item['title']) ?>
                        </a>
                    </td>
                    <td><?= e((string) $item['type']) ?></td>
                    <td><?= !empty($item['available']) ? 'Доступно' : 'Выдано' ?></td>
                    <td>
                        <a href="/media/<?= (int) $item['id'] ?>/edit">Изменить</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>