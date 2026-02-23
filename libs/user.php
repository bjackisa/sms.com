<?php
#----------------------------------------
#	edwin, 2013 - 2025
#	Copy right edwin francis, TheG7 Inc
#	edwin@ja.ac.ug
#----------------------------------------
class User {
	public static $M;
#----------------------------------------
#	Authenticate Admin
#----------------------------------------
	public static function Auth ($P){
		global $LANG;
		$P['password'] = md5($P['password']);
	         if(!$row  =  U::R("select * from `users` where `username`='{$P['username']}' and `password`='{$P['password']}' and `status`='on'")){
		self::$M       = $LANG['E0000003'];
		return false;
	}
#----------------------------------------
#	create sessions
#----------------------------------------
  $_SESSION['uid'] = $P['username'];
  $_SESSION['role'] = ($row['admin']=="on")? "admin" :"user";
  
  #------------------------
  #-------------------
  if($_SESSION['role'] == "admin"){
	  U::GO("/admin/");
  }else{
	  U::GO("/user/");
     }
     return $row;	
	}
}
?>