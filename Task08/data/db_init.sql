PRAGMA foreign_keys = OFF;

DROP TABLE IF EXISTS appointment_services;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS schedule;
DROP TABLE IF EXISTS works;
DROP TABLE IF EXISTS master_services;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS car_categories;
DROP TABLE IF EXISTS employees;

PRAGMA foreign_keys = ON;

CREATE TABLE car_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT UNIQUE NOT NULL
);

CREATE TABLE employees (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL,
    position TEXT NOT NULL DEFAULT 'Мастер',
    hire_date TEXT NOT NULL DEFAULT (date('now')),
    termination_date TEXT,
    salary_percent REAL NOT NULL DEFAULT 50.0 CHECK(salary_percent >= 0 AND salary_percent <= 100),
    is_active INTEGER NOT NULL DEFAULT 1 CHECK(is_active IN (0, 1)),
    phone TEXT,
    email TEXT UNIQUE
);

CREATE TABLE services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT UNIQUE NOT NULL,
    duration_minutes INTEGER NOT NULL CHECK(duration_minutes > 0),
    price REAL NOT NULL CHECK(price >= 0),
    category_id INTEGER,
    FOREIGN KEY (category_id) REFERENCES car_categories(id) ON DELETE SET NULL
);

CREATE TABLE master_services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    employee_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    UNIQUE(employee_id, service_id),
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

CREATE TABLE schedule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    employee_id INTEGER NOT NULL,
    day_of_week TEXT NOT NULL CHECK(day_of_week IN ('Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота', 'Воскресенье')),
    start_time TEXT NOT NULL,
    end_time TEXT NOT NULL,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

CREATE TABLE appointments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    employee_id INTEGER NOT NULL,
    appointment_date TEXT NOT NULL,
    appointment_time TEXT NOT NULL,
    client_name TEXT NOT NULL,
    client_phone TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'Запланирована' CHECK(status IN ('Запланирована', 'Подтверждена', 'Отменена', 'Выполнена')),
    created_at TEXT DEFAULT (datetime('now')),
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE RESTRICT
);

CREATE TABLE appointment_services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    appointment_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT
);

CREATE TABLE works (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    appointment_id INTEGER,
    employee_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    work_date TEXT NOT NULL DEFAULT (date('now')),
    actual_price REAL NOT NULL CHECK(actual_price >= 0),
    is_paid INTEGER NOT NULL DEFAULT 0 CHECK(is_paid IN (0, 1)),
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE RESTRICT,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT
);

INSERT INTO car_categories (name) VALUES
('Легковые'),
('Грузовые'),
('Мотоциклы'),
('Внедорожники');

INSERT INTO employees (full_name, position, hire_date, salary_percent, is_active, phone, email) VALUES
('Иванов Иван Иванович', 'Старший мастер', '2020-03-15', 60.0, 1, '+79001112233', 'ivanov@sto.ru'),
('Петров Петр Петрович', 'Мастер', '2021-06-01', 50.0, 1, '+79002223344', 'petrov@sto.ru'),
('Сидорова Анна Сергеевна', 'Мастер', '2019-01-10', 55.0, 1, '+79003334455', 'sidorova@sto.ru'),
('Козлов Дмитрий Алексеевич', 'Мастер', '2018-05-20', 45.0, 0, '+79004445566', 'kozlov@sto.ru'),
('Новикова Мария Ивановна', 'Мастер', '2022-09-01', 50.0, 1, '+79005556677', 'novikova@sto.ru');

UPDATE employees SET termination_date = '2023-12-31' WHERE full_name = 'Козлов Дмитрий Алексеевич';

INSERT INTO services (name, duration_minutes, price, category_id) VALUES
('Замена масла', 30, 1500.0, 1),
('Диагностика двигателя', 60, 3000.0, 1),
('Замена тормозных колодок', 90, 4500.0, 1),
('Шиномонтаж', 45, 2000.0, 1),
('Ремонт двигателя', 480, 25000.0, 1),
('Замена масла (грузовое)', 60, 3500.0, 2),
('Диагностика грузового', 90, 5000.0, 2),
('Ремонт мотоцикла', 120, 6000.0, 3),
('Замена цепи мотоцикла', 60, 3000.0, 3),
('Ремонт внедорожника', 240, 15000.0, 4);

INSERT INTO master_services (employee_id, service_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 5),
(2, 1), (2, 4), (2, 6),
(3, 2), (3, 3), (3, 7), (3, 8),
(4, 1), (4, 2), (4, 9),
(5, 4), (5, 10);

INSERT INTO schedule (employee_id, day_of_week, start_time, end_time) VALUES
(1, 'Понедельник', '09:00', '18:00'),
(1, 'Вторник', '09:00', '18:00'),
(1, 'Среда', '09:00', '18:00'),
(1, 'Четверг', '09:00', '18:00'),
(1, 'Пятница', '09:00', '18:00'),
(2, 'Понедельник', '10:00', '19:00'),
(2, 'Среда', '10:00', '19:00'),
(2, 'Пятница', '10:00', '19:00'),
(3, 'Вторник', '08:00', '17:00'),
(3, 'Четверг', '08:00', '17:00'),
(3, 'Суббота', '09:00', '15:00'),
(5, 'Понедельник', '09:00', '18:00'),
(5, 'Вторник', '09:00', '18:00'),
(5, 'Среда', '09:00', '18:00'),
(5, 'Четверг', '09:00', '18:00'),
(5, 'Пятница', '09:00', '18:00');

INSERT INTO appointments (employee_id, appointment_date, appointment_time, client_name, client_phone, status) VALUES
(1, '2024-11-25', '10:00', 'Смирнов Алексей', '+79011111111', 'Подтверждена'),
(2, '2024-11-26', '14:00', 'Кузнецова Ольга', '+79022222222', 'Запланирована'),
(3, '2024-11-27', '11:00', 'Попов Владимир', '+79033333333', 'Запланирована');

INSERT INTO appointment_services (appointment_id, service_id) VALUES
(1, 1),
(2, 4),
(3, 2);

INSERT INTO works (appointment_id, employee_id, service_id, work_date, actual_price, is_paid) VALUES
(1, 1, 1, '2024-11-25', 1500.0, 1),
(NULL, 1, 2, '2024-11-20', 3000.0, 1),
(NULL, 3, 2, '2024-11-21', 3000.0, 0),
(NULL, 2, 4, '2024-11-22', 2000.0, 1);
