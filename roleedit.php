<?php 
    include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\RolesTable;

    try {
       $user = Auth::check();

       $role = null;

        if(Auth::checkUpdateAccess('roles') == true) {


          if(isset($_GET['id'])) {
              $roleId = $_GET['id'];
              $table = new RolesTable(new MySQL);
              $role = $table->findById($roleId);
          } else {
              throw new Exception("Role ID is required.");
          }

        }
     
    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
      die();
    }
   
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

  <role rel="stylesheet" href="style/index.css" /> 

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
            <a href="roles.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List 
            </a>
        </div>
      </div>

      <?php 
        if(isset($_GET['success']) && $_GET['success'] == 'role-updated') {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">role updated successfully.</div>';
        }

        if(isset($_GET['error']) && $_GET['error'] == 'missingfields') {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">Please fill in all required fields.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An error occurred while updating the role.</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }
      ?>

        <!-- Form -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6 max-w-3xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Edit role #<?php echo htmlspecialchars($role->role_id); ?></h3>
          <form action="_actions/roleupdate.php" method="POST" class="space-y-4">
            <div>
              <input type="hidden" name="role-id" id="role-id" value="<?php echo htmlspecialchars($role->role_id); ?>" />
            </div>
            <div>
              <label for="role-name" class="block text-gray-300 mb-1">Name</label>
              <input type="text" id="role-name" value="<?php echo $role->name;  ?>" name="role-name" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
             <div>
              <label for="role-description" class="block text-gray-300 mb-1">Description</label>
              <input type="text" id="role-description" value="<?php echo $role->description;  ?>" name="role-description" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
           
            <div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" <?php if($role->active_status == 1) { echo "checked"; } ?> id="active-status" name="active-status" class="sr-only peer">
                <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                <span class="ml-3 text-gray-300">Status</span>
            </label>
            </div>
            <div class="text-right">
              <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                <i class="fa-solid fa-plus"></i> Update role
              </button>
            </div>
          </form>
        </div>
       
       
      </main>
    </div>
  </div>
</body>
</html>
