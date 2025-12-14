<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include("../vendor/autoload.php");    


use Libs\Database\MySQL;
use Libs\Database\StaffsTable;
use Helpers\HTTP;
use Libs\Database\RoleLinksTable;
use Libs\Database\UserLogTable;


$email = $_POST['email'];
$password = $_POST['password'];

$table = new StaffsTable(new MySQL);
$tblRoleLinks = new RoleLinksTable(new MySQL);
$user = $table->find($email, $password);

if($user) {
    if($user->active_status === 0) {
        HTTP::redirect("/index.php", "suspended=account");
    }

    session_start();
    $_SESSION['user'] = $user;
    $_SESSION['selectedPage'] = "Dashboard";
    $_SESSION['user_role_links'] = $tblRoleLinks->findActiveRoleLinksByRole($user->role_id);
       
    
    // Create Log
    $userLogTbl = new UserLogTable(new MySQL);
    $userLogTbl->createLog(
        $user->staff_id,
        'login',
        'staffs',
        $user->staff_id,
        $user, ''
    );
    

    HTTP::redirect("/dashboard.php", "page=Dashboard");
} else {
    HTTP::redirect("/index.php", "incorrect=login");
}
