<?php /* Smarty version Smarty-3.0.8, created on 2016-03-26 16:14:37
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/search.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3066656f652fd48c237-65126679%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'be2a18d6fa99bd11a118a76063f57809283effa9' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/search.tpl',
      1 => 1457699716,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3066656f652fd48c237-65126679',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3>Result Search <?php if ($_smarty_tpl->getVariable('jlhcari')->value>0){?> <?php echo $_smarty_tpl->getVariable('jlhcari')->value;?>
 found  <?php }else{ ?> Not Found <?php }?></h3>
    </div>
    <div class="" align="justify">
        <div class="row">
          <div class="col-md-12 align-right">
            <form id="order" class="form-inline pull-right" method="get" action="<?php echo $_smarty_tpl->getVariable('_SERVER')->value['PHP_SELF'];?>
">
              <div class="form-group">
                <label>Sort By</label>
                <select name="order" class="form-control order_custom" id="dd_order" onchange='this.form.submit()'>
                    <option <?php if (($_GET['order']=='name')){?> selected="selected" <?php }?> value="name" >Alphabet (A-Z)</option>
                    <option <?php if (($_GET['order']=='dname')){?> selected="selected" <?php }?> value="dname" >Alphabet (Z-A)</option>
                    <option <?php if (($_GET['order']=='newest')){?> selected="selected" <?php }?> value="newest" >Newest Products</option>
                    <option <?php if (($_GET['order']=='oldest')){?> selected="selected" <?php }?> value="oldest" >Oldest Products</option>
                    <option <?php if (($_GET['order']=='highest')){?> selected="selected" <?php }?> value="highest" >Highest Price</option>
                    <option <?php if (($_GET['order']=='lowest')){?> selected="selected" <?php }?> value="lowest" >Lowest Price</option>
                </select>
                <input type="hidden" name="q" value="<?php echo $_GET['q'];?>
">
              </div>
            </form>
          </div>
        </div>
        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultdata')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
        <div class="col-md-4 col-sm-6">
          <div class="product-image-wrapper">
            <div class="single-products">
              <div class="productinfo text-center"> 
                <a href="product/<?php echo $_smarty_tpl->tpl_vars['data']->value['alias'];?>
" title="Click to see detail"> 
                  <?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->tpl_vars['data']->value['images']), null, null);?> 
                  <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_height'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['data']->value['name'];?>
" class="img-responsive img-thumbnail" />
                  </a>
                  <?php if ($_smarty_tpl->getVariable('allsettings')->value['show_price']){?>
                    <?php if ((!empty($_smarty_tpl->tpl_vars['data']->value['spesial']))){?>
                      <h2 style='margin-top: 10px;margin-bottom: 0px;'>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['spesial']);?>
</h2> 
                      <strike><?php echo number_format($_smarty_tpl->tpl_vars['data']->value['price']);?>
</strike>
                    <?php }else{ ?>
                      <h2>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['price']);?>
</h2>
                    <?php }?>
                  <?php }?>
                <p><?php echo $_smarty_tpl->tpl_vars['data']->value['name'];?>
</p>
                <a href="javascript:void(0)" onClick="beliBarang(<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
)"  class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a> </div>
            </div>
          </div>
        </div>
        <?php }} ?> 
    </div>
</section>


<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>