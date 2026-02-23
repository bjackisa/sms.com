<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
Index_Summary::Proc();
class Index_Summary {
	public static function Proc() {
		global $LANG;
		$_REQUEST['_title_']	=	$LANG['T0000100'];
		$_REQUEST['_content_'] 	=	!empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();
	}
	#----------------------------------------
	#	Report
	public static function Report() {
		U::$P['users']['rows']		=	U::RS("select * from `users` order by id DESC LIMIT 6");
		U::$P['users']['total']		=	U::E("select count(*) from `users`");
		
		U::$P['notices']['rows']	=	U::RS("select * from `notices` order by id DESC LIMIT 4");
		U::$P['notices']['total']	=	U::E("select count(*) from `notices`");
		
		U::$P['classes']['rows']	=	array();
		U::$P['classes']['total']	=	U::E("select count(*) from `classes`");
		
		U::$P['homeworks']['rows']	=	U::RS("select * from `homeworks` where `status`='on'");
		U::$P['homeworks']['total']	=	U::E("select count(*) from `homeworks` where `status`='on'");
		
		return U::Smarty('index.summary.php');
	}
}

?>