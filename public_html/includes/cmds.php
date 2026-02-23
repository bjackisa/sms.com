<?php
#----------------------------------------
#   Abdi, 2013 - 2025
#   Copy right Abdi Joseph, TheG7 Inc
#   abdi@ja.ac.ug
#----------------------------------------
#   Set the permalinks
Seo::Set();

#----------------------------------------
#   General Dad Presets
$_REQUEST['dad'] = !empty($_REQUEST['dad']) ? $_REQUEST['dad'] : 'index';
$_REQUEST['jc']  = !empty($_REQUEST['jc'])  ? $_REQUEST['jc']  : '';

$_file_  = _DIR_ . $_REQUEST['path'] . "/cls/" . $_REQUEST['dad'];
$_file_ .= (!empty($_REQUEST['jc']) ? ".{$_REQUEST['jc']}" : "") . ".php";

#----------------------------------------
#   Access control using role
#----------------------------------------

# ADMIN 
if ($_REQUEST['path'] == "/_admin_/" && (!isset($_SESSION['role']) || $_SESSION['role'] != "admin")) {
    die('Go away you the mufere...');
}

# USER 
if ($_REQUEST['path'] == "/_user_/" && (!isset($_SESSION['role']) || $_SESSION['role'] != "user")) {
    die('Go away you the mufere...');
}

#----------------------------------------
#   Load file
if (!file_exists($_file_)) die("404 ...");
include_once($_file_);
?>
