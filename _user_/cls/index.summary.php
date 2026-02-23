<?php
#-------------------
#  edwin,2024 - 2025
#  copy right edwin francis,
#  edwin@ja.ac.ug
#------------------
Index_Dashboard::Proc();
class Index_Dashboard{
	public static function Proc(){
		global $LANG;
		$_REQUEST['_title_']   = $LANG['T0000100'];
		$_REQUEST['_content_'] = !empty($_REQUEST['a'])?self::$_REQUEST['a']():self::Report();
		
	}
	#---------------------------
	#--------Report
	public static function Report(){
		U::$P['users']['rows']    =   U::RS("select * from `users` order by id DESC LIMIT 5");
		U::$P['users']['total']   =  U::E("select count(*) from `users`");
		
		U::$P['notices']['rows']  =  U::RS("select * from `notices` order by id DESC LIMIT 5");
		U::$P['notices']['total'] =  U::E("select count(*) from `notices`");
		
		U::$P['classes']['rows']  =  array();
		U::$P['classes']['total']  =  U::E("select count(*) from `classes`");
		
		U::$P['homeworks']['rows']  =  U::RS("select * from `homeworks`");
		U::$P['homeworks']['total']  =  U::E("select count(*) from `homeworks` where `status`='on'");
		return U::Smarty('index.summary.php');
	}
}	












?>