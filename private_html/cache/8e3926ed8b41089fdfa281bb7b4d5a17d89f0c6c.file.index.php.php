<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-12-05 11:18:24
         compiled from "C:\Winginx\home\sms.com\public_html\templates\common\index.php" */ ?>
<?php /*%%SmartyHeaderCode:7577694236932955035f5b7-64734944%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8e3926ed8b41089fdfa281bb7b4d5a17d89f0c6c' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\templates\\common\\index.php',
      1 => 1764844417,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '7577694236932955035f5b7-64734944',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_693295507ba9b9_19666144',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_693295507ba9b9_19666144')) {function content_693295507ba9b9_19666144($_smarty_tpl) {?><?php if (!empty($_REQUEST['wrap'])) {
echo (($tmp = @$_REQUEST['_title_'])===null||$tmp==='' ? '' : $tmp);
echo (($tmp = @$_REQUEST['_content_'])===null||$tmp==='' ? '404' : $tmp);
} else { ?>
<html>
 <head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Student Manangement System</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
	<meta name="color-scheme" content="light dark" />
	<meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
	<meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
	<meta name="title" content="Student Manangement System" />
	<meta name="author" content="Aniwalu Ssetaala" />
	<meta name="description" content="Student Manangement System - SMS developed by Jolis ACademy"/>
	<meta name="keywords" content="Student Manangement System, Uganda, Jolis ICT Academy, SMS,Kampala"/>
	<meta name="supported-color-schemes" content="light dark" />
	<link rel="preload" href="/_admin_/templates/default/assets/css/adminlte.css" as="style" />
	<link rel="stylesheet" href="/_admin_/templates/default/assets/bootstrap/font/bootstrap-icons.min.css" crossorigin="anonymous" />
	<link rel="stylesheet" href="/_admin_/templates/default/assets/css/adminlte.css" />
 </head>
<body class="login-page bg-body-secondary" style="min-height:0px">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark w-100">
  <div class="container-fluid">
    <h1><a class="navbar-brand" href="/"><img src="/_admin_/templates/default/assets/img/logo.png" alt="Student Management System" class="brand-image"/>
     </a></h1>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
    <div class="collapse navbar-collapse py-3" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item active"> <a class="nav-link" href="/info/?page=2">About</a> </li>
        <li class="nav-item active"> <a class="nav-link" href="/info/?page=3">Contact</a> </li>
	<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
       data-bs-toggle="dropdown" aria-expanded="false">
        Whitney Houston
        </a>
		<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
			<li><a class="dropdown-item" href="/dashboard/"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
			
			<?php if (!empty($_SESSION['uid'])) {?><li><a class="dropdown-item" href="/admin/">Admin<a/></li><?php } else { ?><li class="dropdown-item"><a href="/account/">Admin</a></li><?php }?>
			<?php if (!empty($_SESSION['uid'])) {?><li><a class="dropdown-item" href="/user/">User<a/></li><?php } else { ?><li class="dropdown-item"><a href="/account/">User</a></li><?php }?>
			<?php if (empty($_SESSION['uid'])) {?><li class="dropdown-item"><a href="/account/">Sign In</a></li><?php } else { ?><li class="dropdown-item"><a href="/account/?a=logout">Signout</a></li><?php }?>
		</ul>
      </li>
      </ul>
    </div>
  </div>
</nav>
<?php if (empty($_SESSION['uid'])&&$_REQUEST['jc']!='users') {?>
<div class="bg-success text-white py-5 w-100">
  <div class="container text-center">
    <h1 class="display-5 fw-bold"><?php echo (($tmp = @$_REQUEST['_title_'])===null||$tmp==='' ? '' : $tmp);?>
</h1>
    <a href="/account/" class="btn btn-primary">Sign In</a></div>
</div>
<?php }?>
<section class="py-5 bg-light w-100">
  <div class="container w-100"> <?php echo (($tmp = @$_REQUEST['_content_'])===null||$tmp==='' ? '404' : $tmp);?>
 </div>
</section>
<footer class="app-footer bg-light text-center py-3 w-100">
  <div class="container-fluid"> Powered By <a href="https://jolisacademy.com" class="text-decoration-none">Jolis Academy</a> </div>
</footer>
<?php echo '<script'; ?>
 src="/_admin_/templates/default/assets/js/popper.min.js" crossorigin="anonymous"><?php echo '</script'; ?>
> 
<?php echo '<script'; ?>
 src="/_admin_/templates/default/assets/bootstrap/js/bootstrap.min.js" crossorigin="anonymous"><?php echo '</script'; ?>
> 
<?php echo '<script'; ?>
 src="/_admin_/templates/default/assets/js/adminlte.js"><?php echo '</script'; ?>
>
</body>
</html>
<?php }?><?php }} ?>
