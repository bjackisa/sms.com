<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-11-12 12:57:33
         compiled from "C:\Winginx\home\sms.com\public_html\_admin_\templates\common\classes.form.php" */ ?>
<?php /*%%SmartyHeaderCode:214674053869145a0d09ba57-07819928%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '64915066fe3c1aee7cf8dde754392693aa35f9c8' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\_admin_\\templates\\common\\classes.form.php',
      1 => 1761129980,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '214674053869145a0d09ba57-07819928',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'LANG' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_69145a0d0d8405_66540298',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_69145a0d0d8405_66540298')) {function content_69145a0d0d8405_66540298($_smarty_tpl) {?><div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header">
      <div class="card-title"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000001'];?>
</div>
    </div>
    <form action="/admin/classes/?a=save" method="post">
      <input type="hidden" name="id" value="<?php echo (($tmp = @$_POST['id'])===null||$tmp==='' ? '' : $tmp);?>
" />
      <div class="card-body">
	    <div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000114'];?>
</label>
          <select class="form-select" name="status" required="required">
            <option value="on" <?php if ((($tmp = @$_POST['status'])===null||$tmp==='' ? '' : $tmp)=='on') {?>selected="selected"<?php }?>>On</option>
            <option value="off" <?php if ((($tmp = @$_POST['status'])===null||$tmp==='' ? '' : $tmp)=='off') {?>selected="selected"<?php }?>>Off</option>
          </select>
        </div>
		
        <div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000102'];?>
</label>
          <input type="text" name="name" class="form-control" value="<?php echo (($tmp = @$_POST['name'])===null||$tmp==='' ? '' : $tmp);?>
"  required="required"/>
        </div>
		
        <div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000103'];?>
</label>
          <select class="form-select" name="section" required="required">
            <option <?php if ((($tmp = @$_POST['section'])===null||$tmp==='' ? '' : $tmp)=='A') {?>selected="selected"<?php }?>>A</option>
            <option <?php if ((($tmp = @$_POST['section'])===null||$tmp==='' ? '' : $tmp)=='B') {?>selected="selected"<?php }?>>B</option>
            <option <?php if ((($tmp = @$_POST['section'])===null||$tmp==='' ? '' : $tmp)=='C') {?>selected="selected"<?php }?>>C</option>
            <option <?php if ((($tmp = @$_POST['section'])===null||$tmp==='' ? '' : $tmp)=='D') {?>selected="selected"<?php }?>>D</option>
          </select>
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
