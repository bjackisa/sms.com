<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
Homeworks::Proc();
class Homeworks {
	public static function Proc() {
		global $LANG;
		$_REQUEST['_title_']	=	$LANG['T0000110'];
		$_REQUEST['_content_'] 	=	!empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();
	}
	#----------------------------------------
	#	Report
	public static function Report() {
		U::$P['rows']	=	U::RS("select * from `homeworks` order by id DESC");
		return U::Smarty('homeworks.manage.php');
	}
	#----------------------------------------
	#	Add Homework
	public static function Form() {
		$_POST	=	!empty($_REQUEST['id'])?U::R("select * from `homeworks` where `id`='{$_REQUEST['id']}'"):array();
		$_POST['classes']	=	Sch::Classes(array('d2'=>1));
		$_POST['deadline']	=	U::T($_POST['deadline']);
		return U::Smarty('homeworks.form.php');
	}
	#----------------------------------------
	#	Save
	public static function Save() {
		global $LANG,$now;
		$q					=	!empty($_POST['id'])?"update `homeworks`":"insert into `homeworks`";
		$w					=	!empty($_POST['id'])?"where `id`='{$_POST['id']}'":"";
		$_POST['deadline']	=	U::UnixTime($_POST['deadline']);
		$sql				=	U::E("$q set `title`='{$_POST['title']}',`class`='{$_POST['class']}',
								`description`='{$_POST['description']}',`deadline`='{$_POST['deadline']}',
								`attachment`='{$_POST['attachment']}',`status`='{$_POST['status']}',
								`timestamp`='$now' $w");
		return ($sql?U::M($LANG['S0000001']):U::M($LANG['E0000001'])).self::Report();
	}
	#----------------------------------------
	#	Delete
	public static function Del() {
		global $LANG,$now;
		$sql	=	U::E("delete from `homeworks` where `id`='{$_REQUEST['id']}' limit 1");
		return ($sql?U::M($LANG['S0000002']):U::M($LANG['E0000002'])).self::Report();
	}
	#------------------------------------------
	# Download
    public static function Download() {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id <= 0) {
        die("Invalid notice ID");
    }
    $rows = U::RS("SELECT * FROM `homeworks` WHERE id = $id LIMIT 1");
    if (!$rows) {
        die("Notice not found");
    }
    foreach ($rows as $i => $row) {
        $rows[$i] = U::D($row);
    }
    U::CSV($rows);
 }
}

?>