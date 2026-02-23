{if !empty($smarty.request.wrap)}{$smarty.request._title_|default:''}{$smarty.request._content_|default:'404'}{else}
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
		{if empty($smarty.session.uid)}<li class="nav-item active"><a class="nav-link" href="/account/">Sign In</a></li>{else}
		<li class="nav-item active"><a class="nav-link" href="/account/?a=logout">Sign Out</a></li>{/if}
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
		  <div class="container w-100">{$smarty.request._content_|default:'404'}</div>
		  </section>
         <footer class="app-footer d-flex-12 text-center w-100">
        <div class="container-fluid">powered by <a href="https://jolisacademy.com" class="text-decoration-none">Jolis Academy</a></div>
      </footer>
    <script src="/_admin_/templates/default/assets/js/popper.min.js"></script>
    <script src="/_admin_/templates/default/assets/bootstrap/js/bootstrap.min.js" ></script>
    <script src="/_admin_/templates/default/assets/js/adminlte.js"></script>
	</body>
</html>
 {/if}