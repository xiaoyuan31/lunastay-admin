<?php
//     error_reporting(E_ALL);
// ini_set('display_errors', 1);

   include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\BookingsTable;

    try {
       $user = Auth::check();
       $mbooking = [];

       $delete_access = false;
       $create_access = false;
       $update_access = false;

        if(Auth::checkReadAccess('bookings')) {

          $access_list = Auth::getAccessList('bookings');

          if($access_list->page_create == 1) {
            $create_access = true;
          }

          if($access_list->page_update == 1) {
            $update_access = true;
          }

          if($access_list->page_delete == 1) {
            $delete_access = true;
          }

          $table = new BookingsTable(new MySQL);

          $records_per_page = 15;
          $pagenumber = 1;

          $total_records = $table->getTotalRecord();
          $total_pages = ceil($total_records / $records_per_page);

          if(isset($_GET['pagenumber'])) {
            $pagenumber = $_GET['pagenumber'];
          }

          if(isset($_GET['search']) && !empty($_GET['search'])) {
              $searchTerm =  $_GET['search'] ;
              $mbooking = $table->findByBookingNumber($searchTerm, $pagenumber);
          } else {  
            $mbooking = $table->getByPage($pagenumber);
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
            <form action="bookings.php" id="mySearchForm" method="GET" class="mb-4">
              <input type="text" id="mySearchInput" name="search" value="<?php if(isset($searchTerm)) { echo $searchTerm; } ?>" placeholder="Search..." class=" bg-gray-700 h-full text-gray-200 border border-gray-600 px-3 py-1 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-500" />
            </form>
        </div>

        <div class="flex-2 space-x-3 justify-end">
            <a  href="bookings.php"  class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-list"></i>  List All
            </a>

        </div>

        <div class="flex-2 space-x-3 justify-end">
            <a  href="bookingform.php"  class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
             <i class="fa-solid fa-plus"></i>  New
            </a>

        </div>
       
      </div>

      <?php if (isset($_GET['success']) && $_GET['success'] == 'userlogdeleted'): ?>
        <div class="bg-green-500 text-white px-4 py-2 rounded mb-4">
          userlogs deleted successfully.
        </div>
        <?php endif; ?>
      <?php if (isset($_GET['error']) && $_GET['error'] == 'userlogdelete'): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          Error deleting userlogs. Please try again.
        </div>
        <?php endif; ?>
      <?php if (isset($_GET['error'])): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          <?php echo 'Unexpected error occurred. Please try again.' ?>
        </div>
        <?php endif; ?>
       <?php if (isset($_GET['error']) && $_GET['error'] == 'paidbooking'): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          Could not delete paid booking.
        </div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] == 'confirmbooking'): ?>
        <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
          Could not delete confirmed booking.
        </div>
      <?php endif; ?>
        
        <!-- Table -->
        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6">
          <h3 class="text-lg font-semibold mb-4 text-white">
            Booking List 
           <span class="inline-block bg-yellow-500 text-white text-xs px-3 py-1 rounded-full">
            Total: <?php echo $total_records; ?>
            </span>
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
             <?php foreach($mbooking as $booking): ?>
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
               
                <td class="px-2">

                 <?php if($update_access) { ?>
                  <a href="guestbooking.php?id=<?php echo $booking->booking_id; ?>" class="text-info-400 hover:underline me-3">
                    <i class="fa-solid fa-users"></i> Guest 
                  </a>
                  <?php } ?>
                 </td>

                  <td class="px-2">
                   <?php if($update_access) { ?>
                  <a href="bookingedit.php?id=<?php echo $booking->booking_id; ?>" class="text-yellow-400 hover:underline">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                  </a>
                  <?php } ?>

                   </td>

                   <td class="px-2">
                   <?php if($update_access) { ?>
                  <?php if ($booking->active_status == 1): ?>
                  <form action="_actions/vouchergenerate.php" method="POST" class="inline">
                    <input type="hidden" name="booking_id" value="<?php echo $booking->booking_id; ?>">
                    <input type="hidden" name="guest_name" value="<?php echo $booking->full_name; ?>">
                    <input type="hidden" name="room_number" value="<?php echo $booking->room_number; ?>">
                    <input type="hidden" name="email" value="<?php echo $booking->email; ?>">
                    <input type="hidden" name="phone" value="<?php echo $booking->phone_number; ?>">
                    <input type="hidden" name="check_in" value="<?php echo $booking->check_in_date; ?>">
                    <input type="hidden" name="check_out" value="<?php echo $booking->check_out_date; ?>">
                     <input type="hidden" name="room_type" value="<?php echo $booking->room_type_name; ?>">
                    <input type="hidden" name="bed_type" value="<?php echo $booking->bed_type; ?>">
                      <input type="hidden" name="nights" value="<?php echo $booking->nights; ?>">
                       <input type="hidden" name="total_price" value="<?php echo $booking->total_price; ?>">
                    <button type="submit" class="text-yellow-500 hover:underline ml-4" onclick="return confirm('Are you sure you want to print this booking?');">
                      <i class="fa-solid fa-print"></i> Voucher
                    </button>
                  </form>
                  <?php endif; ?>
                  <?php } ?>
                  </td>

                  <td class="px-2">
                  <?php if($delete_access) { ?>
                  <?php if($booking->booking_status == 'Pending' || $booking->booking_status == 'Cancelled') { ?>
                  <?php if ($booking->active_status == 1): ?>
                  <form action="_actions/bookingdelete.php" method="POST" class="inline">
                    <input type="hidden" name="booking-id" value="<?php echo $booking->booking_id; ?>">
                    <button type="submit" class="text-red-500 hover:underline ml-4" onclick="return confirm('Are you sure you want to delete this booking?');">
                      <i class="fa-solid fa-trash"></i> Delete
                    </button>
                  </form>
                  
                  <?php endif; ?>
                  <?php } ?>
                  <?php } ?>
                  </td>
                 
                </td>
                
                <td>
                  <button onclick="showpopup(<?php echo $booking->booking_id; ?>)" class="text-yellow-400 hover:text-green-400 me-2">
                    <i class="fa-solid fa-pen-to-square"></i> View 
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

