<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RoomsTable;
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

    $id = $_POST['room_id'];
    $_POST['active_status']    = (isset($_POST['active_status']) && $_POST['active_status'] == 'on') ? 1 : 0;

    if (!$id) {
        HTTP::redirect("/roomedit.php", "error=missingfields&id=" . urlencode($_POST['room_id']));
        exit();
    }


         if(((int)$_POST['base_price']) < 0 || ((int)$_POST['base_price']) > 100) {
                HTTP::redirect("/roomedit.php", "error=base_price&id=" . urlencode($id));
                exit();
            }

            if(((int)$_POST['size_sqft']) < 0 || ((int)$_POST['size_sqft']) > 999) {
              
                HTTP::redirect("/roomedit.php", "error=size_sqft&id=" . urlencode($id));
                exit();
            }

            
            if(((int)$_POST['max_guests']) > 0 && ((int)$_POST['max_guests']) <= 10) {


                $table = new RoomsTable(new MySQL);

                $checkedRoomExist = $table->findByRoomNumberForEdit($_POST['room_number'], $id);

                if($checkedRoomExist != null) {
                        // Room Exists
                } else {
                    $old_record = $table->findById($id);

                    if (!$old_record) {
                        HTTP::redirect("/roomedit.php", "error=notfound&id=" . urlencode($id));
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
                    'room_update',
                    'rooms',
                    $id,
                    $old_record,
                    $new_record
                );

                HTTP::redirect("/roomedit.php", "success=room-updated&id=" . urlencode($id));
                exit();
            }
 
                // get old record for log
               
        }

    } else {
        HTTP::redirect("/roomedit.php", "error=guestsize&id=" . urlencode($id));
        exit();
    }

        
} catch (Exception $e) {
    echo $e->intl_get_error_message();
   // @file_put_contents(__DIR__ . '/../logs/linkupdate_error.log', "[" . date('c') . "] " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n\n", FILE_APPEND);
   // HTTP::redirect("/linkedit.php", "error=unexpected&id=" . urlencode($link_id ?? ''));
    exit();
}

?>
