<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
$isStaff = ($_SESSION['role'] === 'staff');
try {
    // Запрос данных пользователя
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $fullName = trim($user['last_name'] . ' ' . $user['first_name'] . ' ' . ($user['middle_name'] ?? ''));
    // Ваш оригинальный SQL-запрос (остается без изменений)
    if ($isStaff) {
        $stmt = $pdo->prepare("
            SELECT 
                r.id AS request_id, 
                r.status,
                r.required_date,
                r.required_time,
                r.from_station,
                r.to_station,
                r.type,
                r.baggage,
                CONCAT(p.last_name, ' ', p.first_name, ' ', COALESCE(p.middle_name, '')) as passenger_name,
                GROUP_CONCAT(CONCAT(s.last_name, ' ', s.first_name) SEPARATOR ', ') as team
            FROM assignments a
            JOIN requests r ON a.request_id = r.id
            JOIN users p ON r.user_id = p.id
            LEFT JOIN assignments a2 ON r.id = a2.request_id
            LEFT JOIN users s ON a2.staff_id = s.id
            WHERE a.staff_id = ?
            GROUP BY r.id
            ORDER BY r.required_date DESC, r.required_time DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $tasks = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    die("Ошибка: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сервис сопровождения в метрополитене</title>
    <script src="https://cdn.tailwindcss.com "></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter :wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js " crossorigin="anonymous"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            color: #f8fafc;
        }
        .action-card {
            transition: all 0.3s ease;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(148, 163, 184, 0.1);
        }
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            background: rgba(15, 23, 42, 0.8);
            border-color: rgba(74, 222, 128, 0.3);
        }
        .action-icon {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
        }
        .header-gradient {
            background: linear-gradient(90deg, #1e40af 0%, #1e3a8a 100%);
        }
        .request-card {
            background: rgba(15, 23, 42, 0.7);
            border-radius: 12px;
            border: 1px solid rgba(148, 163, 184, 0.1);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .request-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            border-color: rgba(74, 222, 128, 0.2);
        }
        .card-header {
            padding: 16px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.1);
        }
        .card-body {
            padding: 16px;
        }
        .info-item {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
        }
        .info-label {
            font-weight: 500;
            color: #94a3b8;
            min-width: 100px;
            margin-right: 12px;
        }
        .status {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 6px;
        }
        .status-В-процессе {
            background-color: rgba(234, 179, 8, 0.1);
            color: #eab308;
        }
        .status-В-процессе .status-dot {
            background-color: #eab308;
        }
        .status-Завершено {
            background-color: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }
        .status-Завершено .status-dot {
            background-color: #22c55e;
        }
        .card-date {
            color: #94a3b8;
            font-size: 14px;
            margin-top: 8px;
        }
        .route {
            display: flex;
            align-items: center;
        }
        .arrow {
            margin: 0 8px;
            color: #94a3b8;
        }
        .card-footer {
            padding: 16px;
            border-top: 1px solid rgba(148, 163, 184, 0.1);
            display: flex;
            gap: 12px;
        }
        .status-select {
            flex: 1;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 6px;
            padding: 8px 12px;
            color: #f8fafc;
            outline: none;
            transition: all 0.2s;
        }
        .status-select:hover {
            border-color: rgba(74, 222, 128, 0.3);
        }
        .btn {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .hover-scale {
            transition: transform 0.2s;
        }
        .hover-scale:hover {
            transform: scale(1.02);
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: rgba(15, 23, 42, 0.5);
            border-radius: 12px;
            border: 1px dashed rgba(148, 163, 184, 0.3);
            margin: 20px 0;
        }
        .empty-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }
        .section-title {
            margin: 24px 0 16px;
        }
        .section-title h2 {
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .decorative-line {
            height: 1px;
            background: linear-gradient(90deg, rgba(148, 163, 184, 0.2) 0%, transparent 100%);
            margin-top: 8px;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="header-gradient shadow-lg">
            <div class="container mx-auto px-4 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                            <i class="fas fa-subway text-white text-xl"></i>
                        </div>
                        <h1 class="text-xl font-bold text-white">Metro Assist</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button class="text-blue-100 hover:text-white">
                            <i class="fas fa-bell text-xl"></i>
                        </button>
                        <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center">
                            <i class="fas fa-user text-white"></i>
                        </div>
                    </div>
                    <div class="header-actions">
                        <a href="index.php" class="btn hover-scale">🚪 Выйти</a>
                    </div>
                </div>
            </div>
        </header>

        <?php if ($isStaff): ?>
            <!-- Main Content for Staff -->
            <main class="flex-1 container mx-auto px-4 py-6">
                <div class="section-title">
                    <h2>📌 Активные задания</h2>
                    <div class="decorative-line"></div>
                </div>
                <?php if (empty($tasks)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">🎉</div>
                        <p>На данный момент у вас нет активных заданий</p>
                    </div>
                <?php else: ?>
                    <div class="cards-grid">
                        <?php foreach ($tasks as $task): ?>
                            <div class="request-card hover-scale">
                                <div class="card-header">
                                    <?php if (!empty($task['status'])): ?>
                                        <div class="status <?= str_replace(' ', '-', $task['status']) ?>">
                                            <span class="status-dot"></span>
                                            <?= htmlspecialchars($task['status']) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="card-date">
                                        📅 Заявка <?= date('d.m.Y в H:i', strtotime($task['required_date'] . ' ' . $task['required_time'])) ?>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="info-item">
                                        <span class="info-label">👤 Пассажир:</span>
                                        <?= htmlspecialchars($task['passenger_name']) ?>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">🚇 Маршрут:</span>
                                        <div class="route">
                                            <span><?= htmlspecialchars($task['from_station']) ?></span>
                                            <span class="arrow">→</span>
                                            <span><?= htmlspecialchars($task['to_station']) ?></span>
                                        </div>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">🎚️ Тип:</span>
                                        <?= match($task['type']) {
                                            'vision' => 'Слабовидящий',
                                            'wheelchair' => 'Колясочник'
                                        } ?>
                                        <?= $task['baggage'] ? ' с багажом' : '' ?>
                                    </div>
                                    <?php if (!empty($task['team'])): ?>
                                        <div class="info-item">
                                            <span class="info-label">👥 Команда:</span>
                                            <?= htmlspecialchars($task['team']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <form method="POST" action="update_status.php" class="card-footer">
                                    <input type="hidden" name="request_id" value="<?= $task['request_id'] ?>">
                                    <select name="status" class="status-select hover-scale">
                                        <option value="В процессе">📌 В процессе</option>
                                        <option value="Завершено">✅ Завершено</option>
                                    </select>
                                    <button type="submit" class="btn hover-scale">🔄 Обновить</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>
        <?php else: ?>
            <!-- Main Content for Regular User -->
            <main class="flex-1 container mx-auto px-4 py-6">
                <div class="quick-actions grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                    <a href="create_request.php" class="action-card rounded-xl p-6 flex flex-col items-center text-center">
                        <div class="action-icon w-16 h-16 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-plus text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">Новая заявка</h3>
                        <p class="text-slate-300">Создать запрос на сопровождение</p>
                        <div class="mt-4 w-full">
                            <div class="h-1 bg-blue-900 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500" style="width: 0%"></div>
                            </div>
                        </div>
                    </a>
                    <a href="view_requests.php" class="action-card rounded-xl p-6 flex flex-col items-center text-center">
                        <div class="action-icon w-16 h-16 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-clipboard-list text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">Мои заявки</h3>
                        <p class="text-slate-300">Просмотр текущих запросов</p>
                        <div class="mt-4 w-full">
                            <div class="h-1 bg-blue-900 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500" style="width: 0%"></div>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Status Info -->
                <div class="mt-12 bg-slate-800 bg-opacity-50 rounded-xl p-6 border border-slate-700">
                    <h3 class="text-xl font-semibold mb-4 flex items-center">
                        <i class="fas fa-info-circle text-blue-400 mr-2"></i>
                        Статус сервиса
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-slate-800 rounded-lg p-4 flex items-center">
                            <div class="w-10 h-10 rounded-full bg-green-500 bg-opacity-20 flex items-center justify-center mr-3">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-slate-300">Сервис</p>
                                <p class="font-medium">Доступен</p>
                            </div>
                        </div>
                        <div class="bg-slate-800 rounded-lg p-4 flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-500 bg-opacity-20 flex items-center justify-center mr-3">
                                <i class="fas fa-clock text-blue-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-slate-300">Время работы</p>
                                <p class="font-medium">Круглосуточно</p>
                            </div>
                        </div>
                        <div class="bg-slate-800 rounded-lg p-4 flex items-center">
                            <div class="w-10 h-10 rounded-full bg-purple-500 bg-opacity-20 flex items-center justify-center mr-3">
                                <i class="fas fa-phone-alt text-purple-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-slate-300">Поддержка</p>
                                <p class="font-medium">+7 (999) 999-99-99</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        <?php endif; ?>

        <!-- Footer -->
        <footer class="bg-slate-900 bg-opacity-50 border-t border-slate-800 py-6">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <p class="text-slate-400">© 2025 Метро Сервис. Все права защищены.</p>
                    </div>
                    <div class="flex space-x-6">
                        <a href="#" class="text-slate-400 hover:text-white">
                            <i class="fab fa-vk"></i>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-white">
                            <i class="fab fa-telegram"></i>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-white">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>