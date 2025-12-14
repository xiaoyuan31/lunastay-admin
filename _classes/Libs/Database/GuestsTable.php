<?php

namespace Libs\Database;

use PDOException;
use PDO;

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class GuestsTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    public function removeGuestBooking($booking_id, $guest_id) {
        try {
            $statement = $this->db->prepare("DELETE FROM booking_guest WHERE booking_id = :booking_id AND guest_id = :guest_id");
            $statement->execute([
                'booking_id' => $booking_id,
                'guest_id' => $guest_id
            ]);

            return true;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function getGuestsByBookingId($booking_id) {
        try {
            $statement = $this->db->prepare("SELECT g.guest_id, g.full_name, g.email, g.phone_number, g.id_type, g.id_number 
                FROM guests g
                INNER JOIN booking_guest bg ON g.guest_id = bg.guest_id
                WHERE bg.booking_id = :booking_id");

            $statement->execute(['booking_id' => $booking_id]);

            $guests = $statement->fetchAll();

            return $guests;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function saveGuestBooking($booking_id, $guest_ids) {
        try {
            // First, delete existing guest-booking associations for the given booking_id
            // $deleteStmt = $this->db->prepare("DELETE FROM booking_guest WHERE booking_id = :booking_id");
            // $deleteStmt->execute(['booking_id' => $booking_id]);

            // Now, insert new associations
            $insertStmt = $this->db->prepare("INSERT INTO booking_guest (booking_id, guest_id) VALUES (:booking_id, :guest_id)");

            foreach ($guest_ids as $guest_id) {
                $insertStmt->execute([
                    'booking_id' => $booking_id,
                    'guest_id' => $guest_id
                ]);
            }

            return true; // Indicate success

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function searchGuest($keyword) {
    try {
        $sql = "SELECT * FROM guests 
                WHERE full_name LIKE :keyword 
                LIMIT 3";

        $statement = $this->db->prepare($sql);

        // Add wildcard (%) here
        $param = $keyword . '%';

        $statement->bindParam(':keyword', $param, PDO::PARAM_STR);

        $statement->execute();

        return $statement->fetchAll();

    } catch (Exception $ex) {
        echo $ex->getMessage();
        exit();
    }
}
    

    public function getTotalRecord() {
        try {
           $statement = $this->db->prepare("SELECT COUNT(*) AS total FROM guests");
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

    public function getByPage($page)
    {
        try {
            $limit = 15;

            $offset = ($page - 1) * $limit;

            $sql = 'SELECT distinct * from guests 
            order by guest_id desc LIMIT '.$limit.' OFFSET '.$offset;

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

    public function findbyPhoneNotWIthGuestID($phone_number, $guestID) {
        try {


            $statment = $this->db->prepare("SELECT  distinct * from guests
            where guests.phone_number like '".$phone_number."' 
            and guests.guest_id != ".$guestID);

            $statment->execute();

            $guests = [];
            $guests = $statment->fetchall();

            return $guests;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

     public function findByName($name, $page)
    {
        try {

             $limit = 15;

            $offset = ($page - 1) * $limit;

            $statment = $this->db->prepare("SELECT  distinct * from guests
            where guests.full_name like '".$name."%' 
             order by guests.guest_id desc LIMIT ".$limit." OFFSET ".$offset);

            $statment->execute();

            $guests = [];
            $guests = $statment->fetchall();

            return $guests;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function all()
    {
        $statement = $this->db->query(
            "SELECT * FROM guests"
        );

        return $statement->fetchAll();
    }

     public function allByActive()
    {
        $statement = $this->db->query(
            "SELECT * FROM guests where active_status = 1"
        );

        return $statement->fetchAll();
    }

    public function findById($id)
    {
        try {
            $statment = $this->db->prepare("SELECT * FROM guests WHERE guest_id=:id");
            $statment->execute([ "id" => $id ]);

            $guest = $statment->fetch();
           
            if(isset($guest)) {
                return $guest;
            } else {
                return null;
            }

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function find($id_number)
    {
        try {
            $statment = $this->db->prepare("SELECT * FROM guests WHERE id_number like '".$id_number."%' ");
            $statment->execute();

            $link = $statment->fetch();
           
            if($link) {
  
                return [$link];
            }
            

            return false;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function create($data)
    {

        $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);

        $statment = $this->db->prepare(
            "INSERT INTO `guests`( `full_name`, `email`, `phone_number`, 
            `password_hash`, `id_type`, `id_number`, `date_of_birth`, `gender`, 
             `active_status`) 
            VALUES (:full_name,:email,:phone_number,:password_hash,:id_type,
            :id_number,:date_of_birth,:gender,:active_status)");
        

        $created = $statment->execute([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone_number' => $data['phone_number'],
            'password_hash' => $password_hash,
            'id_type' => $data['id_type'],
            'id_number' => $data['id_number'],
            'date_of_birth' => $data['date_of_birth'],
            'gender' => $data['gender'],
            'active_status' => isset($data['active_status']) ? 1 : 0,
        ]);

        if($created) {
           return $this->db->lastInsertId();
        } else {
            return false;
        }

    }

    public function update($data)
    {
       
        try{
            if (!empty($data['password'])) {
    $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);

    $stmt = $this->db->prepare(
        "UPDATE guests SET 
            full_name     = :full_name,
            email         = :email,
            phone_number  = :phone_number,
            password_hash = :password_hash,
            id_type       = :id_type,
            id_number     = :id_number,
            date_of_birth = :date_of_birth,
            gender        = :gender,
            updated_at    = NOW(),
            active_status = :active_status
        WHERE guest_id = :guest_id"
    );

    return $stmt->execute([
        'full_name'     => $data['full_name'],
        'email'         => $data['email'],
        'phone_number'  => $data['phone_number'],
        'password_hash' => $password_hash,
        'id_type'       => $data['id_type'],
        'id_number'     => $data['id_number'],
        'date_of_birth' => $data['date_of_birth'],
        'gender'        => $data['gender'],
        'active_status' => isset($data['active_status']) ? 1 : 0,
        'guest_id'      => (int)$data['guest_id'],
    ]);
} else {
    // No password update — do not include password_hash placeholder
    $stmt = $this->db->prepare(
        "UPDATE guests SET 
            full_name     = :full_name,
            email         = :email,
            phone_number  = :phone_number,
            id_type       = :id_type,
            id_number     = :id_number,
            date_of_birth = :date_of_birth,
            gender        = :gender,
            updated_at    = NOW(),
            active_status = :active_status
        WHERE guest_id = :guest_id"
    );

    return $stmt->execute([
        'full_name'     => $data['full_name'],
        'email'         => $data['email'],
        'phone_number'  => $data['phone_number'],
        'id_type'       => $data['id_type'],
        'id_number'     => $data['id_number'],
        'date_of_birth' => $data['date_of_birth'],
        'gender'        => $data['gender'],
        'active_status' => isset($data['active_status']) ? 1 : 0,
        'guest_id'      => (int)$data['guest_id'],
    ]);
}

           
        
    } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

     public function updateInactive($id)
    {
        $statment = $this->db->prepare(
            "UPDATE guests SET 
            active_status = 0
            WHERE guest_id = :guest_id"
        );

        return $statment->execute([
            "guest_id" => $id
        ]);
    }


}