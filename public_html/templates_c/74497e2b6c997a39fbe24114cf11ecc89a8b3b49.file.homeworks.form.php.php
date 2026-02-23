<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-11-12 12:57:50
         compiled from "C:\Winginx\home\sms.com\public_html\_user_\templates\common\homeworks.form.php" */ ?>
<?php /*%%SmartyHeaderCode:141498832169145a1eeccf34-44763812%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '74497e2b6c997a39fbe24114cf11ecc89a8b3b49' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\_user_\\templates\\common\\homeworks.form.php',
      1 => 1761739641,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '141498832169145a1eeccf34-44763812',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'LANG' => 0,
    'k' => 0,
    'v' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_69145a1f0c1fd2_73371175',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_69145a1f0c1fd2_73371175')) {function content_69145a1f0c1fd2_73371175($_smarty_tpl) {?><div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header">
      <div class="card-title"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000001'];?>
</div>
    </div>
    <form action="/admin/homeworks/?a=save" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?php echo (($tmp = @$_POST['id'])===null||$tmp==='' ? '' : $tmp);?>
" />
      <div class="card-body">
	  
		<div class="row mb-3">
		  <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000114'];?>
</label>
          <select class="form-select" name="status" required="required">
            <option value="on" <?php if ((($tmp = @$_POST['status'])===null||$tmp==='' ? '' : $tmp)=='on') {?>selected="selected"<?php }?>>On</option>
            <option value="off" <?php if ((($tmp = @$_POST['status'])===null||$tmp==='' ? '' : $tmp)=='off') {?>selected="selected"<?php }?>>Off</option>
          </select>
		 </div>
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000107'];?>
</label>
          <select class="form-select" name="class" required="required">
          <?php  $_smarty_tpl->tpl_vars['v'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['v']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_POST['classes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['v']->key => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['v']->key;
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" <?php if ((($tmp = @$_POST['class'])===null||$tmp==='' ? '' : $tmp)==$_smarty_tpl->tpl_vars['k']->value) {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['v']->value;?>
</option>
          <?php } ?>
          </select>
        </div>
        </div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000112'];?>
</label>
          <input type="text" name="title" class="form-control" value="<?php echo (($tmp = @$_POST['title'])===null||$tmp==='' ? '' : $tmp);?>
"  required="required"/>
         </div>
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000132'];?>
</label>
          <input type="date" name="deadline" class="form-control" value="<?php echo (($tmp = @$_POST['deadline'])===null||$tmp==='' ? '' : $tmp);?>
" />
         </div>
        </div>
		
		<div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000131'];?>
</label>
          <textarea name="description" class="form-control" rows="4"><?php echo (($tmp = @$_POST['description'])===null||$tmp==='' ? '' : $tmp);?>
</textarea>
        </div>
		<div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000133'];?>
</label>
          <input type="text" name="attachment" class="form-control" value="<?php echo (($tmp = @$_POST['attachment'])===null||$tmp==='' ? '' : $tmp);?>
" />
        </div>
        
      </div>
      <div class="card-footer">
        <button type="submit" class="btn btn-success"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000002'];?>
</button>
      </div>
    </form>
  </div>
</div>
<?php }} ?>
