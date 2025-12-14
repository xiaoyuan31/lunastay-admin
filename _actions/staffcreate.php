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

    if(isset($_POST['fullname']) && isset($_POST['username']) && isset($_POST['email'])) {


        $table = new StaffsTable(new MySQL);
        $rec = $table->findByusername($_POST['username']);

        if($_POST['active-status'] == 'on'){
            $_POST['active-status'] = 1;
        }else {
            $_POST['active-status'] = 0;
        }
 
        if(count($rec) > 0)  {
            HTTP::redirect("/staffsform.php", "exists=username");
        } else {
            $lastInsertId = $table->create($_POST);

            if($lastInsertId > 0) {
                
            // Create Log
            $userLogTbl = new UserLogTable(new MySQL);
            $userLogTbl->createLog(
                    $user->staff_id,
                    'staff_create',
                    'staffs',
                    $lastInsertId,
                    '', $_POST
                );

                HTTP::redirect("/staffsform.php", "success=linkcreated");
            } else {
                HTTP::redirect("/staffsform.php", "error=linkcreate");
            }
        }

    } else {
        HTTP::redirect("/staffsform.php", "error=linkcreate");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/staffsform.php", "error=unexpected");
    exit();
}

?>
