<?php
class User {
    public static $M;
    public static function Auth ($P) {
        global $LANG;
        $P['password'] = md5($P['password']);
        if (!$row = U::R("select * from `users` where `username`='{$P['username']}'  and `password`='{$P['password']}' and `status`='on'")){
         self::$M = $LANG['E0000003'];
            return false;
        }

        #----------------------------------------
        # Create Sessions
        $_SESSION['uid']  = $P['username'];
        $_SESSION['role'] = ($row['admin'] == "on") ? "admin" : "user";

        #----------------------------------------
        # Redirect based on role
        if ($_SESSION['role'] == "admin") {
            U::GO("/admin/");
        } else {
            U::GO("/user/");
        }
        return $row;
    }
}

?>