<?php /* Smarty version Smarty-3.0.8, created on 2016-03-26 18:53:41
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/invoice.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1111156f67845bac169-73160487%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6971546e93d7c306fcae4645fe02a16eaff3bec3' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/invoice.tpl',
      1 => 1458993218,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1111156f67845bac169-73160487',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3>Riwayat Belanja Anda</h3>
    </div>
    <div class="table-responsive" align="">
		  <table cellspacing="0" cellpadding="0" class="table table-bordered table-hover table-condensed">
		    <thead>
		        <tr class="">
		            <th>No.Faktur</th>
		            <th>Tanggal</th>
		            <th>Total</th>
		            <th>Status</th>
		            <th>Tracking Pengriman</th>
		            <th>Pembayaran</th>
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
		    			<td class="text-right">Rp.<?php echo number_format($_smarty_tpl->tpl_vars['data']->value['total']);?>
</td>
		    			<td><?php echo $_smarty_tpl->tpl_vars['data']->value['status'];?>
</td>
		    			<td><?php echo $_smarty_tpl->tpl_vars['data']->value['tracking'];?>
</td>
		    			<td>
		    				<?php if ($_smarty_tpl->tpl_vars['data']->value['status']=='rejected'){?>
		    					Ditolak
		    				<?php }else{ ?>
		    					<a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/confirm/<?php echo $_smarty_tpl->tpl_vars['data']->value['nofak'];?>
">Manual Transfer Bank</a>
                                |
<form name="order" method="post" action="https://apps.myshortcart.com/payment/request-payment/" class="form-inline" >
<input type=hidden name="BASKET" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['basket'];?>
">
<input type=hidden name="STOREID" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['storeid'];?>
">
<input type=hidden name="TRANSIDMERCHANT" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['transidmerchant'];?>
">
<input type=hidden name="AMOUNT" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['amount'];?>
">
<input type=hidden name="URL" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['url'];?>
">
<input type=hidden name="WORDS" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['words'];?>
">
<input type=hidden name="CNAME" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['cname'];?>
">
<input type=hidden name="CEMAIL" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['cemail'];?>
">
<input type=hidden name="CWPHONE" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['cwphone'];?>
">
<input type=hidden name="CHPHONE" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['chphone'];?>
">
<input type=hidden name="CMPHONE" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['cmphone'];?>
">
<input type=hidden name="CADDRESS" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['caddress'];?>
">
<input type=hidden name="CZIPCODE" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['czipcode'];?>
">

<input type=hidden name="SADDRESS" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['saddress'];?>
">
<input type=hidden name="SZIPCODE" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['szipcode'];?>
">
<input type=hidden name="SCITY" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['scity'];?>
">
<input type=hidden name="SSTATE" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['sstate'];?>
">
<input type=hidden name="SCOUNTRY" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['scountry'];?>
">
<input type=hidden name="BIRTHDATE" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['dokuform']['birthdate'];?>
">

<button type="submit" class="btn btn-link">Pembayaran Online</button>
</form>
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