<?php
#----------------------------------------
#	edwin, 2013 - 2025
#	Copy right edwin francis, TheG7 Inc
#	edwin@ja.ac.ug
#----------------------------------------
require "configs/main.php";
#----------------------------------------
#	Display Page
if (!empty($_REQUEST['path'])&&$_REQUEST['path']=="/_admin_/"){
	$edwin->template_dir      =   _DIR_."/_admin_/templates/common";
}elseif($_REQUEST['path'] == "/_user_/"){
	$edwin->template_dir = _DIR_."/_user_/templates/common";
}else{
	$edwin->template_dir = _DIR_."/templates/common";
}

	$edwin->display("index.php");

?>