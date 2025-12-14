<?php
// no_permission.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>No Permission</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen">
    <div class="bg-gray-800 p-8 rounded-2xl shadow-lg text-center max-w-md">
        <h1 class="text-3xl font-bold text-red-500 mb-4">🚫 Access Denied</h1>
        <p class="text-white mb-6">
            You don’t have permission to access this page.
        </p>
        <a href="dashboard.php?Page=Dashboard" 
           class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
           🔙 Go Back to Dashboard
        </a>
    </div>
</body>
</html>