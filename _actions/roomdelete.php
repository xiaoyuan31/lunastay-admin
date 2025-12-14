<?php

include("../vendor/autoload.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

use Libs\Database\MySQL;
use Libs\Database\RoomsTable;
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

    if(isset($_POST['id'])) {        
        
        $table = new RoomsTable(new MySQL);
        $old_record = $table->findById($_POST['id']);
        $deleted = $table->suspend($_POST['id']);
        $new_record = $table->findById($_POST['id']);

        if($deleted > 0) {
            
            // Create Log
            $userLogTbl = new UserLogTable(new MySQL);
            $userLogTbl->createLog(
                $user->staff_id,
                'room_delete',
                'rooms',
                $_POST['id'],
                $old_record, $new_record
            );

            HTTP::redirect("/rooms.php", "success=roomdelete");

        } else {
            HTTP::redirect("/rooms.php", "error=roomdelete");
        }
 
    } else {
        HTTP::redirect("/rooms.php", "error=roomdeletebyid");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/rooms.php", "error=unexpected");
    exit();
}   
?>