<?php
#----------------------------------------
#	Edwin, 2013 - 2025
#	Copy right Edwin Francis, TheG7 Inc
#	edwin@ja.ac.ug
#----------------------------------------
class Lib {
	public static function Load($f) {
		$file	=	_DIR_."/libs/$f.php";
		if (!file_exists($file)) return false;
		include_once($file);
	}
}

?>