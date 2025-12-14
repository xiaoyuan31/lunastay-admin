<?php

include("../vendor/autoload.php");

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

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

    if(isset($_POST['role-id'])) {        
        
        $table = new RolesTable(new MySQL);
        $old_data = $table->findById($_POST['role-id']);
        $deleted = $table->updateInactive($_POST['role-id']);
        
        if($deleted) {
            $new_data = $table->findById($_POST['role-id']);

            // Create Log
            $userLogTbl = new UserLogTable(new MySQL);
            $userLogTbl->createLog(
                   $user->staff_id,
                    'role_delete',
                    'roles',
                    $_POST['role-id'],
                    $old_data, $new_data
                );

            HTTP::redirect("/roles.php", "success=roledeleted");
        } else {
            HTTP::redirect("/roles.php", "error=roledelete");
        }

    } else {
        HTTP::redirect("/roles.php", "error=roledelete");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/roles.php", "error=unexpected");
    exit();
}   
?>