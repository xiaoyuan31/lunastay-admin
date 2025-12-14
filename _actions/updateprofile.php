<?php 

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Optional: log errors to a file (ensure logs/ is writable)
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../logs/php-error.log');


include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\StaffsTable;
use Helpers\HTTP;
use Helpers\Auth;
use Libs\Database\UserLogTable;

$user = Auth::check();
$table = new StaffsTable(new MySQL);

try {
    if(!isset($_POST['fullname']) || !isset($_POST['email']) || !isset($_POST['username'])) {
        HTTP::redirect("/profile.php", "error=Please fill in all required fields.");
    }
    else if($table->checkAccountExistsNotCurrent($_POST['email'], $_POST['username'], $user->staff_id)) {
        HTTP::redirect("/profile.php", "exists=Account with this email or username already exists.");
    } else {
        // Update

         $old_data = $table->findByID($user->staff_id)[0];

        $res = $table->updateProfile($user->staff_id, $_POST['fullname'], $_POST['username'], $_POST['email'], $_POST['bio']);

        $_SESSION['user'] = $table->findByID($user->staff_id)[0];

        // Create Log

        $userLogTbl = new UserLogTable(new MySQL);
        $userLogTbl->createLog(
                        $user->staff_id,
                        'update_profile',
                        'staffs',
                        $user->staff_id,
                        $old_data, $_SESSION['user']
                    );
                    
        HTTP::redirect("/profile.php", "success=saved&id=" . $user->staff_id);
    }
} catch (Exception $e) {
   HTTP::redirect("/profile.php", "error=unexpected");
    exit();
}