<?php 

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

    include("vendor/autoload.php");

     use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\RoomsTable;
    use Libs\Database\RoomTypesTable;

try {
       $user = Auth::check();
       $selectedRoomID = 0;
       $roomTbl = new RoomsTable(new MySQL);
       $room = null;
       $gallery_image = [];
       

        if(Auth::checkUpdateAccess('rooms') == true) {            

            if(isset($_GET['id'])) {
                $selectedRoomID = $_GET['id'];
                $room = $roomTbl->findByID($_GET['id'])[0];
                $room->cover =  $roomTbl->getCoverImage($_GET['id']);
                $gallery_image = $roomTbl->getGalleryImage($_GET['id']);
            } else {
                throw new Exception("Room ID is required.");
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
    function showpopup(room_id) {
    //alert(logid);
    document.getElementById('popup-'+room_id).classList.remove('hidden');
    }

    function closepopup(room_id) {
        document.getElementById('popup-'+room_id).classList.add('hidden');
    }
    
    tailwind.config = {
      darkMode: 'class',
    }

    
  </script>

  <rooms rel="stylesheet" href="style/index.css" /> 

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
            <a href="rooms.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List 
            </a>
        </div>
      </div>

      <?php if (isset($_GET['success']) && $_GET['success'] == 'roomsdeleted'): ?>
        <div class="bg-green-500 text-white px-4 py-2 rounded mb-4">
          Room deleted successfully.
        </div>
      <?php elseif (isset($_GET['error']) && $_GET['error'] == 'roomsdelete'): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          Error deleting room. Please try again.
        </div>
      <?php elseif (isset($_GET['error'])): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          An unexpected error occurred. Please try again.
        </div>
      <?php endif; ?>
        

      <form action="_actions/roomphotoupdate.php" 
      method="POST" 
      enctype="multipart/form-data"
      class="space-y-8">

      <input type="hidden" name="room_id" value="<?php echo $room->room_id; ?>" />

      <div class="space-y-8">

    <!-- COVER PHOTO SECTION -->
    <div>
        <h2 class="text-xl font-semibold mb-3">Cover Photo</h2>

        <?php if ($room->cover): ?>
            <div class="w-40 h-40 relative group">
                <img src="_actions/uploads/rooms/<?php echo $room->cover; ?>"
                     class="w-full h-full object-cover rounded-xl shadow-md border" />

                <!-- Delete checkbox -->
                <label class="absolute top-2 right-2 bg-white bg-opacity-80 px-2 py-1 rounded-md text-sm cursor-pointer shadow-sm">
                    <input type="checkbox" name="delete_cover" value="1" class="mr-1">
                    Delete
                </label>
            </div>
        <?php else: ?>
            <p class="text-gray-500 italic">No cover photo uploaded</p>
        <?php endif; ?>

        <!-- Replace Cover -->
        <div class="mt-4">
            <label class="block font-medium mb-1">Upload New Cover Photo</label>
            <input type="file" name="new_cover"
                   accept="image/*"
                   class="border border-gray-300 rounded-lg p-2 w-full cursor-pointer file:bg-indigo-600 file:text-white file:px-4 file:py-2 file:rounded-lg">
        </div>
    </div>


    <!-- GALLERY PHOTOS SECTION -->
    <div>
        <h2 class="text-xl font-semibold mb-3">Gallery Photos</h2>

        <?php if (count($gallery_image) > 0): ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            <?php foreach ($gallery_image as $gallery): ?>
                <div class="relative group">
                    <img src="_actions/uploads/rooms/<?php echo $gallery->photo_url; ?>"
                         class="w-full h-32 object-cover rounded-lg shadow-md border" />

                    <!-- Delete Checkbox -->
                    <label class="absolute top-2 right-2 bg-white bg-opacity-80 px-2 py-1 rounded-md text-sm cursor-pointer shadow-sm hidden group-hover:block">
                        <input type="checkbox" name="delete_gallery[]" value="<?php echo $gallery->photo_id; ?>" class="mr-1">
                        Delete
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <p class="text-gray-500 italic">No gallery photos uploaded</p>
        <?php endif; ?>

        <!-- Upload New Gallery -->
        <div class="mt-4">
            <label class="block font-medium mb-1">Upload New Gallery Photos</label>
            <input type="file" name="new_gallery[]" multiple accept="image/*"
                   class="border border-gray-300 rounded-lg p-2 w-full cursor-pointer file:bg-indigo-600 file:text-white file:px-4 file:py-2 file:rounded-lg">
        </div>
    </div>

</div>

<button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg shadow hover:bg-indigo-700">
    Save Changes
</button>

        </form>
        

      </main>
    </div>
  </div>


  <script>
  const form = document.getElementById("mySearchForm");
  const input = document.getElementById("mySearchInput");

  input.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
      event.preventDefault(); /
      form.submit(); // triggers form submission
    }
  });

  
</script>

</body>
</html>
