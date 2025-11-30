<?php /* Smarty version Smarty-3.0.8, created on 2016-04-15 13:07:15
         compiled from "templates/lapakcuan-responsive/common/section-supplier.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1230957108513d13f03-97566867%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'feb8e2feb946fbbeeb58c9e972edb1d734f47a21' => 
    array (
      0 => 'templates/lapakcuan-responsive/common/section-supplier.tpl',
      1 => 1460700419,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1230957108513d13f03-97566867',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<section class="container" align="center"> 
  <div class="row">
  	<div class="col-xs-12 judul text-center">MITRA KAMI DALAM MENYEDIAKAN PRODUK :</div>
  </div>
  <div class="row" id="wrapper_agen">
  <?php  $_smarty_tpl->tpl_vars['vendor'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataagen')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['vendor']->key => $_smarty_tpl->tpl_vars['vendor']->value){
?>
    <div class="col-md-2 col-sm-4 col-xs-6" align="center"><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/toko-agen/<?php echo $_smarty_tpl->tpl_vars['vendor']->value['id'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['vendor']->value['nama'];?>
"><img src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->tpl_vars['vendor']->value['gambar']);?>
" class="img-responsive" /></a> <?php echo $_smarty_tpl->tpl_vars['vendor']->value['nama'];?>
</div>
   <?php }} ?>

  </div>
  <div class="text-right"><a class="btn btn-danger btn-merah" href="<?php echo $_smarty_tpl->getVariable('baseurlroot')->value;?>
/agen" title="Liat selengkapnya Mitra">Lihat Lainnya</a></div>
  </div>

</section>