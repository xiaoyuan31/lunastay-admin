<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\StaffsTable;
use Helpers\HTTP;
use Libs\Database\RoleLinksTable;
use Libs\Database\UserLogTable;

$table = new StaffsTable(new MySQL);

if(!isset($_POST['fullname']) || !isset($_POST['email']) || !isset($_POST['username']) || !isset($_POST['password'])) {
    HTTP::redirect("/register.php", "error=Please fill in all required fields.");
}
else if($table->checkAccountExists($_POST['email'], $_POST['username'])) {
    HTTP::redirect("/register.php", "error=Account with this email or username already exists.");
} 
else {

   $insert_value = [
        "fullname" => $_POST['fullname'],
        "email" => $_POST['email'],
        "username" => $_POST['username'],
        "role_id" => 1,
        "password" => $_POST['password'],
        "active_status" => 1
   ];
    
   $last_inserted_id = $table->register($insert_value);

    // Create Log
        $userLogTbl = new UserLogTable(new MySQL);
        $userLogTbl->createLog(
            $last_inserted_id,
            'register',
            'staffs',
            $last_inserted_id,
             '', $insert_value
        );


    HTTP::redirect("/index.php", "register=success");

}

