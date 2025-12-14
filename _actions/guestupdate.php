<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RolesTable;
use Libs\Database\GuestsTable;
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

    if(isset($_POST['full_name']) && isset($_POST['email']) && isset($_POST['phone_number'])) {


        $table = new GuestsTable(new MySQL);
        $rec = $table->findbyPhoneNotWIthGuestID($_POST['phone_number'], $_POST['guest_id']);

 
        if(count($rec) > 0)  {
            HTTP::redirect("/guestedit.php", "exists=phonenumber&id=".$_POST['guest_id']);
        } else {
           
            $old_data = $table->findByID($_POST['guest_id']);

            $row_count = $table->update($_POST);

            if($row_count > 0) {

                 // Create Log
                $new_data = $table->findByID($_POST['guest_id']);

                $userLogTbl = new UserLogTable(new MySQL);
                $userLogTbl->createLog(
                        $user->staff_id,
                        'staff_update',
                        'staffs',
                        $_POST['guest_id'],
                        $old_data, $new_data
                    );

                HTTP::redirect("/guestedit.php", "success=editguest&id=".$_POST['guest_id']);
            } else {
                HTTP::redirect("/guestedit.php", "error=saveguest&id=".$_POST['guest_id']);
            }
        }

    } else {
        HTTP::redirect("/guestedit.php", "error=fieldrequire&id=".$_POST['guest_id']);
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/guestedit.php", "error=unexpected");
    exit();
}

?>
