<?php

namespace Libs\Database;

use PDOException;

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class PaymentMethodTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    public function all()
    {
        $statement = $this->db->query(
            "SELECT * FROM paymentmethods"
        );

        return $statement->fetchAll();
    }

    public function allByActive()
    {
        $statement = $this->db->query(
            "SELECT * FROM paymentmethods where active_status = 1"
        );

        return $statement->fetchAll();
    }

    public function findById($id)
    {
        try {
            $statment = $this->db->prepare("SELECT * FROM paymentmethods WHERE paymentmethod_id=:id");
            $statment->execute([ "id" => $id ]);

            $paymentmethod = $statment->fetch();
           
            if(isset($paymentmethod)) {
                return $paymentmethod;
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
            $statment = $this->db->prepare("SELECT * FROM paymentmethods WHERE name like '".$name."%' ");
            $statment->execute();

            $paymentmethod = $statment->fetch();
           
            if($paymentmethod) {
  
                return [$paymentmethod];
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
            "INSERT INTO paymentmethods (name, active_status) 
            VALUES (:name, :status)"
        );

        if($statment->execute([
            "name" => $data['name'],
            "status" => isset($data['active-status']) ? 1 : 0
        ])) {
            return $this->db->lastInsertId(); 
        }
    }

    public function update($data)
    {
        $statment = $this->db->prepare(
            "UPDATE paymentmethods SET 
            name = :name,
            active_status = :active_status
            WHERE paymentmethod_id = :paymentmethod_id"
        );

        return $statment->execute([
            "paymentmethod_id" => $data['id'],
            "name" => $data['name'],
            "active_status" => $data["active_status"]
        ]);
    }

     public function updateInactive($id){
        
        $statment = $this->db->prepare(
            "UPDATE paymentmethods SET 
            active_status = 0
            WHERE paymentmethod_id = :paymentmethod_id"
        );

        return $statment->execute([
            "paymentmethod_id" => $id
        ]);
    }


}