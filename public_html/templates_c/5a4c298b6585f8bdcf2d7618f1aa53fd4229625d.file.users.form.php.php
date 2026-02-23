<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-12-04 09:43:12
         compiled from "C:\Winginx\home\sms.com\public_html\_admin_\templates\common\users.form.php" */ ?>
<?php /*%%SmartyHeaderCode:78662419069312d80075019-16109471%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5a4c298b6585f8bdcf2d7618f1aa53fd4229625d' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\_admin_\\templates\\common\\users.form.php',
      1 => 1761644882,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '78662419069312d80075019-16109471',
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
  'unifunc' => 'content_69312d80765de0_86168689',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_69312d80765de0_86168689')) {function content_69312d80765de0_86168689($_smarty_tpl) {?><div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header">
      <div class="card-title"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000001'];?>
</div>
    </div>
    <form action="/admin/users/?a=save" method="post" enctype="multipart/form-data">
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
		  <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000134'];?>
</label>
          <select class="form-select" name="admin">
		    <option value="off" <?php if ((($tmp = @$_POST['admin'])===null||$tmp==='' ? '' : $tmp)=='off') {?>selected="selected"<?php }?>>Off</option>
            <option value="on" <?php if ((($tmp = @$_POST['admin'])===null||$tmp==='' ? '' : $tmp)=='on') {?>selected="selected"<?php }?>>On</option>
          </select>
		 </div>
        </div>
		
		<div class="mb-3">
		<label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000108'];?>
</label>
          <input type="text" name="number" class="form-control" value="<?php echo (($tmp = @$_POST['number'])===null||$tmp==='' ? '' : $tmp);?>
" required="required"/>
		</div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000102'];?>
</label>
          <input type="text" name="name" class="form-control" value="<?php echo (($tmp = @$_POST['name'])===null||$tmp==='' ? '' : $tmp);?>
" required="required"/>
		 </div>
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000119'];?>
</label>
          <input type="text" name="username" class="form-control" value="<?php echo (($tmp = @$_POST['username'])===null||$tmp==='' ? '' : $tmp);?>
" required="required"/>
        </div>
        </div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000120'];?>
</label>
          <input type="email" name="email" class="form-control" value="<?php echo (($tmp = @$_POST['email'])===null||$tmp==='' ? '' : $tmp);?>
" required="required"/>
		 </div>
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000128'];?>
</label>
          <input type="password" name="password" class="form-control" value="<?php echo (($tmp = @$_POST['password'])===null||$tmp==='' ? '' : $tmp);?>
" />
        </div>
        </div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000121'];?>
</label>
          <select class="form-select" name="gender" required="required">
            <option value="male" <?php if ((($tmp = @$_POST['gender'])===null||$tmp==='' ? '' : $tmp)=='male') {?>selected="selected"<?php }?>>Male</option>
            <option value="female" <?php if ((($tmp = @$_POST['gender'])===null||$tmp==='' ? '' : $tmp)=='female') {?>selected="selected"<?php }?>>Female</option>
          </select>
		 </div>
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000122'];?>
</label>
          <input type="date" name="dob" class="form-control" value="<?php echo (($tmp = @$_POST['dob'])===null||$tmp==='' ? '' : $tmp);?>
"  />
         </div>
        </div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000107'];?>
</label>
          <select class="form-select" name="class">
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
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000130'];?>
</label>
          <input type="date" name="date_start" class="form-control" value="<?php echo (($tmp = @$_POST['date_start'])===null||$tmp==='' ? '' : $tmp);?>
" />
         </div>
        </div>
		
		<div class="row mb-3">
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000123'];?>
</label>
          <input type="text" name="phone" class="form-control" value="<?php echo (($tmp = @$_POST['phone'])===null||$tmp==='' ? '' : $tmp);?>
" required="required"/>
		 </div>
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000124'];?>
</label>
          <input type="text" name="second_phone" class="form-control" value="<?php echo (($tmp = @$_POST['second_phone'])===null||$tmp==='' ? '' : $tmp);?>
" />
         </div>
        </div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000125'];?>
</label>
          <input type="text" name="father_name" class="form-control" value="<?php echo (($tmp = @$_POST['father_name'])===null||$tmp==='' ? '' : $tmp);?>
" />
		 </div>
		 <div class="col-6">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000126'];?>
</label>
          <input type="text" name="mother_name" class="form-control" value="<?php echo (($tmp = @$_POST['mother_name'])===null||$tmp==='' ? '' : $tmp);?>
" />
         </div>
        </div>
        
        <div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000127'];?>
</label>
          <textarea name="address" class="form-control" rows="2"><?php echo (($tmp = @$_POST['address'])===null||$tmp==='' ? '' : $tmp);?>
</textarea>
        </div>
    
        <div class="mb-3">
          <label class="form-label"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000129'];?>
</label>
          <input type="text" name="picture" class="form-control" value="<?php echo (($tmp = @$_POST['picture'])===null||$tmp==='' ? '' : $tmp);?>
" />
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
