<?php
#----------------------------------------
#	edwin, 2013 - 2025
#	Copy right edwin francis, TheG7 Inc
#	edwin@ja.ac.ug
#----------------------------------------
#    set the permalinks
Seo::Set();
#-------------------------------------------
#  General Dad Presets
$_REQUEST['dad'] =  !empty($_REQUEST['dad'])?$_REQUEST['dad']:'index';
$_REQUEST['jc']  =  !empty($_REQUEST['jc'])?$_REQUEST['jc']:'';
$_file_          =  _DIR_.$_REQUEST['path']."/cls/".$_REQUEST['dad'];
$_file_         .=  (!empty($_REQUEST['jc'])?".{$_REQUEST['jc']}":"").".php";

#-------------------------------------------
#  check interface admin
if($_REQUEST['path']=="/_admin_/"&&(!isset($_SESSION['uid']) || !isset($_SESSION['role']) || $_SESSION['role'] != "admin")){
	die ('please login before accessing the admin dashboard....');
}
#-------------------------------------------
#  check interface user 
if($_REQUEST['path']=="/_user_/"&&(!isset($_SESSION['uid']) || !isset($_SESSION['role']) || $_SESSION['role'] != "user")){
	die ('please login before accessing the user dashboard ....');
}


#-------------------------------------------
#  check interface
if(!file_exists($_file_))die("404............");
	include_once($_file_);	

?>