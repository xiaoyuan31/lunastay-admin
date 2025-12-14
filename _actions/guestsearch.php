<?php
include("../vendor/autoload.php");
header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

use Libs\Database\MySQL;
use Libs\Database\GuestsTable;
use Helpers\HTTP;
use Libs\Database\UserLogTable;


$keyword = trim($_GET['q'] ?? '');


$table = new GuestsTable(new MySQL);
$guest_result = $table->searchGuest($keyword);

echo json_encode($guest_result);
// print_r($guest_result);


