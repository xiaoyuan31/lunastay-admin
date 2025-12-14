<?php 

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RolesTable;
use Libs\Database\StaffsTable;
use Libs\Database\RoomTypesTable;
use Helpers\HTTP;
use Libs\Database\RoleLinksTable;
use Libs\Database\RoomsTable;
use Libs\Database\UserLogTable;

try{

    $user = null;
    session_start();
    if(isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
    } else {
        HTTP::redirect("/index.php", "incorrect=login");
    }

        $table = new RoomsTable(new MySQL);
        $rec = $table->findByRoomNumber($_POST['room_number']);

        if($_POST['active_status'] == 'on'){
            $_POST['active_status'] = 1;
        }else {
            $_POST['active_status'] = 0;
        }
 
        if($rec != null)  {
            HTTP::redirect("/roomform.php", "exists=room_number");
        } else {


            if(((int)$_POST['base_price']) < 0 || ((int)$_POST['base_price']) > 100) {
                HTTP::redirect("/roomform.php", "error=base_price");
                exit();
            }

            if(((int)$_POST['size_sqft']) < 0 || ((int)$_POST['size_sqft']) > 999) {
                HTTP::redirect("/roomform.php", "error=size_sqft");
                exit();
            }

            
            if(((int)$_POST['max_guests']) > 0 && ((int)$_POST['max_guests']) <= 10) {

                $lastInsertId = $table->create($_POST);

            if($lastInsertId > 0) {

                // ==== COVER PHOTO ====
                $coverName = null;
                if (!empty($_FILES['cover_photo']['name'])) {
                    $coverName = time() . "_" . $_FILES['cover_photo']['name'];
                    move_uploaded_file($_FILES['cover_photo']['tmp_name'], "uploads/rooms/$coverName");

                    $table->uploadImages($lastInsertId, $coverName, 1);
                }


                // ==== MULTIPLE GALLERY PHOTOS ====
                foreach ($_FILES['gallery_photos']['tmp_name'] as $i => $tmpName) {
                    if ($tmpName == "") continue;

                    $fileName = time() . "_" . $_FILES['gallery_photos']['name'][$i];
                    move_uploaded_file($tmpName, "uploads/rooms/gallery/$fileName");

                   $table->uploadImages($lastInsertId, $fileName, 0);
                }
                
                // Create Log
                    $userLogTbl = new UserLogTable(new MySQL);
                    $userLogTbl->createLog(
                            $user->staff_id,
                            'room_create',
                            'rooms',
                            $lastInsertId,
                            '', $_POST
                        );

                HTTP::redirect("/roomform.php", "success=roomcreated");

         
            
            } else {
                HTTP::redirect("/roomform.php", "error=roomcreate");
            }

        
        } else {
             HTTP::redirect("/roomform.php", "error=guestsize");
        }
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/roomform.php", "error=unexpected");
    exit();
}

?>
