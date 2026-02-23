<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
require "configs/main.php";
#----------------------------------------
#	Display Page
if (!empty($_REQUEST['path'])&&$_REQUEST['path']=="/_admin_/"){	
	$abdi->template_dir  =  _DIR_."/_admin_/templates/common";	
 }elseif($_REQUEST['path'] == "/_user_/"){	 
	$abdi->template_dir  = _DIR_."/_user_/templates/common";	
 }else{	 
	$abdi->template_dir  = 	_DIR_."/templates/common";
 }
    $abdi->display("index.php");

?>