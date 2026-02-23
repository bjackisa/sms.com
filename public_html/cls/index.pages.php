<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
Index_Pages::Proc();
class Index_Pages {
	public static function Proc() {
		global $LANG;
		$_REQUEST['_title_']	=	$LANG['T0000138'];
		$_REQUEST['_content_'] 	=	!empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();
	}
	#----------------------------------------
	#	Report
	public static function Report() {
		if (!$row = U::R("select * from `pages` where `id`='{$_REQUEST['page']}' and `status`='on'")) return '_404_';
		$_REQUEST['_title_']	=	$row['title'];
		return $row['body'];
	}	
}
?>