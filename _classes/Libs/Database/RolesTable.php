<?php

namespace Libs\Database;

use PDOException;

class RolesTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    public function all()
    {
        $statement = $this->db->query(
            "SELECT * FROM roles"
        );

        return $statement->fetchAll();
    }

    public function allByActive()
    {
        $statement = $this->db->query(
            "SELECT * FROM roles where active_status = 1"
        );

        return $statement->fetchAll();
    }

    

    public function findById($id)
    {
        try {
            $statment = $this->db->prepare("SELECT * FROM roles WHERE role_id=:id");
            $statment->execute([ "id" => $id ]);

            $role = $statment->fetch();
           
            if(isset($role)) {
                return $role;
            } else {
                return null;
            }

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function find($name)
    {
        try {
            $statment = $this->db->prepare("SELECT * FROM roles WHERE name like '".$name."%' ");
            $statment->execute();

            $role = $statment->fetch();
           
            if($role) {
  
                return [$role];
            }
            

            return false;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function create($data)
    {
        $statment = $this->db->prepare(
            "INSERT INTO roles (name, description, active_status) 
            VALUES (:name, :description, :status)"
        );

        if($statment->execute([
            "name" => $data['role-name'],
            "description" => $data['role-description'],
            "status" => isset($data['active-status']) ? 1 : 0
        ])) {
            return $this->db->lastInsertId(); 
        }
    }

    public function update($data)
    {
        $statment = $this->db->prepare(
            "UPDATE roles SET 
            name = :name,
            description = :description,
            active_status = :active_status
            WHERE role_id = :role_id"
        );

        return $statment->execute([
            "role_id" => $data->role_id,
            "name" => $data->name,
            "description" => $data->description,
            "active_status" => $data->active_status
        ]);
    }

     public function updateInactive($id){
        
        $statment = $this->db->prepare(
            "UPDATE roles SET 
            active_status = 0
            WHERE role_id = :role_id"
        );

        return $statment->execute([
            "role_id" => $id
        ]);
    }


}