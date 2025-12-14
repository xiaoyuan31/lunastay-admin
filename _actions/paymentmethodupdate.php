<?php

include("../vendor/autoload.php");

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

use Libs\Database\MySQL;
use Libs\Database\PaymentMethodTable;
use Libs\Database\StaffsTable;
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

    if(isset($_POST['name']) &&  isset($_POST['id'])) {


        $table = new PaymentMethodTable(new MySQL);
        $paymentmethodId = $_POST['id'];
        $paymentmethod = $table->findById($paymentmethodId);

        if(isset($paymentmethod) == false) {
            throw new Exception("paymentmethod not found.");
        } else {
            $paymentmethod = (object) $paymentmethod;
            $paymentmethod->name = $_POST['name'];
        }
         

        if(isset($_POST['active_status'])) {
            $_POST['active_status'] = '1';
        } else {
            $_POST['active_status'] = '0';
        }

        $old_data = $table->findById($paymentmethodId);
        $table->update($_POST);
        $new_data = $table->findById($paymentmethodId);
       
        // Create Log
        $userLogTbl = new UserLogTable(new MySQL);
        $userLogTbl->createLog(
                    $user->staff_id,
                    'paymentmethod_update',
                    'paymentmethods',
                    $_POST['id'],
                    $old_data, $new_data
                );

        HTTP::redirect("/paymentmethodedit.php", "success=paymentmethod-updated&id=" . $paymentmethodId);
        exit();
        

    } else {    
        HTTP::redirect("/paymentmethodedit.php", "error=missingfields&id=" . $paymentmethodId);
        exit();
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/paymentmethodedit.php", "error=unexpected&id=".$paymentmethodId );
    exit();
}

?>
