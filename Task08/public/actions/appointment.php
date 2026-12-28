<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceId = $_POST['service_id'];
    $employeeId = $_POST['employee_id'];
    $appointmentDate = $_POST['appointment_date'];
    $appointmentTime = $_POST['appointment_time'];
    $clientName = $_POST['client_name'];
    $clientPhone = $_POST['client_phone'];
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("
            INSERT INTO appointments (employee_id, appointment_date, appointment_time, client_name, client_phone)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$employeeId, $appointmentDate, $appointmentTime, $clientName, $clientPhone]);
        $appointmentId = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO appointment_services (appointment_id, service_id) VALUES (?, ?)");
        $stmt->execute([$appointmentId, $serviceId]);
        
        $pdo->commit();
        $message = "Запись успешно создана!";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Ошибка: " . $e->getMessage();
    }
}

$stmt = $pdo->query("SELECT id, name FROM services ORDER BY name");
$services = $stmt->fetchAll();

$selectedService = $_GET['service'] ?? null;
$availableEmployees = [];

if ($selectedService) {
    $stmt = $pdo->prepare("
        SELECT DISTINCT e.id, e.full_name
        FROM employees e
        JOIN master_services ms ON e.id = ms.employee_id
        WHERE ms.service_id = ? AND e.is_active = 1
        ORDER BY e.full_name
    ");
    $stmt->execute([$selectedService]);
    $availableEmployees = $stmt->fetchAll();
}
?>

<h2>Предварительная запись</h2>

<?php if (isset($message)): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?= $error ?></div>
<?php endif; ?>

<form method="get" id="serviceForm">
    <div class="form-group">
        <label>Выберите услугу:</label>
        <select name="service" id="serviceSelect" onchange="this.form.submit()" required>
            <option value="">-- Выберите услугу --</option>
            <?php foreach ($services as $service): ?>
                <option value="<?= $service['id'] ?>" 
                    <?= $selectedService == $service['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($service['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</form>

<?php if ($selectedService): ?>
<form method="post">
    <input type="hidden" name="service_id" value="<?= $selectedService ?>">
    
    <div class="form-group">
        <label>Выберите мастера:</label>
        <select name="employee_id" required>
            <option value="">-- Выберите мастера --</option>
            <?php foreach ($availableEmployees as $emp): ?>
                <option value="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['full_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>Дата записи:</label>
        <input type="date" name="appointment_date" required>
    </div>
    
    <div class="form-group">
        <label>Время записи:</label>
        <input type="time" name="appointment_time" required>
    </div>
    
    <div class="form-group">
        <label>Имя клиента:</label>
        <input type="text" name="client_name" required>
    </div>
    
    <div class="form-group">
        <label>Телефон клиента:</label>
        <input type="text" name="client_phone" required>
    </div>
    
    <button type="submit" class="btn btn-add">Создать запись</button>
</form>
<?php endif; ?>

<a href="?action=list" class="btn" style="background: #95a5a6; margin-top: 20px;">Назад к списку</a>
