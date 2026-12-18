<?php
$dbFile = __DIR__ . '/sto.db';

if (!file_exists($dbFile)) {
    die('Файл базы данных sto.db не найден. Выполните: sqlite3 sto.db < db_init.sql');
}

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$masters = $pdo->query('SELECT id, full_name FROM employees ORDER BY full_name')->fetchAll(PDO::FETCH_ASSOC);
$validIds = array_column($masters, 'id');

$selectedMaster = null;
if (isset($_GET['master']) && $_GET['master'] !== '' && ctype_digit((string)$_GET['master'])) {
    $candidate = (int)$_GET['master'];
    if (in_array($candidate, $validIds, true)) {
        $selectedMaster = $candidate;
    }
}

if ($selectedMaster === null) {
    $sql = 'SELECT w.employee_id, e.full_name, w.work_date, s.name AS service_name, w.actual_price
            FROM works w
            JOIN employees e ON e.id = w.employee_id
            JOIN services s ON s.id = w.service_id
            ORDER BY e.full_name, w.work_date';
    $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
} else {
    $sql = 'SELECT w.employee_id, e.full_name, w.work_date, s.name AS service_name, w.actual_price
            FROM works w
            JOIN employees e ON e.id = w.employee_id
            JOIN services s ON s.id = w.service_id
            WHERE w.employee_id = :employee_id
            ORDER BY e.full_name, w.work_date';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['employee_id' => $selectedMaster]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Услуги СТО</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #444; padding: 8px 12px; }
        th { background: #3498db; color: #fff; }
        tr:nth-child(even) { background: #f2f2f2; }
        select, button { padding: 6px 10px; font-size: 14px; }
    </style>
</head>
<body>
    <h1>Список услуг, оказанных мастерами СТО</h1>

    <form method="get">
        <label for="master">Фильтр по мастеру:</label>
        <select name="master" id="master">
            <option value="">Все мастера</option>
            <?php foreach ($masters as $m): ?>
                <option value="<?= $m['id'] ?>" <?= $selectedMaster === (int)$m['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($m['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Показать</button>
    </form>

    <?php if ($rows): ?>
        <table>
            <thead>
                <tr>
                    <th>Номер мастера</th>
                    <th>ФИО</th>
                    <th>Дата работы</th>
                    <th>Услуга</th>
                    <th>Стоимость</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= $row['employee_id'] ?></td>
                        <td><?= htmlspecialchars($row['full_name']) ?></td>
                        <td><?= htmlspecialchars($row['work_date']) ?></td>
                        <td><?= htmlspecialchars($row['service_name']) ?></td>
                        <td><?= htmlspecialchars($row['actual_price']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p>Всего записей: <?= count($rows) ?></p>
    <?php else: ?>
        <p>Работы не найдены.</p>
    <?php endif; ?>
</body>
</html>
