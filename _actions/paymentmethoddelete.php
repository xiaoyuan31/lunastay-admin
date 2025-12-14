<?php

include("../vendor/autoload.php");

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

use Libs\Database\MySQL;
use Libs\Database\PaymentMethodTable;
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

    if(isset($_POST['id'])) {        
        
        $table = new PaymentMethodTable(new MySQL);
        $old_data = $table->findById($_POST['id']);
        $deleted = $table->updateInactive($_POST['id']);
        
        if($deleted) {
            $new_data = $table->findById($_POST['id']);

            // Create Log
            $userLogTbl = new UserLogTable(new MySQL);
            $userLogTbl->createLog(
                   $user->staff_id,
                    'paymentmethod_delete',
                    'paymentmethods',
                    $_POST['id'],
                    $old_data, $new_data
                );

            HTTP::redirect("/paymentmethod.php", "success=paymentmethoddelete");
        } else {
            HTTP::redirect("/paymentmethod.php", "error=paymentmethoddelete");
        }

    } else {
        HTTP::redirect("/paymentmethod.php", "error=fieldmissing");
    }

} catch (Exception $e) {
   HTTP::redirect("/paymentmethod.php", "error=unexpected");
    exit();
}   
?>