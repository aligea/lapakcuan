<?php /* Smarty version Smarty-3.0.8, created on 2016-04-22 16:19:21
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/payment.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16965719ec99234f39-60574668%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '818e7cc05b682f5f0111a81a536ba995ee0fb9c6' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/payment.tpl',
      1 => 1461237865,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '16965719ec99234f39-60574668',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<script>
var n = 10;
var tm;
function countDown(){
   n--;
   $('#countdown1').text(n);
   if(n == 0){
      clearInterval(tm);
	  // $('#frm1').submit();
   }
}
$(document).ready(function(){
	tm = setInterval(countDown, 1000);
});
</script>

<section class="container" id="maincontent">

  <div class="step_shopping">
    <ol class="breadcrumb">
      <li><a href="#">1. View Cart</a></li>
      <li><a href="#">2. Cek Transaksi</a></li>
      <li class="active">3. Pembayaran</li>
      <li><a href="#">4. Selesai</a></li>
    </ol>
	</div>


  <!-- <div class="container" id="status_checkout">
  <div class="page-header">
    <h3>Terima kasih, Transaksi sudah di proses.</h3>
  </div>  
    <p>
      Anda telah berhasil melakukan checkout pemesanan dengan pembayaran transfer manual. Kami telah mengirim invoice ke email anda. Agar pesanan Anda dapat diproses oleh penjual segera lakukan pembayaran dan konfirmasi pembayaran.
    </p>
  
  <p>Beberapa saat lagi akan dialihkan ke fitur pembayaran, <span id="countdown1">10</span> detik lagi ...</p>
  </div> -->

  <div class="container" id="status_checkout">
    <div class="page-header">
      <h3>Silahkan pilih metode pembayaran</h3>
    </div>  
    <p>
      Berikut pilihan metode pembayaran yang kami sediakan
    </p>
    <div class="row">
      <div class="col-md-8" style="border:1px;">
        <ul class="nav nav-tabs">
          <li class="active">
            <a data-toggle="tab" href="#doku">
              <img class="img img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/images/pembayaran/logo-doku.png" height="40px" width="40px">
            </a>
          </li>
        </ul>

        <div class="tab-content">
          <div id="doku" class="tab-pane fade in active">
            
            <p>Ada empat pilihan pembayaran yang bisa anda pilih.</p>
            <ul>
              <li>ATM Transfer</li>
              <li>Internet Banking</li>
              <li>DOKU Wallet</li>
              <li>Mini Market</li>
            </ul>
            <form name="order" method="post" action="https://apps.myshortcart.com/payment/request-payment/" class="form-inline" id="frm1" >
              <input type=hidden name="BASKET" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['basket'];?>
">
              <input type=hidden name="STOREID" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['storeid'];?>
">
              <input type=hidden name="TRANSIDMERCHANT" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['transidmerchant'];?>
">
              <input type=hidden name="AMOUNT" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['amount'];?>
">
              <input type=hidden name="URL" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['url'];?>
">
              <input type=hidden name="WORDS" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['words'];?>
">
              <input type=hidden name="CNAME" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['cname'];?>
">
              <input type=hidden name="CEMAIL" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['cemail'];?>
">
              <input type=hidden name="CWPHONE" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['cwphone'];?>
">
              <input type=hidden name="CHPHONE" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['chphone'];?>
">
              <input type=hidden name="CMPHONE" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['cmphone'];?>
">
              <input type=hidden name="CADDRESS" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['caddress'];?>
">
              <input type=hidden name="CZIPCODE" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['czipcode'];?>
">

              <input type=hidden name="SADDRESS" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['saddress'];?>
">
              <input type=hidden name="SZIPCODE" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['szipcode'];?>
">
              <input type=hidden name="SCITY" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['scity'];?>
">
              <input type=hidden name="SSTATE" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['sstate'];?>
">
              <input type=hidden name="SCOUNTRY" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['scountry'];?>
">
              <input type=hidden name="BIRTHDATE" value="<?php echo $_smarty_tpl->getVariable('dokuform')->value['birthdate'];?>
">

              <!-- <button  class="btn btn-link" id="submit-form"></button> -->
              <button type="submit" class="btn btn-danger btn-large">Bayar dengan Doku</button>
            </form>
          </div>
        </div>  
      </div>

      <div class="col-md-4">
        <div>
          
        </div>
      </div>


    </div>
    
  </div>






</section> 
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
