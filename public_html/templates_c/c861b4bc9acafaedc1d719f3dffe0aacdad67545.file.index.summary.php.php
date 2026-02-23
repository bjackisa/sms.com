<?php /* Smarty version Smarty-3.1.21-dev, created on 2025-12-04 13:42:34
         compiled from "C:\Winginx\home\sms.com\public_html\_admin_\templates\common\index.summary.php" */ ?>
<?php /*%%SmartyHeaderCode:1653858153691458f8b1fea2-00015468%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c861b4bc9acafaedc1d719f3dffe0aacdad67545' => 
    array (
      0 => 'C:\\Winginx\\home\\sms.com\\public_html\\_admin_\\templates\\common\\index.summary.php',
      1 => 1764844951,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1653858153691458f8b1fea2-00015468',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_691458f8b66152_94759764',
  'variables' => 
  array (
    'classes' => 0,
    'LANG' => 0,
    'users' => 0,
    'homeworks' => 0,
    'notices' => 0,
    'R' => 0,
    'i' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_691458f8b66152_94759764')) {function content_691458f8b66152_94759764($_smarty_tpl) {?><div class="row">
  <div class="col-md-3"><div class="small-box text-bg-primary">
	  <div class="inner">
		<h3><?php echo $_smarty_tpl->tpl_vars['classes']->value['total'];?>
</h3>
		<p><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000101'];?>
</p>
	  </div>
	  <a href="/admin/classes/" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000135'];?>
 <i class="bi bi-link-45deg"></i></a>
	</div></div>
  <div class="col-md-3"><div class="small-box text-bg-success">
	  <div class="inner">
		<h3><?php echo $_smarty_tpl->tpl_vars['users']->value['total'];?>
</h3>
		<p><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000106'];?>
</p>
	  </div>
	  <a href="/admin/users/" class="small-box-footer link-light link-underline-opacity-0
	  link-underline-opacity-50-hover"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000135'];?>
 <i class="bi bi-link-45deg"></i></a>
	</div></div>
  <div class="col-md-3"><div class="small-box text-bg-warning">
	  <div class="inner">
		<h3><?php echo $_smarty_tpl->tpl_vars['homeworks']->value['total'];?>
</h3>
		<p><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000110'];?>
</p>
	  </div>
	  <a href="/admin/homeworks/" class="small-box-footer link-light link-underline-opacity-0 
	  link-underline-opacity-50-hover"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000135'];?>
 <i class="bi bi-link-45deg"></i></a>
	</div></div>
  <div class="col-md-3"><div class="small-box text-bg-danger">
	  <div class="inner">
		<h3><?php echo $_smarty_tpl->tpl_vars['notices']->value['total'];?>
</h3>
		<p><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000111'];?>
</p>
	  </div>
	  <a href="/admin/notices/" class="small-box-footer link-light link-underline-opacity-0 
	  link-underline-opacity-50-hover"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000135'];?>
 <i class="bi bi-link-45deg"></i></a>
	</div></div>
</div>
<div class="row">
<div class="col-md-6">
<div class="card">
  <div class="card-header">
	<h3 class="card-title"><a href="/admin/users/" class="fw-bold"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000106'];?>
 <i class="bi bi-box-arrow-up-right"></i></a></h3>
	<div class="card-tools">
	  <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
		<i data-lte-icon="expand" class="bi bi-plus-lg"></i>
		<i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
	  </button>
	  <button type="button" class="btn btn-tool" data-lte-toggle="card-remove"><i class="bi bi-x-lg"></i></button>
	</div>
  </div>
  <div class="card-body p-0">
	<div class="table-responsive">
	  <table class="table m-0">
		<thead>
		  <tr>
			<th><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000108'];?>
</th>
			<th><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000102'];?>
</th>
			<th><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000120'];?>
</th>
			<th><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000114'];?>
</th>
		  </tr>
		</thead>
		<tbody>      
      <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_variable(1, null, 0);?>
      <?php if (isset($_smarty_tpl->tpl_vars['smarty']->value['section']['results'])) unset($_smarty_tpl->tpl_vars['smarty']->value['section']['results']);
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['name'] = 'results';
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['loop'] = is_array($_loop=$_smarty_tpl->tpl_vars['users']->value['rows']) ? count($_loop) : max(0, (int) $_loop); unset($_loop);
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
      <?php $_smarty_tpl->tpl_vars['R'] = new Smarty_variable(U::D($_smarty_tpl->tpl_vars['users']->value['rows'][$_smarty_tpl->getVariable('smarty')->value['section']['results']['index']]), null, 0);?>
      <tr>
        <td><?php echo $_smarty_tpl->tpl_vars['R']->value['number'];?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['R']->value['name'];?>
</td>
		<td><?php echo $_smarty_tpl->tpl_vars['R']->value['email'];?>
</td>
		<td><?php echo U::M($_smarty_tpl->tpl_vars['R']->value['status'],'s');?>
</td>
      </tr>
      <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_variable($_smarty_tpl->tpl_vars['i']->value++, null, 0);?> <?php endfor; endif; ?>
	  </tbody>	
	  </table>
	</div>
  </div>
</div>
</div>

<div class="col-md-6">
<div class="card">
  <div class="card-header">
	<h3 class="card-title"><a href="/admin/notices/" class="fw-bold"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['T0000111'];?>
<i class="bi bi-box-arrow-up-right"></i></a></h3>
	<div class="card-tools">
	  <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
		<i data-lte-icon="expand" class="bi bi-plus-lg"></i>
		<i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
	  </button>
	  <button type="button" class="btn btn-tool" data-lte-toggle="card-remove"><i class="bi bi-x-lg"></i></button>
	</div>
  </div>
  <div class="card-body p-0">
  <div class="px-2">
  <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_variable(1, null, 0);?>
      <?php if (isset($_smarty_tpl->tpl_vars['smarty']->value['section']['results'])) unset($_smarty_tpl->tpl_vars['smarty']->value['section']['results']);
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['name'] = 'results';
$_smarty_tpl->tpl_vars['smarty']->value['section']['results']['loop'] = is_array($_loop=$_smarty_tpl->tpl_vars['notices']->value['rows']) ? count($_loop) : max(0, (int) $_loop); unset($_loop);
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
        <?php $_smarty_tpl->tpl_vars['R'] = new Smarty_variable(U::D($_smarty_tpl->tpl_vars['notices']->value['rows'][$_smarty_tpl->getVariable('smarty')->value['section']['results']['index']]), null, 0);?>
        <div class="d-flex border-top py-2 px-1">
        
          <div class="col-12"><a href="/admin/notices/?a=form&id=<?php echo $_smarty_tpl->tpl_vars['R']->value['id'];?>
" class="fw-bold"><?php echo $_smarty_tpl->tpl_vars['R']->value['title'];?>
</a>
              <span class="badge text-bg-warning float-end"><?php echo Sch::Classes(array('id'=>$_smarty_tpl->tpl_vars['R']->value['class'],'col'=>'_name_'));?>
</span></a>
            <div class="text-truncate"><?php echo $_smarty_tpl->tpl_vars['R']->value['description'];?>
</div>
          </div>
        </div>
		<?php $_smarty_tpl->tpl_vars['i'] = new Smarty_variable($_smarty_tpl->tpl_vars['i']->value++, null, 0);?> <?php endfor; endif; ?>
  </div>
</div>
</div>
</div>
</div><?php }} ?>
