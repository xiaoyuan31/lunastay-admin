<?php 

    include("vendor/autoload.php");

    use Helpers\Auth;
    use Libs\Database\MySQL;
    use Libs\Database\GuestsTable;
    use Helpers\HTTP;
    use Libs\Database\UserLogTable;
    use Libs\Database\RoomTypesTable;

    Auth::checkCreateAccess('bookings');

    $table = new GuestsTable(new MySQL);
    $allGuests = $table->allByActive();

    $selectedGuests = $table->getGuestsByBookingId($_GET['id']);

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

    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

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
            <a href="bookings.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List 
            </a>
        </div>
      </div>

      <?php 
     
        if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">Booking with Guests saved successfully.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">'.$_GET['error'].'</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }
      ?>

      <div>
        <h2 class="text-2xl font-semibold mb-2 text-white">Manage Guests for Booking #<?php echo $_GET['id']; ?></h2>
        <p class="text-gray-400">Select existing guests to associate with this booking.</p>


        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6 max-w-6xl mx-auto mb-6">
          <h3 class="text-lg font-semibold mb-2 text-white">Currently Selected Guests</h3>
          <div id="selected-guests" class="flex flex-wrap gap-2 mb-4">
            <?php foreach($selectedGuests as $sg): ?>
              <span class="bg-blue-200 text-blue-800 hover:bg-yellow-500 px-2 py-1 rounded-full flex items-center gap-1" data-guest-id="<?= $sg->guest_id ?>">
                <?= htmlspecialchars($sg->full_name) ?> 
                <button type="button" onclick="removeGuest(<?= $_GET['id'] ?>,<?= $sg->guest_id ?>)" class="font-bold">&times;</button>
            </span>
            <?php endforeach; ?>
          </div>
            </div>
        
      </div>

        <!-- Form -->
        <div class="bg-gray-900 rounded-2xl shadow border border-gray-700 p-6 max-w-6xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Add More Guests</h3>
        
          <form action="_actions/bookingguestsave.php" method="POST" class="space-y-4">

          <input type="hidden" name="booking_id" value="<?php echo $_GET['id']; ?>" />
          <!-- Guests Multi-Select -->
          <div>
            <label for="guest_ids" class="block text-gray-700 font-semibold mb-1">Select Guests</label>
            <select name="guest_ids[]" id="guest_ids" multiple
                    class="w-full border border-gray-300 bg-gray-900 text-white rounded-lg p-2 h-40 focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
              <?php foreach($allGuests as $g): ?>
                <option value="<?= $g->guest_id ?>"><?= htmlspecialchars($g->full_name) ?></option>
              <?php endforeach; ?>
            </select>
            <p class="text-sm text-gray-500 mt-1">Hold Ctrl (Windows) / Cmd (Mac) to select multiple guests.</p>
          </div>

    <!-- Submit Button -->
    <div>
      <button type="submit"
              class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
        Save Guests For Booking #<?php echo $_GET['id']; ?>
      </button>
    </div>

  </form>
        

        </div>
       
       
      </main>
    </div>
  </div>

<script>
 

  function removeGuest(booking_id,guest_id) {
    fetch('_actions/bookingguestremove.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: new URLSearchParams({
        'booking_id': booking_id,
        'guest_id': guest_id
      })
    })    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            // Remove the guest element from the DOM
            const guestElement = document.querySelector(`[data-guest-id='${guest_id}']`);
            if(guestElement) {
                guestElement.remove();  
            }
          } else {
            alert('Failed to remove guest. Please try again.');
          }
        })
    .catch(error => {
        console.error('Error:', error);
        alert(error);
    });
  
  }
  new TomSelect("#guest_ids",{
    plugins: ['remove_button'],
    create: false,
    sortField: {
        field: "text",
        direction: "asc"
    }
  });
</script>

</body>
</html>
