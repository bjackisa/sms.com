<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-09-08 07:10:21
         compiled from "C:\wamp64\www\sms.com\_admin_\templates\common\index.php" */ ?>
<?php /*%%SmartyHeaderCode:47613262868be815d348df1-49208564%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '68d552c664c3381d225ecb95400dd734359cdcfe' => 
    array (
      0 => 'C:\\wamp64\\www\\sms.com\\_admin_\\templates\\common\\index.php',
      1 => 1759858674,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '47613262868be815d348df1-49208564',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_68be815d59bec6_96997555',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_68be815d59bec6_96997555')) {function content_68be815d59bec6_96997555($_smarty_tpl) {?><html>

  <html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Student Management System V1 dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <meta name="title" content="Student Management System" />
    <meta name="author" content="Nambi Whitney Maria" />
    <meta name="description" content="Student Management System - SMS developed by Jolis Academy"/>
    <meta name="keywords"content="Schools, CMS, IMS, Uganda, Kampala Jolis Academy"/>
    <meta name="supported-color-schemes" content="light dark" />
	
    <link rel="preload" href="./css/adminlte.css" as="style" />
    <link rel="stylesheet" href="./assets/bootstrap/font/bootstrap-icons.min.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="./css/adminlte.css" />
  </head>
  
  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i></a></li>
            <li class="nav-item d-none d-md-block">
              <a href="index.php" class="nav-link">Home</a></li></ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" data-widget="navbar-search" href="search.php" role="button">
                <i class="bi bi-search"></i></a></li>
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i></a></li>
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="./assets/img/avatar.png" class="user-image rounded-circle shadow" alt="SMS" />
                <span class="d-none d-md-inline">Nambi Whitney</span></a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img src="./assets/img/avatar.png" class="rounded-circle shadow" alt="User Image" />
                  <p>Nambi Whitney Maria<small><i class="bi bi-envelope"></i>kanoonyawhitinie@gmail.com<i class="bi bi-phone"></i>0708926681</small></p></li>
                <li class="user-footer">         
                  <a href="profile.php" class="btn btn-default btn-flat">Profile</a>
				  <a href="settings.php" class="btn btn-default btn-flat">Settings</a>
                  <a href="logout.php" class="btn btn-default btn-flat float-end">Sign out</a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>
	  
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="./index.php" class="brand-link">
            <img src="./assets/img/logo.png" alt="SMS" class="brand-image opacity-75 shadow"/>
            <span class="brand-text fw-light"></span></a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column"data-lte-toggle="treeview"role="navigation"aria-label="Main navigation"data-accordion="false"id="navigation">
              <li class="nav-item menu-open">
                <a href="#" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>Dashboard<i class="nav-arrow bi bi-chevron-right"></i></p></a>
			  <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Summary</p></a>
                  </li>
				  </ul>
				  </li>
				  
				<li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-buildings"></i>
                  <p>Class<i class="nav-arrow bi bi-chevron-right"></i></p></a>
				  <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="add-student.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Add Student</p></a>
                  </li>
                  <li class="nav-item">
                    <a href="manage-student.php" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Manage Student</p></a>
                  </li>
                </ul>
              </li>
			  
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-people"></i>
                  <p>Students<i class="nav-arrow bi bi-chevron-right"></i></p></a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="add-students.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Add Students</p></a></li>
                  <li class="nav-item">
                    <a href="manage-students.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Manage Students</p>
                    </a>
                  </li>
                </ul>
              </li>
			  
			  <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-book"></i>
                  <p>Homework<i class="nav-arrow bi bi-chevron-right"></i></p></a>
				  <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="add-homework.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Add Homework</p></a>
                  </li>
                  <li class="nav-item">
                    <a href="manage-homework.php" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Manage Homework</p></a>
                  </li>
                </ul>
              </li>
			  
			  <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-bell"></i>
                  <p>Notice<i class="nav-arrow bi bi-chevron-right"></i></p></a>
				  <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="add-notice.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Add Notice</p></a>
                  </li>
                  <li class="nav-item">
                    <a href="manage-notice.php" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Manage Notice</p></a>
                  </li>
                </ul>
              </li>
			  
			  <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-speaker"></i>
                  <p>Public Notice<i class="nav-arrow bi bi-chevron-right"></i></p></a>
				  <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="add-public-notice.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Add Public Notice</p></a>
                  </li>
                  <li class="nav-item">
                    <a href="manage-public-notice.php" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Manage Public Notice</p></a>
                  </li>
                </ul>
              </li>
			  
			  <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-journal"></i>
                  <p>Pages<i class="nav-arrow bi bi-chevron-right"></i></p></a>
				  <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="about-us.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>About Us</p></a>
                  </li>
                  <li class="nav-item">
                    <a href="contact-us.php" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Contact Us</p></a>
                  </li>
                </ul>
              </li>
			  
			  <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-bar-chart"></i>
                  <p>Report<i class="nav-arrow bi bi-chevron-right"></i></p></a>
				  <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="reports-students.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Student Reports</p></a>
                  </li>
                  <li class="nav-item">
                    <a href="reports-homework.php" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Student Homework</p></a>
                  </li>
                </ul>
              </li>
          </nav>
        </div>
      </aside>
	  
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0">Page Title</h3></div>
                <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard</li></ol>
              </div>
			  <div class="col-sm-6">
                <p class="mb-0">Content goes here...</p>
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
 src="./assets/js/popper.min.js" crossorigin="anonymous"><?php echo '</script'; ?>
>
	<?php echo '<script'; ?>
 src="./assets/bootstrap/js/bootstrap.min.js" crossorigin="anonymous"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="./assets/js/adminlte.js"><?php echo '</script'; ?>
>
  </body>
</html><?php }} ?>
