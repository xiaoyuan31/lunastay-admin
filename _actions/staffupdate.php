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
        $rec = $table->findByusernameNotwithcurrentID($_POST['username'], $_POST['staff_id']);

        if($_POST['active_status'] == 'on'){
            $_POST['active_status'] = 1;
        }else {
            $_POST['active_status'] = 0;
        }
 
        if(count($rec) > 0)  {
            HTTP::redirect("/staffedit.php", "exists=username&id=".$_POST['staff_id']);
        } else {
           
            $old_data = $table->findByID($_POST['staff_id']);

            $row_count = $table->update($_POST);

            if($row_count > 0) {

                 // Create Log
                $new_data = $table->findByID($_POST['staff_id']);

                $userLogTbl = new UserLogTable(new MySQL);
                $userLogTbl->createLog(
                        $user->staff_id,
                        'staff_update',
                        'staffs',
                        $_POST['staff_id'],
                        $old_data, $new_data
                    );

                HTTP::redirect("/staffedit.php", "success=editstaffd&id=".$_POST['staff_id']);
            } else {
                HTTP::redirect("/staffedit.php", "error=savestaff&id=".$_POST['staff_id']);
            }
        }

    } else {
        HTTP::redirect("/staffedit.php", "error=fieldrequire&id=".$_POST['staff_id']);
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/staffedit.php", "error=unexpected");
    exit();
}

?>
