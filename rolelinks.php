<?php
    
    include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\RolesTable;
    use Libs\Database\LinksTable;
    use Libs\Database\RoleLinksTable;

    try {
       $user = Auth::check();

      Auth::checkCreateAccess('rolelinks');


       $mroles = [];
       $mlinks = [];
       $selectedRoleID = 1;
       $mRolesLinks = [];  // Default role ID
       $roleLinkTable = new RoleLinksTable(new MySQL);

      $roleTable = new RolesTable(new MySQL);
      $mroles = $roleTable->allByActive();

      $linkTable = new LinksTable(new MySQL);
      $roleTableLinks = $linkTable->allByActive();

      if(isset($_GET['role_id']) && !empty($_GET['role_id'])) {
          $selectedRoleID = (int)$_GET['role_id'];         
      } 


   




       $mRolesLinks = $roleLinkTable->findByRoleId($selectedRoleID);
      
     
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


      <?php 

         if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">role links created successfully.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An error occurred while creating the role links.</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }

      ?>
        
      <div>
        <h1 class="text-2xl font-bold mb-4">Roles Management</h1>
        <p class="text-gray-400">Manage user roles and their permissions within the LunaStay Admin panel.</p>



        <form>
            <div class="mb-4">
                <label for="role-select" class="block mb-2">Select Role:</label>
                <select id="role-select" name="role_id" onchange="this.form.submit()" class="bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg w-100 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <?php foreach ($mroles as $role): ?>
                        <option value="<?php echo $role->role_id; ?>" <?php if ($role->role_id == $selectedRoleID) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($role->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

             <div class="text-right">
              All Check 
             <label class="relative inline-flex items-center cursor-pointer">
                <input onchange="this.form.submit()" type="checkbox" <?php if(isset($_GET['checkall']) && $_GET['checkall'] == 'on'){ echo 'checked'; } ?> name="checkall" class="sr-only peer">
                <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
             </label>
           </div>
        </form>
      </div>

      <div class="overflow-x-auto">
        <form action="_actions/rolelinkscreate.php" method="POST">
        
          <input type="hidden" name="role-id" value="<?php echo $selectedRoleID; ?>" />

          <table class="min-w-full bg-gray-800 rounded-lg">
            <thead>
              <tr>
                <th class="px-6 py-3 border-b border-gray-700 text-left text-sm font-semibold text-gray-300">Link Name</th>
                <th class="px-6 py-3 border-b border-gray-700 text-left text-sm font-semibold text-gray-300">Create</th>
                <th class="px-6 py-3 border-b border-gray-700 text-left text-sm font-semibold text-gray-300">Read</th>
                <th class="px-6 py-3 border-b border-gray-700 text-left text-sm font-semibold text-gray-300">Update</th>
                <th class="px-6 py-3 border-b border-gray-700 text-left text-sm font-semibold text-gray-300">Delete</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($roleTableLinks as $link): ?>
                <tr class="hover:bg-gray-700">
                  <td class="px-6 py-4 border-b border-gray-700 text-sm text-gray-200"><?php echo htmlspecialchars($link->name); ?></td>
                  <td class="px-6 py-4 border-b border-gray-700 text-sm text-gray-200">
                  
                  <label class="relative inline-flex items-center cursor-pointer">
                      <input type="checkbox" <?php foreach($mRolesLinks as $rolelink) { 
                        if($link->link_id == $rolelink->link_id ) { 
                            if($rolelink->page_create == 1) { echo 'checked'; }
                       } } ?>  <?php if(isset($_GET['checkall']) && $_GET['checkall'] == 'on'){ echo 'checked'; } ?> id="active-status" name="<?php echo $link->link_id; ?>-page-create-checkbox" class="sr-only peer">
                      <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                      <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                  </label>

                  </td>
                  <td class="px-6 py-4 border-b border-gray-700 text-sm text-gray-200">
                    
                      <label class="relative inline-flex items-center cursor-pointer">
                          <input type="checkbox" <?php foreach($mRolesLinks as $rolelink) { 
                        if($link->link_id == $rolelink->link_id ) { 
                            if($rolelink->page_read == 1) { echo 'checked'; }
                       } } ?> <?php if(isset($_GET['checkall']) && $_GET['checkall'] == 'on'){ echo 'checked'; } ?> id="active-status" name="<?php echo $link->link_id; ?>-page-read-checkbox" class="sr-only peer">
                          <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                          <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                      </label>

                  </td>
                  <td class="px-6 py-4 border-b border-gray-700 text-sm text-gray-200">
                  
                      <label class="relative inline-flex items-center cursor-pointer">
                          <input type="checkbox" <?php foreach($mRolesLinks as $rolelink) { 
                        if($link->link_id == $rolelink->link_id ) { 
                            if($rolelink->page_update == 1) { echo 'checked'; }
                       } } ?> <?php if(isset($_GET['checkall']) && $_GET['checkall'] == 'on'){ echo 'checked'; } ?> id="active-status" name="<?php echo $link->link_id; ?>-page-update-checkbox" class="sr-only peer">
                          <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                          <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                      </label>

                  </td>
                  <td class="px-6 py-4 border-b border-gray-700 text-sm text-gray-200">
                  
                  <label class="relative inline-flex items-center cursor-pointer">
                          <input type="checkbox" <?php foreach($mRolesLinks as $rolelink) { 
                        if($link->link_id == $rolelink->link_id ) { 
                            if($rolelink->page_delete == 1) { echo 'checked'; }
                       } } ?> <?php if(isset($_GET['checkall']) && $_GET['checkall'] == 'on'){ echo 'checked'; } ?> id="active-status" name="<?php echo $link->link_id; ?>-page-delete-checkbox" class="sr-only peer">
                          <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                          <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                      </label>

                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        
          <div class="text-right mt-5">
            <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
              <i class="fa-solid fa-plus"></i> Save
            </button>
          </div>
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
