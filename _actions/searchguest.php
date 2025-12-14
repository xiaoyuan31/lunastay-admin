<?php 

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\GuestsTable;
use Helpers\HTTP;
use Libs\Database\UserLogTable;

try{

if($_POST['guest_phone']) {
    

}

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/bookingform.php", "error=unexpected");
    exit();
}
