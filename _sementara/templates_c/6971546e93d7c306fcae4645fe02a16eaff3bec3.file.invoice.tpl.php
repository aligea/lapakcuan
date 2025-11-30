<?php /* Smarty version Smarty-3.0.8, created on 2016-03-18 17:53:20
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/invoice.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1286056ebde20b95649-80437934%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6971546e93d7c306fcae4645fe02a16eaff3bec3' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/invoice.tpl',
      1 => 1458298398,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1286056ebde20b95649-80437934',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3>INVOICE</h3>
    </div>
    <div class="table-responsive" align="">
		  <table cellspacing="0" cellpadding="0" class="table table-hover">
		    <thead>
		        <tr class="">
		            <th>INVOICE NO.</th>
		            <th>DATE.</th>
		            <th>TOTAL PRICE.</th>
		            <th>STATUS.</th>
		            <th>NO.TRACKING.</th>
		            <th>PAYMENT.</th>
		        </tr>
		    </thead>
		    <tbody>
		    	<?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('invoice')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
		    		<tr>
		    			<td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/detail_transaksi/<?php echo $_smarty_tpl->tpl_vars['data']->value['nofak'];?>
" ><?php echo $_smarty_tpl->tpl_vars['data']->value['nofak'];?>
</a></td>
		    			<td><?php echo $_smarty_tpl->tpl_vars['data']->value['tanggal'];?>
</td>
		    			<td>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['total']);?>
</td>
		    			<td><?php echo $_smarty_tpl->tpl_vars['data']->value['status'];?>
</td>
		    			<td><?php echo $_smarty_tpl->tpl_vars['data']->value['tracking'];?>
</td>
		    			<td>
		    				<?php if ($_smarty_tpl->tpl_vars['data']->value['status']=='rejected'){?>
		    					Ditolak
		    				<?php }else{ ?>
		    					Bank Transfer<br>[<a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/confirm/<?php echo $_smarty_tpl->tpl_vars['data']->value['nofak'];?>
">Confirm Payment</a>]
		    				<?php }?>
		    			</td>
		    		</tr>
		    	<?php }} ?>
		    </tbody>
		  </table>
    </div>
</section>


<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>