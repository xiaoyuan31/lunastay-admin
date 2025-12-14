<?php

include("../vendor/autoload.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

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

    if(isset($_POST['full_name']) && isset($_POST['email']) && isset($_POST['phone_number'])) {


        $table = new GuestsTable(new MySQL);
        $guest = $table->find($_POST['id_number']);

        if($guest)  {
            HTTP::redirect("/guestform.php", "exists=guest");
        } else {
            
            $created = $table->create($_POST);

            if($created) {
               
                // Create Log
                // $userLogTbl = new UserLogTable(new MySQL);
                // $userLogTbl->createLog(
                //     $user->staff_id,
                //     'guest_create',
                //     'guests',
                //     $created,
                //     '', $_POST
                // );

                 HTTP::redirect("/guestform.php", "success=guestcreated");

                
            } else {
               HTTP::redirect("/guestform.php", "error=guestcreate");
            }
        }

    } else {
        HTTP::redirect("/guestform.php", "error=missingfields");
    }

} catch (Exception $e) {
   HTTP::redirect("/guestform.php", "error=".$e->getMessage());
    exit();
}

?>
