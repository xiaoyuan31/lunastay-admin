<?php
    
    include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\RoomsTable;
    use Libs\Database\RoomTypesTable;

//     ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

    try {
       $user = Auth::check();
       $mrooms = [];

       $delete_access = false;
       $create_access = false;
       $update_access = false;

        if(Auth::checkReadAccess('rooms')) {

          $roomtypeTable = new RoomTypesTable(new MySQL);
          $mroomtype = $roomtypeTable->allbyactive();

          $access_list = Auth::getAccessList('rooms');

          if($access_list->page_create == 1) {
            $create_access = true;
          }

          if($access_list->page_update == 1) {
            $update_access = true;
          }

          if($access_list->page_delete == 1) {
            $delete_access = true;
          }

          $table = new RoomsTable(new MySQL);

          $records_per_page = 15;
          $pagenumber = 1;

          $total_records = $table->getTotalRecord();
          $total_pages = ceil($total_records / $records_per_page);


          $roomType = $_GET['room_type'] ?? 0;

          if(isset($_GET['pagenumber'])) {
            $pagenumber = $_GET['pagenumber'];
          }
          

          if(isset($_GET['search']) && !empty($_GET['search'])) {
              $searchTerm =  $_GET['search'];
              $mrooms = $table->findRoom($searchTerm, 1);
            foreach($mrooms as $r) {
              $r->cover = $table->getCoverImage($r->room_id);
            }
          } else if($roomType != 0) {
            $mrooms = $table->getByRoomTypeAndPage($roomType, $pagenumber);
            foreach($mrooms as $r) {
              $r->cover = $table->getCoverImage($r->room_id);
            }
          }
          else {  
            $mrooms = $table->getByPage($pagenumber);
            foreach($mrooms as $r) {
              $r->cover = $table->getCoverImage($r->room_id);
            }
          }

         // print_r($mrooms);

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
        <div class="flex-1 h-full items-center">
            <form action="rooms.php" id="mySearchForm" method="GET" class="mb-4">
              <input type="text" id="mySearchInput" name="search" value="<?php if(isset($searchTerm)) { echo $searchTerm; } ?>" placeholder="Search..." class=" bg-gray-700 h-full text-gray-200 border border-gray-600 px-3 py-1 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-500" />
            </form>
        </div>

         <div>
          <form action="rooms.php" method="GET">
                <select onchange="this.form.submit()"  name="room_type" id="room_type" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500">
                <option value="0" >-- Select Room Type --</option>  
                <?php foreach($mroomtype as $roomtype): ?>  
                  <option <?php if($roomType == $roomtype->id) { echo 'selected'; } ?> value="<?php echo $roomtype->id; ?>"><?php echo $roomtype->name; ?></option>
                  <?php endforeach ?>
                </select>
          </form>
            </div>

        <div class="flex-2 space-x-3 justify-end">
            <a  href="rooms.php"  class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List All
            </a>

            <?php if($create_access) { ?>
            <a href="roomform.php?page=Room" class="border border-gray-500 text-gray-300 px-4 py-2 rounded-lg hover:bg-gray-800 hover:border-indigo-500 hover:text-indigo-400 transition">
                <i class="fa-solid fa-plus"></i> New
            </a>
            <?php } ?>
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
        
        <!-- Table -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6">
          <h3 class="text-lg font-semibold mb-4 text-white">
            Room List 
           <span class="inline-block bg-yellow-500 text-white text-xs px-3 py-1 rounded-full">
            Total: <?php echo $total_records; ?>
            </span>
          </h3>
          
    <?php foreach ($mrooms as $room): ?>

      <div class="bg-slate-900 mb-5 rounded-xl p-5 shadow hover:shadow-lg transition text-gray-200 w-full">

      <img src="_actions/uploads/rooms/<?php echo $room->cover; ?>"
     class="w-20 h-20 rounded-xl object-cover border border-gray-300 shadow-sm bg-gray-100" />


    <!-- Header: Room Number + Status -->
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-xl font-bold">Room <?php echo $room->room_number; ?></h2>

        <!-- Status badge -->
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-status_<?php echo $room->room_status; ?>/20 text-status_<?php echo $room->room_status; ?>">
            <?php echo $room->room_status; ?>
        </span>
    </div>

    <!-- Room Type -->
    <p class="text-sm text-gray-400"><?php echo $room->room_type; ?></p>

    <!-- Description -->
    <p class="mt-3 text-gray-300">
        <?php echo $room->description; ?>
    </p>

    <!-- Meta info -->
    <div class="grid grid-cols-2 gap-3 mt-4 text-sm">
        <div class="flex items-center gap-2">
            <span class="text-gray-400">Bed:</span>
            <span class="font-medium text-gray-200"><?php echo $room->bed_type; ?></span>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-gray-400">Guests:</span>
            <span class="font-medium text-gray-200"><?php echo $room->max_guests; ?></span>
        </div>
    </div>

    <!-- Amenities -->
    <p class="text-xs text-gray-400 mt-3">
        <?php echo str_replace(","," * ",$room->amenities); ?>
    </p>

    <p class="text-xs text-gray-400 mt-3"> Size : <?php echo $room->size_sqft; ?></p>

    <!-- Price + Button -->
    <div class="flex items-center justify-between mt-5">
        <span class="text-lg font-semibold">
          $ <?php echo $room->base_price; ?> 
            <span class="text-sm text-gray-400">/ night</span>
        </span>


         <?php if ($room->active_status == 1): ?>
                <td class="px-4 py-2 text-green-400 font-medium">
                  <span class="inline-block bg-green-500 text-white text-xs px-3 py-1 rounded-full">
                    Active
                  </span>
                </td>
                <?php else: ?>
                <td class="px-4 py-2 text-red-400 font-medium">
                  <span class="inline-block bg-red-500 text-white text-xs px-3 py-1 rounded-full">
                    InActive
                  </span>
                </td>
                <?php endif; ?>

        
                
    </div>

    <div class="flex mt-5">

                <?php if($update_access) { ?>
                  <a href="roomphoto.php?id=<?php echo $room->room_id; ?>" class="text-yellow-400 hover:underline ml-auto me-2">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Photo
                  </a>
                  <?php } ?>

                  <?php if($update_access) { ?>
                  <a href="roomedit.php?id=<?php echo $room->room_id; ?>" class="text-yellow-400 hover:underline ml-auto me-2">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                  </a>
                  <?php } ?>

                  <?php if($delete_access) { ?>
                  <?php if ($room->active_status == 1): ?>
                  <form action="_actions/roomdelete.php" method="POST" class="inline">
                    <input type="hidden" name="id" value="<?php echo $room->room_id; ?>">
                    <button type="submit" class="text-red-500 hover:underline ml-4" onclick="return confirm('Are you sure you want to delete this role?');">
                      <i class="fa-solid fa-trash"></i> Delete
                    </button>
                  </form>
                  <?php endif; ?>
                  <?php } ?>
    </div>

</div>

    <?php endforeach; ?>
            

           <div class="flex justify-end mt-8 border-t pt-4">
            <?php for($i = 1; $i <= $total_pages; $i++) { ?> 
                <?php if(isset($_GET['search'])) { ?>
                <a href="rooms.php?search=<?php echo $_GET['search']; ?>&pagenumber=<?php echo $i; ?>" class="px-5 py-2 <?php if($_GET['pagenumber'] == $i) {  echo 'bg-yellow-300';  } else { echo 'bg-yellow-600'; } ?> rounded-lg text-gray-900 hover:bg-yellow-400 mr-2"><?php echo $i; ?></a>
                <?php } else { ?>
                <a href="rooms.php?pagenumber=<?php echo $i; ?>" class="px-5 py-2 <?php if($_GET['pagenumber'] == $i) {  echo 'bg-yellow-300';  } else { echo 'bg-yellow-600'; } ?> rounded-lg text-gray-900 hover:bg-yellow-400 mr-2"><?php echo $i; ?></a>
                <?php } ?>
            <?php } ?>
          </div>
        </div>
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
