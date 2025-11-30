<?php /* Smarty version Smarty-3.0.8, created on 2016-04-22 17:13:02
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/selesai.tpl" */ ?>
<?php /*%%SmartyHeaderCode:153145719f92e2be248-12189336%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '88b66ad5f1905500905a03c175ca054be49b4f57' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/selesai.tpl',
      1 => 1461319971,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '153145719f92e2be248-12189336',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="maincontent">
  <div class="step_shopping">
    <ol class="breadcrumb">
      <li><a href="#">1. View Cart</a></li>
      <li><a href="#">2. Cek Transaksi</a></li>
      <li><a href="#">3. Pembayaran</a></li>
      <li class="active">4. Selesai</li>
    </ol>
  </div>

<div class="container" id="status_checkout">
	<div class="page-header">
		<h3>Terima kasih, Transaksi sudah di proses.</h3>
	</div>  
	<p>
	  Anda telah berhasil Melakukan pembelian barang 
	</p>	  
</div>


</section>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>