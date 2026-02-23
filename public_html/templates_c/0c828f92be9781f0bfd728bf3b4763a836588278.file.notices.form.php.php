<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-12-05 09:27:04
         compiled from "C:\Winginx\home\sms.com\public_html\_admin_\templates\common\notices.form.php" */ ?>
<?php /*%%SmartyHeaderCode:692034221693023875d3828-94041145%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0c828f92be9781f0bfd728bf3b4763a836588278' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\_admin_\\templates\\common\\notices.form.php',
      1 => 1764916017,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '692034221693023875d3828-94041145',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_69302387795fe2_76583492',
  'variables' => 
  array (
    'LANG' => 0,
    'post' => 0,
    'k' => 0,
    'v' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_69302387795fe2_76583492')) {function content_69302387795fe2_76583492($_smarty_tpl) {?><div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header">
      <div class="card-title"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000001'];?>
</div>
    </div>
    <form action="/admin/notices/?a=save" method="post">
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
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000113'];?>
</label>
          <select class="form-select" name="type" required="required">
            <option value="public" <?php if ((($tmp = @$_POST['type'])===null||$tmp==='' ? '' : $tmp)=='public') {?>selected="selected"<?php }?>>Public</option>
            <option value="private" <?php if ((($tmp = @$_POST['type'])===null||$tmp==='' ? '' : $tmp)=='private') {?>selected="selected"<?php }?>>Private</option>
          </select>
         </div>
        </div>
		<div class="row mb-3">
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000136'];?>
</label>
          <input type="date" name="start" class="form-control" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['post']->value['start'])===null||$tmp==='' ? '' : $tmp);?>
"  required="required"/>
         </div>
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000137'];?>
</label>
          <input type="date" name="end" class="form-control" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['post']->value['end'])===null||$tmp==='' ? '' : $tmp);?>
"  required="required"/>
         </div>
        </div>
        
        <div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000112'];?>
</label>
          <input type="text" name="title" class="form-control" value="<?php echo (($tmp = @$_POST['title'])===null||$tmp==='' ? '' : $tmp);?>
"  required="required"/>
        </div>
        <div class="mb-3">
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
		<div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000131'];?>
</label>
          <textarea name="description" class="form-control" rows="4"><?php echo (($tmp = @$_POST['description'])===null||$tmp==='' ? '' : $tmp);?>
</textarea>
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
