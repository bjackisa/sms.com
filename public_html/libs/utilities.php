<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
class U {
	public static $P;
	#----------------------------------------
	#	Returns a decoded version of params
	#----------------------------------------
	public static function D ($row) {
		foreach($row as $k=>$v) {
			if ($k=="timestamp"||$k=="dob"||$k=="deadline"||stripos($k,'date')!==false) {
				$row[$k] = date('M j, Y, g:i a',$v);
			}
		}	return $row;
    }
	#----------------------------------------
	#	Returns a single value of a query
	#----------------------------------------
	public static function E ($query, $insert_id=FALSE, $dbc="DB") {
		if (substr($query,0,6)=='insert'&&!self::FD("insert ignore",$query)) {$query=self::RP('insert into','insert ignore into',$query);}
		if (substr($query,0,6)=='update'&&!self::FD("update ignore",$query)) {$query=self::RP('update `','update ignore `',$query);}
		$db			=	new $dbc;
		$pattern 	= 	'/^(update|insert|delete|replace)/i';
		$dbo 		= 	$db->PDO();
		$sql 		= 	$dbo->prepare($query);
		$results	=	$sql->execute();
		if ($insert_id!==FALSE&&self::FD("insert",$query)) { return $dbo->lastInsertId(); }		
		return 	self::FD("alter table",$query)||self::FD("insert into",$query)||self::FD("create table",$query)?$results:(
				preg_match($pattern,$query)?$sql->rowCount():$sql->fetchColumn());
    }
	#----------------------------------------
	#	General Variable Managements
	#----------------------------------------
	public static function G ($key, $table, $wid="1", $dbc="DB") {
		$db		=	new $dbc;	
		$sql 	= 	$db->PDO()->prepare("SELECT `$key` FROM `$table` WHERE $wid");
		$sql->execute();
		$sql->setFetchMode(PDO::FETCH_ASSOC);
		$row = $sql->fetch();
		return !empty($row[$key])?$row[$key]:'';
	}
	#----------------------------------------
	#	M for messages
	#----------------------------------------
	public static function M ($msg,$type='') {
		global $LANG;
		#----------------------------------------
		#	Detect Statuses
		if (!empty($type)&&$type=="s")
			return $msg=="on"?$LANG['T0000007']:($msg=="off"?$LANG['T0000008']:$LANG['T0000009']);
		#----------------------------------------
		$type	=	self::FD('[E',$msg)?'e':(self::FD('[I',$msg)?'i':(self::FD('[W',$msg)?'w':'s'));
		$str	=	$type=="e"?$LANG['T0000004']:(
					$type=="i"?$LANG['T0000005']:(
					$type=="w"?$LANG['T0000006']:$LANG['T0000003']));
		return self::RP('#',$msg,$str);
	}
	#----------------------------------------
	#	Print a record or array
	#----------------------------------------
	public static function P($A,$U) {
		echo '<pre>';
		print_r($A,$U);
		echo '</pre>';
	}
	#----------------------------------------
	#	Grab the entire row of a record
	#----------------------------------------
	public static function R ($query, $dbc="DB") {
		$dbc	=	empty($dbc)?'DB':$dbc;
		$db		=	new $dbc;
		$sql 	= 	$db->PDO()->prepare($query);
		$sql->execute();
		$sql->setFetchMode(PDO::FETCH_ASSOC);
		$result	=	$sql->fetch();
		$sql->closeCursor();
		return $result;
	}
	#----------------------------------------
	#	T for time ..
	#----------------------------------------
	public static function T ($t,$format='Y-m-d') {
		return date($format,$t);
    }
	#----------------------------------------
	#	Find within a string
	#----------------------------------------
	public static function FD ($find, $str) {return stripos($str,$find)===false?false:true;}
	#----------------------------------------
	# rows
	#----------------------------------------
	public static function RS($query, $dbc="DB",$SEC="1") {
		$dbc	=	empty($dbc)?'DB':$dbc;
		$db		=	new $dbc;
		$sql 	= 	$db->PDO()->prepare($query);
		$sql->execute();
		$sql->setFetchMode(PDO::FETCH_ASSOC);
		$result	=	$sql->fetchAll();
		$sql->closeCursor();
		return $result;		
	}
	#----------------------------------------
	#	Replace in a string
	#----------------------------------------
	public static function RP ($search, $replace, $subject) {return str_replace($search, $replace, $subject);}
	#----------------------------------------
	#	URL
	#----------------------------------------
	public static function URL($A=NULL) {
		$P	=	is_array($A)?$A:array('full'=>$A);
		return $_SERVER['SERVER_NAME'];
	}	

	#----------------------------------------
	#	Redirect to URL or Page
	#----------------------------------------
	public static function GO ($A) {
		$P	=	is_array($A)?$A:array('to'=>$A );
		echo header("Location: {$P['to']}");
		exit;
	}
	#----------------------------------------
	#	Fetch Smarty Page
	#----------------------------------------
	public static function Smarty ($A) {
		global $LANG;
		$P			=	is_array($A)?$A|$U:array('page'=>$A);
		$P['page']	=	_DIR_.$_REQUEST['path'].'templates/common/'.$P['page'];
		$abdi 		= 	new Smarty;		
		$abdi->assign('LANG',$LANG);
		if (!empty(self::$P)) {
			foreach(self::$P as $K=>$V) {
				$abdi->assign($K,$V);
			}	
		}	return $abdi->fetch($P['page']);		
	}
	#----------------------------------------
	#	CSV Download
	#----------------------------------------
	public static function CSV($array,$header='',$filename = "export.csv", $delimiter=",") {
		$f = fopen('php://memory', 'w'); 
		if (!empty($header))
			fputcsv($f, $header, $delimiter); 
			
		foreach ($array as $line) { 
			fputcsv($f, $line, $delimiter); 
		}
		fseek($f, 0);
		header('Content-Type: text/csv');
		header('Content-Disposition: attachment; filename="'.$filename.'";');
		fpassthru($f);
		exit;
	}
	#----------------------------------------
	#	Convert to UnixTime Stamp
	#----------------------------------------
	public static function UnixTime ($d, $delimeter="/") {
		global $now;
		if (empty($d)) return $now;
		return strtotime($d);
	}
	#----------------------------------------
	#	Clean Keys
	#----------------------------------------
	public static function Clean ($array) {
		foreach ($array as $k => $v) {
			$array[$k]	=	ucwords(str_replace('_',' ',$v));
		}	return $array;
	}
}

?>