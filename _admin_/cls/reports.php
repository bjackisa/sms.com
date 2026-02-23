<?php
#-------------------
#  edwin,2024 - 2025
#  copy right edwin francis,
#  edwin@ja.ac.ug
#------------------
Reports::Proc();
class Reports{
	public static function Proc(){
		global $LANG;
		$_REQUEST['_title_']   = $LANG['T0000105'];
		$_REQUEST['_content_'] = !empty($_REQUEST['a'])?self::{$_REQUEST['a']}():self::Report();	
	}
	#---------------------------
	#--------Report
	public static function Report(){
		self::Init();
		U::$P['rows']  =  U::RS("select * from `reports`");
		return U::Smarty('reports.manage.php');
	}
	#---------------------------
	#-------Init
	public static function Init(){
		global $now;
		$P  = array('users','homeworks');
		foreach($P as $k){
			if(U::G("id","reports","`name`='$k'"))continue;
		    U::E("insert into `reports` set `name`='{$k}',`timestamp`='$now'");
		
		}
	}
		#---------------------------
	    #-------Users
		#--------------------------
	public static function Users(){
	  global $LANG,$now;
	  $rows     = U::RS("select * from `users`");
	  $header   = U::Clean(array_keys($rows[0]));
	  for($i = 0; $i<count($rows);$i++){
 		  $class              = U::R("select * from `classes` where `id`='{$rows[$i]['class']}'");
		  $rows[$i]['class']  = $class['name'].' '.$class['section'];
	  $rows[$i] = U::D($rows[$i]);
	  }U::CSV($rows,$header);exit;
	   return self::Report();
		}		
		#---------------------------
	    #-------homeworks
		#--------------------------
	public static function Homeworks(){
	  global $LANG,$now;
	  $rows                   = U::RS("select * from `homeworks`");
	  $header                 = U::Clean(array_keys($rows[0]));
	  for($i = 0; $i<count($rows);$i++){
		  $class              = U::R("select * from `classes` where `id`='{$rows[$i]['class']}'");
		  $rows[$i]['class']  = $class['name'].' '.$class['section'];
	      $rows[$i]           = U::D($rows[$i]);
	  } U::CSV($rows,$header);exit;
	   return self::Report();
		}
		
	}
?>