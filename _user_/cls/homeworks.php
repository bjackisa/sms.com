<?php
#-------------------
#  edwin,2024 - 2025
#  copy right edwin francis,
#  edwin@ja.ac.ug
#------------------
Homeworks::Proc();
class Homeworks{
	public static function Proc(){
		global $LANG;
		$_REQUEST['_title_']   = $LANG['T0000110'];
		$_REQUEST['_content_'] = !empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();	
	}
	#---------------------------
	#--------Report
	public static function Report(){
		U::$P['rows']  =  U::RS("select * from `homeworks`");
		return U::Smarty('homeworks.manage.php');
	}
	#---------------------------
	#--------add Homeworks
	public static function Form(){
		$_POST  			= !empty($_REQUEST['id'])?U::R("select * from `homeworks` where `id`='{$_REQUEST['id']}'"):array();
		$_POST['classes']   = Sch::Classes(array('d2'=>1));
	    $_POST['deadline']  = U::T($_POST['deadline']);
		return U::Smarty('homeworks.form.php');
	}
	#---------------------------
	#        save    
	#-----------------------------
	public static function Save(){
		global $LANG,$now;
		$q                 =  !empty($_POST['id'])?"update `homeworks`":"insert into `homeworks`";
		$w                 =  !empty($_POST['id'])?"where `id`='{$_POST['id']}'":"";
	    $_POST['deadline'] = U::UnixTime($_POST['deadline']);
		$sql               =  U::E("$q set `title`='{$_POST['title']}',`class`='{$_POST['class']}',`description`='{$_POST['description']}',`deadline`='{$_POST['deadline']}',`status`='{$_POST['status']}',`timestamp`='$now' $w");
		return ($sql?U::M($LANG['S0000001']):U::M($LANG['E0000001'])).self::Report();
	}
	#---------------------------
	#        delete    
	#-----------------------------
	public static function Del(){
		global $LANG,$now;
		$sql  = U::E("delete from `homeworks` where `id`='{$_REQUEST['id']}'limit 1");
		return ($sql?U::M($LANG['S0000002']):U::M($LANG['E0000002'])).self::Report();
	}
	#----------------------------------
	# Download
	public static function Download() {
		global $LANG,$now;
		$rows = U::RS("select * from `homeworks` where `status`='on'");
		for($i=0; $i<count($rows); $i++) {
			$rows[$i] = U::D($rows[$i]);
		}U::CSV($rows);

	}
}











?>