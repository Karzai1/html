<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

try {
    $stmt = $pdo->prepare("
        SELECT r.*, 
        GROUP_CONCAT(CONCAT(u.last_name, ' ', u.first_name) SEPARATOR ', ') as staff_list
        FROM requests r
        LEFT JOIN assignments a ON r.id = a.request_id
        LEFT JOIN users u ON a.staff_id = u.id
        WHERE r.user_id = ?
        GROUP BY r.id
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $requests = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Ошибка: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заявки | Сервис сопровождения</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            color: #f8fafc;
        }
        
        .gradient-text {
            background: linear-gradient(90deg, #38bdf8 0%, #818cf8 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            border-color: rgba(56, 189, 248, 0.3);
        }
        
        .status {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .В-ожидании {
            background-color: rgba(234, 179, 8, 0.1);
            color: #f59e0b;
            border: 1px solid rgba(234, 179, 8, 0.3);
        }
        
        .Подтверждена {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        
        .Выполнена {
            background-color: rgba(99, 102, 241, 0.1);
            color: #6366f1;
            border: 1px solid rgba(99, 102, 241, 0.3);
        }
        
        .Отменена {
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .empty-state {
            background: rgba(15, 23, 42, 0.5);
            border: 1px dashed rgba(148, 163, 184, 0.3);
        }
        
        .btn {
            transition: all 0.2s ease;
        }
        
        .btn:hover {
            transform: translateY(-1px);
        }
        
        .btn-primary {
            background: linear-gradient(90deg, #38bdf8 0%, #818cf8 100%);
        }
        
        .btn-error {
            background: linear-gradient(90deg, #ef4444 0%, #f97316 100%);
        }
    </style>
</head>
<body class="py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto fade-in">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold gradient-text flex items-center gap-3">
                    <i class="fas fa-ticket-alt"></i> Мои заявки
                </h1>
                <p class="text-slate-400 mt-1">Сервис сопровождения в метрополитене</p>
            </div>
            <a href="dashboard.php" class="btn px-4 py-2 rounded-full bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Назад
            </a>
        </div>
        
        <?php if (empty($requests)): ?>
            <!-- Empty State -->
            <div class="empty-state rounded-xl p-8 text-center max-w-md mx-auto">
                <div class="text-5xl mb-4 text-slate-400">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3 class="text-xl font-medium text-slate-200 mb-2">Нет активных заявок</h3>
                <p class="text-slate-400">У вас пока нет активных заявок на сопровождение</p>
                <a href="create_request.php" class="mt-6 inline-flex items-center px-6 py-2 rounded-full btn-primary text-white font-medium">
                    <i class="fas fa-plus mr-2"></i> Создать заявку
                </a>
            </div>
        <?php else: ?>
            <!-- Requests Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($requests as $req): ?>
                    <div class="card rounded-xl overflow-hidden">
                        <div class="p-5">
                            <!-- Card Header -->
                            <div class="flex justify-between items-start mb-4">
                                <div class="status <?= str_replace(' ', '-', $req['status']) ?>">
                                    <?= $req['status'] ?>
                                    <?= $req['cancelled'] ? '(Отменена)' : '' ?>
                                </div>
                                <div class="text-sm text-slate-400 bg-slate-800 px-3 py-1 rounded-full">
                                    <i class="far fa-clock mr-1"></i> <?= date('d M H:i', strtotime($req['required_date'] . ' ' . $req['required_time'])) ?>
                                </div>
                            </div>
                            
                            <!-- Card Body -->
                            <div class="space-y-3">
                                <div class="flex items-start">
                                    <div class="text-slate-400 mr-3 mt-1">
                                        <i class="fas fa-subway"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-slate-400">Маршрут</p>
                                        <p class="font-medium"><?= $req['from_station'] ?> → <?= $req['to_station'] ?></p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="text-slate-400 mr-3 mt-1">
                                        <i class="fas fa-user-tag"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-slate-400">Тип сопровождения</p>
                                        <p class="font-medium">
                                            <?= $req['type'] === 'vision' ? 'Слабовидящий' : 'Колясочник' ?>
                                            <?= $req['baggage'] ? 'с багажом' : '' ?>
                                        </p>
                                    </div>
                                </div>
                                
                                <?php if ($req['staff_list']): ?>
                                    <div class="flex items-start">
                                        <div class="text-slate-400 mr-3 mt-1">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-slate-400">Сотрудники</p>
                                            <p class="font-medium"><?= htmlspecialchars($req['staff_list']) ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Card Footer -->
                        <?php if ($req['status'] === 'В ожидании' && !$req['cancelled']): ?>
                            <form action="cancel_request.php" method="POST" class="px-5 py-4 border-t border-slate-800">
                                <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                <button type="submit" class="w-full btn btn-error py-2 rounded-lg text-white font-medium flex items-center justify-center gap-2">
                                    <i class="fas fa-times"></i> Отменить заявку
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="mt-12 text-center text-slate-500 text-sm">
            <p>Сервис сопровождения в метрополитене © <?= date('Y') ?></p>
        </div>
    </div>
</body>
</html>