<?php
    
    include("vendor/autoload.php");

    // error_reporting(E_ALL);
    // ini_set('display_errors', 1);

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\UserLogTable;
    use PDO;
    use PDOException;
    use Helpers\HTTP;

    try {
       $user = Auth::check();

       $my_role_link = Auth::getRoleLinks();
       
       if(Auth::checkReadAccess('userlog')) {
       
          $table = new UserLogTable(new MySQL);
          $muserlog = [];

          $records_per_page = 15;
          $pagenumber = 1;

          $total_records = $table->getTotalRecord();
          $total_pages = ceil($total_records / $records_per_page);

          if(isset($_GET['pagenumber'])) {
            $pagenumber = $_GET['pagenumber'];
          }

          if(isset($_GET['search'])) {
            $muserlog = $table->getBySearchPage($_GET['search'],$pagenumber);
          } else {
            $muserlog = $table->getByPage($pagenumber);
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
    function showpopup(logid) {
    //alert(logid);
    document.getElementById('popup-'+logid).classList.remove('hidden');
    }

    function closepopup(logid) {
        document.getElementById('popup-'+logid).classList.add('hidden');
    }
    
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
            <form action="userlog.php" id="mySearchForm" method="GET" class="mb-4">
              <input type="text" id="mySearchInput" name="search" value="<?php if(isset($searchTerm)) { echo $searchTerm; } ?>" placeholder="Search..." class=" bg-gray-700 h-full text-gray-200 border border-gray-600 px-3 py-1 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-500" />
            </form>
        </div>

        <div class="flex-2 space-x-3 justify-end">
            <a  href="userlog.php"  class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List All
            </a>

        </div>
       
      </div>

      <?php if (isset($_GET['success']) && $_GET['success'] == 'userlogdeleted'): ?>
        <div class="bg-green-500 text-white px-4 py-2 rounded mb-4">
          userlogs deleted successfully.
        </div>
      <?php elseif (isset($_GET['error']) && $_GET['error'] == 'userlogdelete'): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          Error deleting userlogs. Please try again.
        </div>
      <?php elseif (isset($_GET['error'])): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          An unexpected error occurred. Please try again.
        </div>
      <?php endif; ?>
        
        <!-- Table -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6">
          <h3 class="text-lg font-semibold mb-4 text-white">
            userlog List 
           <span class="inline-block bg-yellow-500 text-white text-xs px-3 py-1 rounded-full">
            Total: <?php echo $total_records; ?>
            </span>
          </h3>
          <table class="w-full text-left text-gray-300">
            <thead class="bg-gray-700 text-sm uppercase">
              <tr>
                <th class="px-4 py-2">Log ID</th>
                <th class="px-4 py-2">Staff ID</th>
                <th class="px-4 py-2">Action</th>
                <th class="px-4 py-2">Entity</th>
                <th class="px-4 py-2">Entity ID</th>
              </tr>
            </thead>
            <tbody>
             <?php foreach($muserlog as $userlog): ?>
              <tr class="border-t border-gray-700">
               <td class="px-4 py-2"><?php echo $userlog->log_id; ?></td>
                <td class="px-4 py-2"><?php echo $userlog->user_id; ?></td>
                <td class="px-4 py-2"><?php echo $userlog->action; ?></td>
                <td class="px-4 py-2"><?php echo $userlog->entity; ?></td>
                <td class="px-4 py-2"><?php echo $userlog->entity_id; ?></td>
               
                
                <td>
                  <button onclick="showpopup(<?php echo $userlog->log_id; ?>)" class="text-yellow-400 hover:text-green-400 me-2">
                    <i class="fa-solid fa-pen-to-square"></i> View Detail
                 </button>  

                   <!-- Popup -->
                    <div id="popup-<?php echo $userlog->log_id; ?>" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-gray-900 rounded-2xl shadow-2xl w-11/12 max-w-5xl p-8 transition-all duration-300">
                        <div class="flex justify-between items-center border-b pb-4 mb-6">
                            <h2 class="text-2xl font-semibold text-yellow-900">Detail #<?php echo $userlog->log_id; ?></h2>
                            <button onclick="closepopup(<?php echo $userlog->log_id; ?>)" class="text-white-500 hover:text-red-500 text-xl font-bold">&times;</button>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                            <h3 class="text-lg font-medium mb-2 text-blue-600">Old Data</h3>
                            <pre class="bg-gray-900 text-gray-100 p-4 rounded-lg whitespace-pre-wrap break-words">
                            <code class="text-white-600 font-mono text-sm">
                                <?php echo $userlog->old_data; ?>
                            </code>
                            </pre>
                            </div>
                            <div>
                            <h3 class="text-lg font-medium mb-2 text-green-600">New Data</h3>
                             <pre class="bg-gray-900 text-gray-100 p-4 rounded-lg whitespace-pre-wrap break-words">
                            <code class="text-white-600 font-mono text-sm">
                                <?php echo $userlog->new_data; ?>
                            </code>
                            </pre>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Created at</h3>
                                <p class="text-white-600">
                                    <?php echo $userlog->created_at; ?>
                                </p>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">User agent</h3>
                                <p class="text-white-600">
                                    <?php echo $userlog->user_agent; ?>
                                </p>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Accessed By</h3>
                                <p class="text-white-600">
                                    #<?php echo $userlog->user_id; ?>
                                    <br/>
                                    <?php echo $userlog->fullname; ?>
                                </p>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Role</h3>
                                <p class="text-white-600">
                                    <?php echo $userlog->role_name; ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex justify-end mt-8 border-t pt-4">
                            <button onclick="closepopup(<?php echo $userlog->log_id; ?>)" class="px-5 py-2 bg-red-300 rounded-lg hover:bg-red-400 mr-2">Close</button>
                            <button onclick="closepopup(<?php echo $userlog->log_id; ?>)" class="px-5 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">Confirm</button>
                        </div>
                        </div>
                    </div>

                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <div class="flex justify-end mt-8 border-t pt-4">
            <?php for($i = 1; $i <= $total_pages; $i++) { ?> 
                <?php if(isset($_GET['search'])) { ?>
                <a href="userlog.php?search=<?php echo $_GET['search']; ?>&pagenumber=<?php echo $i; ?>" class="px-5 py-2 <?php if($_GET['pagenumber'] == $i) {  echo 'bg-yellow-300';  } else { echo 'bg-yellow-600'; } ?> rounded-lg text-gray-900 hover:bg-yellow-400 mr-2"><?php echo $i; ?></a>
                <?php } else { ?>
                <a href="userlog.php?pagenumber=<?php echo $i; ?>" class="px-5 py-2 <?php if($_GET['pagenumber'] == $i) {  echo 'bg-yellow-300';  } else { echo 'bg-yellow-600'; } ?> rounded-lg text-gray-900 hover:bg-yellow-400 mr-2"><?php echo $i; ?></a>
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
