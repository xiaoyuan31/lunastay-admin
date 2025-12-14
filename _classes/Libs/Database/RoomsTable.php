<?php

namespace Libs\Database;

use PDOException;
use PDO;

class RoomsTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }


    public function findByAvailableRoomType($roomtype) {
         try {

           
            $sql = "SELECT distinct rooms.*, roomtypes.name as room_type
            FROM rooms, roomtypes
            WHERE rooms.room_type = roomtypes.id
            and roomtypes.id = :id
            and rooms.room_status = 'available'
            order by room_id desc ";

            $statement = $this->db->prepare(
                $sql 
            );

           $statement->execute(['id' => $roomtype]);

           $records = $statement->fetchAll();

           return $records;

        } catch ( Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }

    public function findByRoomType($roomtype) {
        try {

           
            $sql = "SELECT distinct rooms.*, roomtypes.name as room_type
            FROM rooms, roomtypes
            WHERE rooms.room_type = roomtypes.id
            and roomtypes.id = :id
            order by room_id desc ";

            $statement = $this->db->prepare(
                $sql 
            );

           $statement->execute(['id' => $roomtype]);

           $records = $statement->fetchAll();

           return $records;

        } catch ( Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }

    public function all()
    {
        $statement = $this->db->query(
            "SELECT rooms.* 
            FROM rooms "
        );

        return $statement->fetchAll();
    }

     public function allbyactive()
    {
        $statement = $this->db->query(
            "SELECT rooms.* 
            FROM rooms where active_status=1"
        );

        return $statement->fetchAll();
    }

     public function getTotalRecord() {
        try {
           $statement = $this->db->prepare("SELECT COUNT(*) AS total FROM rooms");
            $statement->execute();

            $total_records = $statement->fetch(PDO::FETCH_ASSOC);

            // Access the 'total' column
            $total = $total_records['total'];

            return $total;
        }catch ( Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }

    public function findByRoomNumber($room_number) {
        try {
            $statment = $this->db->prepare("SELECT * FROM rooms WHERE room_number=:room_number");
            $statment->execute([ "room_number" => $room_number ]);

            $room = $statment->fetch();
           
            if(isset($room)) {
                return $room;
            } else {
                return null;
            }

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function findByRoomNumberForEdit($room_number,$except_id) {
        try {
            $statment = $this->db->prepare("SELECT * FROM rooms WHERE room_number=:room_number and room_id!=:room_id");
            $statment->execute([ "room_number" => $room_number, "room_id" => $except_id ]);

            $room = $statment->fetch();
           
            if(isset($room)) {
                return $room;
            } else {
                return null;
            }

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function findRoom($keyword, $page)
    {
        try {
            $limit = 15;

            $offset = ($page - 1) * $limit;

            $sql = "SELECT distinct rooms.*, roomtypes.name as room_type
            FROM rooms, roomtypes
            WHERE rooms.room_type = roomtypes.id
            and rooms.room_number like '%".$keyword."%'
            order by room_id desc LIMIT ".$limit." OFFSET ".$offset;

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

    public function getByRoomTypeAndPage($roomtype,$page) {
         try {
            $limit = 15;

            $offset = ($page - 1) * $limit;

            $sql = 'SELECT distinct rooms.*, roomtypes.name as room_type
            FROM rooms, roomtypes
            WHERE rooms.room_type = roomtypes.id
            and rooms.room_type = '.$roomtype.'
            order by room_id desc LIMIT '.$limit.' OFFSET '.$offset;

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

    public function getByPage($page)
    {
        try {
            $limit = 15;

            $offset = ($page - 1) * $limit;

            $sql = 'SELECT distinct rooms.*, roomtypes.name as room_type
            FROM rooms, roomtypes
            WHERE rooms.room_type = roomtypes.id
            order by room_id desc LIMIT '.$limit.' OFFSET '.$offset;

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
            $statment = $this->db->prepare("SELECT * 
            FROM rooms 
            WHERE rooms.room_id=:room_id");

            $statment->execute([ "room_id" => $id ]);

            $staff = $statment->fetchall();
            return $staff;

         } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }


    


    public function create($data)
    {
        try {

            $statement = $this->db->prepare(
                "INSERT INTO `rooms`(`room_number`, `description`, `bed_type`, `base_price`, `max_guests`, 
                `room_status`, `room_type`, `size_sqft`, `amenities`, `created_at`, `updated_at`, 
                `active_status`) VALUES (:room_number,:description,:bed_type,:base_price,:max_guests,
                :room_status,:room_type,:size_sqft,:amenities,NOW(),NOW(),:active_status)"
            );

            
            $statement->execute([
                'room_number' => $data['room_number'],
                'description' => $data['description'],
                'bed_type' => $data['bed_type'],
                'base_price' => $data['base_price'],
                'max_guests' => $data['max_guests'],
                'room_status' => $data['room_status'],
                'room_type' => $data['room_type'],
                'size_sqft' => $data['size_sqft'],
                'amenities' => $data['amenities'],
                'active_status' => $data['active_status']
            ]);

            return $this->db->lastInsertId();

        } catch (PDOException $e) {
            
            echo $e->getMessage();
            exit();
        }
    }

    public function update($data) {

        
        try {
             $statement = $this->db->prepare("
                UPDATE `rooms` SET 
                `room_number`=:room_number,`description`=:description,`bed_type`=:bed_type,
                `base_price`=:base_price,`max_guests`=:max_guests,`room_status`=:room_status,
                `room_type`=:room_type,`size_sqft`=:size_sqft,`amenities`=:amenities,
                `updated_at`=:updated_at,`active_status`=:active_status
                WHERE room_id = :room_id
             ");
            $statement->execute(['room_number' => $data['room_number'], 'description' => $data['description'], 'bed_type' => $data['bed_type'],
             'base_price' => $data['base_price'], 'max_guests' => $data['max_guests'], 'room_status' => $data['room_status'],
             'room_type' => $data['room_type'], 'size_sqft' => $data['size_sqft'], 'amenities' => $data['amenities'],
            'room_id' => $data['room_id'], 'active_status' => $data['active_status'], 'updated_at' => date('Y-m-d H:i:s')]);

            return $statement->rowCount();

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function uploadImages($room_id,$photo_url,$is_cover) {
        try {
             $statement = $this->db->prepare("
                INSERT INTO room_photos (room_id, photo_url, is_cover) VALUES (:room_id,:photo_url,:is_cover)
             ");
            $statement->execute(['photo_url' => $photo_url, 'is_cover' => $is_cover, 'room_id' => $room_id]);

            return $statement->rowCount();

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function getCoverImage($room_id) {
        try {
            $statement = $this->db->prepare("
                SELECT photo_url 
                FROM room_photos 
                WHERE room_id=:room_id AND is_cover=1 
                LIMIT 1
            ");
            $statement->execute(['room_id' => $room_id]);
            $coverPhoto = $statement->fetchColumn();

            
            if (!$coverPhoto || !file_exists("_actions/uploads/rooms/" . $coverPhoto)) {
                $coverPhoto = "no-image.png";
            }
            return $coverPhoto;
        } catch (PDOException $e) {

        }
    }

    public function getGalleryImage($room_id) {
        try {
            $statement = $this->db->prepare("
                SELECT * 
                FROM room_photos 
                WHERE room_id=:room_id AND is_cover=0 
               
            ");
            $statement->execute(['room_id' => $room_id]);
            $gallery = $statement->fetchall();

            return $gallery;
        } catch (PDOException $e) {

        }
    }

     public function getGalleryImageByPhotoID($photo_id) {
        try {
            $statement = $this->db->prepare("
                SELECT * 
                FROM room_photos 
                WHERE photo_id=:photo_id AND is_cover=0 
               
            ");
            $statement->execute(['photo_id' => $photo_id]);
            $gallery = $statement->fetch();

            return $gallery;
        } catch (PDOException $e) {

        }
    }

     public function deletePhotoByID($photo_id) {
        try {
            $statement = $this->db->prepare("
                DELETE FROM  
                 room_photos 
                WHERE photo_id=:photo_id AND is_cover=0 
               
            ");
            $statement->execute(['photo_id' => $photo_id]);
            $gallery = $statement->fetch();

            return $gallery;
        } catch (PDOException $e) {

        }
    }


     public function deleteCover($room_id) {
        try {
            $statement = $this->db->prepare("
                delete  
                FROM room_photos 
                WHERE room_id=:room_id AND is_cover=1
               
            ");
            return $statement->execute(['room_id' => $room_id]);
            
        } catch (PDOException $e) {

        }
    }



    public function suspend($id)
    {
        $statement = $this->db->prepare("UPDATE rooms SET active_status=0 WHERE room_id=:id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount();
    }

    public function unsuspend($id)
    {
        $statement = $this->db->prepare("UPDATE rooms SET active_status=1 WHERE room_id=:id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount();
    }


    public function delete($id)
    {
        $statement = $this->db->prepare("DELETE FROM rooms WHERE room_id=:id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount();
    }
}
