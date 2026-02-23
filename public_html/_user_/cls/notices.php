<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
Notices::Proc();
class Notices {
	public static function Proc() {
		global $LANG;
		$_REQUEST['_title_']	=	$LANG['T0000111'];
		$_REQUEST['_content_'] 	=	!empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();
	}
	#----------------------------------------
	#	Report
	public static function Report() {
		U::$P['rows']	=	U::RS("select * from `notices` order by id DESC");
		return U::Smarty('notices.manage.php');
	}
	#----------------------------------------
	#	Add Notice
	public static function Form() {
		$_POST	=	!empty($_REQUEST['id'])?U::R("select * from `notices` where `id`='{$_REQUEST['id']}'"):array();
		$_POST['classes']	=	Sch::Classes(array('d2'=>1));
		return U::Smarty('notices.form.php');
	}
	#----------------------------------------
	#	Save
	public static function Save() {
		global $LANG,$now;
		$q					=	!empty($_POST['id'])?"update `notices`":"insert into `notices`";
		$w					=	!empty($_POST['id'])?"where `id`='{$_POST['id']}'":"";
		$sql				=	U::E("$q set `type`='{$_POST['type']}',`title`='{$_POST['title']}',
								`class`='{$_POST['class']}',`description`='{$_POST['description']}',
								`start`='{$_POST['start']}',`end`='{$_POST['end']}',
								`status`='{$_POST['status']}',`timestamp`='$now' $w");
		return ($sql?U::M($LANG['S0000001']):U::M($LANG['E0000001'])).self::Report();
	}
	#----------------------------------------
	#	Delete
	public static function Del() {
		global $LANG,$now;
		$sql	=	U::E("delete from `notices` where `id`='{$_REQUEST['id']}' limit 1");
		return ($sql?U::M($LANG['S0000002']):U::M($LANG['E0000002'])).self::Report();
	}
	#------------------------------------------
	# Download
    public static function Download() {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id <= 0) {
        die("Invalid notice ID");
    }
    $rows = U::RS("SELECT * FROM `notices` WHERE id = $id LIMIT 1");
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