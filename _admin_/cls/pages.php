<?php
#-------------------
#  edwin,2024 - 2025
#  copy right edwin francis,
#  edwin@ja.ac.ug
#------------------
Pages::Proc();
class Pages{
	public static function Proc(){
		global $LANG;
		$_REQUEST['_title_']   = $LANG['T0000114'];
		$_REQUEST['_content_'] = !empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();	
	}
	#---------------------------
	#--------Report
	public static function Report(){
		U::$P['rows']  =  U::RS("select * from `pages`");
		return U::Smarty('pages.manage.php');
	}
	#---------------------------
	#--------add page
	public static function Form(){
		$_POST  = !empty($_REQUEST['id'])?U::R("select * from `pages` where `id`='{$_REQUEST['id']}'"):array();
		return U::Smarty('pages.form.php');
	}
	#---------------------------
	#        save    
	#-----------------------------
	public static function Save(){
		global $LANG,$now;
		$q     =  !empty($_POST['id'])?"update `pages`":"insert into `pages`";
		$w     =  !empty($_POST['id'])?"where `id`='{$_POST['id']}'":"";
		$sql   =  U::E("$q set `title`='{$_POST['title']}',`description`='{$_POST['description']}',`gallery`='{$_POST['gallery']}',`status`='{$_POST['status']}',`timestamp`='$now' $w");
		return ($sql?U::M($LANG['S0000001']):U::M($LANG['E0000001'])).self::Report();
	}
	#---------------------------
	#        delete    
	#-----------------------------
	public static function Del(){
		global $LANG,$now;
		$sql  = U::E("delete from `pages` where `id`='{$_REQUEST['id']}'limit 1");
		return ($sql?U::M($LANG['S0000002']):U::M($LANG['E0000002'])).self::Report();
	}
	#----------------------------------
	# Download
	public static function Download() {
		global $LANG,$now;
		$rows = U::RS("select * from `pages`");
		for($i=0; $i<count($rows); $i++) {
			$rows[$i] = U::D($rows[$i]);
		}U::CSV($rows);

	}
}

?>