<?php
if (!$employeeId) {
    header('Location: ?action=list');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$employeeId]);
$employee = $stmt->fetch();

if (!$employee) {
    header('Location: ?action=list');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("UPDATE employees SET is_active = 0, termination_date = date('now') WHERE id = ?");
        $stmt->execute([$employeeId]);
        header('Location: ?action=list');
        exit;
    } catch (PDOException $e) {
        $error = "Ошибка при удалении: " . $e->getMessage();
    }
}
?>

<h2>Удаление мастера</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?= $error ?></div>
<?php endif; ?>

<p>Вы действительно хотите уволить мастера <strong><?= htmlspecialchars($employee['full_name']) ?></strong>?</p>
<p>Данные о выполненных работах будут сохранены.</p>

<form method="post">
    <button type="submit" class="btn btn-delete">Да, уволить</button>
    <a href="?action=list" class="btn" style="background: #95a5a6;">Отмена</a>
</form>
