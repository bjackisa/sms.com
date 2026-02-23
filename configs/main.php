<?php
#----------------------------------------
#	edwin, 2013 - 2025
#	Copy right edwin francis, TheG7 Inc
#	edwin@ja.ac.ug
#----------------------------------------
session_start();
require "db.php";

#-------------------------------------------
#  call the language

require _DIR_."/lang/".(!empty($_SESSION['lang'])?$_SESSION['lang']:'english')."/_codes.php";
require _DIR_.'/libs/load.php';
Lib::Load("bridge");

#----------------------------------------
#	Check Company
$now        =  time();
$domain     = U::URL();
if(!$_C_	=	U::R("select * from `configs` where `domain`='$domain'")){
	U::GO('/install/');
}

#----------------------------------------
#	Smarty Presets

$edwin = new SmartyBC;
$edwin->compile_dir			=	(defined('_PVT_')?_PVT_:_DIR_).'/cache/';

 	#----------------------------------------
#	If admin presets


if (defined ('_A_')){
	$edwin->template_dir   = _DIR_."/_admin_/templates/common";
	require _DIR_.'/_admin_/includes/cmds.php';
	
}elseif(defined('_U_')){
	$edwin->template_dir = _DIR_."/_user_/templates/common";

}else{
	$edwin->template_dir   = file_exists(_DIR_."/editions/{$_C_['edition']}/templates/common/".U::URL(array('a'=>'page')))?"editions/{$_C_['edition']}/templates/common":(
	                        file_exists(_DIR_."/templates/{$_C_['templatedir']}/common/".U::URL(array('a'=>'page')))?"templates/{$_C_['templatedir']}/common":_DIR_."/templates/common");

		require _DIR_.'/includes/cmds.php';
		}

?>

