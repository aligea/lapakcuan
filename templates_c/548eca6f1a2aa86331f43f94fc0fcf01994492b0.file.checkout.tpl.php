<?php /* Smarty version Smarty-3.0.8, created on 2016-04-21 17:03:19
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/checkout.tpl" */ ?>
<?php /*%%SmartyHeaderCode:218675718a567b71760-39422838%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '548eca6f1a2aa86331f43f94fc0fcf01994492b0' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/checkout.tpl',
      1 => 1461232996,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '218675718a567b71760-39422838',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<!-- validation engine -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/jquery.validationEngine.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/css/validationEngine.jquery.css">

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/chosen_v1.4.2/chosen.jquery.min.js"></script>
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/chosen_v1.4.2/chosen.min.css" type="text/css"/>


<script>
$(document).ready(function(){
	getPriceLocation($('#idkurir').val());
	
	$('#idkurir').change(function(){
		getPriceLocation($(this).val());
	});
	
  	$('.select_chosen').chosen({
		search_contains : true
  	});
	
	$("#idtarif").chosen().change(function(){
		calculateCart();
	});
  
  	$("#frm1").validationEngine({
		});

});

function submitCart(){
  	var konfirm = confirm("Yakin data sudah benar ?");
	if(!konfirm){
		return;
	}
	
  $.ajax({
    type : 'POST',
	url : baseurl + '/cart/submit',
	data : $('#frm1').serialize(),
	beforeSend : function(){
	  $('#loader').show();
	},
	complete : function(){
	  $('#loader').hide();
	},
	error : function(){},
	success : function(response){
	var result = $.parseJSON(response);
    //var result = $.trim(response);
    
	
    if(result.message == 'berhasil'){
      $('.section_cart').slideUp();
      //$('#section_success').fadeIn(); 
     // $('#status_checkout').show();
	  window.location = baseurl + '/cart/payment/'+result.nofak;
    }else{
      alert('Terjadi gangguan teknis, halaman ini akan dimuat kembali');
      window.location.reload();
    }
		
	}
  });	
};
function loadPriceLocation(){
	$('#loader').show();
	$('#idtarif').html('');
	var tarifkurir = JSON.parse(sessionStorage['selected_tarifkurir']);
	$.each(tarifkurir.data_tarif, function(key, tarif){
		$('#idtarif').append('<option value="'+tarif.id+'">'+tarif.provinsi+', '+tarif.daerah+'</option>');
		
	});
	
	$('.select_chosen').trigger('chosen:updated');
  	$('.select_chosen').trigger('chzn:updated');
	
	$('#loader').hide();
	calculateCart();
};
function calculateCart(){
	var tarifkurir = JSON.parse(sessionStorage['selected_tarifkurir']);
	var tarif = {};
	var idtarif = $('#idtarif').val();
	$.each(tarifkurir.data_tarif, function(key, value){
		if(value.id == idtarif){
		  tarif = value;
		}
	});
	//-- total berat itungan harga nya 1, 1.5, 2
	var headcart_subtotal = parseInt($('#headcart_subtotal').val());
	var headcart_totalberat_cart = parseFloat($('#headcart_totalberat_cart').val());
	var headcart_tarif = tarif.hargaok;
	var headcart_ongkir = parseInt(Math.ceil(headcart_totalberat_cart) * headcart_tarif);//--perlu pembulatan gak ya ?
	var headcart_grandtotal = headcart_subtotal + headcart_ongkir;
	
	$('#headcart_tarif_display').html(numeral(headcart_tarif).format('0,0'));
	$('#headcart_ongkir_display').html(numeral(headcart_ongkir).format('0,0'));
	$('#headcart_grandtotal_display').html(numeral(headcart_grandtotal).format('0,0'));
	
};
</script>

<section class="container" id="maincontent">
    <div class="step_shopping">
        <ol class="breadcrumb">
          <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/cart.html">1. View Cart</a></li>
          <li class="active">2. Cek Transaksi</li>
          <li><a href="#">3. Pembayaran</a></li>
          <li><a href="#">4. Selesai</a></li>
        </ol>
	</div>

<div class="container section_cart">
  <h3>Keranjang Belanja Anda</h3>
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
      
      <?php $_smarty_tpl->tpl_vars['nomor'] = new Smarty_variable(1, null, null);?>
      <?php  $_smarty_tpl->tpl_vars['barang'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('carts')->value['detailcart']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['barang']->key => $_smarty_tpl->tpl_vars['barang']->value){
?>
      <tr class="row_cart" id="row_cart_<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
" data-id="<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
">
        <td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['barang']->value['alias'];?>
.html">
            <?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->tpl_vars['barang']->value['images']), null, null);?> 
            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=50&h=50" alt="<?php echo $_smarty_tpl->tpl_vars['barang']->value['name'];?>
" class="img-responsive img-rounded" />
          </a></td>
        <td>
          <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['barang']->value['alias'];?>
.html"><?php echo $_smarty_tpl->tpl_vars['barang']->value['name'];?>
</a>
          <?php if ($_smarty_tpl->tpl_vars['barang']->value['disc']>0){?> <span class="cart-disc">(Disc. <?php echo $_smarty_tpl->tpl_vars['barang']->value['disc'];?>
%)</span> <?php }?> </td>
        <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['product_price']);?>
</td>
        <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['qty_item']);?>
</td>
        <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['totalharga_item']);?>
</td>
      </tr>
        <?php $_smarty_tpl->tpl_vars['nomor'] = new Smarty_variable($_smarty_tpl->getVariable('nomor')->value+1, null, null);?>
      <?php }} ?>
        </tbody>
      
    </table>
  </div>
</div>

<form name="frm1" id="frm1" action="javascript:submitCart();" method="post">
  <div class="container section_cart">
    <div class="heading">
      <h3>Cek Transaksi anda.</h3>
      <p>Harap isi informasi pengiriman.</p>
    </div>
    <div class="row">
      <div class="col-sm-4">
        <div class="chose_area">
          <div style="margin-left:10px;" class="">
             
            <div class="form-group">
              <label class="" for="email">Email</label>
              <input type="text" disabled="disabled" readonly="readonly" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['email'];?>
" class="form-control">
            </div>
            <div class="form-group">
              <label for="nama">Nama</label>
              <input type="text" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['nama'];?>
" name="nama" id="nama" class="validate[required] form-control">
            </div>
            <div class="form-group">
              <label for="alamat">Alamat</label>
              <input type="text" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['alamat'];?>
" name="alamat" id="alamat" class="form-control validate[required]">
            </div>

            <div class="row">
              <div class="col-md-5">
                <div class="form-group">
                  <label for="kodepos">Kode Pos.</label>
                  <input type="text" maxlength="5" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['kodepos'];?>
" name="kodepos" id="kodepos" class="form-control validate[required]">
                </div>
              </div>

              <div class="col-md-7">
                <div class="form-group">
                  <label for="telepon">Telp / Hp</label>
                  <input type="text" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['telpon'];?>
" name="telepon" id="telepon" class="form-control validate[required]">
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <div class="col-sm-4">
        <div class="chose_area">
          <div style="margin-left:10px;" class="">
            <div class="form-group">
              <label for="idkurir">Pilih Jasa Pengiriman.</label>
              <select id="idkurir" name="idkurir" class="validate[required] select_chosen  form-control">
              <?php  $_smarty_tpl->tpl_vars['kurir'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datakurir')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['kurir']->key => $_smarty_tpl->tpl_vars['kurir']->value){
?>
                <option value="<?php echo $_smarty_tpl->tpl_vars['kurir']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['kurir']->value['nama'];?>
</option>
              <?php }} ?>  
              </select>
            </div>
            <div class="form-group">
              <label for="idtarif">Pilih kota Pengiriman.</label><br />
              <select class="validate[required] form-control select_chosen" id="idtarif" name="idtarif">
                
              </select>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-4">
        <div class="total_area">
          <ul>
            <li>Sub total belanja <span id="headcart_subtotal_display" class="angka"><?php echo number_format($_smarty_tpl->getVariable('carts')->value['headcart']['subtotal']);?>
</span>
              <input type="hidden" value="<?php echo $_smarty_tpl->getVariable('carts')->value['headcart']['subtotal'];?>
" name="headcart_subtotal" id="headcart_subtotal">
            </li>
            <li> Total berat. <span id="headcart_totalberat_cart_display" class="angka"><?php echo $_smarty_tpl->getVariable('carts')->value['headcart']['totalberat_cart'];?>
</span> (Kg)
              <input type="hidden" value="<?php echo $_smarty_tpl->getVariable('carts')->value['headcart']['totalberat_cart'];?>
" name="headcart_totalberat_cart" id="headcart_totalberat_cart">
            </li>
            <li> Ongkos kirim / Kg <span id="headcart_tarif_display" class="angka">0</span>
              <input type="hidden" value="0" id="headcart_tarif" name="headcart_tarif">
            </li>
            <li> Total ongkos kirim. <span id="headcart_ongkir_display" class="angka">0</span>
              <input type="hidden" value="0" id="headcart_ongkir" name="headcart_ongkir">
            </li>
            <li> Grand total yg dibayar. <span id="headcart_grandtotal_display" class="angka"><?php echo number_format($_smarty_tpl->getVariable('carts')->value['headcart']['subtotal']);?>
</span>
              <input type="hidden" value="<?php echo $_smarty_tpl->getVariable('carts')->value['headcart']['subtotal'];?>
" id="headcart_grandtotal" name="headcart_grandtotal">
            </li>
          </ul>
          <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/cart.html" class="btn btn-default update">Kembali</a>
          <button class="btn btn-danger check_out" id="simpan" type="submit">Lanjut Pembayaran</button>
        </div>
      </div>

    </div>
  </div>
</form>
 
 
</section> 
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
