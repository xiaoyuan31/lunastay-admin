<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\BookingsTable;
use Helpers\HTTP;
use Libs\Database\UserLogTable;

try{

    $user = null;
    session_start();
    if(isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
    } else {
        HTTP::redirect("/index.php", "incorrect=login");
    }

    if(isset($_POST['booking-id'])) {        
        
        $table = new BookingsTable(new MySQL);
        $old_record = $table->findByID($_POST['booking-id']);

        if($old_record->booking_status != 'Confirmed' ) {

           // echo $old_record->booking_status;

            // Delete Cancel or Pending Booking

            $deleted = $table->updateInactive($_POST['booking-id']);
            $new_record = $table->findByID($_POST['booking-id']);

            if($deleted) {
                
                // Create Log
                $userLogTbl = new UserLogTable(new MySQL);
                $userLogTbl->createLog(
                    $user->staff_id,
                    'booking_delete',
                    'bookings',
                    $_POST['booking-id'],
                    $old_record, $new_record
                );

                HTTP::redirect("/bookings.php", "success=bookingdeleted");

            } else {
                    
                HTTP::redirect("/bookings.php", "error=bookingdelete");

            }

        } else {
            HTTP::redirect("/bookings.php", "error=confirmbooking");
        }
 
    } else {
        HTTP::redirect("/bookings.php", "error=bookingdelete");
    }

} catch (Exception $e) {
   //echo $e->getMessage();
   HTTP::redirect("/bookings.php", "error=".$e->message);
    exit();
}   
?>