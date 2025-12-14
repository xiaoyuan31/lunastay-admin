<?php

namespace Libs\Database;



// error_reporting(E_ALL);
// ini_set('display_errors', 1);

use PDO;
use PDOException;

class UserLogTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    public function getTotalRecord() {
        try {
           $statement = $this->db->prepare("SELECT COUNT(log_id) AS total FROM user_logs");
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

    public function getBySearchPage($search_term,$page)
    {
        try {
            $limit = 15;

            $offset = ($page - 1) * $limit;

            $sql = "SELECT user_logs.*, staffs.fullname, staffs.role_id, roles.name as `role_name` 
            FROM user_logs, staffs, roles 
            where user_logs.user_id = staffs.staff_id
            and staffs.role_id = roles.role_id
            and user_logs.entity like '".$search_term."%' or user_logs.action like '".$search_term."%' order by log_id desc LIMIT ".$limit." OFFSET ".$offset;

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

            $sql = 'SELECT user_logs.*, staffs.fullname, staffs.role_id, roles.name as `role_name`
            FROM user_logs, staffs, roles 
            where user_logs.user_id = staffs.staff_id
            and staffs.role_id = roles.role_id 
            order by log_id desc LIMIT '.$limit.' OFFSET '.$offset;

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

    public function createLog(
        $user_id, $action, $entity,
        $entity_id, $old_data, $new_data){
            
        $old_data_json = json_encode($old_data);
        $new_data_json = json_encode($new_data);
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'];

        try {

            $statement = $this->db->prepare(
                "INSERT INTO `user_logs` (
                    `user_id`,
                    `action`,
                    `entity`,
                    `entity_id`,
                    `old_data`,
                    `new_data`,
                    `ip_address`,
                    `user_agent`,
                    `created_at`
                )
                VALUES (
                    :user_id,
                    :action,
                    :entity,
                    :entity_id,
                    :old_data,
                    :new_data,
                    :ip_address,
                    :user_agent,
                    :created_at
                )");
            
            $statement->execute([
               "user_id" => $user_id,
               "action" => $action,
               "entity" => $entity,
               "entity_id" => $entity_id,
               "old_data" => $old_data_json,
               "new_data" => $new_data_json,
               "ip_address" => $ip_address,
               "user_agent" => $user_agent,
                "created_at" => date("Y-m-d H:i:s")
            ]);

            return $this->db->lastInsertId();

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }



    public function clearLog($id)
    {
        try { 

            $sql = "DELETE FROM user_logs";

            $statement = $this->db->prepare($sql);
            $statement->execute();
            return $statement->rowCount();

            } catch (PDOException $e) {
                echo $e->getMessage();
                exit();
            }
    }
}
