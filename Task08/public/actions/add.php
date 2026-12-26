<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['full_name'];
    $position = $_POST['position'];
    $salaryPercent = $_POST['salary_percent'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $services = $_POST['services'] ?? [];
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("
            INSERT INTO employees (full_name, position, salary_percent, phone, email)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$fullName, $position, $salaryPercent, $phone, $email]);
        $employeeId = $pdo->lastInsertId();
        
        if (!empty($services)) {
            $stmt = $pdo->prepare("INSERT INTO master_services (employee_id, service_id) VALUES (?, ?)");
            foreach ($services as $serviceId) {
                $stmt->execute([$employeeId, $serviceId]);
            }
        }
        
        $pdo->commit();
        $message = "Мастер успешно добавлен!";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Ошибка: " . $e->getMessage();
    }
}

$stmt = $pdo->query("SELECT id, name FROM services ORDER BY name");
$services = $stmt->fetchAll();
?>

<h2>Добавление нового мастера</h2>

<?php if (isset($message)): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?= $error ?></div>
<?php endif; ?>

<form method="post">
    <div class="form-group">
        <label>ФИО:</label>
        <input type="text" name="full_name" required>
    </div>
    <div class="form-group">
        <label>Должность:</label>
        <input type="text" name="position" value="Мастер" required>
    </div>
    <div class="form-group">
        <label>Процент зарплаты:</label>
        <input type="number" name="salary_percent" step="0.1" min="0" max="100" value="50" required>
    </div>
    <div class="form-group">
        <label>Телефон:</label>
        <input type="text" name="phone">
    </div>
    <div class="form-group">
        <label>Email:</label>
        <input type="email" name="email" required>
    </div>
    <div class="form-group">
        <label>Специализация:</label><br>
        <?php foreach ($services as $service): ?>
            <label style="width: auto;">
                <input type="checkbox" name="services[]" value="<?= $service['id'] ?>">
                <?= htmlspecialchars($service['name']) ?>
            </label><br>
        <?php endforeach; ?>
    </div>
    <button type="submit" class="btn btn-add">Сохранить</button>
    <a href="?action=list" class="btn" style="background: #95a5a6;">Отмена</a>
</form>
