<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
Users::Proc();
class Users {
	public static function Proc() {
		global $LANG;
		$_REQUEST['_title_']	=	$LANG['T0000106'];
		$_REQUEST['_content_'] 	=	!empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();
	}
	#----------------------------------------
	#	Report
	public static function Report() {
		U::$P['rows']	=	U::RS("select * from `users` order by id DESC");
		return U::Smarty('users.manage.php');
	}
	#----------------------------------------
	#	Add User
	public static function Form() {
		$_POST						=	!empty($_REQUEST['id'])?U::R("select * from `users` where `id`='{$_REQUEST['id']}'"):array();
		$_POST['classes']			=	Sch::Classes(array('d2'=>1));
		$_POST['dob']				=	U::T($_POST['dob']);
		$_POST['date_start']		=	U::T($_POST['date_start']);
		return U::Smarty('users.form.php');
	}
	#----------------------------------------
	#	Save
	public static function Save() {
		global $LANG,$now;
		$q						=	!empty($_POST['id'])?"update `users`":"insert into `users`";
		$w						=	!empty($_POST['id'])?"where `id`='{$_POST['id']}'":"";
		$_POST['dob']			=	U::UnixTime($_POST['dob']);
		$_POST['date_start']	=	U::UnixTime($_POST['date_start']);
		$sql 					= 	U::E("$q set `name`='{$_POST['name']}',`class`='{$_POST['class']}',`admin`='{$_POST['admin']}',`username`='{$_POST['username']}',
									`email`='{$_POST['email']}',`dob`='{$_POST['dob']}',`gender`='{$_POST['gender']}',
									`father_name`='{$_POST['father_name']}',`mother_name`='{$_POST['mother_name']}',
									`phone`='{$_POST['phone']}',`second_phone`='{$_POST['second_phone']}',`address`='{$_POST['address']}',
									`password`=MD5('{$_POST['password']}'),`picture`='{$_POST['picture']}',
									`number`='{$_POST['number']}',`date_start`='{$_POST['date_start']}',
									`description`='{$_POST['description']}',`status`='{$_POST['status']}',`timestamp`='$now' $w");
		return ($sql?U::M($LANG['S0000001']):U::M($LANG['E0000001'])).self::Report();
	}

	#----------------------------------------
	#	Delete
	public static function Del() {
		global $LANG,$now;
		$sql	=	U::E("delete from `users` where `id`='{$_REQUEST['id']}' limit 1");
		return ($sql?U::M($LANG['S0000002']):U::M($LANG['E0000002'])).self::Report();
	}
	#----------------------------------------
	#	Download
	public static function Download() {
		global $LANG,$now;
		$rows = U::RS("select * from `users`");
		for($i=0; $i<count($rows); $i++) {
			$rows[$i]	=	U::D($rows[$i]);
		}	U::CSV($rows);
	}
}

?>