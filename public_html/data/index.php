<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Schools Management System v1 | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <meta name="title" content="SMS v1 | Dashboard" />
    <meta name="author" content="Abdi Joseph" />
    <meta name="description" content="Schools management system developed by Abdi Joseph" />
    <meta name="keywords" content="Schools, CMS, IMS, Uganda, Kampala, Jolis Academy" />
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
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="index.php" class="nav-link">Home</a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" data-widget="navbar-search" href="search.php" role="button">
                <i class="bi bi-search"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
              </a>
            </li>
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="./assets/img/avatar.png"
                  class="user-image rounded-circle shadow"
                  alt="Abdi Joseph"
                />
                <span class="d-none d-md-inline">Abdi Joseph</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img
                    src="./assets/img/avatar.png"
                    class="rounded-circle shadow"
                    alt="Abdi Joseph"
                  />
                  <p>Abdi Joseph
                    <small><i class="bi bi-envelope"></i> abdi@jolis.net <i class="bi bi-phone"></i> 256752567374</small>
                  </p>
                </li>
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
            <img src="./assets/img/logo.png" alt="Schools Management System" class="brand-image" />
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation" data-accordion="false" id="navigation">
              <li class="nav-item menu-open">
                <a href="#" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Dashboard
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="dashboard.php" class="nav-link active">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Summary</p>
                    </a>
                  </li>
				  </ul>
              </li>
			  <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-seam-fill"></i>
                  <p>
                    Class
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="add-class.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Add Class</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="manage-class.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Manage Class</p>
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
                <h3 class="mb-0">Page Title</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-12 col-12">
                Content Goes Here ...
              </div>
            </div>
          </div>
        </div>
      </main>
      <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Powered By Abdi Joseph</div>
        <strong>
          Copyright &copy; 2024-2025&nbsp;<a href="https://jolisacademy.com" class="text-decoration-none">Jolis Academy</a>.
        </strong>
        All rights reserved.
      </footer>
    </div>
    <script src="./js/popper.min.js"></script>
	<script src="./assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="./js/adminlte.js"></script>
  </body>
</html>