<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
Classes::Proc();
class Classes {
	public static function Proc() {
		global $LANG;
		$_REQUEST['_title_']	=	$LANG['T0000101'];
		$_REQUEST['_content_'] 	=	!empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();
	}
	#----------------------------------------
	#	Report
	public static function Report() {
		U::$P['rows']	=	U::RS("select * from `classes` order by id DESC");
		return U::Smarty('classes.manage.php');
	}
	#----------------------------------------
	#	Add Class
	public static function Form() {
		$_POST	=	!empty($_REQUEST['id'])?U::R("select * from `classes` where `id`='{$_REQUEST['id']}'"):array();
		return U::Smarty('classes.form.php');
	}
	#----------------------------------------
	#	Save
	public static function Save() {
		global $LANG,$now;
		$q					=	!empty($_POST['id'])?"update `classes`":"insert into `classes`";
		$w					=	!empty($_POST['id'])?"where `id`='{$_POST['id']}'":"";
		$sql				=	U::E("$q set `name`='{$_POST['name']}',`section`='{$_POST['section']}',
								`status`='{$_POST['status']}',`timestamp`='$now' $w");
		return ($sql?U::M($LANG['S0000001']):U::M($LANG['E0000001'])).self::Report();
	}
	#----------------------------------------
	#	Delete
	public static function Del() {
		global $LANG,$now;
		$sql	=	U::E("delete from `classes` where `id`='{$_REQUEST['id']}' limit 1");
		return ($sql?U::M($LANG['S0000002']):U::M($LANG['E0000002'])).self::Report();
	}
	#----------------------------------------
	#	Download
	public static function Download() {
		global $LANG,$now;
		$rows = U::RS("select * from `classes`");
		for($i=0; $i<count($rows); $i++) {
			$rows[$i]	=	U::D($rows[$i]);
		}	U::CSV($rows);
	}
}

?>