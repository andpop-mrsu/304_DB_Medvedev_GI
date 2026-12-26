<?php
if (!$employeeId) {
    header('Location: ?action=list');
    exit;
}

$stmt = $pdo->prepare("SELECT full_name FROM employees WHERE id = ?");
$stmt->execute([$employeeId]);
$employee = $stmt->fetch();

if (!$employee) {
    header('Location: ?action=list');
    exit;
}

$stmt = $pdo->prepare("
    SELECT w.id, w.work_date, w.actual_price, w.is_paid, s.name as service_name
    FROM works w
    JOIN services s ON w.service_id = s.id
    WHERE w.employee_id = ?
    ORDER BY w.work_date DESC
");
$stmt->execute([$employeeId]);
$works = $stmt->fetchAll();

$totalRevenue = array_sum(array_column($works, 'actual_price'));
?>

<h2>Выполненные работы: <?= htmlspecialchars($employee['full_name']) ?></h2>

<table>
    <thead>
        <tr>
            <th>Дата</th>
            <th>Услуга</th>
            <th>Стоимость</th>
            <th>Статус оплаты</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($works as $work): ?>
        <tr>
            <td><?= htmlspecialchars($work['work_date']) ?></td>
            <td><?= htmlspecialchars($work['service_name']) ?></td>
            <td><?= number_format($work['actual_price'], 2) ?> руб.</td>
            <td><?= $work['is_paid'] ? 'Оплачено' : 'Не оплачено' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="2">Итого:</th>
            <th><?= number_format($totalRevenue, 2) ?> руб.</th>
            <th></th>
        </tr>
    </tfoot>
</table>

<a href="?action=list" class="btn" style="background: #95a5a6; margin-top: 20px;">Назад к списку</a>
