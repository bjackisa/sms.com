<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
class Lib {
	public static function Load($f) {
		$file	=	_DIR_."/libs/$f.php";
		if (!file_exists($file)) return false;
		include_once($file);
	}
}

?>