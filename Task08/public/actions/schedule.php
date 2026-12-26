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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['schedule_action'];
    
    if ($action === 'add') {
        $dayOfWeek = $_POST['day_of_week'];
        $startTime = $_POST['start_time'];
        $endTime = $_POST['end_time'];
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO schedule (employee_id, day_of_week, start_time, end_time)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$employeeId, $dayOfWeek, $startTime, $endTime]);
            $message = "Запись в график добавлена!";
        } catch (PDOException $e) {
            $error = "Ошибка: " . $e->getMessage();
        }
    } elseif ($action === 'delete') {
        $scheduleId = $_POST['schedule_id'];
        
        try {
            $stmt = $pdo->prepare("DELETE FROM schedule WHERE id = ? AND employee_id = ?");
            $stmt->execute([$scheduleId, $employeeId]);
            $message = "Запись удалена из графика!";
        } catch (PDOException $e) {
            $error = "Ошибка: " . $e->getMessage();
        }
    }
}

$stmt = $pdo->prepare("
    SELECT * FROM schedule 
    WHERE employee_id = ?
    ORDER BY 
        CASE day_of_week
            WHEN 'Понедельник' THEN 1
            WHEN 'Вторник' THEN 2
            WHEN 'Среда' THEN 3
            WHEN 'Четверг' THEN 4
            WHEN 'Пятница' THEN 5
            WHEN 'Суббота' THEN 6
            WHEN 'Воскресенье' THEN 7
        END
");
$stmt->execute([$employeeId]);
$schedule = $stmt->fetchAll();

$days = ['Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота', 'Воскресенье'];
?>

<h2>График работы: <?= htmlspecialchars($employee['full_name']) ?></h2>

<?php if (isset($message)): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?= $error ?></div>
<?php endif; ?>

<h3>Текущий график</h3>
<table>
    <thead>
        <tr>
            <th>День недели</th>
            <th>Начало</th>
            <th>Конец</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($schedule as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['day_of_week']) ?></td>
            <td><?= htmlspecialchars($item['start_time']) ?></td>
            <td><?= htmlspecialchars($item['end_time']) ?></td>
            <td>
                <form method="post" style="display: inline;">
                    <input type="hidden" name="schedule_action" value="delete">
                    <input type="hidden" name="schedule_id" value="<?= $item['id'] ?>">
                    <button type="submit" class="btn btn-delete" onclick="return confirm('Удалить запись?')">Удалить</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3>Добавить запись в график</h3>
<form method="post">
    <input type="hidden" name="schedule_action" value="add">
    <div class="form-group">
        <label>День недели:</label>
        <select name="day_of_week" required>
            <?php foreach ($days as $day): ?>
                <option value="<?= $day ?>"><?= $day ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Время начала:</label>
        <input type="time" name="start_time" required>
    </div>
    <div class="form-group">
        <label>Время окончания:</label>
        <input type="time" name="end_time" required>
    </div>
    <button type="submit" class="btn btn-add">Добавить</button>
</form>

<a href="?action=list" class="btn" style="background: #95a5a6; margin-top: 20px;">Назад к списку</a>
