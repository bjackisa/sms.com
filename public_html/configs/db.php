<?php
#----------------------------------------
#	Abdi, 2013 - 2025
#	Copy right Abdi Joseph, TheG7 Inc
#	abdi@ja.ac.ug
#----------------------------------------
#	DB Credentials
$dbhost						=	'localhost';
$dbuser						=	'root';
$dbpass						=	'';
$dbname						=	'sms';
#----------------------------------------
#	Work Directory
define('_DIR_', 					'C:\Winginx\home\sms.com\public_html');
define('_PVT_', 					'C:\Winginx\home\sms.com\private_html');
#----------------------------------------
#	Log File ...
define('_LOG_',						_DIR_.'/logs/error.log');
#----------------------------------------
#	PHP Tags Presets
if(!ini_get('date.timezone'))		date_default_timezone_set('Africa/Kampala');
#----------------------------------------
#	!!!!!DO NOT MODIFY BELOW!!!!!
if (!$db								=	DB::PDO()){die('*****G7Bill Database Connection ERROR*****');}
class DB {
	public static function PDO() {
		global $dbhost,$dbname,$dbuser,$dbpass;
		try {return new PDO("mysql:host=$dbhost;dbname=$dbname",$dbuser,$dbpass,array(PDO::MYSQL_ATTR_LOCAL_INFILE=>1,PDO::ATTR_PERSISTENT=>true));}
		catch(PDOException $e){die("PDO DB Connection Error");}
	}
}
?>