<?php 

namespace Helpers;

class Auth {
    
    public static function check() {
        session_start();
        if(isset($_SESSION['user'])) {
            return $_SESSION['user'];
        }
        HTTP::redirect("/index.php", "auth=fail");
    }




     public static function getRoleLinks() {
        session_start();
        if(isset($_SESSION['user_role_links'])) {
            return $_SESSION['user_role_links'];
        } else {
            HTTP::redirect("/index.php", "auth=fail");
        }
    }
    

    public static function checkReadAccess($link_url) {
         session_start();
        if(isset($_SESSION['user_role_links'])) {
            $user_role_links = $_SESSION['user_role_links'];

            foreach($user_role_links as $rolelnk) {

                if($rolelnk->link_url == $link_url && $rolelnk->page_read == 1) {
                    return true;
                    
                }
            }

            HTTP::redirect("/nopermission.php");

        } else {
            HTTP::redirect("/index.php", "auth=fail");
        }
        
    }

    public static function getAccessList($link_url) {
         session_start();
        if(isset($_SESSION['user_role_links'])) {
            $user_role_links = $_SESSION['user_role_links'];

            foreach($user_role_links as $rolelnk) {

                if($rolelnk->link_url == $link_url) {
                    return $rolelnk;
                }
            }

            HTTP::redirect("/nopermission.php");

        } else {
            HTTP::redirect("/nopermission.php");
        }
        
    }


    public static function checkCreateAccess($link_url) {
         session_start();
        if(isset($_SESSION['user_role_links'])) {
            $user_role_links = $_SESSION['user_role_links'];

            foreach($user_role_links as $rolelnk) {

                if($rolelnk->link_url == $link_url && $rolelnk->page_create == 1) {
                    return true;
                    
                }
            }

            HTTP::redirect("/nopermission.php");

        } else {
            HTTP::redirect("/nopermission.php");
        }
        
    }

     public static function checkUpdateAccess($link_url) {
         session_start();
        if(isset($_SESSION['user_role_links'])) {
            $user_role_links = $_SESSION['user_role_links'];

            foreach($user_role_links as $rolelnk) {

                if($rolelnk->link_url == $link_url && $rolelnk->page_update == 1) {
                    return true;
                }
            }

           
            HTTP::redirect("/nopermission.php");

        } else {
            HTTP::redirect("/nopermission.php");
        }
        
    }

    public static function checkDeleteAccess($link_url) {
         session_start();
        if(isset($_SESSION['user_role_links'])) {
            $user_role_links = $_SESSION['user_role_links'];

            foreach($user_role_links as $rolelnk) {

                if($rolelnk->link_url == $link_url && $rolelnk->page_delete == 1) {
                    return true;
                    
                }
            }

            HTTP::redirect("/nopermission.php");

        } else {
            HTTP::redirect("/index.php", "auth=fail");
        }
        
    }
    



}