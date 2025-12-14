<?php

namespace Libs\Database;

use PDOException;
use PDO;

class roomtypesTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    public function all()
    {
        $statement = $this->db->query(
            "SELECT roomtypes.* 
            FROM roomtypes "
        );

        return $statement->fetchAll();
    }

     public function allbyactive()
    {
        $statement = $this->db->query(
            "SELECT roomtypes.* 
            FROM roomtypes where active_status=1"
        );

        return $statement->fetchAll();
    }

     public function getTotalRecord() {
        try {
           $statement = $this->db->prepare("SELECT COUNT(*) AS total FROM roomtypes");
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

    public function getByPage($page)
    {
        try {
            $limit = 15;

            $offset = ($page - 1) * $limit;

            $sql = 'SELECT distinct roomtypes.*
            FROM roomtypes
            order by id desc LIMIT '.$limit.' OFFSET '.$offset;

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
            FROM roomtypes 
            WHERE roomtypes.id=:id");

            $statment->execute([ "id" => $id ]);

            $staff = $statment->fetchall();
            return $staff;

         } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function findByName($name) {
          try {
            $statment = $this->db->prepare("SELECT * FROM roomtypes
            WHERE name = :name or short_code = :name limit 15
           ");

            $statment->execute(["name" => $name]);

            $roomtypes = [];
            $roomtypes = $statment->fetchall();

            return $roomtypes;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }


    public function findByNameNotwithcurrentID($name, $id)
    {
        try {
            $statment = $this->db->prepare("SELECT * FROM roomtypes
            WHERE roomtypes.name = :name
            and roomtypes.id != :id");

            $statment->execute(["name" => $name, "id" => $id]);

            $roomtypes = [];
            $roomtypes = $statment->fetchall();

            return $roomtypes;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }


    public function create($data)
    {
        try {

            $statement = $this->db->prepare(
                "INSERT INTO roomtypes (name, description, short_code, base_price, created_at, updated_at, active_status) 
                VALUES (:name, :description, :short_code, :base_price, NOW(), NOW(), :active_status)"
            );

            
            $statement->execute([
                "name" => $data['name'],
                "description" => $data['description'],
                "short_code" => $data['short_code'],
                "base_price" => $data['base_price'],
                "active_status" => $data['active_status'],
            ]);

            return $this->db->lastInsertId();

        } catch (PDOException $e) {
            
            echo $e->getMessage();
            exit();
        }
    }

    public function update($data) {

        
        try {
             $statement = $this->db->prepare("UPDATE roomtypes SET name=:name, description=:description, short_code=:short_code, base_price=:base_price,
              updated_at=:updated_at, active_status = :active_status WHERE id=:id");
            $statement->execute(['name' => $data['name'], 'description' => $data['description'], 'short_code' => $data['short_code'], 'base_price' => $data['base_price'], 
            'id' => $data['id'], 'active_status' => $data['active_status'], 'updated_at' => date('Y-m-d H:i:s')]);

            return $statement->rowCount();
        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }



    public function suspend($id)
    {
        $statement = $this->db->prepare("UPDATE roomtypes SET active_status=0 WHERE id=:id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount();
    }

    public function unsuspend($id)
    {
        $statement = $this->db->prepare("UPDATE roomtypes SET active_status=1 WHERE id=:id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount();
    }


    public function delete($id)
    {
        $statement = $this->db->prepare("DELETE FROM roomtypes WHERE id=:id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount();
    }
}
