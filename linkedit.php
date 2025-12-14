<?php 

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

    include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\LinksTable;

    try {
       $user = Auth::check();

       $selectedLink = null;

       if(Auth::checkUpdateAccess('links') == true) {

          if(isset($_GET['id'])) {
              $linkId = $_GET['id'];
              $table = new LinksTable(new MySQL);
              $res = $table->findById($linkId);

              // if method returns an array, pick first item; if returns object, keep it
              if (is_array($res) && count($res) > 0) {
                  $selectedLink = $res[0];
              } elseif (is_object($res)) {
                  $selectedLink = $res;
              } else {
                  throw new Exception("Link not found.");
              }

              
          } else {
              throw new Exception("Link ID is required.");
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
        <div class="flex-2 space-x-3 justify-end">
            <a href="links.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List 
            </a>
        </div>
      </div>

      <?php 
        if(isset($_GET['success']) && $_GET['success'] == 'link-updated') {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">Link updated successfully.</div>';
        }

        if(isset($_GET['error']) && $_GET['error'] == 'missingfields') {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">Please fill in all required fields.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An error occurred while updating the link.</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }
      ?>

        <!-- Form -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6 max-w-3xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Edit Link</h3>
          <form action="_actions/linkupdate.php" method="POST" class="space-y-4">
            <div>
              <input type="hidden" name="link_id" id="link_id" value="<?php echo htmlspecialchars($selectedLink->link_id); ?>" />
            </div>
            <div>
              <label for="name" class="block text-gray-300 mb-1">Link Name</label>
              <input type="text" id="name" value="<?php echo $selectedLink->name;  ?>" name="name" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
             <div>
              <label for="font_icon" class="block text-gray-300 mb-1">Font Icon</label>
              <input type="text" id="font_icon" value="<?php echo $selectedLink->font_icon;  ?>" name="font_icon" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <div>
               <label for="link_url" class="block text-gray-300 mb-1">Link URL</label>
               <input type="text" id="link_url" name="link_url" value="<?php echo htmlspecialchars($selectedLink->link_url); ?>" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox"  id="active_status" name="active_status" <?php if($selectedLink->active_status == '1') { echo 'checked'; } ?> class="sr-only peer">
                <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                <span class="ml-3 text-gray-300">Status</span>
            </label>
            </div>
            <div class="text-right">
              <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                <i class="fa-solid fa-magic"></i> Update Link
              </button>
            </div>
          </form>
        </div>
       
       
      </main>
    </div>
  </div>
</body>
</html>
