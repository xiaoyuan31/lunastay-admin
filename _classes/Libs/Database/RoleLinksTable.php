<?php

namespace Libs\Database;

use PDOException;

class RoleLinksTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    public function findActiveRoleLinksByName($name, $role_id) {
        try {

            $statment = $this->db->prepare("SELECT roles_links.*, links.name, links.font_icon, links.link_url 
                FROM roles_links, roles, links
                WHERE links.name = :name
                and roles_links.role_id = :role_id
                and roles_links.role_id = roles.role_id
                and links.link_id = roles_links.link_id
                and links.active_status = 1
                order by links.link_id asc");
            $statment->execute([ "name"=>$name,"role_id" => $role_id ]);

            $role_links = $statment->fetchall();
           
            if(isset($role_links)) {
                return $role_links;
            }

            return false;

        }catch(PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function findActiveRoleLinksByRole($role_id) {
        try {

            $statment = $this->db->prepare("SELECT roles_links.*, links.name, links.font_icon, links.link_url 
                FROM roles_links, roles, links
                WHERE roles_links.role_id = :role_id
                and roles_links.role_id = roles.role_id
                and links.link_id = roles_links.link_id
                and links.active_status = 1
                and roles_links.page_read = 1
                order by links.link_id asc");
            $statment->execute([ "role_id" => $role_id ]);

            $role_links = $statment->fetchall();
           
            if(isset($role_links)) {
                return $role_links;
            }

            return false;

        }catch(PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function findByRoleId($role_id)
    {
        try {
            $statment = $this->db->prepare("SELECT * FROM roles_links WHERE role_id=:role_id");
            $statment->execute([ "role_id" => $role_id ]);

            $role_links = $statment->fetchall();
           
            if(isset($role_links)) {
                return $role_links;
            }

            return false;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    
    public function deleteByRoleId($role_id)
    {
        try {
            $statment = $this->db->prepare("DELETE FROM roles_links WHERE role_id=:role_id");
            $statment->execute([ "role_id" => $role_id ]);

            return true;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }

    public function saveRoleLinks($data, $role_id)
    {
        try {

            $this->db->beginTransaction();

           $statment = $this->db->prepare("DELETE FROM roles_links WHERE role_id=:role_id");
           $statment->execute([ "role_id" => $role_id ]);


            foreach ($data as $rolelink) {
                $role_id = $rolelink->role_id;
                $link_id = $rolelink->link_id;
                $page_create = $rolelink->page_create;
                $page_read = $rolelink->page_read;
                $page_update = $rolelink->page_update;
                $page_delete = $rolelink->page_delete;

                $statment = $this->db->prepare("INSERT INTO roles_links 
                (role_id, link_id, page_create, page_read, page_update, page_delete) 
                VALUES (:role_id, :link_id, :page_create, :page_read, :page_update, :page_delete)");

                $statment->execute([
                    "role_id" => $role_id,
                    "link_id" => $link_id,
                    "page_create" => $page_create,
                    "page_read" => $page_read,
                    "page_update" => $page_update,
                    "page_delete" => $page_delete
                ]);

            }
            $this->db->commit();
            return true;

        } catch (PDOException $e) {
             $this->db->rollback();
            echo $e->getMessage();
            exit();
        }
    }

}