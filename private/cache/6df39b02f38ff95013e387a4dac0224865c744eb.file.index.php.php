<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-11-11 08:07:06
         compiled from "C:\wamp64\www\sms.com\templates\common\index.php" */ ?>
<?php /*%%SmartyHeaderCode:14621994096901bce9a4aed3-46335150%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6df39b02f38ff95013e387a4dac0224865c744eb' => 
    array (
      0 => 'C:\\wamp64\\www\\sms.com\\templates\\common\\index.php',
      1 => 1762848421,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '14621994096901bce9a4aed3-46335150',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_6901bce9a86350_89954677',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6901bce9a86350_89954677')) {function content_6901bce9a86350_89954677($_smarty_tpl) {?><?php if (!empty($_REQUEST['wrap'])) {
echo (($tmp = @$_REQUEST['_title_'])===null||$tmp==='' ? '' : $tmp);
echo (($tmp = @$_REQUEST['_content_'])===null||$tmp==='' ? '404' : $tmp);
} else { ?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Schools Management System </title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes"/>
	<meta name="color-scheme" content="light dark" />
	<meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)"/>
	<meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)"/>
	<meta name="title" content="SMS v1 | Dashboard"/>
	<meta name="author" content="Edwin Francis"/>
	<meta name="description"content="School management system  developed by Edwin Francis."/>
	<meta name="keywords"content="schools,CMS,IMS,Uganda,Kampala,Jolis Academy"/>
	<meta name="supported-color-schemes" content="light dark"/>
	<link rel="preload" href="/_admin_/templates/default/assets/css/adminlte.css" as="style"/>
	<link rel="stylesheet" href="/_admin_/templates/default/assets/bootstrap/font/bootstrap-icons.min.css"/>
	<link rel="stylesheet" href="/_admin_/templates/default/assets/css/adminlte.css"/>
</head>
  <body class="login-page bg-body-secondary" style="min-height:0px">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark w-100">
  <div class="container-fluid">
	<h1>  <a href="./index.html" class="brand-link">
	<img
	  src="/_admin_/templates/default/assets/img/logo.png"
	  alt="AdminLTE Logo"/>
  </a></h1>
	  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
		aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
		 <span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarNav">
		<ul class="navbar-nav ms-auto">
		<li class="nav-item active"><a class="nav-link" href="/info/?page=4"><i class="bi bi-book"></i>About </a></li>
		<li class="nav-item active"><a class="nav-link" href="/info/?page=3"><i class="bi bi-bell"></i>Contact </a></li>
		<?php if (empty($_SESSION['uid'])) {?><li class="nav-item active"><a class="nav-link" href="/account/">Sign In</a></li><?php } else { ?>
		<li class="nav-item active"><a class="nav-link" href="/account/?a=logout">Sign Out</a></li><?php }?>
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
		  <div class="container w-100"><?php echo (($tmp = @$_REQUEST['_content_'])===null||$tmp==='' ? '404' : $tmp);?>
</div>
		  </section>
         <footer class="app-footer d-flex-12 text-center w-100">
        <div class="container-fluid">powered by <a href="https://jolisacademy.com" class="text-decoration-none">Jolis Academy</a></div>
      </footer>
    <?php echo '<script'; ?>
 src="/_admin_/templates/default/assets/js/popper.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="/_admin_/templates/default/assets/bootstrap/js/bootstrap.min.js" ><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="/_admin_/templates/default/assets/js/adminlte.js"><?php echo '</script'; ?>
>
	</body>
</html>
 <?php }?><?php }} ?>
