<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-11-13 17:21:20
         compiled from "C:\Winginx\home\sms.com\public_html\templates\common\index.users.php" */ ?>
<?php /*%%SmartyHeaderCode:1463917717691458efe8faf6-40551372%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '510f0c6aa6d6775c4aba8729a407c2407616d602' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\templates\\common\\index.users.php',
      1 => 1763043512,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1463917717691458efe8faf6-40551372',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_691458efeb35d6_40986202',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_691458efeb35d6_40986202')) {function content_691458efeb35d6_40986202($_smarty_tpl) {?><center>
<div class="login-box py-5">
  <div class="card card-outline ">
    <div class="card-header bg-primary"> <a href="/" class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover" >
      <h1 class="mb-0"> <img src="/_admin_/templates/default/assets/img/logo.png" alt="Student Management System" class="brand-image"/> </h1>
      </a> </div>
    <div class="card-body login-card-body ">
     <p class="login-box-msg ">Login</p>
      <form action="/account/" method="post">
        <input type="hidden" name="a" value="auth">
        <div class="input-group mb-1">
          <div class="form-floating">
            <input id="loginUsername" type="username" name="username" class="form-control" value="" placeholder="" required />
            <label for="loginUsername">Username</label>
          </div>
          <div class="input-group-text"> <span class="bi bi-envelope"></span> </div>
        </div>
        <div class="input-group mb-1">
          <div class="form-floating">
            <input id="loginPassword" type="password" name="password" class="form-control" placeholder="" required />
            <label for="loginPassword">Password</label>
          </div>
          <div class="input-group-text"> <span class="bi bi-lock-fill"></span> </div>
        </div>
        <div class="row">
          <div class="col-8 d-inline-flex align-items-center">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" value="90" id="flexCheckDefault" />
              <label class="form-check-label" for="flexCheckDefault"> Remember Me </label>
            </div>
          </div>
          <div class="col-4">
            <div class="d-grid gap-2">
              <input type="submit" name="submit" value="Login" class="btn btn-primary">
            </div>
          </div>
        </div>
      </form>
      <p class="mb-1"> <a href="/account/?a=reset">I forgot my password</a> </p>
      <p class="mb-0"> <a href="/account/?a=form" class="text-center"> Register a new membership </a> </p>
    </div>
  </div>
</div>
</center><?php }} ?>
