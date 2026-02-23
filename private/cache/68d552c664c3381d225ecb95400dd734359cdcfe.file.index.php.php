<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-11-10 07:33:57
         compiled from "C:\wamp64\www\sms.com\_admin_\templates\common\index.php" */ ?>
<?php /*%%SmartyHeaderCode:18579597156901bce926d9c9-43114685%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '68d552c664c3381d225ecb95400dd734359cdcfe' => 
    array (
      0 => 'C:\\wamp64\\www\\sms.com\\_admin_\\templates\\common\\index.php',
      1 => 1762758141,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '18579597156901bce926d9c9-43114685',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_6901bce975c520_94487442',
  'variables' => 
  array (
    'user' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6901bce975c520_94487442')) {function content_6901bce975c520_94487442($_smarty_tpl) {?><!doctype html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Schools Management System v1 | Dashboard</title>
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
<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<div class="app-wrapper">
<nav class="app-header navbar navbar-expand bg-body">
<div class="container-fluid">
  <ul class="navbar-nav">
	<li class="nav-item">
	  <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
		<i class="bi bi-list"></i>
	  </a>
	</li>
	<li class="nav-item d-none d-md-block">
	  <a href="/admin/summary/" class="nav-link">Home</a>
	</li>
  </ul>
  <ul class="navbar-nav ms-auto">
	<li class="nav-item">
	  <a class="nav-link" data-widget="navbar-search" href="#" role="button">
		<i class="bi bi-search"></i>
	  </a>
	</li>
	<li class="nav-item">
	  <a class="nav-link" href="/admin/summary/" data-lte-toggle="fullscreen">
		<i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
		<i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
	  </a>
	</li>
	<li class="nav-item dropdown user-menu">
	  <a href="/admin/user/profile/" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
		<img
		  src="/_admin_/templates/default/assets/img/avatar.png"
		  class="user-image rounded-circle shadow"
		  alt="User Image"
		/>
		<span class="d-none d-md-inline"><?php echo (($tmp = @$_smarty_tpl->tpl_vars['user']->value['name'])===null||$tmp==='' ? '' : $tmp);?>
</span>
	  </a>
	  <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
		<li class="user-header text-bg-primary">
		  <img
			src="/_admin_/templates/default/assets/img/avatar.png"
			class="rounded-circle shadow"
			alt="Francis Edwin"/>
		  <p>
		   Francis Edwin 
			<a href="mailto:<?php echo (($tmp = @$_smarty_tpl->tpl_vars['user']->value['email'])===null||$tmp==='' ? '' : $tmp);?>
"><i class="bi bi-envelope"></i><?php echo (($tmp = @$_smarty_tpl->tpl_vars['user']->value['email'])===null||$tmp==='' ? '' : $tmp);?>
</a> <a href="tel:<?php echo (($tmp = @$_smarty_tpl->tpl_vars['user']->value['phone'])===null||$tmp==='' ? '' : $tmp);?>
"><i class="bi bi-phone"></i><?php echo (($tmp = @$_smarty_tpl->tpl_vars['user']->value['phone'])===null||$tmp==='' ? '' : $tmp);?>
</a></small>
		  </p>
		</li>                
		</li>
		<li class="user-footer">
		  <a href="/admin/profile/" class="btn btn-default btn-flat">Profile</a>
		  <a href="/admin/user/settings/" class="btn btn-default btn-flat">settings</a>
		  <a href="/account/?a=logout" class="btn btn-default btn-flat float-end">Sign out</a>
		</li>
	  </ul>
  </ul>
</div>
</nav>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
<div class="sidebar-brand">
  <a href="./index.html" class="brand-link">
	<img
	  src="/_admin_/templates/default/assets/img/logo.png"
	  alt="AdminLTE Logo"/>
  </a>
</div>
<div class="sidebar-wrapper">
  <nav class="mt-2">
	<ul
	  class="nav sidebar-menu flex-column"
	  data-lte-toggle="treeview"
	  role="navigation"
	  aria-label="Main navigation"
	  data-accordion="false"
	  id="navigation">
	  
	  <li class="nav-item">
		<a href="#" class="nav-link ">
		  <i class="nav-icon bi bi-speedometer"></i>
		  <p>
			Dashboard
			<i class="nav-arrow bi bi-chevron-right"></i>
		  </p>
		</a>
		<ul class="nav nav-treeview">
		  <li class="nav-item">
			<a href="/admin/summary/" class="nav-link ">
			  <i class="nav-icon bi bi-circle"></i>
			  <p>Summary</p>
			</a>
		  </li>
		</ul>
	  </li>	  
	  <li class="nav-item <?php if ($_REQUEST['dad']=='classes') {?>menu-open<?php }?>">
		<a href="#" class="nav-link <?php if ($_REQUEST['dad']=='classes') {?>active<?php }?>">
		  <i class="nav-icon bi bi-buildings"></i>
		  <p>
			Classes
			<i class="nav-arrow bi bi-chevron-right"></i>
		  </p>
		</a>
		<ul class="nav nav-treeview">
		  <li class="nav-item">
			<a href="/admin/classes/" class="nav-link <?php if ($_REQUEST['dad']=='classes') {?> active <?php }?>">
			  <i class="nav-icon bi bi-circle"></i>
			  <p>Manage</p>
			</a>
		  </li>  
		</ul>
	  </li>
	   <li class="nav-item <?php if ($_REQUEST['dad']=='users') {?>menu-open<?php }?>">
		<a href="#" class="nav-link <?php if ($_REQUEST['dad']=='users') {?> active <?php }?>">
		  <i class="nav-icon bi bi-people"></i>
		  <p>
			Users
			<i class="nav-arrow bi bi-chevron-right"></i>
		  </p>
		</a>
		<ul class="nav nav-treeview">
		  <li class="nav-item">
			<a href="/admin/users/" class="nav-link <?php if ($_REQUEST['dad']=='users') {?> active <?php }?>">
			  <i class="nav-icon bi bi-circle"></i>
			  <p>Manage</p>
			</a>
		  </li>
		</ul>
	  </li>	  
	   <li class="nav-item <?php if ($_REQUEST['dad']=='homeworks') {?>menu-open<?php }?>">
		<a href="#" class="nav-link <?php if ($_REQUEST['dad']=='homeworks') {?> active <?php }?>">
		  <i class="nav-icon bi bi-book"></i>
		  <p>
			Homeworks
			<i class="nav-arrow bi bi-chevron-right"></i>
		  </p>
		</a>
		<ul class="nav nav-treeview">               
		  <li class="nav-item">
			<a href="/admin/homeworks/" class="nav-link <?php if ($_REQUEST['dad']=='homeworks') {?> active <?php }?>">
			  <i class="nav-icon bi bi-circle"></i>
			  <p>Manage</p>
			</a>
		  </li>
		</ul>
	  </li>	  
	   <li class="nav-item <?php if ($_REQUEST['dad']=='notices') {?>menu-open<?php }?>">
		<a href="#" class="nav-link <?php if ($_REQUEST['dad']=='notices') {?> active <?php }?>">
		  <i class="nav-icon bi bi-bell"></i>
		  <p>
			Notices
			<i class="nav-arrow bi bi-chevron-right"></i>
		  </p>
		</a>
		<ul class="nav nav-treeview">     
		  <li class="nav-item">
			<a href="/admin/notices/" class="nav-link <?php if ($_REQUEST['dad']=='notices') {?> active <?php }?>">
			  <i class="nav-icon bi bi-circle"></i>
			  <p>Manage</p>
			</a>
		  </li>
		</ul>
	  </li>	  
	  <li class="nav-item">
		<a href="#" class="nav-link <?php if ($_REQUEST['dad']=='pages') {?> active <?php }?>">
		  <i class="nav-icon bi bi-journal"></i>
		  <p>
		  Pages
			<i class="nav-arrow bi bi-chevron-right"></i>
		  </p>
		</a>
		<ul class="nav nav-treeview">
		  <li class="nav-item">
			<a href="/admin/pages/" class="nav-link nav-link <?php if ($_REQUEST['dad']=='pages') {?> active <?php }?>">
			  <i class="nav-icon bi bi-circle"></i>
			  <p>Manage</p>
			</a>
		  </li>
		</ul>
	  </li>	  
	  <li class="nav-item">
		<a href="#" class="nav-link <?php if ($_REQUEST['dad']=='reports') {?> active <?php }?>">
		  <i class="nav-icon bi bi-bar-chart"></i>
		  <p>
			Reports
			<i class="nav-arrow bi bi-chevron-right"></i>
		  </p>
		</a>
		<ul class="nav nav-treeview">
		  <li class="nav-item">
			<a href="/admin/reports/" class="nav-link nav-link <?php if ($_REQUEST['dad']=='reports') {?> active <?php }?>">
			  <i class="nav-icon bi bi-circle"></i>
			  <p>Manage</p>
			</a>
		  </li>          
		</ul>
	  </li>	  
	  <li class="nav-item">
		<a href="#" class="nav-link <?php if ($_REQUEST['dad']=='reports') {?> active <?php }?>">
		  <i class="nav-icon bi bi-bar-chart"></i>
		  <p>
			Profile
			<i class="nav-arrow bi bi-chevron-right"></i>
		  </p>
		</a>
		<ul class="nav nav-treeview">
		  <li class="nav-item">
			<a href="/admin/profile/" class="nav-link nav-link <?php if ($_REQUEST['dad']=='profile') {?> active <?php }?>">
			  <i class="nav-icon bi bi-circle"></i>
			  <p>manage</p>
			</a>
		  </li>          
		</ul>
	  </li>
	</ul>
  </nav>
</div>
</aside>
<main class="app-main">
<div class="app-content-header">
  <div class="container-fluid">
	<div class="row">
	  <div class="col-sm-6">
		<h3 class="mb-0"><?php echo (($tmp = @$_REQUEST['_title_'])===null||$tmp==='' ? '404' : $tmp);?>
</h3>
	  </div>
	  <div class="col-sm-6">
		<ol class="breadcrumb float-sm-end">
		  <li class="breadcrumb-item"><a href="/admin/summary/">Home</a></li>
		  <li class="breadcrumb-item active" aria-current="page"><?php echo ucwords((($tmp = @$_REQUEST['dad'])===null||$tmp==='' ? '' : $tmp));?>
</li>
		</ol>
	  </div>
	</div>
  </div>
</div>
<div class="app-content">
  <div class="container-fluid">
	<div class="row">
		<div class="col-lg-12 col-12">
		<?php echo (($tmp = @$_REQUEST['_content_'])===null||$tmp==='' ? '404' : $tmp);?>

	</div>
</div>
</div>
</main>
<footer class="app-footer ">
<div class="float-end d-none d-sm-inline ">powered by<a href="https://jolisacademy.com" class="text-decoration-none">Jolis Academy</a>.
</div>
	<strong>
		Copyright &copy; 2024-2025&nbsp;
	</strong>
		All rights reserved.
</footer>
</div>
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
<?php }} ?>
