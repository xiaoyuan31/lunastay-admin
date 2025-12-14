<?php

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

    if(isset($_POST['role-name']) && isset($_POST['role-description'])) {


        $table = new RolesTable(new MySQL);
        $role = $table->find($_POST['role-name']);

        if($role)  {
            HTTP::redirect("/roleform.php", "exists=role");
        } else {
            $last_inserted_id = $table->create($_POST);

            if($last_inserted_id > 0) {

                 // Create Log
                $userLogTbl = new UserLogTable(new MySQL);
                $userLogTbl->createLog(
                    $user->staff_id,
                    'role_create',
                    'roles',
                    $last_inserted_id,
                    '', $_POST
                );

                HTTP::redirect("/roleform.php", "success=rolecreated");
            } else {
                HTTP::redirect("/roleform.php", "error=rolecreate");
            }
        }

    } else {
        HTTP::redirect("/roleform.php", "error=rolecreate");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/roleform.php", "error=unexpected");
    exit();
}

?>
