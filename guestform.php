<?php 

    include("vendor/autoload.php");

    use Helpers\Auth;

    Auth::checkCreateAccess('guests');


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
          <h3 class="text-lg font-semibold mb-4 text-white">Add New Guest</h3>
        
         <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-2xl shadow-xl text-gray-200">
            <h2 class="text-2xl font-semibold border-b border-gray-700 pb-3 mb-6">
                Guest Registration
            </h2>

    <form class="space-y-6" method="POST" action="_actions/guestcreate.php">

        <!-- Full Name -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Full Name</label>
                <input type="text" name="full_name"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 placeholder-gray-500 
                        focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Enter full name">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Email</label>
                <input type="email" name="email"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 placeholder-gray-500 
                        focus:ring-2 focus:ring-blue-500"
                    placeholder="example@gmail.com">
            </div>

            <!-- Phone Number -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Phone Number</label>
                <input type="text" name="phone_number"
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
                    <option value="male" class="bg-gray-900">Male</option>
                    <option value="female" class="bg-gray-900">Female</option>
                    <option value="other" class="bg-gray-900">Other</option>
                </select>
            </div>

            <!-- ID Type -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">ID Type</label>
                <select name="id_type"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 focus:ring-2 focus:ring-blue-500">
                    <option value="">Select ID Type</option>
                    <option value="passport" class="bg-gray-900">Passport</option>
                    <option value="national_id" class="bg-gray-900">National ID</option>
                    <option value="driver_license" class="bg-gray-900">Driver License</option>
                </select>
            </div>

            <!-- ID Number -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">ID Number</label>
                <input type="text" name="id_number"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 placeholder-gray-500 
                        focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter ID number">
            </div>

            <!-- Date of Birth -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Active Status -->
            <div>
                <label class="block text-gray-300 font-medium mb-1">Active Status</label>
                <select name="active_status"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 
                        text-gray-100 focus:ring-2 focus:ring-blue-500">
                    <option value="1" class="bg-gray-900">Active</option>
                    <option value="0" class="bg-gray-900">Inactive</option>
                </select>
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


  <script>
function updateSummary() {
    document.getElementById('s_in').innerText = document.getElementById('check_in').value || "—";
    document.getElementById('s_out').innerText = document.getElementById('check_out').value || "—";
    document.getElementById('s_guest').innerText = document.getElementById('guest_id').selectedOptions[0]?.text || "—";
    document.getElementById('s_room').innerText = document.getElementById('room_id').selectedOptions[0]?.text || "—";
}

function calculateTotal() {
    let inDate = new Date(document.getElementById('check_in').value);
    let outDate = new Date(document.getElementById('check_out').value);
    let roomPrice = 45; // TODO: Replace with room.price from PHP / AJAX

    if (outDate > inDate) {
        let nights = (outDate - inDate) / (1000 * 3600 * 24);
        let total = nights * roomPrice;

        document.getElementById('total_price').value = total.toFixed(2);
        document.getElementById('s_nights').innerText = nights;
        document.getElementById('s_total').innerText = total.toFixed(2);
    }

    updateSummary();
}

document.querySelectorAll('#check_in, #check_out, #guest_id, #room_id')
    .forEach(el => el.addEventListener('change', () => {
        calculateTotal();
    }));
</script>
</body>
</html>
