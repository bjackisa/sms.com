<?php
#-------------------
#  edwin,2024 - 2025
#  copy right edwin francis,
#  edwin@ja.ac.ug
#------------------
Profile::Proc();
class Profile{
	public static function Proc(){
		global $LANG;
		$_REQUEST['_title_']   = $LANG['T0000106'];
		$_REQUEST['_content_'] = !empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();	
	}
	#---------------------------
	#--------Report
	public static function Report(){
		U::$P['rows']  =  U::RS("select * from `users` order by id DESC");
		return U::Smarty('users.form.php');
	}
	#---------------------------
	#--------add Users
	public static function Form(){
		$_POST  = !empty($_REQUEST['id'])?U::R("select * from `users` where `id`='{$_REQUEST['id']}'"):array();
		$_POST['classes']         = Sch::Classes(array('d2'=>1));
		$_POST['dob']             = U::T($_POST['dob']);
		$_POST['date_start']  = U::T($_POST['date_start']);
		return U::Smarty('users.form.php');
	}
	#---------------------------
	#        save    
	#-----------------------------
	public static function Save(){
		global $LANG,$now;
		$q                       = !empty($_POST['id'])?"update `users`":"insert into `users`";
		$w                       = !empty($_POST['id'])?"where `id`='{$_POST['id']}'":"";
		$_POST['dob']            = U::UnixTime($_POST['dob']);
		$_POST['date_start'] = U::UnixTime($_POST['date_start']);
		$sql                 = U::E("$q set `name`='{$_POST['name']}',`number`='{$_POST['number']}',`admin`='{$_POST['admin']}',
		                            `status`='{$_POST['status']}',`class`='{$_POST['class']}',`email`='{$_POST['email']}',
									`gender`= '{$_POST['gender']}',`dob`='{$_POST['dob']}',`date_start`='{$_POST['date_start']}',
									`father_name`='{$_POST['father_name']}',`mother_name`='{$_POST['mother_name']}',
									`phone`='{$_POST['phone']}',`second_phone`='{$_POST['second_phone']}',
									`address`='{$_POST['address']}',`password`=MD5('{$_POST['password']}'),`picture` ='{$_POST['picture']}',
									`description`='{$_POST['description']}',`timestamp`='$now' $w");
		return ($sql?U::M($LANG['S0000001']):U::M($LANG['E0000001'])).self::Report();
	}
	#---------------------------
	#        delete    
	#-----------------------------
	public static function Del(){
		global $LANG,$now;
		$sql  = U::E("delete from `users` where `id`='{$_REQUEST['id']}'limit 1");
		return ($sql?U::M($LANG['S0000002']):U::M($LANG['E0000002'])).self::Report();
	}
	#----------------------------------
	# Download
	public static function Download() {
		global $LANG,$now;
		$rows = U::RS("select * from `users`");
		for($i=0; $i<count($rows); $i++) {
			$rows[$i] = U::D($rows[$i]);
		}U::CSV($rows);

	}
}
?>