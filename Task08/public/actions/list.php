<?php
$stmt = $pdo->query("
    SELECT e.id, e.full_name, e.position, e.is_active,
           GROUP_CONCAT(s.name, ', ') as services
    FROM employees e
    LEFT JOIN master_services ms ON e.id = ms.employee_id
    LEFT JOIN services s ON ms.service_id = s.id
    WHERE e.is_active = 1
    GROUP BY e.id
    ORDER BY SUBSTR(e.full_name, INSTR(e.full_name, ' ') + 1)
");
$employees = $stmt->fetchAll();
?>

<h2>Список мастеров СТО</h2>

<table>
    <thead>
        <tr>
            <th>ФИО</th>
            <th>Должность</th>
            <th>Специализация</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($employees as $emp): ?>
        <tr>
            <td><?= htmlspecialchars($emp['full_name']) ?></td>
            <td><?= htmlspecialchars($emp['position']) ?></td>
            <td><?= htmlspecialchars($emp['services'] ?? 'Не указана') ?></td>
            <td>
                <a href="?action=edit&id=<?= $emp['id'] ?>" class="btn btn-edit">Редактировать</a>
                <a href="?action=delete&id=<?= $emp['id'] ?>" class="btn btn-delete">Удалить</a>
                <a href="?action=schedule&id=<?= $emp['id'] ?>" class="btn btn-schedule">График</a>
                <a href="?action=works&id=<?= $emp['id'] ?>" class="btn btn-works">Выполненные работы</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="?action=add" class="btn btn-add">Добавить мастера</a>
<a href="?action=appointment" class="btn btn-add" style="background: #8e44ad;">Предварительная запись</a>
