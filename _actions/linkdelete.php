<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\LinksTable;
use Helpers\HTTP;
use Libs\Database\UserLogTable;

try{

    $user = null;
    session_start();
    if(isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
    } else {
        HTTP::redirect("/index.php", "incorrect=login");
    }

    if(isset($_POST['link-id'])) {        
        
        $table = new LinksTable(new MySQL);
        $old_record = $table->findById($_POST['link-id']);
        $deleted = $table->updateInactive($_POST['link-id']);
        $new_record = $table->findById($_POST['link-id']);

        if($deleted) {
            
            // Create Log
            $userLogTbl = new UserLogTable(new MySQL);
            $userLogTbl->createLog(
                $user->staff_id,
                'link_delete',
                'links',
                $_POST['link-id'],
                $old_record, $new_record
            );

            HTTP::redirect("/links.php", "success=linkdeleted");

        } else {
            HTTP::redirect("/links.php", "error=linkdelete");
        }
 
    } else {
        HTTP::redirect("/links.php", "error=linkdelete");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/links.php", "error=unexpected");
    exit();
}   
?>