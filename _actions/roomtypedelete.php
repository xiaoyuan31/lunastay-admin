<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RoomTypesTable;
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
        
        $table = new RoomTypesTable(new MySQL);
        $old_record = $table->findById($_POST['id']);
        $deleted = $table->suspend($_POST['id']);
        $new_record = $table->findById($_POST['id']);

        if($deleted > 0) {
            
            // Create Log
            $userLogTbl = new UserLogTable(new MySQL);
            $userLogTbl->createLog(
                $user->staff_id,
                'roomtype_delete',
                'roomtypes',
                $_POST['id'],
                $old_record, $new_record
            );

            HTTP::redirect("/roomtypes.php", "success=roomtypedelete");

        } else {
            HTTP::redirect("/roomtypes.php", "error=roomtypedelete");
        }
 
    } else {
        HTTP::redirect("/roomtypes.php", "error=roomtypedelete");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/roomtypes.php", "error=unexpected");
    exit();
}   
?>