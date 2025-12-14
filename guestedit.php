<?php 
   include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\RolesTable;
    use Libs\Database\GuestsTable;

    try {
       $user = Auth::check();

    if(Auth::checkUpdateAccess('guests') == true) {

      $guestTable = new GuestsTable(new MySQL);
      $selectedGuest = null;

      if(isset($_GET['id'])) {
        $selectedGuest = $guestTable->findByID($_GET['id']);
       // $selectedGuest = $guests[0];
      } else {
         throw new Exception("Guest ID is required.");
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

  <Booking rel="stylesheet" href="style/index.css" /> 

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
            <a href="guests.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List 
            </a>
        </div>
      </div>

      <?php 
        if(isset($_GET['exists'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">Guest already exists.</div>';
        }

        if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">Guest created successfully.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An error occurred while creating the Guest.</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }
      ?>

        <!-- Form -->
        <div class="bg-gray-900 rounded-2xl shadow border border-gray-700 p-6 max-w-3xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Edit Guest</h3>
        
         <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-2xl shadow-xl text-gray-200">
            <h2 class="text-2xl font-semibold border-b border-gray-700 pb-3 mb-6">
                Guest Edition #<?php echo $selectedGuest->guest_id; ?>
            </h2>

    <form class="space-y-6" method="POST" action="_actions/guestupdate.php">

        <input type="hidden" id="guest_id" name="guest_id" value="<?php echo $selectedGuest->guest_id; ?>" />
        <!-- Full Name -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Full Name</label>
                <input type="text" name="full_name" value="<?php  echo $selectedGuest->full_name; ?>"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 placeholder-gray-500 
                        focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Enter full name">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Email</label>
                <input type="email" name="email" value="<?php  echo $selectedGuest->email; ?>"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 placeholder-gray-500 
                        focus:ring-2 focus:ring-blue-500"
                    placeholder="example@gmail.com">
            </div>

            <!-- Phone Number -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Phone Number</label>
                <input type="text" name="phone_number" value="<?php  echo $selectedGuest->phone_number; ?>"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 placeholder-gray-500 
                        focus:ring-2 focus:ring-blue-500"
                    placeholder="+95 9 123 456 789">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Password</label>
                <input type="password" name="password" 
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 placeholder-gray-500 
                        focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter password">
            </div>

            <!-- Gender -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Gender</label>
                <select name="gender" 
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 focus:ring-2 focus:ring-blue-500">
                    <option value="">Select gender</option>
                    <option value="male" <?php if($selectedGuest->gender == 'male') { echo 'selected'; }  ?>  class="bg-gray-900">Male</option>
                    <option value="female"  <?php if($selectedGuest->gender == 'female') { echo 'selected'; }  ?> class="bg-gray-900">Female</option>
                    <option value="other"  <?php if($selectedGuest->gender == 'other') { echo 'selected'; }  ?> class="bg-gray-900">Other</option>
                </select>
            </div>

            <!-- ID Type -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">ID Type</label>
                <select name="id_type" 
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 focus:ring-2 focus:ring-blue-500">
                    <option value="">Select ID Type</option>
                    <option value="passport" class="bg-gray-900"  <?php if($selectedGuest->id_type == 'passport') { echo 'selected'; }  ?> >Passport</option>
                    <option value="national_id" class="bg-gray-900" <?php if($selectedGuest->id_type == 'national_id') { echo 'selected'; }  ?> >National ID</option>
                    <option value="driver_license" class="bg-gray-900" <?php if($selectedGuest->id_type == 'driver_license') { echo 'selected'; }  ?> >Driver License</option>
                </select>
            </div>

            <!-- ID Number -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">ID Number</label>
                <input type="text" name="id_number" value="<?php  echo $selectedGuest->id_number; ?>"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 placeholder-gray-500 
                        focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter ID number">
            </div>

            <!-- Date of Birth -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Date of Birth </label>
                <input type="date" name="date_of_birth" value="<?php  echo $selectedGuest->date_of_birth; ?>"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Active Status -->
            <div>
                <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox"  <?php if($selectedGuest->active_status == 1) { echo 'checked'; } ?>  id="active_status" name="active_status" class="sr-only peer">
                <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                <span class="ml-3 text-gray-300">Status</span>
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3 pt-4">
                <button type="reset"
                    class="px-4 py-2 bg-gray-700 text-gray-200 rounded-lg 
                        hover:bg-gray-600 transition">
                    Reset
                </button>

                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg 
                        hover:bg-blue-700 transition">
                    Register Guest
                </button>
            </div>

        </form>
    </div>

        </div>
       
       
      </main>
    </div>
  </div>
</body>
</html>
