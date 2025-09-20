<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data = [
            $_SESSION['user_id'],
            $_POST['type'],
            $_POST['from_station'],
            $_POST['to_station'],
            isset($_POST['baggage']) ? 1 : 0,
            $_POST['required_date'],
            $_POST['required_time']
        ];

        $stmt = $pdo->prepare("
            INSERT INTO requests 
            (user_id, type, from_station, to_station, baggage, required_date, required_time)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute($data);
        
        $requestId = $pdo->lastInsertId();
        assignStaff($requestId);
        
        header("Location: view_requests.php");
        exit();

    } catch (PDOException $e) {
        $error = "Ошибка: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Метро-Ассист | Новая заявка</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeIn 0.5s ease-out forwards; }
        .gradient-text {
            background: linear-gradient(90deg, #38bdf8 0%, #818cf8 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        .input-focus:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.3);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#0f172a] to-[#1e293b] text-gray-100 font-sans">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="fade-in">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-bold gradient-text">
                        <i class="fas fa-file-alt mr-2"></i>Новая заявка
                    </h1>
                    <p class="text-slate-400 mt-1">Сервис сопровождения в метрополитене</p>
                </div>
                <a href="dashboard.php" class="flex items-center px-4 py-2 bg-slate-800 hover:bg-slate-700 rounded-lg transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i> Назад
                </a>
            </div>

               <?php if(isset($error)): ?>
            <div class="bg-red-500/20 border border-red-500/50 text-red-100 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-3"></i>
                <span>Ошибка при создании заявки</span>
            </div>
        <?php endif; ?>
        
            <!-- Form Card -->
            <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700/50 rounded-xl overflow-hidden shadow-xl card-hover">
                <div class="p-6 sm:p-8">
                    <form method="POST" class="request-form">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Type -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-slate-300">
                                    <i class="fas fa-wheelchair mr-2"></i>Тип сопровождения
                                </label>
                                <div class="relative">
                                    <select name="type" required class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-lg appearance-none focus:outline-none input-focus text-slate-200">
                                        <option value="vision">Слабовидящий</option>
                                        <option value="wheelchair">Колясочник</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-slate-400"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- From Station -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-slate-300">
                                    <i class="fas fa-map-marker-alt mr-2"></i>От станции
                                </label>
                                <div class="relative">
                                    <select name="from_station" required class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-lg appearance-none focus:outline-none input-focus text-slate-200">
                                        <option>Киевская</option>
                                        <option>Добрынинская</option>
                                        <option>Серпуховская</option>
                                        <option>Москва-Сити</option>
                                        <option>Аляска</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-slate-400"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- To Station -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-slate-300">
                                    <i class="fas fa-map-marker-alt mr-2"></i>До станции
                                </label>
                                <div class="relative">
                                    <select name="to_station" required class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-lg appearance-none focus:outline-none input-focus text-slate-200">
                                        <option>Киевская</option>
                                        <option>Добрынинская</option>
                                        <option>Серпуховская</option>
                                        <option>Москва-Сити</option>
                                        <option>Аляска</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-slate-400"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Date -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-slate-300">
                                    <i class="fas fa-calendar-alt mr-2"></i>Дата
                                </label>
                                <input type="date" name="required_date" required class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-lg focus:outline-none input-focus text-slate-200">
                            </div>

                            <!-- Time -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-slate-300">
                                    <i class="fas fa-clock mr-2"></i>Время
                                </label>
                                <input type="time" name="required_time" required class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-lg focus:outline-none input-focus text-slate-200">
                            </div>

                            <!-- Baggage -->
                            <div class="space-y-2 flex items-center">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="baggage" class="w-5 h-5 bg-slate-800 border border-slate-700 rounded focus:ring-blue-500 focus:ring-offset-slate-800">
                                    <span class="ml-3 text-sm font-medium text-slate-300">
                                        <i class="fas fa-suitcase mr-1"></i> Есть багаж
                                    </span>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-8">
                            <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-paper-plane mr-2"></i> Создать заявку
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>