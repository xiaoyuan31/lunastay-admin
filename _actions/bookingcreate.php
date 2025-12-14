<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . '/../vendor/autoload.php');

use Helpers\Auth;
use Helpers\HTTP;
use Libs\Database\MySQL;
use Libs\Database\GuestsTable;
use Libs\Database\BookingsTable;
use Libs\Database\UserLogTable;

try {
    session_start();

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
    $guest_id         = trim($_POST['guest_id'] ?? '');
    $room_id          = trim($_POST['room_id'] ?? '');
    $check_in_date    = trim($_POST['check_in_date'] ?? '');
    $check_out_date   = trim($_POST['check_out_date'] ?? '');
    $total_price  = trim($_POST['total_price'] ?? '0');
    $booking_status = trim($_POST['booking_status'] ?? '');
    $payment_status = trim($_POST['payment_status'] ?? '');
    $payment_method = isset($_POST['payment_method']) && $_POST['payment_method'] !== '' ? (int) $_POST['payment_method'] : 0; 


    // basic validation
    if (!$room_id || !$check_in_date || !$check_out_date ) {
        HTTP::redirect("/bookingform.php", "error=missing_fields");
        exit();
    } else {
        $isRoomAvailable = $bookingTable->isRoomAvailable($room_id, $check_in_date, $check_out_date);

        if(!$isRoomAvailable) {
            HTTP::redirect("/bookingform.php", "error=room_not_available");
            exit();
        }
    }

    // compute nights
    $in = new DateTime($check_in_date);
    $out = new DateTime($check_out_date);
    $interval = $in->diff($out);
    $nights = (int)$interval->format('%a');
    if ($nights <= 0) {
        HTTP::redirect("/bookingform.php", "error=invalid_dates");
        exit();
    }

   
    

    // if guest_id not provided, create guest record
    if (empty($guest_id)) {
       
        HTTP::redirect("/bookingform.php", "error=guest_required");
        exit();
        
    } else {
        // optional: verify guest exists
        $g = $guestTable->findById($guest_id);
        if (!$g) {
            HTTP::redirect("/bookingform.php", "error=guest_not_found");
            exit();
        }
    }

    // prepare booking payload
    $bookingData = [
        'guest_id'   => $guest_id,
        'room_id'    => $room_id,
        'check_in_date'   => $check_in_date,
        'check_out_date'  => $check_out_date,
        'nights'     => $nights,
        'total_price'      => $total_price,
        'booking_status'      => $booking_status,
         'payment_status' => $payment_status,
         'active_status' => isset($_POST['active_status']) ? 1 : 0,
        'created_by' => $user->staff_id,
        'payment_method' => $payment_method
    ];



    // adapt create() method name/signature to your BookingsTable implementation
    $created = $bookingTable->create($bookingData);

    if (!$created) {
        // log debug
        @file_put_contents(__DIR__ . '/../logs/bookingcreate_debug.log', "[".date('c')."] create failed: ".print_r($bookingData, true)."\n", FILE_APPEND);
        HTTP::redirect("/bookingform.php", "error=booking_create_failed");
        exit();
    }

     // Create Log
        $userLogTbl = new UserLogTable(new MySQL);
        $userLogTbl->createLog(
            $user->staff_id,
            'booking_create',
            'bookings',
            $created,
            '',
            $bookingData
        );

    // success: redirect to booking view/edit page (adjust URL)
    HTTP::redirect("/bookings.php", "success=booking_created");
    exit();

} catch (Exception $e) {
    @file_put_contents(__DIR__ . '/../logs/bookingcreate_error.log', "[".date('c')."] ".$e->getMessage()."\n".$e->getTraceAsString()."\n\n", FILE_APPEND);
    HTTP::redirect("/bookingform.php", "error=". $e->getMessage());
    exit();
}