<?php 

    include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\RolesTable;
    use Libs\Database\BookingsTable;
    use Libs\Database\GuestsTable;
    use Libs\Database\RoomTypesTable;
    use Libs\Database\PaymentMethodTable;

    try {
       $user = Auth::check();

    if(Auth::checkUpdateAccess('bookings') == true) {

      $bookingTable = new BookingsTable(new MySQL);
      $selectedBooking = null;

      if(isset($_GET['id'])) {
        
        $bookings = $bookingTable->findByID($_GET['id']);
        
       $selectedBooking = $bookings;
       
      } else {
         throw new Exception("Booking ID is required.");
      }

        $payments = [];
        $paymentTable = new PaymentMethodTable(new MySQL);
        $payments = $paymentTable->allByActive();

  

        $guest_result = null;
        if(isset($_GET['guest_name'])) {
            $guest_name = trim($_GET['guest_name'] ?? '');

            $table = new GuestsTable(new MySQL);
            $guest_result = $table->searchGuest($guest_name);
        }


        $mroomtype = [];
        $roomtypeTable = new RoomTypesTable(new MySQL);
        $mroomtype = $roomtypeTable->allbyactive();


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
        if(isset($_GET['exists'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">Booking already exists.</div>';
        }

        if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">Booking created successfully.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">'.$_GET['error'].'</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later.</div>';
        }
      ?>

        <!-- Form -->
        <div class="bg-gray-900 rounded-2xl shadow border border-gray-700 p-6 max-w-6xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Edit Booking #<?php echo $selectedBooking->booking_id; ?></h3>
        
         <div class="flex flex-col lg:flex-row gap-6 text-gray-200">

    <!-- LEFT: Booking Form -->
 
        <!-- Booking Form -->
        <div class="w-full lg:w-2/3 bg-[#0f172a] border border-gray-700 rounded-2xl p-6 shadow-lg">
            <h2 class="text-2xl font-semibold mb-4">Edit Booking #<?php echo $selectedBooking->booking_id; ?></h2>
            <div class="border-b border-gray-700 mb-6"></div>


             <form action="bookingedit.php" method="GET">
                <input 
                    type="text"
                    id="keyword" name="guest_name"
                    class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 pl-10 focus:outline-none focus:border-yellow-500 mt-5 mb-5"
                    placeholder="Search guest by name"
                    autocomplete="off"
                    value="<?php echo htmlspecialchars($_GET['guest_name'] ?? '', ENT_QUOTES); ?>"
                /> 
                <input type="hidden" id="id" name="id" value="<?php echo $_GET['id']; ?>" />
                </form>
                <!-- Suggestions -->

                <!-- Suggestions -->
                <div id="guestSuggestions" class="bg-gray-800 rounded-md mt-1 border border-gray-700 max-h-100 overflow-auto">
                   <h5 class="text-green-300 text-center"> Select one guest suggestion </h5>

                <?php if(empty($guest_result) && isset($_GET['guest_name'])): ?>
                        <div class="p-2 text-gray-400">No results</div>
                    <?php endif; ?>

                    <?php foreach($guest_result as $guest):
                        // safe encoding: JSON -> base64 so we avoid HTML quoting issues
                        $guest_json = base64_encode(json_encode($guest, JSON_UNESCAPED_UNICODE));
                    ?>
                        <div
                          class="p-2 hover:bg-gray-900 text-white cursor-pointer border-b"
                          data-guest="<?php echo $guest_json; ?>">
                          <strong><?php echo htmlspecialchars($guest->full_name, ENT_QUOTES, 'UTF-8'); ?></strong><br>
                          <small class="text-gray-400"><?php echo htmlspecialchars($guest->email, ENT_QUOTES, 'UTF-8'); ?> • <?php echo htmlspecialchars($guest->phone_number, ENT_QUOTES, 'UTF-8'); ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
              
               

            <!-- Guest & Room -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
               
               
             <form class="space-y-6 mt-5" action="_actions/bookingupdate.php" method="POST">

             <input type="hidden" id="booking_id" name="booking_id" value="<?php echo $selectedBooking->booking_id; ?>" />

             <div>
                <label for="room_type" class="block mb-1 text-sm font-medium">Room Type</label>
                <select name="room_type" id="room_type" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500">
                 <option value="0">Select room type</option>  
                <?php foreach($mroomtype as $roomtype): ?>  
                    
                  <option <?php if($selectedBooking->room_type == $roomtype->id) { echo 'selected'; }  ?> value="<?php echo $roomtype->id; ?>"><?php echo $roomtype->name; ?></option>
                  <?php endforeach ?>
                </select>
            </div>

            <div>
                <label for="room_id" class="block mb-1 text-sm font-medium">Room</label>
                <select name="room_id" id="room_id" require class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500">
                    <option value="" >Select a room</option>
                </select>
                <p id="room_loading" class="text-sm text-gray-400 mt-2 hidden">Loading rooms...</p>
            </div>
            </div>


              <!-- hidden guest fields (for form submission) -->
                <input type="hidden" id="guest_id" name="guest_id" value="<?php echo $selectedBooking->guest_id; ?>" />
                <input type="hidden" id="full_name" name="full_name"  value="<?php echo $selectedBooking->full_name; ?>"  />
                <input type="hidden" id="email" name="email"  value="<?php echo $selectedBooking->email; ?>"  />
                <input type="hidden" id="phone_number" name="phone_number"  value="<?php echo $selectedBooking->phone_number; ?>"  />
                <input type="hidden" id="id_type" name="id_type"  value="<?php echo $selectedBooking->id_type; ?>"  />
                <input type="hidden" id="id_number" name="id_number"  value="<?php echo $selectedBooking->id_number; ?>"  />

                
            <!-- Dates -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                <label class="block text-sm mb-1">Check-in Date</label>
                <div class="relative">
                    <input type="datetime-local" id="check_in" name="check_in_date"  value="<?php echo $selectedBooking->check_in_date; ?>" 
                    class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:border-yellow-500" />
                   
                </div>
                </div>

                <div>
                <label class="block text-sm mb-1">Check-out Date</label>
                <div class="relative">
                    <input type="datetime-local" id="check_out" name="check_out_date" value="<?php echo $selectedBooking->check_out_date; ?>" 
                    class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:border-yellow-500" />
                   
                </div>
                </div>
            </div>

            <!-- Total Price -->
            <div>
                <label class="block text-sm mb-1">Total Price</label>
                <div class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-green-400 font-semibold" id="total_price_form">
                    <?php echo $selectedBooking->total_price; ?>
                </div>
                <input type="hidden" value=" <?php echo $selectedBooking->total_price; ?>" name="total_price" id="total_price" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                    <div>
                        <label for="payment_method" class="block mb-1 text-sm font-medium mt-5">Payment Method</label>
                        <select name="payment_method" id="payment_method" required
                                class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500">
                            <?php foreach($payments as $pm): ?>  
                                <option value="<?php echo $pm->paymentmethod_id; ?>" 
                                    <?php  if($selectedBooking->payment_method == $pm->paymentmethod_id) { echo ' selected'; } ?>>
                                    <?php echo htmlspecialchars($pm->name, ENT_QUOTES); ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                </div>


            <!-- Status Dropdowns -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                <label class="block text-sm mb-1">Booking Status</label>
                <select name="booking_status"
                    class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:border-yellow-500">
                    <option <?php  if($selectedBooking->booking_status == 'Pending') { echo 'selected'; } ?> >Pending</option>
                    <option  <?php  if($selectedBooking->booking_status == 'Confirmed') { echo 'selected'; } ?>>Confirmed</option>
                    <option  <?php  if($selectedBooking->booking_status == 'Cancelled') { echo 'selected'; } ?>>Cancelled</option>
                </select>
                </div>

                <div>
                <label class="block text-sm mb-1">Payment Status</label>
                <select name="payment_status"
                    class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:border-yellow-500">
                    <option  <?php  if($selectedBooking->payment_status == 'Unpaid') { echo 'selected'; } ?> >Unpaid</option>
                    <option <?php  if($selectedBooking->payment_status == 'Paid') { echo 'selected'; } ?> >Paid</option>
                </select>
                </div>
            </div>

                
                <div>
                    <label class="relative inline-flex items-center cursor-pointer mb-5 mt-5">
                    <input type="checkbox"  <?php if($selectedBooking->active_status == 1) { echo 'checked'; } ?>  id="active_status" name="active_status" class="sr-only peer">
                    <div class="w-12 h-7 bg-gray-700 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-yellow-500 peer-checked:to-yellow-600 transition"></div>
                    <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-all peer-checked:translate-x-5 shadow-md"></div>
                    <span class="ml-3 text-gray-300">Status</span>
                    </label>
                </div>

            <!-- Submit -->
            <button
                class="w-full py-3 bg-yellow-600 hover:bg-yellow-700 transition rounded-xl text-white font-semibold shadow-md">
                Update Booking
            </button>

            </form>
        </div>

        <!-- Booking Summary -->
        <div class="w-full lg:w-1/3 bg-[#0f172a] border border-gray-700 rounded-2xl p-6 shadow-lg h-fit">
            <h3 class="text-xl font-semibold mb-4">Guest</h3>
            <div class="border-b border-gray-700 mb-4"></div>

            <div class="space-y-3 text-sm">
                <p><span class="text-gray-400">Full Name:</span> &nbsp;<span  id="full_name_summary"><?php echo $selectedBooking->full_name; ?></span></p>
                <p><span class="text-gray-400">Email:</span> &nbsp;<span  id="email_summary"><?php echo $selectedBooking->email; ?></span></p>
                <p><span class="text-gray-400">Phone Number:</span>&nbsp;<span  id="phone_number_summary"><?php echo $selectedBooking->phone_number; ?></span></p>
                <p><span class="text-gray-400">ID Type:</span>&nbsp;<span  id="id_type_summary"><?php echo $selectedBooking->id_type; ?></span></p>
                <p><span class="text-gray-400" >ID:</span> &nbsp;<span id="id_number_summary"><?php echo $selectedBooking->id_number; ?></span></p>
                
            </div>
             
            <h3 class="text-xl font-semibold mb-4 mt-5">Booking Summary</h3>
            <div class="border-b border-gray-700 mb-4"></div>

            <div class="space-y-3 text-sm mt-5">
                <p><span class="text-gray-400">Room:</span> <span  id="room_summary"><?php echo $selectedBooking->room_number; ?></span></p>
                <p><span class="text-gray-400">Check-in:</span> — <span  id="check_in_summary"><?php echo $selectedBooking->check_in_date; ?></span></p>
                <p><span class="text-gray-400">Check-out:</span> — <span  id="check_out_summary"><?php echo $selectedBooking->check_out_date; ?></span></p>
                <p><span class="text-gray-400">Nights:</span>  <span  id="night_summary"><?php echo $selectedBooking->nights; ?></span></p>
                <p class="text-green-400 font-bold text-lg" >
                    Total: <span id="total_summary"> <?php echo $selectedBooking->total_price; ?> </span>
                </p>
            </div>
        </div>


    </div>

        </div>
       
       
      </main>
    </div>
  </div>

  <script>



document.getElementById('guestSuggestions')?.addEventListener('click', function(e){
    const item = e.target.closest('[data-guest]');
    if(!item) return;
    try {
        const b64 = item.getAttribute('data-guest') || '';
        const json = atob(b64);
        const g = JSON.parse(json);
        selectGuest(g);
    } catch (err) {
        console.error('Failed to parse guest data', err, item.getAttribute('data-guest'));
        alert('Could not read guest data. Check browser console for details.');
    }
});

function selectGuest(g) {
    if (!g) return;
    // set hidden inputs for form submit
    document.getElementById('guest_id').value = g.guest_id ?? '';
    document.getElementById('full_name').value = g.full_name ?? '';
    document.getElementById('email').value = g.email ?? '';
    document.getElementById('phone_number').value = g.phone_number ?? '';
    document.getElementById('id_type').value = g.id_type ?? '';
    document.getElementById('id_number').value = g.id_number ?? '';

    document.getElementById('full_name_summary').innerText = g.full_name ?? '';
    document.getElementById('email_summary').innerText = g.email ?? '';
    document.getElementById('phone_number_summary').innerText = g.phone_number ?? '';
    document.getElementById('id_type_summary').innerText = g.id_type ?? '';
    document.getElementById('id_number_summary').innerText = g.id_number ?? '';

    // update visible summary
    const sGuest = document.getElementById('s_guest');
    const searchInput = document.getElementById('keyword') || document.getElementById('guestSearch');
    if (sGuest) sGuest.textContent = g.full_name ?? '—';
    if (searchInput) searchInput.value = g.full_name ?? '';

    // update summary values and recalc totals
    if (document.getElementById('s_nights')) document.getElementById('s_nights').textContent = '0';
    if (document.getElementById('s_total')) document.getElementById('s_total').textContent = '0.00';

    // optionally close/hide suggestions
    const suggestions = document.getElementById('guestSuggestions');
    if (suggestions) suggestions.classList.add('hidden');

    // trigger total recalc if dates/room already selected
    try { calculateTotal(); updateSummary(); } catch (e) { /* ignore if funcs not present */ }
}

async function loadRoomsByType(typeId) {
    
    const roomSelect = document.getElementById('room_id');
    const loading = document.getElementById('room_loading');
    if (!roomSelect) return;

    roomSelect.innerHTML = '<option value="">Select a room</option>';
    if (!typeId) return;

    loading.classList.remove('hidden');
    try {
         const res = await fetch('_actions/rooms_by_type.php?type_id=' + encodeURIComponent(typeId));
        
        if (!res.ok) throw new Error('Network');
        
        const rooms = await res.json();
       
        rooms.forEach(r => {
            const opt = document.createElement('option');
            opt.value = r.room_id;
            opt.textContent = `${r.room_number} — ${parseFloat(r.base_price).toFixed(2)}`;
             opt.dataset.room_number = r.room_number;
            opt.dataset.base_price = parseFloat(r.base_price).toFixed(2);
            opt.dataset.room_status = r.room_status;
            roomSelect.appendChild(opt);
        });
    } catch (err) {
        console.error('Failed to load rooms', err);
    } finally {
        loading.classList.add('hidden');
    }
}



// wire changes
document.getElementById('room_type')?.addEventListener('change', (e) => {
    loadRoomsByType(e.target.value);
});

// when room changes, recalc total
document.getElementById('room_id')?.addEventListener('change', (e) => {
    const opt = e.target.selectedOptions[0];
    if (opt && opt.dataset.base_price) {

        // update roomPrice used by calculateTotal (fallback inside function)
        window.selectedRoomPrice = parseFloat(opt.dataset.base_price) || 0;
        document.getElementById('room_summary').innerText =  opt.dataset.room_number +" - "+ opt.dataset.base_price ?? '';
    } else {
        window.selectedRoomPrice = 0;
        document.getElementById('room_summary').innerText =  '-';

    }
    calculateTotal();
});

// initial load for currently selected room type
document.addEventListener('DOMContentLoaded', () => {
    const rt = document.getElementById('room_type')?.value;
    if (rt) loadRoomsByType(rt);
});


function updateSummary() {
    document.getElementById('check_in_summary').innerText = document.getElementById('check_in').value || "—";
    document.getElementById('check_out_summary').innerText = document.getElementById('check_out').value || "—";
}

function calculateTotal() {
    let inDate = new Date(document.getElementById('check_in').value);
    let outDate = new Date(document.getElementById('check_out').value);

    // prefer the selected option data-price
    let roomPrice = window.selectedRoomPrice || 0;
    const roomOpt = document.getElementById('room_id')?.selectedOptions[0];
    if (roomOpt && roomOpt.dataset.price) {
        roomPrice = parseFloat(roomOpt.dataset.base_price);
    }

    if (outDate > inDate && roomPrice > 0) {
        let nights = (outDate - inDate) / (1000 * 3600 * 24);
        let total = nights * roomPrice;

        // write to form (create hidden input 'total' if needed)
        const totalInput = document.getElementById('total_price');
        totalInput.value = total.toFixed(2);

        const totalLabel = document.getElementById('total_price_form');
        totalLabel.innerText = total.toFixed(2);

        

        document.getElementById('night_summary').innerText = nights;
        document.getElementById('total_summary').innerText = total.toFixed(2);
    } else {
        document.getElementById('night_summary').innerText = '0';
        document.getElementById('total_summary').innerText = '0.00';
        const totalLabel = document.getElementById('total_price_form');
        const totalInput = document.getElementById('total_price');
         totalLabel.innerText = "0";
         totalInput.value  = 0;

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
