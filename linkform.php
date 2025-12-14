<?php 

    include("vendor/autoload.php");

    use Helpers\Auth;

    Auth::checkCreateAccess('links');


?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LunaStay Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  
  <script>
    tailwind.config = {
      darkMode: 'class',
    }
  </script>

  <link rel="stylesheet" href="style/index.css" /> 

<script src="https://kit.fontawesome.com/dee06e0beb.js" crossorigin="anonymous"></script>

</head>
<body class="bg-gray-900 text-gray-100 font-sans">
  <div class="flex h-screen">
   <!-- Sidebar -->
    <?php include 'components/sidebar.php'; ?>

    <!-- Main -->
    <div class="flex-1 flex flex-col">
      <!-- Header -->
        <?php include 'components/header.php'; ?>

      <!-- Content -->
      <main class="flex-1 p-6 overflow-y-auto space-y-6">

     
      <div class="flex space-x-3  mb-4">
        <div class="flex-2 space-x-3 justify-end">
            <a href="links.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List 
            </a>
        </div>
      </div>

      <?php 
        if(isset($_GET['exists'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">Link already exists.</div>';
        }

        if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">Link created successfully.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An error occurred while creating the link.</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }
      ?>

        <!-- Form -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6 max-w-3xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Add New Link</h3>
          <form action="_actions/linkcreate.php" method="POST" class="space-y-4">
            <div>
              <label for="link-name" class="block text-gray-300 mb-1">Link Name</label>
              <input type="text" id="link-name" name="link-name" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
             <div>
              <label for="link-font-icon" class="block text-gray-300 mb-1">Font Icon</label>
              <input type="text" id="link-font-icon" name="link-font-icon" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <div>
              <label for="link-url" class="block text-gray-300 mb-1">Link URL</label>
              <input type="text" id="link-url" name="link-url" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" checked id="active-status" name="active-status" class="sr-only peer">
                <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                <span class="ml-3 text-gray-300">Status</span>
            </label>
            </div>
            <div class="text-right">
              <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                <i class="fa-solid fa-plus"></i> Add Link
              </button>
            </div>
          </form>
        </div>
       
       
      </main>
    </div>
  </div>
</body>
</html>
