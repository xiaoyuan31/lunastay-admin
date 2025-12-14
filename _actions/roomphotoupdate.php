<?php 

// error_reporting(E_ALL);
// ini_set('display_errors', 1);


include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RoomsTable;
use Libs\Database\UserLogTable;
use Helpers\HTTP;


try {
session_start();

 $table = new RoomsTable(new MySQL);

    // auth check
    $user = $_SESSION['user'] ?? null;
    if (!$user) {
        HTTP::redirect("/index.php", "incorrect=login");
        exit();
    }

    $room_id = $_POST['room_id'];

    if (!$room_id) {
        HTTP::redirect("/roomphoto.php", "error=missingfields&id=" . urlencode($_POST['room_id']));
        exit();
    }

   
    

// ======================================================
// 1. DELETE COVER PHOTO
// ======================================================
if (isset($_POST['delete_cover'])) {

    // Get existing cover photo
    $cover = $table->getCoverImage($room_id);

    if ($cover) {
        @unlink("./uploads/rooms/" . $cover);
    }

    // Remove from DB
    $table->deleteCover($room_id);
}



// ======================================================
// 2. DELETE SELECTED GALLERY PHOTOS
// ======================================================
if (!empty($_POST['delete_gallery'])) {

    foreach ($_POST['delete_gallery'] as $photo_id) {

        // Get photo name
       $photo = $table->getGalleryImageByPhotoID($photo_id);

        if ($photo) {
            @unlink("./uploads/rooms/" . $photo->photo_url);
        }

        // Delete from DB
        $table->deletePhotoByID($photo_id);
    }
}



// ======================================================
// 3. UPLOAD NEW COVER PHOTO (REPLACE OLD)
// ======================================================
if (!empty($_FILES['new_cover']['name'])) {

    // Delete old cover
    $table->deleteCover($room_id);
    

    // Upload new cover
    $fileName = time() . "_" . $_FILES['new_cover']['name'];
    move_uploaded_file($_FILES['new_cover']['tmp_name'], "uploads/rooms/" . $fileName);

    // Insert into DB
    $table->uploadImages($room_id, $fileName, 1);
}



// ======================================================
// 4. UPLOAD NEW GALLERY PHOTOS (MULTIPLE)
// ======================================================
if (!empty($_FILES['new_gallery']['name'][0])) {

    foreach ($_FILES['new_gallery']['tmp_name'] as $i => $tmp) {

        if ($tmp == "") continue;

        $fileName = time() . "_" . $_FILES['new_gallery']['name'][$i];
        move_uploaded_file($tmp, "./uploads/rooms/" . $fileName);

         $table->uploadImages($room_id, $fileName, 0);
    }
}


 $userLogTbl = new UserLogTable(new MySQL);
        $userLogTbl->createLog(
            $user->staff_id,
            'room_photo_update',
            'room_photos',
            $id,
            "",""
        );

HTTP::redirect("/roomphoto.php", "success=photo-update&id=" . urlencode($room_id));

    } catch (Exception $e) {
    echo $e->intl_get_error_message();
   exit();
}