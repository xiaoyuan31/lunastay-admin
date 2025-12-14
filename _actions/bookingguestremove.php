
<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

header("Content-Type: application/json");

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
    $guest_id = $_POST['guest_id'] ?? 0;

    $table = new GuestsTable(new MySQL);
    $table->removeGuestBooking($booking_id, $guest_id);

    echo json_encode(['status' => 'success']);
    //HTTP::redirect("/guestbooking.php", "success=guests_removed&id=" . $booking_id);

}catch(Exception $e) {
   // echo $e->getMessage();
    echo json_encode(['status' => 'failure']);
   // HTTP::redirect("/guestbooking.php", "error=unexpected");
    exit();
}