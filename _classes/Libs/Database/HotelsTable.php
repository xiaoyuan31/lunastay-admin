<?php 

namespace Libs\Database;

use PDOException;

class HotelsTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    public function all()
    {
        $statement = $this->db->query(
            "SELECT * FROM hotels"
        );

        return $statement->fetchAll();
    }

     public function allByActive()
    {
        $statement = $this->db->query(
            "SELECT * FROM hotels where active_status = 1"
        );

        return $statement->fetchAll();
    }

    public function findById($id)
    {
        try {
            $statment = $this->db->prepare("SELECT * FROM hotels WHERE hotel_id=:id");
            $statment->execute([ "id" => $id ]);

            $hotel = $statment->fetch();
           
            if(isset($hotel)) {
                return $hotel;
            } else {
                return null;
            }

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    
    public function create($data)
    {
        $statment = $this->db->prepare(
            "INSERT INTO hotels (name, location, description, rating, contact_info) 
            VALUES (:name, :location, :description, :rating, :contact_info)"
        );

        $created = $statment->execute([
            "name" => $data['name'],
            "location" => $data['location'],
            "description" => $data['description'],
            "rating" => isset($data['rating']) ? $data['rating'] : 1,
            "contact_info" => $data['contact_info']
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
            $statment = $this->db->prepare(
                "UPDATE hotels SET 
                name = :name,
                location = :location,
                description = :description,
                rating = :rating,
                contact_info = :contact_info
                WHERE hotel_id = :hotel_id"
            );

        return $statment->execute([
            "name" => $data['name'],
            "location" => $data['location'],
            "description" => $data['description'],
            "rating" => isset($data['rating']) ? $data['rating'] : 1,
            "contact_info" => $data['contact_info'],
            'hotel_id' => 1
        ]);
        
    } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

     public function delete()
    {
        $statment = $this->db->prepare(
            "DELETE FROM hotels"
        );

        return $statment->execute();
            
    }


}