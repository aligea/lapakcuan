<?php /* Smarty version Smarty-3.0.8, created on 2016-04-19 14:40:21
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/cart.tpl" */ ?>
<?php /*%%SmartyHeaderCode:125685715e0e5aa33f2-78635550%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a07f62b023aa00d019dc329c9dfcd3849886c18e' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/cart.tpl',
      1 => 1461051604,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '125685715e0e5aa33f2-78635550',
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
          <li class="active">1. View Cart</li>
          <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/cart/checkout.html">2. Cek Transaksi</a></li>
          <li><a href="#">3. Pembayaran</a></li>
          <li><a href="#">4. Selesai</a></li>
        </ol>
	</div>
    
	<div class="page-header">
    	<h3>Shopping Cart / Keranjang Belanja</h3>
    </div>
    <div class="" align="justify">
  <?php if ($_smarty_tpl->getVariable('carts')->value['headcart']['jumlah_item']>0){?>

    <a href="<?php echo $_smarty_tpl->getVariable('baseurlroot')->value;?>
/product-list" class="btn btn-default"> <i class="glyphicon glyphicon-shopping-cart"></i> Lanjutkan berbelanja</a>
    <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/cart/checkout.html" class="btn btn-default"> <i class="glyphicon glyphicon-arrow-right"></i> Langkah selanjutnya</a>
    <button onClick="resetShoppingCart()" class="btn btn-default"> <i class="glyphicon glyphicon-refresh"></i> Kosongkan keranjang belanja</button>
  
    <div class="table-responsive">
      <table class="table table-condensed table-bordered table-striped table-hover" id="table-cart">
        <thead>
          <tr class="">
          	<th style="width:35px;">&nbsp;</th>
            <th>Item</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
        <?php  $_smarty_tpl->tpl_vars['barang'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('carts')->value['detailcart']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['barang']->key => $_smarty_tpl->tpl_vars['barang']->value){
?>
          <tr class="row_cart" id="row_cart_<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
" data-id="<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
">
            <td><button class="btn btn-danger btn-xs" type="button" title="Hapus item ini" onClick="deleteCart('<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
')"><i class="glyphicon glyphicon-remove"></i></button></td>
            <td>
            	<a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['barang']->value['alias'];?>
.html"><?php echo $_smarty_tpl->tpl_vars['barang']->value['name'];?>
</a> 
                <?php if ($_smarty_tpl->tpl_vars['barang']->value['disc']>0){?>
                <span class="cart-disc">(Disc. <?php echo $_smarty_tpl->tpl_vars['barang']->value['disc'];?>
%)</span>
                <?php }?>
            </td>
            <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['product_price']);?>
</td>
            <td>
            	<select title="Qty barang yang akan dibeli" class="form-control qty_item"  data-id="<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
" id="detailcart_qty_<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
" name="detailcart_qty[<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
]" >
              	<?php $_smarty_tpl->tpl_vars['angka'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['angka']->step = 1;$_smarty_tpl->tpl_vars['angka']->total = (int)ceil(($_smarty_tpl->tpl_vars['angka']->step > 0 ? $_smarty_tpl->tpl_vars['barang']->value['qty']+1 - (1) : 1-($_smarty_tpl->tpl_vars['barang']->value['qty'])+1)/abs($_smarty_tpl->tpl_vars['angka']->step));
if ($_smarty_tpl->tpl_vars['angka']->total > 0){
for ($_smarty_tpl->tpl_vars['angka']->value = 1, $_smarty_tpl->tpl_vars['angka']->iteration = 1;$_smarty_tpl->tpl_vars['angka']->iteration <= $_smarty_tpl->tpl_vars['angka']->total;$_smarty_tpl->tpl_vars['angka']->value += $_smarty_tpl->tpl_vars['angka']->step, $_smarty_tpl->tpl_vars['angka']->iteration++){
$_smarty_tpl->tpl_vars['angka']->first = $_smarty_tpl->tpl_vars['angka']->iteration == 1;$_smarty_tpl->tpl_vars['angka']->last = $_smarty_tpl->tpl_vars['angka']->iteration == $_smarty_tpl->tpl_vars['angka']->total;?>
                    <option value="<?php echo $_smarty_tpl->tpl_vars['angka']->value;?>
" <?php if ($_smarty_tpl->tpl_vars['barang']->value['qty_item']==$_smarty_tpl->tpl_vars['angka']->value){?> selected="selected" <?php }?> ><?php echo $_smarty_tpl->tpl_vars['angka']->value;?>
</option>
                <?php }} ?>
                </select>
            </td>
            <td style="text-align:right;">
              <span id="detailcart_totalharga_item_<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
"><?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['totalharga_item']);?>
</span></td>
          </tr>
        <?php }} ?>
        </tbody>
        <tfoot>
          <tr>
            <td style="text-align:right;" colspan="4">Subtotal : </td>
            <td style="text-align:right;"><span id="headcart_subtotal"><?php echo number_format($_smarty_tpl->getVariable('carts')->value['headcart']['subtotal']);?>
</span></td>
          </tr>
          <tr>
            <td style="text-align:right;" colspan="4">Total item barang : </td>
            <td style="text-align:right;"><span id="headcart_jumlah_item"><?php echo $_smarty_tpl->getVariable('carts')->value['headcart']['jumlah_item'];?>
</span></td>
          </tr>
          <tr>
            <td style="text-align:right;" colspan="4">Total berat (Kg.) : </td>
            <td style="text-align:right;"><span id="headcart_totalberat_cart"><?php echo $_smarty_tpl->getVariable('carts')->value['headcart']['totalberat_cart'];?>
</span></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div align="right">
     <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/cart/checkout.html" class="btn btn-default"> <i class="glyphicon glyphicon-arrow-right"></i> Langkah selanjutnya</a>
    </div>

  <?php }else{ ?>
 
    <div class="blog-post-area animated bounceInUp"> 
      <!-- isi konten page -->
      <div class="single-blog-post"> 
        <h4>Keranjang Belanja Anda Kosong</h4> 
      </div>
      
    </div>

  <?php }?>
    </div>
</section>

<script type="text/javascript">
  $(document).ready(function(){
    $('.qty_item').change(function(){
      var id = $(this).attr('data-id');
      var qty = $(this).val();
      var price = $(this).attr('data-price');
      var counter = $(this).attr('data-counter');
      updateItemCart(id,qty);
    });
  });
</script>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>