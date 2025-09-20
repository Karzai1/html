<?php include 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $role = $_POST['role'] ?? 'user';

    try {
        // Проверка уникальности username
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $error = "Этот логин уже занят!";
        } else {
            // Хеширование пароля
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("
                INSERT INTO users 
                (username, password, role, first_name, last_name, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $username,
                $hashedPassword,
                $role,
                $firstName,
                $lastName
            ]);
            
            header("Location: login.php");
            exit();
        }
    } catch (PDOException $e) {
        $error = "Ошибка регистрации: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | Сервис сопровождения в метрополитене</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            color: #f8fafc;
        }
        
        .metro-icon {
            background: linear-gradient(135deg, #38bdf8 0%, #0ea5e9 100%);
        }
        
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.3);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #38bdf8 0%, #0ea5e9 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(14, 165, 233, 0.4);
        }
        
        .error-message {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        
        .card {
            backdrop-filter: blur(10px);
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(148, 163, 184, 0.1);
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="card rounded-xl shadow-2xl overflow-hidden transition-all duration-300 hover:shadow-blue-500/20">
            <div class="p-8">
                <div class="flex items-center justify-center mb-6">
                    <div class="metro-icon w-14 h-14 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-subway text-white text-2xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                      Metro Assist
                    </h1>
                </div>
                
                <h2 class="text-xl font-semibold text-center mb-6">Создание аккаунта</h2>
                
                
                <form method="POST" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-user-tag"></i>
                            </div>
                            <input type="text" name="last_name" placeholder="Фамилия" required 
                                   class="w-full pl-10 pr-4 py-3 bg-slate-800/50 border border-slate-700 rounded-lg input-focus focus:border-blue-400 outline-none transition duration-200">
                        </div>
                        
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-user"></i>
                            </div>
                            <input type="text" name="first_name" placeholder="Имя" required 
                                   class="w-full pl-10 pr-4 py-3 bg-slate-800/50 border border-slate-700 rounded-lg input-focus focus:border-blue-400 outline-none transition duration-200">
                        </div>
                        
                        <div class="relative md:col-span-2">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <input type="text" name="middle_name" placeholder="Отчество" 
                                   class="w-full pl-10 pr-4 py-3 bg-slate-800/50 border border-slate-700 rounded-lg input-focus focus:border-blue-400 outline-none transition duration-200">
                        </div>
                        
                        <div class="relative md:col-span-2">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-at"></i>
                            </div>
                            <input type="text" name="username" placeholder="Логин" required 
                                   class="w-full pl-10 pr-4 py-3 bg-slate-800/50 border border-slate-700 rounded-lg input-focus focus:border-blue-400 outline-none transition duration-200">
                        </div>
                        
                        <div class="relative md:col-span-2">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-key"></i>
                            </div>
                            <input type="password" name="password" placeholder="Пароль" required 
                                   class="w-full pl-10 pr-4 py-3 bg-slate-800/50 border border-slate-700 rounded-lg input-focus focus:border-blue-400 outline-none transition duration-200">
                        </div>
                        
                        <div class="relative md:col-span-2">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <select name="role" required 
                                    class="w-full pl-10 pr-4 py-3 bg-slate-800/50 border border-slate-700 rounded-lg input-focus focus:border-blue-400 outline-none appearance-none transition duration-200">
                                <option value="user">Пассажир</option>
                                <option value="staff">Сотрудник</option>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-primary w-full py-3 px-4 rounded-lg font-medium text-white mt-6">
                        <i class="fas fa-user-plus mr-2"></i> Зарегистрироваться
                    </button>
                </form>
                
                <div class="mt-6 text-center">
                    <a href="index.php" class="text-blue-400 hover:text-blue-300 transition duration-200 inline-flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i> На главную
                    </a>
                </div>
            </div>
            
            <div class="bg-slate-800/50 px-8 py-4 text-center text-sm text-slate-400">
                <p>Сервис сопровождения в метрополитене © 2025</p>
            </div>
        </div>
    </div>
</body>
</html>