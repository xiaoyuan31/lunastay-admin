<?php

namespace Libs\Database;

use PDOException;
use PDO;

class BookingsTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    function isRoomAvailable($room_id, $check_in, $check_out)
    {
        try{
        $stmt = $this->db->prepare("
            SELECT distinct booking_id FROM booking
            WHERE room_id = :room_id
            AND (check_in_date < :check_out
            AND check_out_date > :check_in)
            AND active_status = 1
        ");

        $stmt->execute([
            ':room_id' => $room_id,
            ':check_in' => $check_in,
            ':check_out' => $check_out,
        ]);

        return $stmt->rowCount() === 0; // true = available
    }catch ( Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }


    function isRoomAvailableByCurrentBooking($room_id, $check_in, $check_out, $current_booking)
    {
        try{
        $stmt = $this->db->prepare("
            SELECT distinct booking_id FROM booking
            WHERE room_id = :room_id
            AND (check_in_date < :check_out
            AND check_out_date > :check_in)
            AND active_status = 1
            and booking_id != :booking_id
        ");

        $stmt->execute([
            ':room_id' => $room_id,
            ':check_in' => $check_in,
            ':check_out' => $check_out,
            ':booking_id' => $current_booking
        ]);

        return $stmt->rowCount() === 0; // true = available
    }catch ( Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }

    public function getTotalGuests() {
        try {
           $statement = $this->db->prepare("SELECT COUNT(guest_id) as total_guest FROM guests where active_status = 1");
            $statement->execute();

            // Fetch the row as an associative array
            $total_records = $statement->fetch(PDO::FETCH_ASSOC);

            // Access the 'total' column
            $total = $total_records['total_guest'];

            return $total;
        }catch ( Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }
    

    public function getTotalInThisMonth() {
        try {
           $statement = $this->db->prepare("SELECT SUM(total_price) AS month_total
                FROM booking
                WHERE YEAR(check_in_date) = YEAR(CURDATE())
                AND MONTH(check_in_date) = MONTH(CURDATE())");
            $statement->execute();

            // Fetch the row as an associative array
            $total_records = $statement->fetch(PDO::FETCH_ASSOC);

            // Access the 'total' column
            $total = $total_records['month_total'];

            return $total;
        }catch ( Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }


    public function getTotalRecord() {
        try {
           $statement = $this->db->prepare("SELECT COUNT(booking_id) AS total FROM booking");
            $statement->execute();

            // Fetch the row as an associative array
            $total_records = $statement->fetch(PDO::FETCH_ASSOC);

            // Access the 'total' column
            $total = $total_records['total'];

            return $total;
        }catch ( Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }

    public function create($data) {

        
            $statment = $this->db->prepare(
                "INSERT INTO `booking`( `guest_id`, `room_id`, `check_in_date`, 
                `check_out_date`, `nights`, `total_price`, `booking_status`, `payment_status`, 
                `created_at`, `updated_at`, `active_status`, `created_by`, `payment_method`) 
                VALUES (:guest_id,:room_id,:check_in_date,:check_out_date,:nights,
                :total_price,:booking_status,:payment_status, NOW(), NOW(),:active_status, :created_by, :payment_method)");
            

            $created = $statment->execute($data);

            if($created) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }

    }

    public function updateInactive($booking_id) {
        $statment = $this->db->prepare(
            "UPDATE booking SET 
            active_status = 0
            WHERE booking_id = :booking_id"
        );

        return $statment->execute([
            "booking_id" => $booking_id
        ]);
    }

    public function update($data) {

        $statment = $this->db->prepare(
                "UPDATE `booking` SET `guest_id`=:guest_id, `room_id`=:room_id, `check_in_date`=:check_in_date, 
                `check_out_date`=:check_out_date, `nights`=:nights, `total_price`=:total_price, `booking_status`=:booking_status, `payment_status`=:payment_status, 
                 `updated_at`= NOW(), `active_status`=:active_status, `created_by`=:created_by, `payment_method`=:payment_method
                 WHERE `booking_id`=:booking_id ");
            
             
            $created = $statment->execute($data);

            if($created) {
                return true;
            } else {
                return false;
            }

    }

    public function findByBookingNumber($booking_number, $page) {
            try {
                
                $limit = 15;

                $offset = ($page - 1) * $limit;

                $sql = "SELECT DISTINCT booking.*, guests.full_name, guests.email,
                 guests.phone_number, rooms.room_number, rooms.base_price,  guests.id_type, guests.id_number, rooms.room_type,
                 roomtypes.name as room_type_name, rooms.bed_type
                    FROM `booking`, `guests`, `rooms`, `roomtypes`
                    WHERE booking.guest_id = guests.guest_id
                    and booking.room_id = rooms.room_id
                    and booking.booking_id like '".$booking_number."%' order by booking_id desc LIMIT ".$limit." OFFSET ".$offset;

                $statement = $this->db->prepare(
                    $sql 
                );

            $statement->execute();

            $records = $statement->fetchAll();

            return $records;

            } catch ( Exception $ex) {
                echo $ex->getMessage();
                exit();
            }
    }

    public function getBookingByID($booking_number) {
            try {
                
                $sql = "SELECT DISTINCT booking.*, guests.full_name, guests.email,
                 guests.phone_number, rooms.room_number, rooms.base_price,  guests.id_type, guests.id_number, roomtypes.name as roomtype, rooms.bed_type, booking.total_price, booking.check_in_date, booking.check_out_date, booking.nights,
                  roomtypes.name as room_type_name, rooms.bed_type
                    FROM `booking`, `guests`, `rooms`, `roomtypes`
                    WHERE booking.guest_id = guests.guest_id
                    and booking.room_id = rooms.room_id
                    
                    and rooms.room_type = roomtypes.id
                    and booking.booking_id = :booking_id";

                $statement = $this->db->prepare(
                    $sql 
                );

            $statement->execute(['booking_id' => $booking_id]);

            $records = $statement->fetchAll();

            return $records;

            } catch ( Exception $ex) {
                echo $ex->getMessage();
                exit();
            }
    }

    public  function getByPage($page) {

            try {
                
                $limit = 15;

                $offset = ($page - 1) * $limit;

                $sql = "SELECT DISTINCT booking.*, guests.full_name, guests.email,
                 guests.phone_number, rooms.room_number, rooms.base_price,  guests.id_type, guests.id_number, rooms.room_type, 
                 roomtypes.name as room_type_name, rooms.bed_type
                    FROM `booking`, `guests`, `rooms`, `roomtypes`
                    WHERE booking.guest_id = guests.guest_id
                    and roomtypes.id = rooms.room_type
                    and booking.room_id = rooms.room_id
                    order by booking_id desc LIMIT ".$limit." OFFSET ".$offset;

                $statement = $this->db->prepare(
                    $sql 
                );

            $statement->execute();

            $records = $statement->fetchAll();

            return $records;

            } catch ( Exception $ex) {
                echo $ex->getMessage();
                exit();
            }
        }

        public function findByID($id) {
              try {
                
                $sql = "SELECT DISTINCT booking.*, guests.full_name, guests.email,
                 guests.phone_number, rooms.room_number, rooms.base_price, guests.id_type, guests.id_number, rooms.room_type
                    FROM `booking`, `guests`, `rooms`, `roomtypes`
                    WHERE booking.guest_id = guests.guest_id
                    and booking.room_id = rooms.room_id
                    and booking.booking_id = ".$id;

                $statement = $this->db->prepare(
                    $sql 
                );

            $statement->execute();

            $records = $statement->fetchAll();

            return $records[0];

            } catch ( Exception $ex) {
                echo $ex->getMessage();
                exit();
            }
        }

}