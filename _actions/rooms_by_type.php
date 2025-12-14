<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RoomsTable;
use Helpers\Auth;

try {
    // optional auth check
    Auth::check();

    $type_id = isset($_GET['type_id']) ? (int)$_GET['type_id'] : 0;
    if ($type_id <= 0) {
        echo json_encode([]);
        exit;
    }

    $table = new RoomsTable(new MySQL);
    $rooms = $table->findByRoomType($type_id);

    $out = [];
    foreach ($rooms as $r) {
        $out[] = [
            'room_id'   => $r->room_id,
            'room_number' => $r->room_number,
            'base_price'     => isset($r->base_price) ? (float)$r->base_price : 0.0,
            'room_status' => $r->room_status,
        ];
    }

    echo json_encode($out, JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([]);
}