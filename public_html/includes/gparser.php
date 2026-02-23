<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
  if(!empty($_SESSION['uid'])){
	  $_SESSION['user']=U::R("SELECT * FROM `users` WHERE `username`='{$_SESSION['uid']}'");
  }




?>