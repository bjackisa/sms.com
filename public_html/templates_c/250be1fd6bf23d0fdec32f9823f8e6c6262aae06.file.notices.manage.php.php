<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-11-17 09:18:25
         compiled from "C:\Winginx\home\sms.com\public_html\_admin_\templates\common\notices.manage.php" */ ?>
<?php /*%%SmartyHeaderCode:1961035956691abe317cabe2-79658054%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '250be1fd6bf23d0fdec32f9823f8e6c6262aae06' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\_admin_\\templates\\common\\notices.manage.php',
      1 => 1761125449,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1961035956691abe317cabe2-79658054',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'LANG' => 0,
    'rows' => 0,
    'R' => 0,
    'i' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_691abe3231b7d2_86773312',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_691abe3231b7d2_86773312')) {function content_691abe3231b7d2_86773312($_smarty_tpl) {?><div class="card mb-4">
  <div class="card-header border-0">
    <h3 class="card-title"><i class="bi bi-list-check"></i> <?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000105'];?>
 (<?php echo count($_smarty_tpl->tpl_vars['rows']->value);?>
)</h3>
    <div class="card-tools"> <a href="?a=download" class="btn btn-tool btn-sm"> <i class="bi bi-download"></i> </a> <a href="?a=form" class="btn btn-tool btn-sm"> <i class="bi bi-plus-square-dotted"></i> </a> </div>
  </div>
  <div class="card-body table-responsive p-0">  
	<table class="table table-striped align-middle" role="table">
      <thead>
        <tr>
          <th scope="col"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000112'];?>
</th>
          <th scope="col"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000107'];?>
</th>
          <th scope="col"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000104'];?>
</th>
		  <th scope="col"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000114'];?>
</th>
          <th scope="col"></th>
        </tr>
      </thead>
      <tbody>      
	  <?php if (empty($_smarty_tpl->tpl_vars['rows']->value)) {?>
	  <tr>
        <td colspan=4 align="center"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000109'];?>
</td>
      </tr>
	<?php } else { ?>	 
      <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_variable(1, null, 0);?>
      <?php if (isset($_smarty_tpl->tpl_vars['smarty']->value['section']['results'])) unset($_smarty_tpl->tpl_vars['smarty']->value['section']['results']);
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['name'] = 'results';
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['loop'] = is_array($_loop=$_smarty_tpl->tpl_vars['rows']->value) ? count($_loop) : max(0, (int) $_loop); unset($_loop);
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['show'] = true;
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['max'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['loop'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['step'] = 1;
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['start'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['step'] > 0 ? 0 : $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['loop']-1;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['results']['show']) {
    $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['total'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['loop'];
    if ($_smarty_tpl->tpl_vars['smarty']->value['section']['results']['total'] == 0)
        $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['show'] = false;
} else
    $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['total'] = 0;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['results']['show']):

            for ($_smarty_tpl->tpl_vars['smarty']->value['section']['results']['index'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['start'], $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['iteration'] = 1;
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['iteration'] <= $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['total'];
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['index'] += $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['step'], $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['iteration']++):
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['rownum'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['iteration'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['index_prev'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['index'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['index_next'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['index'] + $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['first']      = ($_smarty_tpl->tpl_vars['smarty']->value['section']['results']['iteration'] == 1);
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['last']       = ($_smarty_tpl->tpl_vars['smarty']->value['section']['results']['iteration'] == $_smarty_tpl->tpl_vars['smarty']->value['section']['results']['total']);
?> 
      <?php $_smarty_tpl->tpl_vars['R'] = new Smarty_variable(U::D($_smarty_tpl->tpl_vars['rows']->value[$_smarty_tpl->getVariable('smarty')->value['section']['results']['index']]), null, 0);?>
      <tr>
        <td><?php echo $_smarty_tpl->tpl_vars['R']->value['title'];?>
</td>
        <td><?php echo Sch::Classes(array('id'=>$_smarty_tpl->tpl_vars['R']->value['class'],'col'=>'_name_'));?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['R']->value['timestamp'];?>
</td>
		<td><?php echo U::M($_smarty_tpl->tpl_vars['R']->value['status'],'s');?>
</td>
        <td>
			<a href="?a=form&id=<?php echo $_smarty_tpl->tpl_vars['R']->value['id'];?>
"><i class="bi bi-pencil"></i></a>
			<a href="?a=del&id=<?php echo $_smarty_tpl->tpl_vars['R']->value['id'];?>
" class="text-danger" <?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000011'];?>
><i class="bi bi-trash"></i></a>
		</td>
      </tr>
      <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_variable($_smarty_tpl->tpl_vars['i']->value++, null, 0);?> <?php endfor; endif; ?>
	 <?php }?>
	  </tbody>
    </table>
  </div>
</div><?php }} ?>
