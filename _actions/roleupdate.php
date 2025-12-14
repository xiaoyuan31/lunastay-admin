<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\RolesTable;
use Libs\Database\StaffsTable;
use Helpers\HTTP;
use Libs\Database\RoleLinksTable;
use Libs\Database\UserLogTable;

try{

    $user = null;
    session_start();
    if(isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
    } else {
        HTTP::redirect("/index.php", "incorrect=login");
    }

    // $rec = $table->findByRoomNumber($_POST['room_number']);


    if(isset($_POST['role-name']) && isset($_POST['role-description']) && isset($_POST['role-id'])) {

      


                $table = new RolesTable(new MySQL);
                $roleId = $_POST['role-id'];
                $role = $table->findById($roleId);

                if(isset($role) == false) {
                    throw new Exception("role not found.");
                } else {
                    $role = (object) $role;
                    $role->name = $_POST['role-name'];
                    $role->description = $_POST['role-description'];
                }
                

                if(isset($_POST['active-status'])) {
                    $role->active_status = 1;
                } else {
                    $role->active_status = 0;
                }

                $old_data = $table->findById($roleId);
                $table->update($role);
                $new_data = $table->findById($roleId);
            
                // Create Log
                $userLogTbl = new UserLogTable(new MySQL);
                $userLogTbl->createLog(
                            $user->staff_id,
                            'role_update',
                            'roles',
                            $_POST['role-id'],
                            $old_data, $new_data
                        );

                HTTP::redirect("/roleedit.php", "success=role-updated&id=" . $roleId);
                exit();

           

    } else {    
        HTTP::redirect("/roleedit.php", "error=missingfields&id=" . $roleId);
        exit();
    }

} catch (Exception $e) {
   echo $e->getMessage();
   HTTP::redirect("/roleedit.php", "error=unexpected&id=" . (isset($roleId) ? $roleId : ""));
    exit();
}

?>
