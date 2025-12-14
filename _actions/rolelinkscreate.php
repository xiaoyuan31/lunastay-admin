<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RolesTable;
use Libs\Database\RoleLinksTable;
use Libs\Database\LinksTable;
use Helpers\HTTP;

try{

    $user = null;
    session_start();
    if(isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
    } else {
        HTTP::redirect("/index.php", "incorrect=login");
    }

    if(isset($_POST['role-id'])) {

        $roleTable = new RolesTable(new MySQL);
        $role = $roleTable->findById($_POST['role-id']);

        if(isset($role) && $role->active_status == 1)  {

            $roleLinksTable = new RoleLinksTable(new MySQL);
           
            // Now add new role links
            $links = new LinksTable(new MySQL);
            $allLinks = $links->all(); 
            
            
            $data = [];
            foreach($allLinks as $link) {
               $data[] = (object)[
                    'role_id' => $role->role_id,
                    'link_id' => $link->link_id,
                    'page_create' => isset($_POST[$link->link_id.'-page-create-checkbox']) ? 1 : 0,
                    'page_read' => isset($_POST[$link->link_id.'-page-read-checkbox']) ? 1 : 0,
                    'page_update' => isset($_POST[$link->link_id.'-page-update-checkbox']) ? 1 : 0,
                    'page_delete' => isset($_POST[$link->link_id.'-page-delete-checkbox']) ? 1 : 0,
                ];
            }

            
            $roleLinksTable->saveRoleLinks($data, $role->role_id);
            HTTP::redirect("/rolelinks.php", "success=created");
            
        } else {
             HTTP::redirect("/rolelinks.php", "error=roleidmissing2");
        }

    } else {
        HTTP::redirect("/rolelinks.php", "error=roleidmissing");
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/rolelinks.php", "error=unexpected");
    //exit();
}

?>
