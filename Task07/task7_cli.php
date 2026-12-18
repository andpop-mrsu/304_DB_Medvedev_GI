<?php

function drawRow(array $cells, array $widths): string
{
    $line = '│';
    foreach ($cells as $i => $cell) {
        $cell = (string)$cell;
        $pad = $widths[$i] - mb_strwidth($cell);
        $line .= ' ' . $cell . str_repeat(' ', $pad) . ' │';
    }
    return $line;
}

function drawLine(array $widths, string $left, string $mid, string $right): string
{
    $line = $left;
    $count = count($widths);
    foreach ($widths as $i => $w) {
        $line .= str_repeat('─', $w + 2);
        $line .= ($i < $count - 1) ? $mid : $right;
    }
    return $line;
}

$dbFile = __DIR__ . '/sto.db';

if (!file_exists($dbFile)) {
    fwrite(STDERR, "Файл базы данных не найден: {$dbFile}\n");
    fwrite(STDERR, "Создайте базу командой: sqlite3 sto.db < db_init.sql\n");
    exit(1);
}

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    fwrite(STDERR, 'Ошибка подключения к базе данных: ' . $e->getMessage() . "\n");
    exit(1);
}

$masters = $pdo->query('SELECT id, full_name FROM employees ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);

if (!$masters) {
    echo "В базе данных нет мастеров.\n";
    exit(0);
}

echo "Список мастеров СТО:\n";
foreach ($masters as $m) {
    printf("  %d - %s\n", $m['id'], $m['full_name']);
}
echo "\n";

$validIds = array_column($masters, 'id');
$employeeId = null;

while (true) {
    echo "Введите номер мастера для фильтрации (Enter - все мастера): ";
    $input = trim(fgets(STDIN));

    if ($input === '') {
        break;
    }

    if (!ctype_digit($input)) {
        echo "Ошибка: введите целое положительное число.\n";
        continue;
    }

    $candidate = (int)$input;
    if (!in_array($candidate, $validIds, true)) {
        echo "Ошибка: мастер с номером {$candidate} не найден в базе данных.\n";
        continue;
    }

    $employeeId = $candidate;
    break;
}

if ($employeeId === null) {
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
    $stmt->execute(['employee_id' => $employeeId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if (!$rows) {
    echo "Работы не найдены.\n";
    exit(0);
}

$headers = ['Номер мастера', 'ФИО', 'Дата работы', 'Услуга', 'Стоимость'];
$widths = [];
foreach ($headers as $i => $h) {
    $widths[$i] = mb_strwidth($h);
}
foreach ($rows as $row) {
    foreach (array_values($row) as $i => $v) {
        $len = mb_strwidth((string)$v);
        if ($len > $widths[$i]) {
            $widths[$i] = $len;
        }
    }
}

echo drawLine($widths, '┌', '┬', '┐') . "\n";
echo drawRow($headers, $widths) . "\n";
echo drawLine($widths, '├', '┼', '┤') . "\n";
foreach ($rows as $row) {
    echo drawRow(array_values($row), $widths) . "\n";
}
echo drawLine($widths, '└', '┴', '┘') . "\n";

echo "\nВсего записей: " . count($rows) . "\n";
