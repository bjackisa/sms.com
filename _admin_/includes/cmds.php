<?php
#-------------------
#  edwin,2024 - 2025
#  copy right edwin francis,
#  edwin@ja.ac.ug
#------------------
$_REQUEST['dad']  =  !empty($_REQUEST['dad'])?$_REQUEST['dad']:'index';
$_REQUEST['jc']   =  !empty($_REQUEST['jc'])?$_REQUEST['jc']:'';
$_file_           =   _DIR_."/_admin_/cls/".$_REQUEST['dad'];
$_file_           .=  (!empty($_REQUEST['jc'])?".{$_REQUEST['jc']}":"").".php";

if (file_exists($_file_)){
	include_once($_file_);
	
}else{
	echo "admin 404...";
	exit;
}
?>

