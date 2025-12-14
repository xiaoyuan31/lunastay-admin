<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RoomTypesTable;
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
    $id   = $_POST['id'] ?? null;
    $_POST['name']      = isset($_POST['name']) ? trim($_POST['name']) : '';
    $_POST['short_code'] = isset($_POST['short_code']) ? trim($_POST['short_code']) : '';
    $_POST['description']  = isset($_POST['description']) ? trim($_POST['description']) : '';
    $_POST['base_price']  = isset($_POST['base_price']) ? trim($_POST['base_price']) : '0';

    // ensure checkbox always posts (form should provide hidden input default 0)

    $_POST['active_status']    = (isset($_POST['active_status']) && $_POST['active_status'] == 'on') ? 1 : 0;

    if (!$id) {
        HTTP::redirect("/roomtypeedit.php", "error=missingfields&id=" . urlencode($link_id));
        exit();
    }

    $table = new RoomTypesTable(new MySQL);

    // get old record for log
    $old_record = $table->findById($id);

    if (!$old_record) {
        HTTP::redirect("/roomtypeedit.php", "error=notfound&id=" . urlencode($id));
        exit();
    }

    // CALL update with explicit params — adjust to your LinksTable signature if different
    // Preferred: $table->update($id, $name, $font_icon, $link_url, $active)
    $ok = $table->update($_POST);
  

    if ($ok) {
        $new_record = $table->findById($id);

        // Create Log
        $userLogTbl = new UserLogTable(new MySQL);
        $userLogTbl->createLog(
            $user->staff_id,
            'roomtype_update',
            'roomtypes',
            $id,
            $old_record,
            $new_record
        );

        HTTP::redirect("/roomtypeedit.php", "success=roomtype-updated&id=" . urlencode($id));
        exit();
    } else {
        // debug write to logs for investigation
        //@file_put_contents(__DIR__ . '/../logs/linkupdate_debug.log', "[" . date('c') . "] update failed for id={$link_id}\nPOST: " . print_r($_POST, true) . "\n\n", FILE_APPEND);
       // HTTP::redirect("/linkedit.php", "error=updatefailed&id=" . urlencode($link_id));
        exit();
    }

} catch (Exception $e) {
    echo $e->intl_get_error_message();
   // @file_put_contents(__DIR__ . '/../logs/linkupdate_error.log', "[" . date('c') . "] " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n\n", FILE_APPEND);
   // HTTP::redirect("/linkedit.php", "error=unexpected&id=" . urlencode($link_id ?? ''));
    exit();
}

?>
