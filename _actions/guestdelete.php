<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\GuestsTable;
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

    if(isset($_POST['guest-id'])) {        
        
        $table = new guestsTable(new MySQL);
        $old_record = $table->findById($_POST['guest-id']);
        $deleted = $table->updateInactive($_POST['guest-id']);
        $new_record = $table->findById($_POST['guest-id']);

        if($deleted) {
            
            // Create Log
            $userLogTbl = new UserLogTable(new MySQL);
            $userLogTbl->createLog(
                $user->staff_id,
                'guest_delete',
                'guests',
                $_POST['guest-id'],
                $old_record, $new_record
            );

            HTTP::redirect("/guests.php", "success=guestdeleted");

        } else {
            HTTP::redirect("/guests.php", "error=guestdelete");
        }
 
    } else {
        HTTP::redirect("/guests.php", "error=guestdelete");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/guests.php", "error=unexpected");
    exit();
}   
?>