<?php 

namespace Helpers;

class HTTP {
    static $base = "http://localhost/lunastay-admin";

    static function redirect($path, $q = "") {
        // Clean slashes
        $url = rtrim(static::$base, "/") . "/" . ltrim($path, "/");

        // Handle array or string queries
        if ($q) {
            if (is_array($q)) {
                $q = http_build_query($q);
            }
            $url .= "?$q";
        }

        header("Location: $url");
        exit();
    }

    // Optional simple redirect without base
    static function to($path) {
        header("Location: " . $path);
        exit();
    }
}