<?php /* Smarty version Smarty-3.0.8, created on 2016-04-25 11:07:11
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/product-list.tpl" */ ?>
<?php /*%%SmartyHeaderCode:23038571d97ef19b094-90347130%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '35525ea0f1a284e8f1b98f486341b28dd0e92c18' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/product-list.tpl',
      1 => 1461557227,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '23038571d97ef19b094-90347130',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="">
    <div class="">
        <ol class="breadcrumb">
          <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/">Home</a></li>
          <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list">Product List</a></li>
        </ol>
	</div>

	<div class="row">
      <div class="col-xs-12" align="right">
            <form id="order" class="form-inline" method="get" action="<?php echo $_smarty_tpl->getVariable('_SERVER')->value['PHP_SELF'];?>
">
              <div class="form-group">
                <label for="dd_order">Urut berdasarkan : </label>
                <select name="order" class="form-control order_custom" id="dd_order" onchange='this.form.submit()'>
                    <option <?php if (($_smarty_tpl->getVariable('order_product')->value=='newest')){?> selected="selected" <?php }?> value="newest" >Produk Terbaru</option>
                    <!--<option <?php if (($_smarty_tpl->getVariable('order_product')->value=='oldest')){?> selected="selected" <?php }?> value="oldest" >Oldest Products</option>-->
                    <option <?php if (($_smarty_tpl->getVariable('order_product')->value=='highest')){?> selected="selected" <?php }?> value="highest" >Harga termahal</option>
                    <option <?php if (($_smarty_tpl->getVariable('order_product')->value=='lowest')){?> selected="selected" <?php }?> value="lowest" >Harga termurah</option>
                	<option <?php if (($_smarty_tpl->getVariable('order_product')->value=='popularity')){?> selected="selected" <?php }?> value="popularity" >Popularitas</option>
                	<option <?php if (($_smarty_tpl->getVariable('order_product')->value=='rating')){?> selected="selected" <?php }?> value="rating" >Rating</option>
                    <option <?php if (($_smarty_tpl->getVariable('order_product')->value=='name')){?> selected="selected" <?php }?> value="name" >Alphabet (A-Z)</option>
                    <option <?php if (($_smarty_tpl->getVariable('order_product')->value=='dname')){?> selected="selected" <?php }?> value="dname" >Alphabet (Z-A)</option>
                </select>
                <input type="hidden" name="q" value="<?php echo $_GET['q'];?>
">
              </div>
            </form>
      </div>
    </div>
    
    <div class="row">
	  <div class="col-xs-3" id="sidekiriproduk">
      	<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-catproduct.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>  
      </div>
      <div class="col-xs-9">
        <div class="row listing_product">
        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultdata')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
        <?php $_smarty_tpl->tpl_vars['product'] = new Smarty_variable($_smarty_tpl->tpl_vars['data']->value, null, null);?>
          <div class="col-sm-6 no-padding ">
            <div class="row thumbnail product-item div_shadow">
              <div class="col-xs-6">
              	<a title="Click to see detail" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->getVariable('product')->value['alias'];?>
.html">
		  			<?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->getVariable('product')->value['images']), null, null);?>
      				<img class="img-responsive" alt="<?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_height'];?>
">
        		</a>
              </div>
              <div class="col-xs-6">
            <?php if ($_smarty_tpl->getVariable('product')->value['disc']>0){?>
              <div class="disc-box pull-right"><span><?php echo $_smarty_tpl->getVariable('product')->value['disc'];?>
%</span></div>
            <?php }?>
            <span class="rating">
              <?php $_smarty_tpl->tpl_vars['counter'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['counter']->step = 1;$_smarty_tpl->tpl_vars['counter']->total = (int)ceil(($_smarty_tpl->tpl_vars['counter']->step > 0 ? 5+1 - (1) : 1-(5)+1)/abs($_smarty_tpl->tpl_vars['counter']->step));
if ($_smarty_tpl->tpl_vars['counter']->total > 0){
for ($_smarty_tpl->tpl_vars['counter']->value = 1, $_smarty_tpl->tpl_vars['counter']->iteration = 1;$_smarty_tpl->tpl_vars['counter']->iteration <= $_smarty_tpl->tpl_vars['counter']->total;$_smarty_tpl->tpl_vars['counter']->value += $_smarty_tpl->tpl_vars['counter']->step, $_smarty_tpl->tpl_vars['counter']->iteration++){
$_smarty_tpl->tpl_vars['counter']->first = $_smarty_tpl->tpl_vars['counter']->iteration == 1;$_smarty_tpl->tpl_vars['counter']->last = $_smarty_tpl->tpl_vars['counter']->iteration == $_smarty_tpl->tpl_vars['counter']->total;?>
                <i class="glyphicon glyphicon-star <?php if ($_smarty_tpl->tpl_vars['counter']->value<=$_smarty_tpl->getVariable('product')->value['rating_hasil']){?> rated <?php }?>"></i>
              <?php }} ?>
            </span>
                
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
                  <div>
                    <button onClick="addItemToCart(<?php echo $_smarty_tpl->getVariable('product')->value['id'];?>
)" type="button" class="btn btn-danger btn-circle add-to-cart btn-cart" title="Tambahkan ke keranjang belanja anda"><i class="glyphicon glyphicon-shopping-cart"></i></button>
                    <?php if ($_smarty_tpl->getVariable('login_customer')->value['is_login']){?>
                        <a href="javascript:wishlist(<?php echo $_smarty_tpl->getVariable('product')->value['id'];?>
)" id="wishlist_btn_<?php echo $_smarty_tpl->getVariable('product')->value['id'];?>
"  class="btn <?php if ($_smarty_tpl->getVariable('product')->value['wishlist']>0){?>btn-danger<?php }else{ ?>btn-default<?php }?> btn-circle btn-wishlist" title=""><i class="glyphicon glyphicon-heart-empty"></i></a>
                    <?php }?>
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

<script type="text/javascript">

function wishlist(product_id){
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/wishlist/set/'+product_id, 
    type:'GET',
  success: function(response){
    var result = $.trim(response);
    if(result == 'wish'){
      toastr["success"]("add to wishlist.");
      $("#wishlist_btn_"+product_id).attr('class', 'btn btn-danger btn-circle btn-wishlist');
    }else{
      toastr["success"]("remove from wishlist.");
      $("#wishlist_btn_"+product_id).attr('class', 'btn btn-default btn-circle btn-wishlist');
    }
  }
  });
}

</script>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>