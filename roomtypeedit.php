<?php 

   include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\RoomTypesTable;

    try {
       $user = Auth::check();
       $mroles = [];
       $selectedRoleID = 1;

    if(Auth::checkUpdateAccess('roomtypes') == true) {

     
      $roomtTypeTbl = new RoomTypesTable(new MySQL);


      $selectedRoomType = null;

      if(isset($_GET['id'])) {
        $roomtypes = $roomtTypeTbl->findByID($_GET['id']);
        $selectedRoomType = $roomtypes[0];
      } else {
         throw new Exception("Room Type ID is required.");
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

  <roomtype rel="stylesheet" href="style/index.css" /> 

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
            <a href="roomtypes.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List 
            </a>
        </div>
      </div>

      <?php 
        if(isset($_GET['exists'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">roomtype already exists.</div>';
        }

        if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">roomtype created successfully.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An error occurred while creating the roomtype.</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }
      ?>

        <!-- Form -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6 max-w-3xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Add New</h3>
          <form action="_actions/roomtypeupdate.php" method="POST" class="space-y-4">
            <input type="hidden" name="id" value="<?php echo $selectedRoomType->id; ?>" />
            <div>
              <label for="name" class="block text-gray-300 mb-1">Name</label>
              <input type="text" id="name" name="name" value="<?php echo $selectedRoomType->name; ?>" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
             <div>
              <label for="short_code" class="block text-gray-300 mb-1">Short Code</label>
              <input type="text" id="short_code" name="short_code"  value="<?php echo $selectedRoomType->short_code; ?>"  class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <div>
              <label for="description" class="block text-gray-300 mb-1">Description</label>
              <input type="text" id="description" name="description"  value="<?php echo $selectedRoomType->description; ?>"  class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <div>
              <label for="base_price" class="block text-gray-300 mb-1">Base Price</label>
              <input type="number" id="base_price" name="base_price"  value="<?php echo $selectedRoomType->base_price; ?>"  class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox"  <?php if($selectedRoomType->active_status == 1) { echo 'checked'; } ?>  id="active_status" name="active_status" class="sr-only peer">
                <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                <span class="ml-3 text-gray-300">Status</span>
            </label>
            </div>
            <div class="text-right">
              <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                <i class="fa-solid fa-plus"></i> Add Roomtype
              </button>
            </div>
          </form>
        </div>
       
       
      </main>
    </div>
  </div>
</body>
</html>
