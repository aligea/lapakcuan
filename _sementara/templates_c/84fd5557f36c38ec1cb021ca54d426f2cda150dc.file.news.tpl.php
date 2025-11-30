<?php /* Smarty version Smarty-3.0.8, created on 2016-03-18 18:01:01
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/news.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3258656ebdfedd093c1-23298376%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '84fd5557f36c38ec1cb021ca54d426f2cda150dc' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/news.tpl',
      1 => 1456991107,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3258656ebdfedd093c1-23298376',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3>Berita <?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
</h3>
    </div>
    <div class="" align="justify">
      <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('articlelist')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
		<div class="row">
          <div class="col-sm-4">
          	<a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/news/<?php echo $_smarty_tpl->tpl_vars['data']->value['alias'];?>
">
              <?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->tpl_vars['data']->value['images']), null, null);?> 
              <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_height'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
" class="img-responsive img-thumbnail" />
            </a>
          </div>
          <div class="col-sm-8">
          	<h4><?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
</h4>
            <div class=""><i class="glyphicon glyphicon-calendar"></i> <?php echo $_smarty_tpl->tpl_vars['data']->value['tanggal'];?>
</div>
            <div class=""><?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
</div>
            <a  class="btn btn-primary"  href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/news/<?php echo $_smarty_tpl->tpl_vars['data']->value['alias'];?>
">Read More</a>
          </div>
        </div>
      <?php }} ?>
    </div>
</section>


<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>