<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
class SEO {
	public static function Set () {
		$_REQUEST['path']	=	'/';
		$value				=	!empty($_REQUEST['permalink'])?$_REQUEST['permalink']:'';
		if (!$row		 	= 	U::R("select * from `permalinks` where `value`='{$value}'")) return false;
		$x					=	parse_url($row['link']);
		parse_str($x['query'], $xx);
		$_REQUEST			=	array_merge($_REQUEST,$xx);
		$_REQUEST['path']	=	$x['path'];
	}
}
?>