<?php

namespace Libs\Database;

use PDOException;

class LinksTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    public function all()
    {
        $statement = $this->db->query(
            "SELECT * FROM links"
        );

        return $statement->fetchAll();
    }

     public function allByActive()
    {
        $statement = $this->db->query(
            "SELECT * FROM links where active_status = 1"
        );

        return $statement->fetchAll();
    }

    public function findById($id)
    {
        try {
            $statment = $this->db->prepare("SELECT * FROM links WHERE link_id=:id");
            $statment->execute([ "id" => $id ]);

            $link = $statment->fetch();
           
            if(isset($link)) {
                return $link;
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
            $statment = $this->db->prepare("SELECT * FROM links WHERE name like '".$name."%' ");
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
        $statment = $this->db->prepare(
            "INSERT INTO links (name, font_icon, link_url, active_status) 
            VALUES (:name, :font_icon, :url, :status)"
        );

        $created = $statment->execute([
            "name" => $data['link-name'],
            "font_icon" => $data['link-font-icon'],
            "url" => $data['link-url'],
            "status" => isset($data['active-status']) ? 1 : 0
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
                "UPDATE links SET 
                name = :name,
                font_icon = :font_icon,
                link_url = :link_url,
                active_status = :active_status
                WHERE link_id = :link_id"
            );

        return $statment->execute($data);
        
    } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

     public function updateInactive($id)
    {
        $statment = $this->db->prepare(
            "UPDATE links SET 
            active_status = 0
            WHERE link_id = :link_id"
        );

        return $statment->execute([
            "link_id" => $id
        ]);
    }


}