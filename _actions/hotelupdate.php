<?php 


error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\HotelsTable;
use Libs\Database\UserLogTable;
use Helpers\HTTP;

try {
    session_start();

    // auth check
    $user = $_SESSION['user'] ?? null;
    if (!$user) {
        HTTP::redirect("/index.php", "incorrect=login");
        exit();
    }

    // fetch & sanitize inputs
    $hotel_id   = $_POST['hotel_id'] ?? 1;
    $_POST['name']      = isset($_POST['name']) ? trim($_POST['name']) : '';
    $_POST['location'] = isset($_POST['location']) ? trim($_POST['location']) : '';
    $_POST['description']  = isset($_POST['description']) ? trim($_POST['description']) : '';
    $_POST['rating']  = isset($_POST['rating']) ? trim($_POST['rating']) : '0';
    $_POST['contact_info']  = isset($_POST['contact_info']) ? trim($_POST['contact_info']) : '';

    if (!$hotel_id) {
        HTTP::redirect("/hotelform.php", "error=missingfields&id=" . urlencode($hotel_id));
        exit();
    }

    $table = new HotelsTable(new MySQL);

    // get old record for log
    $old_record = $table->findById($hotel_id);

    $ok = false;

    if (!$old_record) {
       $old_record= "";
       $ok =  $table->create($_POST);
    } else {
       $ok = $table->update($_POST);
    }

    if ($ok) {
        $new_record = $table->findById($hotel_id);

        // Create Log
        $userLogTbl = new UserLogTable(new MySQL);
        $userLogTbl->createLog(
            $user->staff_id,
            'hotel_update',
            'hotels',
            $hotel_id,
            $old_record,
            $new_record
        );

        HTTP::redirect("/hotelform.php", "success=hotel-updated&id=" . urlencode($hotel_id));
        exit();
    } else {
        // debug write to logs for investigation
        //@file_put_contents(__DIR__ . '/../logs/linkupdate_debug.log', "[" . date('c') . "] update failed for id={$hotel_id}\nPOST: " . print_r($_POST, true) . "\n\n", FILE_APPEND);
       // HTTP::redirect("/linkedit.php", "error=updatefailed&id=" . urlencode($hotel_id));
        exit();
    }

} catch (Exception $e) {
    echo $e->intl_get_error_message();
   // @file_put_contents(__DIR__ . '/../logs/linkupdate_error.log', "[" . date('c') . "] " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n\n", FILE_APPEND);
   // HTTP::redirect("/linkedit.php", "error=unexpected&id=" . urlencode($hotel_id ?? ''));
    exit();
}