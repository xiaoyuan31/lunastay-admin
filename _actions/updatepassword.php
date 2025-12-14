<?php 

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\StaffsTable;
use Helpers\HTTP;
use Helpers\Auth;
use Libs\Database\RoleLinksTable;
use Libs\Database\UserLogTable;

try {

$currentps = $_POST['currentps'];
$password = $_POST['newps'];
$confirmps = $_POST['confirmps'];

function password_strength_score(string $pw): int {
    $score = 0;
    if (strlen($pw) >= 8) $score++;
    if (preg_match('/[A-Z]/', $pw)) $score++;
    if (preg_match('/[a-z]/', $pw)) $score++;
    if (preg_match('/\d/', $pw)) $score++;
    if (preg_match('/[\W_]/', $pw)) $score++;
    return $score;
}

$user = Auth::check();

$table = new StaffsTable(new MySQL);
$user = $table->find($user->email, $currentps);

if(isset($user) && $user != false) {
    if($_POST['newps'] == $_POST['confirmps']) {

        $score = password_strength_score($password);
        if ($score < 4) {
            HTTP::redirect("/editpassword.php", "error=password too weak. Use 8+ chars, upper + lower + number + special.");
            exit();
        } else {
            $table->changePassword($user->staff_id, $_POST['newps']);

            // Create Log

            $userLogTbl = new UserLogTable(new MySQL);
            $userLogTbl->createLog(
                        $user->staff_id,
                        'change_password',
                        'staffs',
                        $user->staff_id,
                        '', ''
                    );


            HTTP::redirect("/editpassword.php", "success=saved password.");
        }

    } else {
        HTTP::redirect("/editpassword.php", "error=new password and confirm password are not the same");
    }
} else {
    HTTP::redirect("/editpassword.php", "error=current password is not correct.");
}

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/editpassword.php", "error=unexpected");
    exit();
}








