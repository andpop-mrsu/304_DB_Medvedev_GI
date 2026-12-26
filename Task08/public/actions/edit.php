<?php
if (!$employeeId) {
    header('Location: ?action=list');
    exit;
}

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
            UPDATE employees 
            SET full_name = ?, position = ?, salary_percent = ?, phone = ?, email = ?
            WHERE id = ?
        ");
        $stmt->execute([$fullName, $position, $salaryPercent, $phone, $email, $employeeId]);
        
        $stmt = $pdo->prepare("DELETE FROM master_services WHERE employee_id = ?");
        $stmt->execute([$employeeId]);
        
        if (!empty($services)) {
            $stmt = $pdo->prepare("INSERT INTO master_services (employee_id, service_id) VALUES (?, ?)");
            foreach ($services as $serviceId) {
                $stmt->execute([$employeeId, $serviceId]);
            }
        }
        
        $pdo->commit();
        $message = "Данные мастера успешно обновлены!";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Ошибка: " . $e->getMessage();
    }
}

$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$employeeId]);
$employee = $stmt->fetch();

if (!$employee) {
    header('Location: ?action=list');
    exit;
}

$stmt = $pdo->query("SELECT id, name FROM services ORDER BY name");
$allServices = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT service_id FROM master_services WHERE employee_id = ?");
$stmt->execute([$employeeId]);
$employeeServices = array_column($stmt->fetchAll(), 'service_id');
?>

<h2>Редактирование мастера</h2>

<?php if (isset($message)): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?= $error ?></div>
<?php endif; ?>

<form method="post">
    <div class="form-group">
        <label>ФИО:</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($employee['full_name']) ?>" required>
    </div>
    <div class="form-group">
        <label>Должность:</label>
        <input type="text" name="position" value="<?= htmlspecialchars($employee['position']) ?>" required>
    </div>
    <div class="form-group">
        <label>Процент зарплаты:</label>
        <input type="number" name="salary_percent" step="0.1" min="0" max="100" value="<?= $employee['salary_percent'] ?>" required>
    </div>
    <div class="form-group">
        <label>Телефон:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($employee['phone']) ?>">
    </div>
    <div class="form-group">
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($employee['email']) ?>" required>
    </div>
    <div class="form-group">
        <label>Специализация:</label><br>
        <?php foreach ($allServices as $service): ?>
            <label style="width: auto;">
                <input type="checkbox" name="services[]" value="<?= $service['id'] ?>" 
                    <?= in_array($service['id'], $employeeServices) ? 'checked' : '' ?>>
                <?= htmlspecialchars($service['name']) ?>
            </label><br>
        <?php endforeach; ?>
    </div>
    <button type="submit" class="btn btn-edit">Сохранить</button>
    <a href="?action=list" class="btn" style="background: #95a5a6;">Отмена</a>
</form>
