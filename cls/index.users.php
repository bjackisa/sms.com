<?php
#-------------------
#  edwin,2024 - 2025
#  copy right edwin francis,
#  edwin@ja.ac.ug
#------------------
Index_Users::Proc();
class Index_Users {
	public static function Proc(){
		global $LANG;
		$_REQUEST['_title_']   = $LANG['T0000098'];
		$_REQUEST['_content_'] = !empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();	
	}
	#---------------------------
	#--------Report
	public static function Report(){
         if(!empty($_SESSION['uid']))U::GO('/dashboard/');
		return U::Smarty('index.users.php');
	}	
	#---------------------------
	#--------authenticate
	public static function Auth(){
		global $LANG;
         if(!$R = User::Auth($_POST))		
		return U::M(User::$M).self::Report();
	}
	#---------------------------
	#--------Logout
	public static function logout(){
		unset($_SESSION['uid']);
		unset($_SESSION['admin']);
		return self::Report();
	}
}	

?>