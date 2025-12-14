<?php
    
    include("vendor/autoload.php");

//     error_reporting(E_ALL);
// ini_set('display_errors', 1);

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\GuestsTable;

    try {
       $user = Auth::check();
       $mguests = [];

       $delete_access = false;
       $create_access = false;
       $update_access = false;

        if(Auth::checkReadAccess('guests')) {

          $access_list = Auth::getAccessList('guests');

          if($access_list->page_create == 1) {
            $create_access = true;
          }

          if($access_list->page_update == 1) {
            $update_access = true;
          }

          if($access_list->page_delete == 1) {
            $delete_access = true;
          }

          $table = new GuestsTable(new MySQL);

          $records_per_page = 15;
          $pagenumber = 1;

          $total_records = $table->getTotalRecord();
          $total_pages = ceil($total_records / $records_per_page);

          if(isset($_GET['pagenumber'])) {
            $pagenumber = $_GET['pagenumber'];
          }

          if(isset($_GET['search']) && !empty($_GET['search'])) {
              $searchTerm =  $_GET['search'] ;
              $mguests = $table->findByName($searchTerm, $pagenumber);
          } else {  
            $mguests = $table->getByPage($pagenumber);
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

  <guest rel="stylesheet" href="style/index.css" /> 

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
            <form action="guests.php" id="mySearchForm" method="GET" class="mb-4">
              <input type="text" id="mySearchInput" name="search" value="<?php if(isset($searchTerm)) { echo $searchTerm; } ?>" placeholder="Search..." class=" bg-gray-700 h-full text-gray-200 border border-gray-600 px-3 py-1 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-500" />
            </form>
        </div>

        <div class="flex-2 space-x-3 justify-end">
            <a  href="guests.php"  class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List All
            </a>

            <?php if($create_access) { ?>
            <a href="guestform.php?page=guests" class="border border-gray-500 text-gray-300 px-4 py-2 rounded-lg hover:bg-gray-800 hover:border-indigo-500 hover:text-indigo-400 transition">
                <i class="fa-solid fa-plus"></i> New
            </a>
            <?php } ?>
        </div>
       
      </div>

      <?php if (isset($_GET['success']) && $_GET['success'] == 'guestdeleted'): ?>
        <div class="bg-green-500 text-white px-4 py-2 rounded mb-4">
          guests deleted successfully.
        </div>
      <?php elseif (isset($_GET['error']) && $_GET['error'] == 'guestdelete'): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          Error deleting guests. Please try again.
        </div>
      <?php elseif (isset($_GET['error'])): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          An unexpected error occurred. Please try again.
        </div>
      <?php endif; ?>
        
        <!-- Table -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6">
          <h3 class="text-lg font-semibold mb-4 text-white">
            Guest List 
           <span class="inline-block bg-yellow-500 text-white text-xs px-3 py-1 rounded-full">
            Total: <?php echo $total_records; ?>
            </span>
          </h3>
          <table class="w-full text-left text-gray-300">
            <thead class="bg-gray-700 text-sm uppercase">
              <tr>
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Fullname</th>
                <th class="px-4 py-2">id</th>
                <th class="px-4 py-2">Gender</th>
                <th class="px-4 py-2">phone / email</th>
                <th class="px-4 py-2">Active Status</th>
              </tr>
            </thead>
            <tbody>
             <?php foreach($mguests as $guest): ?>
              <tr class="border-t border-gray-700">
               <td class="px-4 py-2"><?php echo $guest->guest_id; ?></td>
                <td class="px-4 py-2"><?php echo $guest->full_name; ?></td>
                <td class="px-4 py-2"><?php echo $guest->id_type; ?><br/>
                  <?php echo $guest->id_number; ?>
                </td>
                <td class="px-4 py-2"><?php echo $guest->gender; ?></td>
                <td class="px-4 py-2"><?php echo $guest->phone_number; ?><br/><?php echo $guest->email; ?></td>

                <?php if ($guest->active_status == 1): ?>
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
                <td>
                   <?php if($update_access) { ?>
                  <a href="guestedit.php?id=<?php echo $guest->guest_id; ?>" class="text-yellow-400 hover:underline">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                  </a>
                  <?php } ?>

                  <?php if($delete_access) { ?>
                  <?php if ($guest->active_status == 1): ?>
                  <form action="_actions/guestdelete.php" method="POST" class="inline">
                    <input type="hidden" name="guest-id" value="<?php echo $guest->guest_id; ?>">
                    <button type="submit" class="text-red-500 hover:underline ml-4" onclick="return confirm('Are you sure you want to delete this guest?');">
                      <i class="fa-solid fa-trash"></i> Delete
                    </button>
                  </form>
                  <?php endif; ?>
                  <?php } ?>
                 
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

           <div class="flex justify-end mt-8 border-t pt-4">
            <?php for($i = 1; $i <= $total_pages; $i++) { ?> 
                <?php if(isset($_GET['search'])) { ?>
                <a href="guests.php?search=<?php echo $_GET['search']; ?>&pagenumber=<?php echo $i; ?>" class="px-5 py-2 <?php if($_GET['pagenumber'] == $i) {  echo 'bg-yellow-300';  } else { echo 'bg-yellow-600'; } ?> rounded-lg text-gray-900 hover:bg-yellow-400 mr-2"><?php echo $i; ?></a>
                <?php } else { ?>
                <a href="guests.php?pagenumber=<?php echo $i; ?>" class="px-5 py-2 <?php if($_GET['pagenumber'] == $i) {  echo 'bg-yellow-300';  } else { echo 'bg-yellow-600'; } ?> rounded-lg text-gray-900 hover:bg-yellow-400 mr-2"><?php echo $i; ?></a>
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
