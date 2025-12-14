<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>404 - Page Not Found</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Fade-in animation */
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Floating animation */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .fade-in {
            animation: fadeIn 1.2s ease-out forwards;
        }

        .floating {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>

<body class="bg-gray-900 h-screen flex items-center justify-center">

    <div class="text-center fade-in">
        
        <!-- Floating Icon -->
        <div class="floating mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-24 w-24 mx-auto text-yellow-500" 
                 fill="none" viewBox="0 0 24 24" 
                 stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                      d="M13 16h-1v-4h-1m2-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
            </svg>
        </div>

        <h1 class="text-8xl font-bold text-red-500">404</h1>
        <p class="text-2xl mt-4 text-white">Oops! Page Not Found</p>
        <p class="text-white mt-1">Looks like this page drifted away.</p>

        <a href="dashboard.php" 
           class="mt-6 inline-block px-8 py-3 rounded-xl bg-yellow-600 text-white shadow-lg hover:bg-yellow-700 
                  transition transform hover:scale-105">
           Back to Home
        </a>
    </div>

</body>
</html>