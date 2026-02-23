<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-11-12 12:43:15
         compiled from "C:\Winginx\home\sms.com\public_html\templates\common\index.index.php" */ ?>
<?php /*%%SmartyHeaderCode:1808679432691456b39fe070-01298029%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3c915447476e1446d1067183db376200a5eb52ed' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\templates\\common\\index.index.php',
      1 => 1762762996,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1808679432691456b39fe070-01298029',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'classes' => 0,
    'LANG' => 0,
    'users' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_691456b3e32f48_49730566',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_691456b3e32f48_49730566')) {function content_691456b3e32f48_49730566($_smarty_tpl) {?><section class="py-5 bg-light w-100">
  <div class="container w-100">
    <div class=" mb-5">
      <h1 class="display-5 fw-bolder">About Us</h1>
      <p class="fw-normal fs-4 text-muted">Student Management System developed using PHP and MySQL.</p>
    </div>
    <div class="row justify-content-center align-items-start w-70">
      <div class="col-md-6 mb-4">
        <div class="card text-bg-secondary p-4 rounded-3 shadow">
          <div class="inner">
            <h3><?php echo $_smarty_tpl->tpl_vars['classes']->value['total'];?>
</h3>
            <p><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000101'];?>
</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-4 d-flex align-items-center">
        <p class="fs-5 text-dark mb-0"> The society consists of different classes and levels of academic progression</p>
      </div>
    </div>
    <div class="row justify-content-center align-items-start">
      <div class="col-md-6 mb-4">
        <div class="card text-bg-secondary p-4 rounded-3 shadow">
          <div class="inner">
            <h3><?php echo $_smarty_tpl->tpl_vars['users']->value['total'];?>
</h3>
            <p><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000106'];?>
</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-4 d-flex align-items-center">
        <p class="fs-5 text-dark mb-0"> Students managed with sms which is developed using php and mysqli </p>
      </div>
    </div>
  </div>
</section>
<?php }} ?>
