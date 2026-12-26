<?php
require_once __DIR__ . '/config.php';

$action = $_GET['action'] ?? 'list';
$employeeId = $_GET['id'] ?? null;

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>СТО - Управление мастерами</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #444; padding: 8px 12px; text-align: left; }
        th { background: #3498db; color: #fff; }
        tr:nth-child(even) { background: #f2f2f2; }
        .btn { padding: 5px 10px; margin: 2px; text-decoration: none; color: #fff; border-radius: 3px; display: inline-block; }
        .btn-edit { background: #f39c12; }
        .btn-delete { background: #e74c3c; }
        .btn-schedule { background: #27ae60; }
        .btn-works { background: #2980b9; }
        .btn-add { background: #16a085; padding: 10px 20px; margin-top: 15px; }
        .form-group { margin: 10px 0; }
        label { display: inline-block; width: 200px; }
        input, select, textarea { padding: 5px; width: 300px; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 3px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <h1>Станция технического обслуживания</h1>
    
    <?php
    switch ($action) {
        case 'list':
            include 'actions/list.php';
            break;
        case 'add':
            include 'actions/add.php';
            break;
        case 'edit':
            include 'actions/edit.php';
            break;
        case 'delete':
            include 'actions/delete.php';
            break;
        case 'schedule':
            include 'actions/schedule.php';
            break;
        case 'works':
            include 'actions/works.php';
            break;
        case 'appointment':
            include 'actions/appointment.php';
            break;
        default:
            include 'actions/list.php';
    }
    ?>
</body>
</html>
