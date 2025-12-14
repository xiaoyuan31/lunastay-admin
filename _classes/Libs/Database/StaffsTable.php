<?php

namespace Libs\Database;

use PDOException;
use PDO;

class StaffsTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    public function all()
    {
        $statement = $this->db->query(
            "SELECT staffs.*, roles.name AS role
            FROM staffs LEFT JOIN roles
            ON staffs.role_id = roles.role_id"
        );

        return $statement->fetchAll();
    }

     public function getTotalRecord() {
        try {
           $statement = $this->db->prepare("SELECT COUNT(*) AS total FROM staffs");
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

            $sql = 'SELECT distinct staffs.*, roles.name AS role
            FROM staffs LEFT JOIN roles
            ON staffs.role_id = roles.role_id
            order by staff_id desc LIMIT '.$limit.' OFFSET '.$offset;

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

    public function checkAccountExistsNotCurrent($email, $username, $userid) {
        try {
            $statment = $this->db->prepare("SELECT * FROM staffs WHERE staff_id != :id  and (email=:email or username=:username )");
            $statment->execute([ "email" => $email, "username" => $username , "id" => $userid]);

            $staff = $statment->fetch();
            if($staff) {
                return true;
            }

            return false;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function checkAccountExists($email, $username)
    {
        try {
            $statment = $this->db->prepare("SELECT * FROM staffs WHERE email=:email or username=:username");
            $statment->execute([ "email" => $email, "username" => $username ]);

            $staff = $statment->fetch();
            if($staff) {
                return true;
            }

            return false;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function findByID($id) {
         try {
            $statment = $this->db->prepare("SELECT staffs.*, roles.name 
            FROM staffs,roles 
            WHERE staffs.role_id = roles.role_id 
            and staffs.staff_id=:id");

            $statment->execute([ "id" => $id ]);

            $staff = $statment->fetchall();
            return $staff;

         } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function find($email, $password)
    {
        try {
            $statment = $this->db->prepare("SELECT staffs.*, roles.name 
            FROM staffs,roles 
            WHERE staffs.role_id = roles.role_id 
            and staffs.email=:email
            and roles.active_status = 1
            and staffs.active_status= 1");

            $statment->execute([ "email" => $email ]);

            $staff = $statment->fetch();
            if($staff) {
                if(password_verify($password, $staff->password_hash)) {
                    return $staff;
                }
            }

            return false;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

     public function findByusername($username)
    {
        try {
            $statment = $this->db->prepare("SELECT staffs.*, roles.name 
            FROM staffs,roles 
            WHERE staffs.role_id = roles.role_id 
            and staffs.username = :username
            and roles.active_status = 1
            and staffs.active_status= 1");

            $statment->execute(["username" => $username]);

            $staffs = [];
            $staffs = $statment->fetchall();

            return $staffs;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function findByusernameNotwithcurrentID($username, $staff_id)
    {
        try {
            $statment = $this->db->prepare("SELECT staffs.*, roles.name 
            FROM staffs,roles 
            WHERE staffs.role_id = roles.role_id 
            and staffs.username = :username
            and staffs.staff_id != :staff_id
            and roles.active_status = 1
            and staffs.active_status= 1");

            $statment->execute(["username" => $username, "staff_id" => $staff_id]);

            $staffs = [];
            $staffs = $statment->fetchall();

            return $staffs;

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

            $statment = $this->db->prepare("SELECT  distinct staffs.*, roles.name AS `role`
            FROM staffs, roles
            where staffs.role_id = roles.role_id
            and staffs.username like '".$name."%' 
             order by staffs.staff_id desc LIMIT ".$limit." OFFSET ".$offset);

            $statment->execute();

            $staffs = [];
            $staffs = $statment->fetchall();

            return $staffs;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function register($data)
    {
        try {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

            $statement = $this->db->prepare(
                "INSERT INTO staffs (fullname, email, username, role_id,
                password_hash, created_at, updated_at, active_status) 
                VALUES (:fullname, :email, :username, :role_id,
                 :password, NOW(), NOW(), :active_status)"
            );

            $statement->execute($data);

            return $this->db->lastInsertId();

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }


    public function create($data)
    {
        try {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

            $statement = $this->db->prepare(
                "INSERT INTO staffs (fullname, email, username, bio, role_id,
                password_hash, created_at, updated_at, active_status) 
                VALUES (:fullname, :email, :username, :bio, :role_id,
                 :password, NOW(), NOW(), :active_status)"
            );

            
            $statement->execute([
                "fullname" => $data['fullname'],
                "email" => $data['email'],
                "username" => $data['username'],
                "bio" => $data['bio'],
                "role_id" => $data['role_id'],
                "password" => $data['password'],
                "active_status" => $data['active-status'],
            ]);

            return $this->db->lastInsertId();

        } catch (PDOException $e) {
            
            echo $e->getMessage();
            exit();
        }
    }


    public function updatePhoto($id, $photo)
    {
        try {
            $statement = $this->db->prepare("UPDATE staffs SET photo=:photo WHERE staff_id=:staff_id");
            $statement->execute(['staff_id' => $id, 'photo' => $photo]);

            return $statement->rowCount();

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function update($data) {

        
        try {
             $statement = $this->db->prepare("UPDATE staffs SET fullname=:fullname, username=:username, email=:email, bio=:bio, role_id=:role_id, updated_at=:updated_at, active_status = :active_status WHERE staff_id=:staff_id");
            $statement->execute(['staff_id' => $data['staff_id'], 'fullname' => $data['fullname'], 'username' => $data['username'], 'bio' => $data['bio'], 'role_id' => $data['role_id'],  'email' => $data['email'],  'active_status' => $data['active_status'], 'updated_at' => date('Y-m-d H:i:s')]);

            return $statement->rowCount();
        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }


    public function updateProfile($id, $fullname, $username, $email, $bio) {
        try {
             $statement = $this->db->prepare("UPDATE staffs SET fullname=:fullname, username=:username, email=:email, bio=:bio, updated_at=:updated_at WHERE staff_id=:staff_id");
            $statement->execute(['staff_id' => $id, 'fullname' => $fullname, 'username' => $username, 'email' => $email, 'bio' => $bio, 'updated_at' => date('Y-m-d H:i:s')]);

            return $statement->rowCount();
        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function changePassword($id, $password) {
        try {

            $hash_ps = password_hash($password, PASSWORD_BCRYPT);

            $statement = $this->db->prepare("UPDATE staffs SET password_hash=:password, updated_at=:updated_at WHERE staff_id=:staff_id");
           

            $statement->execute(['staff_id' => $id, 'password' => $hash_ps,'updated_at' => date('Y-m-d H:i:s')]);

            return $statement->rowCount();
        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function suspend($id)
    {
        $statement = $this->db->prepare("UPDATE staffs SET active_status=0 WHERE staff_id=:id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount();
    }

    public function unsuspend($id)
    {
        $statement = $this->db->prepare("UPDATE staffs SET active_status=1 WHERE staff_id=:id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount();
    }

    public function changeRole($id, $role_id)
    {
        $statement = $this->db->prepare("UPDATE staffs SET role_id=:role_id WHERE staff_id=:id");
        $statement->execute(['id' => $id, 'role_id' => $role_id]);

        return $statement->rowCount();
    }

    public function delete($id)
    {
        $statement = $this->db->prepare("DELETE FROM staffs WHERE staff_id=:id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount();
    }
}
