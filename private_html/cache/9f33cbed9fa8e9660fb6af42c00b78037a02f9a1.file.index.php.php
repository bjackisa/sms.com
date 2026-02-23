<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-12-05 11:18:34
         compiled from "C:\Winginx\home\sms.com\public_html\_admin_\templates\common\index.php" */ ?>
<?php /*%%SmartyHeaderCode:19260121926932955a4e6b68-79536475%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9f33cbed9fa8e9660fb6af42c00b78037a02f9a1' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\_admin_\\templates\\common\\index.php',
      1 => 1764922684,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '19260121926932955a4e6b68-79536475',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'user' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_6932955a52c636_59779579',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6932955a52c636_59779579')) {function content_6932955a52c636_59779579($_smarty_tpl) {?><html>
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
              <a class="nav-link" data-widget="navbar-search" href="search.php" role="button"><i class="bi bi-search"></i>  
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
                <img src="/_admin_/templates/default/assets/img/avatar.png" class="user-image rounded-circle shadow" alt="User Image"/>
                <span class="d-none d-md-inline"><?php echo $_SESSION['user']['name'];?>
</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">               
                <li class="user-header text-bg-primary">
                  <img src="/_admin_/templates/default/assets/img/avatar.png" class="rounded-circle shadow" alt="User Image"/>
                  <p>
                    <?php echo $_SESSION['user']['name'];?>

                    <a href="mailto:<?php echo (($tmp = @$_smarty_tpl->tpl_vars['user']->value['email'])===null||$tmp==='' ? '' : $tmp);?>
"><small><i class="bi bi-envelope"></i> <?php echo $_SESSION['user']['email'];?>
</a> <a href="tel:<?php echo $_smarty_tpl->tpl_vars['user']->value['phone'];?>
"><i class="bi bi-phone"></i> <?php echo (($tmp = @$_smarty_tpl->tpl_vars['user']->value['phone'])===null||$tmp==='' ? '' : $tmp);?>
</a></small>
                  </p>
                </li>
                <li class="user-footer">
                  <a href="/admin/users/?=form&id=<?php echo $_SESSION['user']['id'];?>
" class="btn btn-default btn-flat">Profile</a>
                  <a href="/account/?a=logout" class="btn btn-default btn-flat float-end">Sign out</a>
                </li>
              </ul>
            </li> 
          </ul>    
        </div>
      </nav>	  
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
  <a href="/" class="brand-link">
	<img src="/_admin_/templates/default/assets/img/logo.png" alt="Student Management System" class="brand-image"/>
  </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview"
              role="navigation" aria-label="Main navigation" data-accordion="false" id="navigation">			  
              <li class="nav-item ">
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
                    <a href="/admin/classes/" class="nav-link <?php if ($_REQUEST['dad']=='classes') {?>active<?php }?>">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>			  
			  <li class="nav-item <?php if ($_REQUEST['dad']=='users') {?>menu-open<?php }?>">
                <a href="#" class="nav-link <?php if ($_REQUEST['dad']=='users') {?>active<?php }?>">
                  <i class="nav-icon bi bi-people"></i>
                  <p>
                    Users
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="/admin/users/" class="nav-link <?php if ($_REQUEST['dad']=='users') {?>active<?php }?>">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>			  
			  <li class="nav-item <?php if ($_REQUEST['dad']=='homeworks') {?>menu-open<?php }?>">
                <a href="#" class="nav-link <?php if ($_REQUEST['dad']=='homeworks') {?>active<?php }?>">
                  <i class="nav-icon bi bi-book"></i>
                  <p>
                    Homeworks
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="/admin/homeworks/" class="nav-link <?php if ($_REQUEST['dad']=='homeworks') {?>active<?php }?>">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>			  
			  <li class="nav-item <?php if ($_REQUEST['dad']=='notices') {?>menu-open<?php }?>">
                <a href="#" class="nav-link <?php if ($_REQUEST['dad']=='notices') {?>active<?php }?>">
                  <i class="nav-icon bi bi-bell"></i>
                  <p>
                    Notices
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="/admin/notices/" class="nav-link <?php if ($_REQUEST['dad']=='notices') {?>active<?php }?>">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>			  
			  <li class="nav-item <?php if ($_REQUEST['dad']=='pages') {?>menu-open<?php }?>">
                <a href="#" class="nav-link <?php if ($_REQUEST['dad']=='pages') {?>active<?php }?>">
                  <i class="nav-icon bi bi-journal"></i>
                  <p>
                    Pages
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="/admin/pages/" class="nav-link <?php if ($_REQUEST['dad']=='pages') {?>active<?php }?>">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>			  
			  <li class="nav-item <?php if ($_REQUEST['dad']=='reports') {?>menu-open<?php }?>">
                <a href="#" class="nav-link <?php if ($_REQUEST['dad']=='reports') {?>active<?php }?>">
                  <i class="bi bi-bar-chart"></i>
                  <p>
                    Reports
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="/admin/reports/" class="nav-link <?php if ($_REQUEST['dad']=='reports') {?>active<?php }?>">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Manage</p>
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
        </div>
      </main>
      <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Powered By Jolis Academy</div>
        <strong>
          Copyright &copy; 2024-2025&nbsp;
          <a href="https://jolisacademy.com" class="text-decoration-none">Jolis Academy</a>.
        </strong>
        All rights reserved.
      </footer>
    </div>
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
</html><?php }} ?>
