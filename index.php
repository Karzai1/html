<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metro Assist</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .metro-track {
            position: absolute;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(99,102,241,0.5) 50%, rgba(255,255,255,0) 100%);
            bottom: 0;
            animation: trackPulse 3s infinite;
        }
        
        @keyframes trackPulse {
            0% { opacity: 0.3; }
            50% { opacity: 1; }
            100% { opacity: 0.3; }
        }
        
        .metro-train {
            position: absolute;
            width: 60px;
            height: 30px;
            background: linear-gradient(90deg, #6366f1 0%, #8b5cf6 100%);
            border-radius: 4px;
            bottom: -10px;
            left: -60px;
            animation: trainMove 8s linear infinite;
            box-shadow: 0 0 15px rgba(139, 92, 246, 0.7);
        }
        
        .metro-train:before {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            background: #f8fafc;
            border-radius: 50%;
            top: 10px;
            left: 10px;
            box-shadow: 25px 0 #f8fafc;
        }
        
        @keyframes trainMove {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(100vw + 60px)); }
        }
        
        .btn-hover-effect {
            transition: all 0.3s ease;
            transform: perspective(1px) translateZ(0);
        }
        
        .btn-hover-effect:hover {
            transform: scale(1.05) perspective(1px) translateZ(0);
            box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);
        }
        
        .text-gradient {
            background: linear-gradient(90deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(99, 102, 241, 0); }
            100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0); }
        }
        
        .floating {
            animation: floating 6s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="text-gray-100">
    <div class="relative min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 overflow-hidden">
        <!-- Animated background elements -->
        <div class="absolute inset-0 z-0">
            <div class="absolute top-1/4 left-1/4 w-32 h-32 rounded-full bg-purple-500 opacity-10 mix-blend-overlay filter blur-3xl animate-pulse"></div>
            <div class="absolute top-1/3 right-1/4 w-40 h-40 rounded-full bg-indigo-500 opacity-10 mix-blend-overlay filter blur-3xl animate-pulse delay-300"></div>
            <div class="absolute bottom-1/4 right-1/3 w-28 h-28 rounded-full bg-blue-500 opacity-10 mix-blend-overlay filter blur-3xl animate-pulse delay-700"></div>
        </div>
        
        <!-- Metro track animation -->
        <div class="fixed bottom-0 left-0 right-0 h-1 z-10">
            <div class="metro-track"></div>
            <div class="metro-train"></div>
        </div>
        
        <!-- Main content -->
        <div class="relative z-10 w-full max-w-md mx-auto text-center animate__animated animate__fadeIn">
            <div class="mb-8 floating">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                </svg>
            </div>
            
            <h1 class="text-5xl font-bold mb-2 text-gradient">Metro Assist</h1>
            <p class="text-lg text-gray-300 mb-8">Сервис сопровождения в метрополитене</p>
            
            <div class="space-y-4 mb-8">
                <a href="login.php?role=user" class="btn-hover-effect block w-full px-6 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg font-medium text-white shadow-lg transition-all duration-300 transform hover:scale-105">
                    <div class="flex items-center justify-center space-x-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Пассажир</span>
                    </div>
                </a>
                
                <a href="login.php?role=staff" class="btn-hover-effect block w-full px-6 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg font-medium text-white shadow-lg transition-all duration-300 transform hover:scale-105">
                    <div class="flex items-center justify-center space-x-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                        <span>Сотрудник</span>
                    </div>
                </a>
            </div>
            
            <p class="text-gray-400">
                Нет аккаунта? 
                <a href="register.php" class="text-indigo-300 hover:text-indigo-200 font-medium transition-colors duration-200">Зарегистрируйтесь</a>
            </p>
        </div>
    </div>
</body>
</html>