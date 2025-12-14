<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include(__DIR__ . '/../vendor/autoload.php');

use Helpers\Auth;
use Helpers\HTTP;
use Libs\Database\MySQL;
use Libs\Database\GuestsTable;
use Libs\Database\BookingsTable;
use Libs\Database\UserLogTable;

try {

    $db = new MySQL;
    $guestTable = new GuestsTable($db);
    $bookingTable = new BookingsTable($db);

    // require authenticated user
    $user = Auth::check();
    if (!$user) {
        HTTP::redirect("/index.php", "error=not_logged_in");
        exit();
    }


    // sanitize inputs
    $booking_id    = trim($_POST['booking_id'] ?? '');
    $guest_id      = trim($_POST['guest_id'] ?? '');
    $room_id       = trim($_POST['room_id'] ?? '');
    $check_in_date = trim($_POST['check_in_date'] ?? '');
    $check_out_date= trim($_POST['check_out_date'] ?? '');
    $total_price   = trim($_POST['total_price'] ?? 0);
    $booking_status= trim($_POST['booking_status'] ?? '');
    $payment_status= trim($_POST['payment_status'] ?? '');
    $payment_method= $_POST['payment_method'] ?? null;
    $active_status = isset($_POST['active_status']) ? 1 : 0;


    if(!$payment_method) {
         HTTP::redirect("/bookingedit.php", "error=paymentmethod_missing&id=".$booking_id);
        exit();
    }

    // validation
    if (!$booking_id || !$guest_id || !$room_id || !$check_in_date || !$check_out_date) {
        HTTP::redirect("/bookingedit.php", "error=missing_fields&id=".$booking_id);
        exit();
    }

    $payment_method = (int)$payment_method; // safe for DB INT column


    if($total_price > 0) {

    // basic validation
        if (!$room_id || !$check_in_date || !$check_out_date) {
            HTTP::redirect("/bookingedit.php", "error=missing_fields&id=".$booking_id);
        exit();
    } else {
         $isRoomAvailable = $bookingTable->isRoomAvailableByCurrentBooking($room_id, $check_in_date, $check_out_date, $booking_id);

        if(!$isRoomAvailable) {
            HTTP::redirect("/bookingform.php", "error=room_not_available");
            exit();
        }
    }

    // compute nights
    $in  = new DateTime($check_in_date);
    $out = new DateTime($check_out_date);
    $nights = (int)$in->diff($out)->format('%a');
    if ($nights <= 0) {
        HTTP::redirect("/bookingedit.php", "error=invalid_dates&id=".$booking_id);
        exit();
    }

    
    $old_data = $bookingTable->findByBookingNumber($booking_id, 1)[0];

    // if guest_id not provided, create guest record
    if (empty($guest_id)) {
       
        HTTP::redirect("/bookingedit.php", "error=guest_required");
        exit();
        
    } else {
        // optional: verify guest exists
        $g = $guestTable->findById($guest_id);
        if (!$g) {
            HTTP::redirect("/bookingedit.php", "error=guest_not_found");
            exit();
        }
    }

    

    // prepare booking payload
    $bookingData = [
        'booking_id' => $booking_id,
        'guest_id'   => $guest_id,
        'room_id'    => $room_id,
        'check_in_date'  => $check_in_date,
        'check_out_date' => $check_out_date,
        'nights'    => $nights,
        'total_price' => $total_price,
        'booking_status' => $booking_status,
        'payment_status' => $payment_status,
        'active_status' => $active_status,
        'created_by' => $user->staff_id,
        'payment_method' => $payment_method
    ];

    // adapt create() method name/signature to your BookingsTable implementation
    $created = $bookingTable->update($bookingData);

    if (!$created) {
        // log debug
        @file_put_contents(__DIR__ . '/../logs/bookingcreate_debug.log', "[".date('c')."] create failed: ".print_r($bookingData, true)."\n", FILE_APPEND);
        HTTP::redirect("/bookingedit.php", "error=booking_update_failed&id=".$booking_id);
        exit();
    }

     // Create Log
        $userLogTbl = new UserLogTable(new MySQL);
        $userLogTbl->createLog(
            $user->staff_id,
            'booking_update',
            'bookings',
            $booking_id,
            $old_data,
            $bookingData
        );

    // success: redirect to booking view/edit page (adjust URL)
    HTTP::redirect("bookings.php", "success=booking_updated&id=".$booking_id);
    exit();

    } else {
         HTTP::redirect("bookingedit.php", "error=price_zero&id=".$booking_id);
        exit();

    }

} catch (Exception $e) {
   // echo $e->getMessage();
    @file_put_contents(__DIR__ . '/../logs/bookingcreate_error.log', "[".date('c')."] ".$e->getMessage()."\n".$e->getTraceAsString()."\n\n", FILE_APPEND);
    HTTP::redirect("/bookingedit.php", "error=unexpected&id=".$booking_id);
    exit();
}