<?php 
    include("vendor/autoload.php");

    use Helpers\Auth;
    use Libs\Database\MySQL;
    use Libs\Database\GuestsTable;
    use Helpers\HTTP;
    use Libs\Database\UserLogTable;
    use Libs\Database\RoomTypesTable;
    use Libs\Database\BookingsTable;
    

    $bookingtable = new BookingsTable(new MySQL);
    $total_booking = $bookingtable->getTotalRecord();

    $recent_booking = $bookingtable->getByPage(1);

    $recent_total = $bookingtable->getTotalInThisMonth(1);

    $total_guest = $bookingtable->getTotalGuests();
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
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="bg-gray-800 p-6 rounded-2xl shadow border border-gray-700">
            <p class="text-gray-400">Bookings</p>
            <h2 class="text-3xl font-bold text-yellow-400"><?php echo $total_booking; ?></h2>
          </div>
          <div class="bg-gray-800 p-6 rounded-2xl shadow border border-gray-700">
            <p class="text-gray-400">Monthly Total </p>
            <h2 class="text-3xl font-bold text-green-400">$<?php echo $recent_total; ?></h2>
          </div>
          <div class="bg-gray-800 p-6 rounded-2xl shadow border border-gray-700">
            <p class="text-gray-400">Guests</p>
            <h2 class="text-3xl font-bold text-purple-400"><?php echo $total_guest; ?></h2>
          </div>
        </div>

        <!-- Table -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6">
          <h3 class="text-lg font-semibold mb-4 text-white">Recent Bookings</h3>
          

          <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6">
          <h3 class="text-lg font-semibold mb-4 text-white">
            Booking List
          </h3>
          <table class="w-full text-left text-gray-300">
            <thead class="bg-gray-700 text-sm uppercase">
              <tr>
                <th class="px-4 py-2">Booking ID</th>
                <th class="px-4 py-2">Guest ID</th>
                <th class="px-4 py-2">Room Number</th>
                <th class="px-4 py-2">Booking Status</th>
                <th class="px-4 py-2">Payment Status</th>
                 <th class="px-4 py-2">Active Status</th>
              </tr>
            </thead>
            <tbody>
             <?php foreach($recent_booking as $booking): ?>
              <tr class="border-t border-gray-700">
               <td class="px-4 py-2"><?php echo $booking->booking_id; ?></td>
                <td class="px-4 py-2"><?php echo $booking->full_name; ?></td>
                <td class="px-4 py-2"><?php echo $booking->room_number; ?></td>
                <td class="px-4 py-2"><?php echo $booking->booking_status; ?></td>
                <td class="px-4 py-2"><?php echo $booking->payment_status; ?></td>
                <?php if ($booking->active_status == 1): ?>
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
                  <a href="bookingedit.php?id=<?php echo $booking->booking_id; ?>" class="text-yellow-400 hover:underline">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                  </a>
                  <?php } ?>

                  <?php if($delete_access) { ?>
                  <?php if ($booking->active_status == 1): ?>
                  <form action="_actions/bookingdelete.php" method="POST" class="inline">
                    <input type="hidden" name="booking-id" value="<?php echo $booking->booking_id; ?>">
                    <button type="submit" class="text-red-500 hover:underline ml-4" onclick="return confirm('Are you sure you want to delete this booking?');">
                      <i class="fa-solid fa-trash"></i> Delete
                    </button>
                  </form>
                  <?php endif; ?>
                  <?php } ?>
                 
                </td>
                
                <td>
                  <button onclick="showpopup(<?php echo $booking->booking_id; ?>)" class="text-yellow-400 hover:text-green-400 me-2">
                    <i class="fa-solid fa-pen-to-square"></i> View Detail
                 </button>  

                   <!-- Popup -->
                    <div id="popup-<?php echo $booking->booking_id; ?>" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-gray-900 rounded-2xl shadow-2xl w-11/12 max-w-5xl p-8 transition-all duration-300">
                        <div class="flex justify-between items-center border-b pb-4 mb-6">
                            <h2 class="text-2xl font-semibold text-yellow-900">Detail #<?php echo $booking->booking_id; ?></h2>
                            <button onclick="closepopup(<?php echo $booking->booking_id; ?>)" class="text-white-500 hover:text-red-500 text-xl font-bold">&times;</button>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-6">
                          <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Phone Number</h3>
                                <p class="text-white-600">
                                    <?php echo $booking->phone_number; ?>
                                </p>
                            </div>
                              <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Email</h3>
                                <p class="text-white-600">
                                    <?php echo $booking->email; ?>
                                </p>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Checkin at</h3>
                                <p class="text-white-600">
                                    <?php $checkindate=date_create($booking->check_in_date);
                                     echo date_format($checkindate,"d M Y  H:i"); ?>
                                </p>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Checkout at</h3>
                                <p class="text-white-600">
                                    <?php $checkoutdate=date_create($booking->check_out_date);
                                     echo date_format($checkoutdate,"d M Y  H:i"); ?>
                                </p>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Base Price</h3>
                                <p class="text-white-600">
                                    <?php echo $booking->base_price; ?>
                                </p>
                            </div>
                             <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Night</h3>
                                <p class="text-white-600">
                                    <?php echo $booking->nights; ?>
                                </p>
                            </div>
                             <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Total Price</h3>
                                <p class="text-white-600">
                                    <?php echo $booking->total_price; ?>
                                </p>
                            </div>
                          
                            <div>
                                <h3 class="text-lg font-medium mb-2 text-yellow-600">Created By</h3>
                                <p class="text-white-600">
                                    #<?php echo $booking->created_by; ?>
                                </p>
                            </div>
                            
                        </div>

                        <div class="flex justify-end mt-8 border-t pt-4">
                            <button onclick="closepopup(<?php echo $booking->booking_id; ?>)" class="px-5 py-2 bg-red-300 rounded-lg hover:bg-red-400 mr-2">Close</button>
                            <button onclick="closepopup(<?php echo $booking->booking_id; ?>)" class="px-5 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">Ok</button>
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
                <a href="bookings.php?search=<?php echo $_GET['search']; ?>&pagenumber=<?php echo $i; ?>" class="px-5 py-2 <?php if($_GET['pagenumber'] == $i) {  echo 'bg-yellow-300';  } else { echo 'bg-yellow-600'; } ?> rounded-lg text-gray-900 hover:bg-yellow-400 mr-2"><?php echo $i; ?></a>
                <?php } else { ?>
                <a href="bookings.php?pagenumber=<?php echo $i; ?>" class="px-5 py-2 <?php if($_GET['pagenumber'] == $i) {  echo 'bg-yellow-300';  } else { echo 'bg-yellow-600'; } ?> rounded-lg text-gray-900 hover:bg-yellow-400 mr-2"><?php echo $i; ?></a>
                <?php } ?>
            <?php } ?>
          </div>
        </div>


        </div>
      </main>
    </div>
  </div>
</body>
</html>
