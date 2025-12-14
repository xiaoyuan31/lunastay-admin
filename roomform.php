<?php 

    include("vendor/autoload.php");

     use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\Rooms;
    use Libs\Database\RoomTypesTable;

    Auth::checkCreateAccess('rooms');

    $mroomtype = [];
    $roomtypeTable = new RoomTypesTable(new MySQL);
    $mroomtype = $roomtypeTable->allbyactive();
    $room_status_list = ['available','occupied','reserved','dirty','cleaning','out_of_service'];
    $bed_type_list = ['Single Bed', 'Twin Bed', 'Double Bed', 'Queen Bed', 'King Bed', 'Sofa Bed', 'Bunk Bed', 'Extra Bed'];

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

     
      <div class="flex space-x-3  mb-4">
        <div class="flex-2 space-x-3 justify-end">
            <a href="rooms.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List 
            </a>
        </div>
      </div>

      <?php 
        if(isset($_GET['exists'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">room already exists.</div>';
        }

        if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">room created successfully.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An error occurred while creating the room.</div>';
        }

         if(isset($_GET['error']) && $_GET['error'] == 'guestsize' )  {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">Room max guest must be between 1 to 10.</div>';
        }

         if(isset($_GET['error']) && $_GET['error'] == 'base_price' )  {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">Base price must be between 1 to 100.</div>';
        }

         if(isset($_GET['error']) && $_GET['error'] == 'size_sqft' )  {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">size_sqft must be between 1 to 999.</div>';
        }

        

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }
      ?>

<form action="_actions/roomcreate.php" method="POST" enctype="multipart/form-data" class="space-y-4" >
  
<div class="max-w-4xl mx-auto p-6 bg-slate-900 text-gray-200 rounded-xl shadow-lg space-y-8">

  <!-- Header -->
    <h2 class="text-2xl font-bold tracking-wide">Add New Room</h2>

    <!-- Room Info -->
    <div class="space-y-4">
        <h3 class="text-lg font-semibold text-yellow-300">Room Information</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="room_number" class="block mb-1 text-sm font-medium">Room Number</label>
                <input type="text" id="room_number" name="room_number" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
            </div>

            <div>
                <label for="base_price" class="block mb-1 text-sm font-medium">Base Price ($)</label>
                <input type="number" id="base_price" name="base_price" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
            </div>

            <div>
                <label for="maxguest" class="block mb-1 text-sm font-medium">Max Guests</label>
                <input type="number" id="max_guests" name="max_guests" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
            </div>

            <div>
                <label for="size_sqft" class="block mb-1 text-sm font-medium">Room Size (sqft)</label>
                <input type="number" id="size_sqft" name="size_sqft" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
            </div>
        </div>

        <div>
            <label for="description" class="block mb-1 text-sm font-medium">Description</label>
            <textarea rows="3" id="description" name="description" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500"></textarea>
        </div>
    </div>

    <!-- Room Configuration -->
    <div class="space-y-4">
        <h3 class="text-lg font-semibold text-yellow-300">Room Configuration</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label for="room_type" class="block mb-1 text-sm font-medium">Room Type</label>
                <select name="room_type" id="room_type" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500">
                  <?php foreach($mroomtype as $roomtype): ?>  
                  <option value="<?php echo $roomtype->id; ?>"><?php echo $roomtype->name; ?></option>
                  <?php endforeach ?>
                </select>
            </div>

            <div>
                <label for="bed_type" class="block mb-1 text-sm font-medium">Bed Type</label>
                <select name="bed_type" id="bed_type" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500">
                  <?php foreach($bed_type_list as $bed_type): ?>      
                <option value="<?php echo $bed_type; ?>"><?php echo $bed_type; ?></option>
                <?php endforeach ?>
                </select>
            </div>

            <div>
                <label  for="room_status" class="block mb-1 text-sm font-medium">Room Status</label>
                <select name="room_status" id="room_status" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500">
                <?php foreach($room_status_list as $room_status): ?>    
                <option value="<?php echo $room_status; ?>"><?php echo $room_status; ?></option>
                <?php endforeach ?>
                </select>
            </div>

        </div>
    </div>

    <!-- Amenities -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-yellow-300">Amenities</h3>

            <textarea rows="3" name="amenities" id="amenities" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500"
                placeholder="Wi-Fi, Air Conditioning, TV, Hot Shower..."></textarea>
        </div>

        <div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" checked id="active_status" name="active_status" class="sr-only peer">
                <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                <span class="ml-3 text-gray-300">Status</span>
            </label>
            </div>


            <!-- COVER PHOTO -->
            <div class="mb-4">
                <label class="block font-semibold mb-2">Cover Photo</label>

                <input type="file" name="cover_photo" accept="image/*" 
                      class="hidden" id="coverPhotoInput">

                <label for="coverPhotoInput"
                    class="w-full h-40 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center cursor-pointer hover:bg-gray-50">
                    <span class="text-gray-500">Click to upload cover photo</span>
                </label>

                <div id="coverPreview" class="mt-3"></div>
            </div>


            <!-- MULTIPLE GALLERY PHOTOS -->
            <div class="mb-4">
                <label class="block font-semibold mb-2">Room Gallery Photos</label>

                <input type="file" name="gallery_photos[]" accept="image/*" multiple 
                      class="hidden" id="galleryInput">

                <label for="galleryInput"
                    class="w-full h-32 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center cursor-pointer hover:bg-gray-50">
                    <span class="text-gray-500">Click to upload gallery photos</span>
                </label>

                <div id="galleryPreview" class="grid grid-cols-3 gap-3 mt-3"></div>
            </div>

        <!-- Submit Button -->
        <div class="pt-4">
            <input type="submit" class="w-full py-3 bg-yellow-600 hover:bg-yellow-700 transition rounded-lg text-white font-semibold" value="Save Room" />
        </div>
    </div>

                </form>




       
      </main>
    </div>
  </div>


  <script>
    document.getElementById("coverPhotoInput").addEventListener("change", function(e) {
        const preview = document.getElementById("coverPreview");
        preview.innerHTML = "";
        const file = e.target.files[0];

        const img = document.createElement("img");
        img.src = URL.createObjectURL(file);
        img.className = "w-40 h-40 object-cover rounded-lg border";
        preview.appendChild(img);
    });


    document.getElementById("galleryInput").addEventListener("change", function(e) {
        const preview = document.getElementById("galleryPreview");
        preview.innerHTML = "";
        const files = e.target.files;

        [...files].forEach(file => {
            const img = document.createElement("img");
            img.src = URL.createObjectURL(file);
            img.className = "w-full h-24 object-cover rounded-lg border";
            preview.appendChild(img);
        });
    });
</script>
</body>
</html>
