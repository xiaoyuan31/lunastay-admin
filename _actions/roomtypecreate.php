<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RolesTable;
use Libs\Database\StaffsTable;
use Libs\Database\RoomTypesTable;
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

    if(isset($_POST['name']) && isset($_POST['description']) && isset($_POST['short_code']) && isset($_POST['base_price'])) {


        $table = new RoomTypesTable(new MySQL);
        $rec = $table->findByname($_POST['name']);

        if($_POST['active_status'] == 'on'){
            $_POST['active_status'] = 1;
        }else {
            $_POST['active_status'] = 0;
        }
 
        if(count($rec) > 0)  {
            HTTP::redirect("/roomtypesform.php", "exists=name");
        } else {
            $lastInsertId = $table->create($_POST);

            if($lastInsertId > 0) {
                
            // Create Log
            $userLogTbl = new UserLogTable(new MySQL);
            $userLogTbl->createLog(
                    $user->staff_id,
                    'roomtype_create',
                    'roomtypes',
                    $lastInsertId,
                    '', $_POST
                );

                HTTP::redirect("/roomtypesform.php", "success=roomtypecreated");
            } else {
                HTTP::redirect("/roomtypesform.php", "error=roomtypecreate");
            }
        }

    } else {
        HTTP::redirect("/roomtypesform.php", "error=roomtypecreate");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/roomtypesform.php", "error=unexpected");
    exit();
}

?>
