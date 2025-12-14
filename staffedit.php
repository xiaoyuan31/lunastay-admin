<?php 
   include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\RolesTable;
    use Libs\Database\StaffsTable;

    try {
       $user = Auth::check();
       $mroles = [];
       $selectedRoleID = 1;

    if(Auth::checkUpdateAccess('staffs') == true) {

      $roleTable = new RolesTable(new MySQL);
      $staffTable = new StaffsTable(new MySQL);

      $mroles = $roleTable->all();

      $selectedStaff = null;

      if(isset($_GET['id'])) {
        $staffs = $staffTable->findByID($_GET['id']);
        $selectedStaff = $staffs[0];
      } else {
         throw new Exception("Staff ID is required.");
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
            <a href="staffs.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List 
            </a>
        </div>
      </div>

      <?php 
        if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">staff updated successfully.</div>';
        }

        if(isset($_GET['error']) && $_GET['error'] == 'missingfields') {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">Please fill in all required fields.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An error occurred while updating the staff.</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }
      ?>

        <!-- Form -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6 max-w-3xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Edit #<?php echo $selectedStaff->staff_id; ?></h3>
          <form action="_actions/staffupdate.php" method="POST" class="space-y-4">
            
            <div>
              <label for="fullname" class="block text-gray-300 mb-1">Full Name</label>
              <input type="text" id="fullname" name="fullname" value="<?php echo $selectedStaff->fullname; ?>" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
                <input type="hidden" name="staff_id" id="staff_id" value="<?php echo $selectedStaff->staff_id; ?>" />
            </div>
            <div>
              <label for="username" class="block text-gray-300 mb-1">Username</label>
              <input type="text" id="username" name="username" value="<?php echo $selectedStaff->username; ?>" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
             <div>
              <label for="bio" class="block text-gray-300 mb-1">Bio</label>
              <input type="text" id="bio" name="bio" value="<?php echo $selectedStaff->bio; ?>" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <label for="role_id" class="block mb-2">Select Role:</label>
                <select id="role_id" name="role_id" class="bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg w-100 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <?php foreach ($mroles as $role): ?>
                        <option value="<?php echo $role->role_id; ?>" <?php if ($role->role_id == $selectedStaff->role_id) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($role->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <div>
              <label for="email" class="block text-gray-300 mb-1">Email</label>
              <input type="email" id="email" name="email" value="<?php echo $selectedStaff->email; ?>" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
           
            <div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox"  id="active_status" name="active_status" <?php if($selectedStaff->active_status == '1') { echo 'checked'; } ?> class="sr-only peer">
                <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                <span class="ml-3 text-gray-300">Status</span>
            </label>
            </div>
            <div class="text-right">
              <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                <i class="fa-solid fa-plus"></i> Add staff
              </button>
            </div>
          </form>
        </div>
       
       
      </main>
    </div>
  </div>
</body>
</html>
