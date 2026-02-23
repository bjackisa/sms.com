<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
Reports::Proc();
class Reports {
	public static function Proc() {
		global $LANG;
		$_REQUEST['_title_']	=	$LANG['T0000118'];
		$_REQUEST['_content_'] 	=	!empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();
	}
	#----------------------------------------
	#	Report
	public static function Report() {
		self::Init();
		U::$P['rows']	=	U::RS("select * from `reports`");
		return U::Smarty('reports.manage.php');
	}
	#----------------------------------------
	#	Init
	public static function Init() {
		global $now;
		$P	= array('users','homework');
		foreach($P as $k) {
			if (U::G("id","reports","`name`='$k'")) continue;
			U::E("insert into `reports` set `name`='{$k}',`timestamp`='$now'");
		}
	}
	#----------------------------------------
	#	Users ...
	public static function Users() {
		global $LANG,$now;
		$rows 					=	U::RS("select * from `users`");
		$header					=	U::Clean(array_keys($rows[0]));
		for($i=0; $i<count($rows); $i++) {
			$class				=	U::R("select * from `classes` where `id`='{$rows[$i]['class']}'");
			$rows[$i]['class']	=	$class['name'].' '.$class['section'];
			$rows[$i]			=	U::D($rows[$i]);
		}	U::CSV($rows,$header);exit;
		return self::Report();
	}
	
	#	Homework ...
	public static function Homework() {
		global $LANG,$now;
		$rows 					=	U::RS("select * from `homeworks`");
		$header					=	U::Clean(array_keys($rows[0]));
		for($i=0; $i<count($rows); $i++) {
			$class				=	U::R("select * from `classes` where `id`='{$rows[$i]['class']}'");
			$rows[$i]['class']	=	$class['name'].' '.$class['section'];
			$rows[$i]			=	U::D($rows[$i]);
		}	U::CSV($rows,$header);exit;
		return self::Report();
	}
}

?>