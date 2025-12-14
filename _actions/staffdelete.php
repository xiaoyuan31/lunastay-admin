<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RolesTable;
use Libs\Database\StaffsTable;
use Helpers\HTTP;
use Libs\Database\RoleLinksTable;
use Libs\Database\UserLogTable;



try{

    $user = null;
    session_start();
    if(isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
    } else {
        HTTP::redirect("/index.php", "incorrect=login");
    }

    if(isset($_POST['staff-id'])) {        
        
        $table = new StaffsTable(new MySQL);
        $old_data = $table->findByID($_POST['staff-id']);
        $deleted = $table->suspend($_POST['staff-id']);

        if($deleted) {
            // Create Log
            $new_data = $table->findByID($_POST['staff-id']);

            $userLogTbl = new UserLogTable(new MySQL);
            $userLogTbl->createLog(
                    $user->staff_id,
                    'staff_delete',
                    'staffs',
                    $_POST['staff-id'],
                    $old_data, $new_data
                );

            HTTP::redirect("/staffs.php", "success=staffdeleted");
        } else {
            HTTP::redirect("/staffs.php", "error=staffdelete");
        }
 
    } else {
        HTTP::redirect("/staffs.php", "error=staffdelete");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/staffs.php", "error=unexpected");
    exit();
}   
?>