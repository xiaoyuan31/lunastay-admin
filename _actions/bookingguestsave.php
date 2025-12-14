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

    Auth::checkCreateAccess('bookings');

    $booking_id = $_POST['booking_id'];
    $guest_ids = $_POST['guest_ids'] ?? [];

    $table = new GuestsTable(new MySQL);
    $allGuests = $table->saveGuestBooking($booking_id, $guest_ids);

    HTTP::redirect("/guestbooking.php", "success=guests_saved&id=" . $booking_id);

}catch(Exception $e) {
    echo $e->getMessage();
    HTTP::redirect("/guestbooking.php", "error=unexpected");
    exit();
}