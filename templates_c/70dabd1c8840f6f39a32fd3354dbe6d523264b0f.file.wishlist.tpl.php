<?php /* Smarty version Smarty-3.0.8, created on 2016-04-16 17:58:51
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/wishlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2081557121aeb007967-19224859%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '70dabd1c8840f6f39a32fd3354dbe6d523264b0f' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/wishlist.tpl',
      1 => 1460804327,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2081557121aeb007967-19224859',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="">
    <h3>Wishlist</h3>
    
    <div class="row">
      <div class="col-xs-12">
        <div class="row">
        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultdata')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
        <?php $_smarty_tpl->tpl_vars['product'] = new Smarty_variable($_smarty_tpl->tpl_vars['data']->value, null, null);?>
          <div class="col-sm-6">
            <div class="row">
              <div class="col-xs-6">
              	<a title="Click to see detail" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->getVariable('product')->value['alias'];?>
.html">
		  			<?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->getVariable('product')->value['images']), null, null);?>
      				<img class="img-responsive img-thumbnail" alt="<?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_height'];?>
">
        		</a>
              </div>
              <div class="col-xs-6">
                <a class="btn btn-rating" title="Klik untuk memberikan rating pada produk ini." href="#"><i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i></a>
                <?php if ($_smarty_tpl->tpl_vars['data']->value['disc']>0){?>
                  <div class="disc-box"><span>DISC<br> <?php echo $_smarty_tpl->tpl_vars['data']->value['disc'];?>
%</span></div>
                <?php }?>
                <div class="product-name"><?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
</div>
                 <h5 class="price">
                  <?php if ($_smarty_tpl->getVariable('product')->value['spesial']>0){?>
                    <del>Rp. <?php echo number_format($_smarty_tpl->getVariable('product')->value['price']);?>
</del>
                    <ins>Rp. <?php echo number_format($_smarty_tpl->getVariable('product')->value['spesial']);?>
</ins>
                  <?php }else{ ?>
                    Rp. <?php echo number_format($_smarty_tpl->getVariable('product')->value['price']);?>
  
                  <?php }?>
                </h5>
                <div class="row">
                  <div class="col-xs-6">
                    <button onClick="addItemToCart(<?php echo $_smarty_tpl->getVariable('product')->value['id'];?>
)" type="button" class="btn btn-danger btn-circle add-to-cart btn-cart" title="Tambahkan ke keranjang belanja anda"><i class="glyphicon glyphicon-shopping-cart"></i></button>
                  </div>
                  <div class="col-xs-6"></div>
                </div>
              </div>
            </div>
          </div>
        <?php }} ?>
        </div>
        <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/pagination.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
      </div>
    </div>
</section>


<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>