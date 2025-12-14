<?php
    
    include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\LinksTable;

    try {

       $user = Auth::check();
       $mlinks = [];

       $delete_access = false;
       $create_access = false;
       $update_access = false;

       if(Auth::checkReadAccess('links')) {

        $access_list = Auth::getAccessList('links');

        if($access_list->page_create == 1) {
          $create_access = true;
        }

        if($access_list->page_update == 1) {
          $update_access = true;
        }

        if($access_list->page_delete == 1) {
          $delete_access = true;
        }
        

        $table = new LinksTable(new MySQL);
        if(isset($_GET['search']) && !empty($_GET['search'])) {
            $searchTerm = "" . $_GET['search'] . "";
            $mlinks = $table->find($searchTerm);
        } else {  
          $mlinks = $table->allByActive();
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
        <div class="flex-1 h-full items-center">
            <form action="links.php" id="mySearchForm" method="GET" class="mb-4">
            <input type="text" id="mySearchInput" name="search" value="<?php if(isset($searchTerm)) { echo $searchTerm; } ?>" placeholder="Search..." class=" bg-gray-700 h-full text-gray-200 border border-gray-600 px-3 py-1 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-500" />
            </form>
        </div>

        <div class="flex-2 space-x-3 justify-end">
            <a  href="links.php"  class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List All
            </a>

             <?php if($create_access) { ?>
            <a href="linkform.php" class="border border-gray-500 text-gray-300 px-4 py-2 rounded-lg hover:bg-gray-800 hover:border-indigo-500 hover:text-indigo-400 transition">
                <i class="fa-solid fa-plus"></i> New
            </a>
            <?php } ?>
        </div>
       
      </div>

      <?php if (isset($_GET['success']) && $_GET['success'] == 'linkdeleted'): ?>
        <div class="bg-green-500 text-white px-4 py-2 rounded mb-4">
          Link deleted successfully.
        </div>
      <?php elseif (isset($_GET['error']) && $_GET['error'] == 'linkdelete'): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          Error deleting link. Please try again.
        </div>
      <?php elseif (isset($_GET['error'])): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          An unexpected error occurred. Please try again.
        </div>
      <?php endif; ?>
        
        <!-- Table -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6">
          <h3 class="text-lg font-semibold mb-4 text-white">
            Link List 
           <span class="inline-block bg-yellow-500 text-white text-xs px-3 py-1 rounded-full">
            Total: <?php echo count($mlinks); ?>
            </span>
          </h3>
          <table class="w-full text-left text-gray-300">
            <thead class="bg-gray-700 text-sm uppercase">
              <tr>
                <th class="px-4 py-2">Font Icon</th>
                <th class="px-4 py-2">Name</th>
                <th class="px-4 py-2">Page URL</th>
                <th class="px-4 py-2">Active Status</th>
              </tr>
            </thead>
            <tbody>
             <?php foreach($mlinks as $link): ?>
              <tr class="border-t border-gray-700">
                <td class="px-4 py-2"><i class="<?php echo $link->font_icon; ?>"></i></td>
                <td class="px-4 py-2"><?php echo $link->name; ?></td>
                <td class="px-4 py-2"><?php echo $link->link_url; ?></td>
                <?php if ($link->active_status == 1): ?>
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
                  <a href="linkedit.php?id=<?php echo $link->link_id; ?>" class="text-yellow-400 hover:underline">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                  </a>
                  <?php } ?>

                  <?php if($delete_access) { ?>
                  <?php if ($link->active_status == 1): ?>
                  <form action="_actions/linkdelete.php" method="POST" class="inline">
                    <input type="hidden" name="link-id" value="<?php echo $link->link_id; ?>">
                    <button type="submit" class="text-red-500 hover:underline ml-4" onclick="return confirm('Are you sure you want to delete this link?');">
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
