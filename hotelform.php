<?php 

  include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\HotelsTable;

    try {
       $user = Auth::check();

       $selectedHotel = null;

       if(Auth::checkUpdateAccess('hotelform') == true) {

            if(isset($_GET['id'])) {
                $hotel_id = $_GET['id'];
            } else {
                $hotel_id = 1;
            }

              $table = new HotelsTable(new MySQL);
              $res = $table->findById($hotel_id);

              // if method returns an array, pick first item; if returns object, keep it
              if (is_array($res) && count($res) > 0) {
                  $selectedHotel = $res[0];
              } elseif (is_object($res)) {
                  $selectedHotel = $res;
              } else {
                  $selectedHotel = null;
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
<body class="bg-gray-900 text-white-100 font-sans">
  <div class="flex h-screen">
   <!-- Sidebar -->
    <?php include 'components/sidebar.php'; ?>

    <!-- Main -->
    <div class="flex-1 flex flex-col">
      <!-- Header -->
        <?php include 'components/header.php'; ?>

      <!-- Content -->
      <main class="flex-1 p-6 overflow-y-auto space-y-6">

      <?php 
        if(isset($_GET['exists'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">role already exists.</div>';
        }

        if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">role created successfully.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An error occurred while creating the role.</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }
      ?>

        <!-- Form -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6 max-w-3xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Hotel Info</h3>
         
     <form action="_actions/hotelupdate.php" method="POST">
      <input type="hidden" value="<?php echo $hotel_id;  ?>" />
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-white">Hotel Name</label>
            <input type="text" value="<?php echo $selectedHotel->name; ?>" id="name" name="name" required class="mt-1 text-white block w-full px-4 py-2 border  bg-gray-900 border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
        </div>

        <div class="mb-4">
            <label for="location" class="block text-sm font-medium text-white">Location</label>
            <input type="text" value="<?php echo $selectedHotel->location; ?>" id="location" name="location" required class="mt-1 text-white block w-full px-4 py-2 border bg-gray-900 border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-white">Description</label> 
            <textarea id="description" name="description" rows="4" required class="mt-1 text-white block w-full px-4 py-2  bg-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"><?php echo $selectedHotel->description; ?></textarea>
        </div>

        <div class="mb-4">
            <label for="rating" class="block text-sm font-medium text-white">Rating (1-5)</label>
            <input type="number" id="rating" value="<?php echo $selectedHotel->rating; ?>" name="rating" min="1" max="5" required class="mt-1 text-white block w-full  bg-gray-900 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
        </div>

        <div class="mb-4">
            <label for="contact_info" class="block text-sm font-medium text-white">Contact Info</label>
            <input type="text" id="contact_info" value="<?php echo $selectedHotel->contact_info; ?>" name="contact_info" required class="mt-1  text-white block w-full  bg-gray-900 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
        </div>

        <div class="mt-6 flex justify-center">
            <button type="submit" class="w-full py-2 px-4 bg-yellow-600 text-white font-semibold rounded-md shadow-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">Save Hotel</button>
        </div>
    </form>

        </div>
       
       
      </main>
    </div>
  </div>
</body>
</html>
