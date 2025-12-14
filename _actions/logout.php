<?php

include("../vendor/autoload.php");    


use Libs\Database\MySQL;
use Libs\Database\StaffsTable;
use Helpers\HTTP;
use Libs\Database\RoleLinksTable;
use Libs\Database\UserLogTable;

session_start();

 if(isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
        // Create Log
        $userLogTbl = new UserLogTable(new MySQL);
        $userLogTbl->createLog(
            $user->staff_id,
            'logout',
            'staffs',
            $user->staff_id,
            $user, ''
        );

        unset($_SESSION['user']); 
        header("location: ../index.php");
} else {
        HTTP::redirect("/index.php", "incorrect=login");
}

