<?php /* Smarty version Smarty-3.0.8, created on 2016-04-15 16:13:13
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/all-agen.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9225710b0a9283e35-83126903%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e8deedaa5d0315dd7d980a417c71adadb33460da' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/all-agen.tpl',
      1 => 1460711589,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '9225710b0a9283e35-83126903',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container">
  <div class="vendor-list">
    <h3>Vendor</h3>
    <div class="row">
    <?php  $_smarty_tpl->tpl_vars['agen'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultdata')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['agen']->key => $_smarty_tpl->tpl_vars['agen']->value){
?>  
      <div class="col-md-3 col-sm-3 col-xs-6">
        <div class="vendor-wrapper">
        <a title="klik untuk melihat agen" href="<?php echo $_smarty_tpl->getVariable('baseurlroot')->value;?>
/toko-agen/<?php echo $_smarty_tpl->tpl_vars['agen']->value['id'];?>
">
          <?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->tpl_vars['agen']->value['gambar']), null, null);?>
          <img class="img-responsive img-thumbnail" alt="<?php echo $_smarty_tpl->tpl_vars['agen']->value['nama'];?>
" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_height'];?>
">
        </a>
        <h4 class="vendor-name"><?php echo $_smarty_tpl->tpl_vars['agen']->value['nama'];?>
</h4>
        <div class="vendor-address"><?php echo $_smarty_tpl->tpl_vars['agen']->value['alamat'];?>
</div>
        <div class="vendor-phone"><?php echo $_smarty_tpl->tpl_vars['agen']->value['telp'];?>
</div>

        </div>
      </div>
    <?php }} ?>  
    <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/pagination.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
    </div>
  </div>
</section>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>