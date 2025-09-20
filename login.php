<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'user';

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = ?");
        $stmt->execute([$username, $role]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            echo '<script>window.location.href = "dashboard.php";</script>';
            exit();
        } else {
            $error = "Неверные данные!";
        }
    } catch (PDOException $e) {
        $error = "Ошибка системы!";
    }
}

$role = $_GET['role'] ?? 'user';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | Сервис сопровождения</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #f8fafc;
        }
        
        .metro-pattern {
            background-image: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        
        .metro-line {
            position: absolute;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            bottom: 0;
            left: 0;
            animation: metroLine 3s infinite linear;
        }
        
        @keyframes metroLine {
            0% { width: 0%; }
            50% { width: 100%; }
            100% { width: 0%; right: 0; left: auto; }
        }
        
        .input-highlight {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 2px;
            width: 0;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            transition: width 0.3s ease;
        }
        
        input:focus ~ .input-highlight {
            width: 100%;
        }
        
        .metro-icon {
            animation: metroFloat 3s ease-in-out infinite;
        }
        
        @keyframes metroFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body>
    <div class="relative w-full max-w-md px-4">
        <!-- Метро иконка -->
        <div class="metro-icon absolute -top-20 left-1/2 transform -translate-x-1/2 text-6xl text-blue-400">
            <i class="fas fa-subway"></i>
        </div>
        
        <!-- Основная карточка -->
        <div class="metro-pattern bg-slate-800/50 backdrop-blur-lg rounded-xl shadow-2xl overflow-hidden border border-slate-700/50 relative">
            <!-- Линия метро (анимация) -->
            <div class="metro-line"></div>
            
            <div class="p-8">
                <!-- Заголовок -->
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                        Сервис сопровождения в метрополитене
                    </h1>
                    <p class="text-slate-400 mt-2">Вход в систему</p>
                </div>
                
                <!-- Форма -->
                <form method="POST" class="space-y-6">
                    <!-- Поле логина -->
                    <div class="relative">
                        <div class="flex items-center">
                            <div class="absolute left-3 text-slate-400">
                                <i class="fas fa-user"></i>
                            </div>
                            <input 
                                type="text" 
                                name="username" 
                                placeholder="Логин" 
                                required
                                class="w-full pl-10 pr-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/30 text-white placeholder-slate-400 transition-all duration-200"
                            >
                        </div>
                        <div class="input-highlight"></div>
                    </div>
                    
                    <!-- Поле пароля -->
                    <div class="relative">
                        <div class="flex items-center">
                            <div class="absolute left-3 text-slate-400">
                                <i class="fas fa-lock"></i>
                            </div>
                            <input 
                                type="password" 
                                name="password" 
                                placeholder="Пароль" 
                                required
                                class="w-full pl-10 pr-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/30 text-white placeholder-slate-400 transition-all duration-200"
                            >
                        </div>
                        <div class="input-highlight"></div>
                    </div>
                    
                    <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">
                    
                    <!-- Кнопка входа -->
                    <button 
                        type="submit" 
                        class="w-full py-3 px-4 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 rounded-lg font-medium text-white shadow-lg hover:shadow-blue-500/30 transition-all duration-300 flex items-center justify-center space-x-2"
                    >
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Войти в систему</span>
                    </button>
                </form>
                
                <!-- Ссылка назад -->
                <div class="mt-6 text-center">
                    <a 
                        href="index.php" 
                        class="text-slate-400 hover:text-blue-400 transition-colors duration-200 inline-flex items-center"
                    >
                        <i class="fas fa-arrow-left mr-2"></i>
                        <span>На главную</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Подсказка -->
        <div class="mt-6 text-center text-slate-500 text-sm">
            <p>Сервис сопровождения пассажиров в метрополитене</p>
        </div>
    </div>
    
    <script>
        // Анимация для элементов формы при загрузке
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form');
            if (form) {
                form.style.opacity = '0';
                form.style.transform = 'translateY(20px)';
                form.style.transition = 'all 0.5s ease-out';
                
                setTimeout(() => {
                    form.style.opacity = '1';
                    form.style.transform = 'translateY(0)';
                }, 300);
            }
            
            // Добавляем эффект при наведении на кнопку
            const btn = document.querySelector('button[type="submit"]');
            if (btn) {
                btn.addEventListener('mouseenter', () => {
                    btn.querySelector('i').style.transform = 'translateX(3px)';
                });
                
                btn.addEventListener('mouseleave', () => {
                    btn.querySelector('i').style.transform = 'translateX(0)';
                });
            }
        });
    </script>
</body>
</html>