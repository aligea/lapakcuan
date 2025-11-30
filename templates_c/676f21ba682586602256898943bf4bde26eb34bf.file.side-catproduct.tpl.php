<?php /* Smarty version Smarty-3.0.8, created on 2016-04-25 14:36:26
         compiled from "templates/lapakcuan-responsive/common/side-catproduct.tpl" */ ?>
<?php /*%%SmartyHeaderCode:32179571dc8fae79f66-73041510%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '676f21ba682586602256898943bf4bde26eb34bf' => 
    array (
      0 => 'templates/lapakcuan-responsive/common/side-catproduct.tpl',
      1 => 1461569768,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '32179571dc8fae79f66-73041510',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<h4 style="padding:0;margin:0; margin-bottom: 10px;">KATEGORI</h4>
<ul class="nav nav-listing-produk">
  <li><a style="padding-left: 20px;" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list">Semua Produk</a></li>
  <?php  $_smarty_tpl->tpl_vars['catproduct'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacatproduct')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['catproduct']->key => $_smarty_tpl->tpl_vars['catproduct']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['catproduct']->key;
?>
    <?php if ($_smarty_tpl->tpl_vars['catproduct']->value['jumlahsubcat']>0){?>
      <li class="dropdown"> <a style="padding-left: 20px;" data-toggle="collapse" data-parent="#accordian" href="#cat-<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['id'];?>
"> <?php echo $_smarty_tpl->tpl_vars['catproduct']->value['name'];?>
 <span class="caret"></span> </a>
        <ul class="nav collapse" id="cat-<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['id'];?>
">
          <?php  $_smarty_tpl->tpl_vars['subcat'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['catproduct']->value['datasubcat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['subcat']->key => $_smarty_tpl->tpl_vars['subcat']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['subcat']->key;
?>
            <li class="sub-list"><a  style="margin-left: 8px"  href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/<?php echo $_smarty_tpl->tpl_vars['subcat']->value['alias'];?>
"><?php echo $_smarty_tpl->tpl_vars['subcat']->value['name'];?>
</a></li>
          <?php }} ?>
        </ul>
      </li>
    <?php }else{ ?>
      <li> <a style="padding-left: 20px;" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['alias'];?>
"> <?php echo $_smarty_tpl->tpl_vars['catproduct']->value['name'];?>
</a> </li>
    <?php }?>
  <?php }} ?>
</ul>
