{if !empty($smarty.request.wrap)}{$smarty.request._title_|default:''}{$smarty.request._content_|default:'404'}{else}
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
			
			{if !empty($smarty.session.uid)}<li><a class="dropdown-item" href="/admin/">Admin<a/></li>{else}<li class="dropdown-item"><a href="/account/">Admin</a></li>{/if}
			{if !empty($smarty.session.uid)}<li><a class="dropdown-item" href="/user/">User<a/></li>{else}<li class="dropdown-item"><a href="/account/">User</a></li>{/if}
			{if empty($smarty.session.uid)}<li class="dropdown-item"><a href="/account/">Sign In</a></li>{else}<li class="dropdown-item"><a href="/account/?a=logout">Signout</a></li>{/if}
		</ul>
      </li>
      </ul>
    </div>
  </div>
</nav>
{if empty($smarty.session.uid) and $smarty.request.jc neq 'users'}
<div class="bg-success text-white py-5 w-100">
  <div class="container text-center">
    <h1 class="display-5 fw-bold">{$smarty.request._title_|default:''}</h1>
    <a href="/account/" class="btn btn-primary">Sign In</a></div>
</div>
{/if}
<section class="py-5 bg-light w-100">
  <div class="container w-100"> {$smarty.request._content_|default:'404'} </div>
</section>
<footer class="app-footer bg-light text-center py-3 w-100">
  <div class="container-fluid"> Powered By <a href="https://jolisacademy.com" class="text-decoration-none">Jolis Academy</a> </div>
</footer>
<script src="/_admin_/templates/default/assets/js/popper.min.js" crossorigin="anonymous"></script> 
<script src="/_admin_/templates/default/assets/bootstrap/js/bootstrap.min.js" crossorigin="anonymous"></script> 
<script src="/_admin_/templates/default/assets/js/adminlte.js"></script>
</body>
</html>
{/if}