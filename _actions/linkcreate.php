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

    if(isset($_POST['link-name']) && isset($_POST['link-font-icon']) && isset($_POST['link-url'])) {


        $table = new LinksTable(new MySQL);
        $link = $table->find($_POST['link-name']);

        if($link)  {
            HTTP::redirect("/linkform.php", "exists=link");
        } else {
            $created = $table->create($_POST);

            if($created) {
               
                // Create Log
                $userLogTbl = new UserLogTable(new MySQL);
                $userLogTbl->createLog(
                    $user->staff_id,
                    'link_create',
                    'links',
                    $created,
                    '', $_POST
                );

                 HTTP::redirect("/linkform.php", "success=linkcreated");

                
            } else {
                HTTP::redirect("/linkform.php", "error=linkcreate");
            }
        }

    } else {
        HTTP::redirect("/linkform.php", "error=linkcreate");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/linkform.php", "error=unexpected");
    exit();
}

?>
