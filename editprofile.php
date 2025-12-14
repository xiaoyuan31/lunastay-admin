<?php 

    include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\StaffsTable;
    use Libs\Database\RolesTable;
    use Libs\Database\LinksTable;
    use Libs\Database\RoleLinksTable;

   $user = Auth::check();

   $table = new StaffsTable(new MySQL);
   $user = $table->findByID($user->staff_id);

?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LunaStay Admin | Profile</title>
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
         <h1> <?php echo 'StaffID #'.sprintf('%05d', $user->staff_id); ?> </h1>
      </div>

      <?php 
        if(isset($_GET['exists'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">User with account name or email already exists.</div>';
        }

        if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">saved successfully.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An error occurred while saving the info.</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later</div>';
             echo  $_GET['msg'];
        }
      ?>

        <!-- Form -->

        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6 max-w-3xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Profile</h3>
          <form action="_actions/updateprofile.php" method="POST" class="space-y-4">
            <div>
              <label for="fullname" class="block text-gray-300 mb-1">Name</label>
              <input type="text" id="fullname" name="fullname" value="<?= $user->fullname ?>" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
             <div>
              <label for="email" class="block text-gray-300 mb-1">Email</label>
              <input type="email" id="email" name="email" value="<?= $user->email ?>" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <div>
              <label for="username" class="block text-gray-300 mb-1">Username</label>
              <input type="text" id="username" name="username" value="<?= $user->username ?>" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
             <div>
              <label for="bio" class="block text-gray-300 mb-1">Bio</label>
              <input type="text" id="bio" name="bio" value="<?= $user->bio ?>" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <div class="text-right">
              <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                <i class="fa-solid fa-plus"></i> Save
              </button>
            </div>
          </form>
        </div>
      </main>
    </div>
  </div>
</body>
</html>
