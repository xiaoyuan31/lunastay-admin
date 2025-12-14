<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\StaffsTable;
use Helpers\Auth;
use Helpers\HTTP;
use Libs\Database\UserLogTable;

$auth = Auth::check();

$name = $_FILES['photo']['name'];
$type = $_FILES['photo']['type'];
$tmp_name = $_FILES['photo']['tmp_name'];

if($type == "image/jpeg" or $type == "image/png") {
    $table = new StaffsTable(new MySQL);

    $old_data = $table->findByID($auth->staff_id)[0];

    $table->updatePhoto($auth->staff_id, $name);

    $auth->photo = $name;

    move_uploaded_file($tmp_name, "./photos/$name");

    $new_data = $table->findByID($auth->staff_id)[0];
    // Create Log

    $userLogTbl = new UserLogTable(new MySQL);
    $userLogTbl->createLog(
                        $auth->staff_id,
                        'update_profile_image',
                        'staffs',
                        $auth->staff_id,
                        $old_data, $new_data 
                    );

    HTTP::redirect("/profile.php");
} else {
    HTTP::redirect("/profile.php", "error=type");
}
