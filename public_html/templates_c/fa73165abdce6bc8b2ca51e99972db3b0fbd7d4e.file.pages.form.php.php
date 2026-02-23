<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-11-13 15:58:29
         compiled from "C:\Winginx\home\sms.com\public_html\_admin_\templates\common\pages.form.php" */ ?>
<?php /*%%SmartyHeaderCode:5281460926915d5f57fe218-90811255%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'fa73165abdce6bc8b2ca51e99972db3b0fbd7d4e' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\_admin_\\templates\\common\\pages.form.php',
      1 => 1762768905,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '5281460926915d5f57fe218-90811255',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'LANG' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_6915d5f5874a45_76336110',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6915d5f5874a45_76336110')) {function content_6915d5f5874a45_76336110($_smarty_tpl) {?><div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header">
      <div class="card-title"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000001'];?>
</div>
    </div>
    <form action="/admin/pages/?a=save" method="post">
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
" required="required"/>
		 </div>
		 
		<div class="row mb-3">
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000120'];?>
</label>
          <input type="email" name="email" class="form-control" value="<?php echo (($tmp = @$_POST['email'])===null||$tmp==='' ? '' : $tmp);?>
"/>
		 </div>
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000123'];?>
</label>
          <input type="text" name="phone" class="form-control" value="<?php echo (($tmp = @$_POST['phone'])===null||$tmp==='' ? '' : $tmp);?>
"/>
		 </div>
        </div>
		
        <div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000112'];?>
</label>
          <input type="text" name="title" class="form-control" value="<?php echo (($tmp = @$_POST['title'])===null||$tmp==='' ? '' : $tmp);?>
"  required="required"/>
        </div>
        <div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000116'];?>
</label>
		  <textarea type="text" name="body" class="form-control" required="required"><?php echo (($tmp = @$_POST['body'])===null||$tmp==='' ? '' : $tmp);?>
</textarea>
        </div>
		<div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000117'];?>
</label>
          <input type="file" name="gallery" class="form-control" value="<?php echo (($tmp = @$_POST['gallery'])===null||$tmp==='' ? '' : $tmp);?>
"/>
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
