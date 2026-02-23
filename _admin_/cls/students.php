<?php
#----------------------------------------
#	 Whitney Nambi, 2013 - 2025
#	Copy right Whitney Nambi,
#	whitney@ja.ac.ug
#----------------------------------------
Students::Proc();
class Students{
	public static function Proc(){
		global $LANG;
		$_REQUEST['_title_']     = $LANG['T0000106'];
		$_REQUEST['_content_']   = !empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();
	}
	#-------------
	#  Report
	#--------------
	public static function Report(){
		U::$P['rows']	= U::RS("select * from `students`");
		return U::Smarty('students.manage.php');
	}
	#-----------
	# Add Class
	public static function Form(){
		return U::Smarty('students.form.php');
	}
}
?>