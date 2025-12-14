<?php

include("../vendor/autoload.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);


use Libs\Database\MySQL;
use Libs\Database\PaymentMethodTable;
use Libs\Database\StaffsTable;
use Helpers\HTTP;
use Libs\Database\paymentmethodLinksTable;
use Libs\Database\UserLogTable;


try{

    $user = null;
    session_start();
    if(isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
    } else {
        HTTP::redirect("/index.php", "incorrect=login");
    }

    if(isset($_POST['name'])) {


        $table = new PaymentMethodTable(new MySQL);
        $paymentmethod = $table->find($_POST['name']);

        if($paymentmethod)  {
            HTTP::redirect("/paymentmethodform.php", "exists=paymentmethod");
        } else {
            $last_inserted_id = $table->create($_POST);

            if($last_inserted_id > 0) {

                 // Create Log
                $userLogTbl = new UserLogTable(new MySQL);
                $userLogTbl->createLog(
                    $user->staff_id,
                    'paymentmethod_create',
                    'paymentmethods',
                    $last_inserted_id,
                    '', $_POST
                );

                HTTP::redirect("/paymentmethodform.php", "success=paymentmethodcreated");
            } else {
                HTTP::redirect("/paymentmethodform.php", "error=paymentmethodcreate");
            }
        }

    } else {
        HTTP::redirect("/paymentmethodform.php", "error=paymentmethodcreate");
    }

} catch (Exception $e) {
//    echo $e->getMessage();
   HTTP::redirect("/paymentmethodform.php", "error=unexpected");
    exit();
}

?>
