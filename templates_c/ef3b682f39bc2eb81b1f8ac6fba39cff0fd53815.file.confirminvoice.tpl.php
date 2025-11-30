<?php /* Smarty version Smarty-3.0.8, created on 2016-03-23 20:07:44
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/confirminvoice.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1367256f2952097a624-01254103%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ef3b682f39bc2eb81b1f8ac6fba39cff0fd53815' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/confirminvoice.tpl',
      1 => 1458738461,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1367256f2952097a624-01254103',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3><?php echo $_smarty_tpl->getVariable('detailpage')->value['title'];?>
</h3>
    </div>
    <div class="" align="justify">
                <p>
                  <h4 class="robotoCondensed">Faktur Pembelian <button class="btn btn-xs" onclick="$('#show-faktur').toggle()" type="button">Show/hide</button></h4>
                  <div id="show-faktur" style="display:none;">
                    <div class="row">
                      <div class="col-xs-6">
                        <dl class="dl-horizontal">
                          <dt>Tanggal</dt>
                          <dd>: <?php echo $_smarty_tpl->getVariable('data_headtrans')->value['tanggal'];?>
</dd>
                          <dt>Kepada</dt>
                          <dd>: <?php echo $_smarty_tpl->getVariable('data_headtrans')->value['atas_nama'];?>
</dd>
                          <dt>Alamat</dt>
                          <dd>: <?php echo $_smarty_tpl->getVariable('data_headtrans')->value['alamat'];?>
</dd>
                        </dl>
                      </div>
                      <div class="col-xs-6">
                        <dl class="dl-horizontal">
                          <dt>Kode Pos</dt>
                          <dd>: <?php echo $_smarty_tpl->getVariable('data_headtrans')->value['kodepos'];?>
</dd>
                          <dt>Telepon</dt>
                          <dd>: <?php echo $_smarty_tpl->getVariable('data_headtrans')->value['telepon'];?>
</dd>
                          <dt>No. Invoice</dt>
                          <dd>: <strong><?php echo $_smarty_tpl->getVariable('data_headtrans')->value['nofak'];?>
</strong></dd>
                        </dl>
                      </div>
                    </div>

                    <table class="table table-condensed table-bordered table-striped table-hover">
                      <thead>
                        <tr class="">
                          <th>No.</th>
                          <th>Item</th>
                          <th>Quantity</th>
                          <th>Price</th>
                          <th>Total</th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable(0, null, null);?>
                      <?php  $_smarty_tpl->tpl_vars['barang'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data_detailtrans')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['barang']->key => $_smarty_tpl->tpl_vars['barang']->value){
?>
                      <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable($_smarty_tpl->getVariable('no')->value+1, null, null);?>
                        <tr class="row_cart" >
                          <td><?php echo $_smarty_tpl->getVariable('no')->value;?>
</td>
                          <td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->getVariable('barang')->value['info']->alias;?>
"><?php echo $_smarty_tpl->tpl_vars['barang']->value['product_name'];?>
</a> 
                            <?php if ($_smarty_tpl->tpl_vars['barang']->value['disc_perc']>0){?>
                              (disc <?php echo $_smarty_tpl->tpl_vars['barang']->value['disc_perc'];?>
%)
                            <?php }?> 
                          </td>
                          <td><?php echo $_smarty_tpl->tpl_vars['barang']->value['qty'];?>
</td>
                          <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['harga']);?>
</td>
                          <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['totalharga']);?>
</td>
                        </tr>
                      <?php }} ?>
                      </tbody>
                      <tfoot>
                        <tr>
                          <td style="text-align:right;" colspan="4">Subtotal : </td>
                          <td style="text-align:right;"><span id="headcart_subtotal">Rp. <?php echo number_format($_smarty_tpl->getVariable('data_headtrans')->value['total']);?>
</span></td>
                        </tr>
                        <tr>
                          <td style="text-align:right;" colspan="4">Total Biaya Ongkos Kirim. (<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['totalberat'];?>
 Kg)</td>
                          <td style="text-align:right;"><span id="headcart_jumlah_item">Rp. <?php echo number_format($_smarty_tpl->getVariable('data_headtrans')->value['ongkir']);?>
</span></td>
                        </tr>
                        <tr>
                          <td style="text-align:right;" colspan="4">Grandtotal.</td>
                          <td style="text-align:right;"><span id="headcart_totalberat_cart">Rp. <?php echo number_format($_smarty_tpl->getVariable('data_headtrans')->value['grandtotal']);?>
</span></td>
                        </tr>
                      </tfoot>
                    </table>
                    <!-- <table class="table table-condensed table-bordered table-striped table-hover">
                        <thead>
                          <tr class="">
                            <th width="1">No.</th>
                            <th>Item</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable(0, null, null);?>
                        <?php  $_smarty_tpl->tpl_vars['barang'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data_detailtrans')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['barang']->key => $_smarty_tpl->tpl_vars['barang']->value){
?>
                        <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable($_smarty_tpl->getVariable('no')->value+1, null, null);?>
                          <tr class="row_cart" >
                            <td><?php echo $_smarty_tpl->getVariable('no')->value;?>
</td>
                            <td><?php echo $_smarty_tpl->tpl_vars['barang']->value['product_name'];?>
</td>
                            <td><?php echo $_smarty_tpl->tpl_vars['barang']->value['qty'];?>
</td>
                            <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['harga']);?>
</td>
                            <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['harga']*$_smarty_tpl->tpl_vars['barang']->value['qty']);?>
</td>
                          </tr>
                        <?php }} ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            <td style="text-align:right;" colspan="4">Subtotal</td>
                            <td style="text-align:right;"><span id="headcart_subtotal">Rp. <?php echo number_format($_smarty_tpl->getVariable('data_headtrans')->value['total']);?>
</span></td>
                          </tr>
                          <tr>
                            <td style="text-align:right;" colspan="4">Ongkos Kirim</td>
                            <td style="text-align:right;"><span id="headcart_jumlah_item">Rp. <?php echo number_format($_smarty_tpl->getVariable('data_headtrans')->value['ongkir']);?>
</span></td>
                          </tr>
                          <tr style="font-weight:bold;">
                            <td style="text-align:right;" colspan="4">Grandtotal</td>
                            <td style="text-align:right;"><span id="headcart_totalberat_cart">Rp. <?php echo number_format($_smarty_tpl->getVariable('data_headtrans')->value['grandtotal']);?>
</span></td>
                          </tr>
                      </tfoot>
                    </table> -->
                  </div>
                </p>
                <hr />
                
                <div class="">
      
<FORM NAME="order" METHOD="Post" ACTION="https://apps.myshortcart.com/payment/request-payment/" >
<input type=hidden name="BASKET" value="<?php echo $_smarty_tpl->getVariable('basket')->value;?>
">
<input type=hidden name="STOREID" value="<?php echo $_smarty_tpl->getVariable('config')->value['doku']['storeid'];?>
">
<input type=hidden name="TRANSIDMERCHANT" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['nofak'];?>
">
<input type=hidden name="AMOUNT" value="<?php echo number_format($_smarty_tpl->getVariable('data_headtrans')->value['grandtotal'],2,'.','');?>
">
<input type=hidden name="URL" value="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
 ">
<input type=hidden name="WORDS" value="<?php echo SecurityHelper::encrypt_doku_payment($_smarty_tpl->getVariable('data_headtrans')->value['grandtotal'],$_smarty_tpl->getVariable('data_headtrans')->value['nofak']);?>
">
<input type=hidden name="CNAME" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['atas_nama'];?>
">
<input type=hidden name="CEMAIL" value="<?php echo $_smarty_tpl->getVariable('data_customer')->value['email'];?>
">
<input type=hidden name="CWPHONE" value="<?php echo $_smarty_tpl->getVariable('data_customer')->value['telpon'];?>
">
<input type=hidden name="CHPHONE" value="<?php echo $_smarty_tpl->getVariable('data_customer')->value['telpon'];?>
">
<input type=hidden name="CMPHONE" value="<?php echo $_smarty_tpl->getVariable('data_customer')->value['telpon'];?>
">
<input type=hidden name="CCAPHONE" value="<?php echo $_smarty_tpl->getVariable('data_customer')->value['telpon'];?>
">
<input type=hidden name="CADDRESS" value="<?php echo $_smarty_tpl->getVariable('data_customer')->value['alamat'];?>
">
<input type=hidden name="CZIPCODE" value="<?php echo $_smarty_tpl->getVariable('data_customer')->value['kodepos'];?>
">

<input type=hidden name="SADDRESS" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['alamat'];?>
">
<input type=hidden name="SZIPCODE" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['kodepos'];?>
">
<input type=hidden name="SCITY" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['kota'];?>
">
<input type=hidden name="SSTATE" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['kota'];?>
">
<input type=hidden name="SCOUNTRY" value="62">
<input type=hidden name="BIRTHDATE" value="1988-06-16">

<button type="submit" class="btn">Bayar pakai doku</button>
</FORM>                
                </div>
                
                <hr />
                
                <div class="row">
                  <h2 class="page-header">Pembayaran</h2>
                  <form action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/validate_confirm" id="frmconfirm" name="frmconfirm" class="form-horizontal" >
                    <input type="hidden" name="nofak" id="nofak" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['nofak'];?>
" />
                    <input type="hidden" name="bank_tujuan" id="bank_tujuan" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['bank'];?>
" />
                    <div class="form-group">
                      <label for="no_invoice" class="col-sm-2 control-label">No. Invoice</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="no_invoice" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['nofak'];?>
" readonly disabled="disabled">
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="banktujuan" class="col-sm-2 control-label">Rek.tujuan transfer</label>
                      <div class="col-sm-10">
                        <select id="banktujuan" name="banktujuan" class="validate[required] form-control">
                          <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('databank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
                          <option value="<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" <?php if ($_smarty_tpl->getVariable('data_headtrans')->value['bank']==$_smarty_tpl->tpl_vars['data']->value['id']){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['data']->value['nama'];?>
, <?php echo $_smarty_tpl->tpl_vars['data']->value['rekening'];?>
 a/n <?php echo $_smarty_tpl->tpl_vars['data']->value['atas_nama'];?>
</option>
                          <?php }} ?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="tanggal" class="col-sm-2 control-label">Tanggal Bayar/transfer</label>
                      <div class="col-sm-10">
                        <input type="text" name="tanggal" id="tanggal" class="validate[required] form-control datepickers" size="10" placeholder="Format : dd-mm-yyyy" value="<?php if ($_smarty_tpl->getVariable('count_confirm')->value>0){?><?php echo date('d-m-Y',strtotime($_smarty_tpl->getVariable('data_confirm')->value['tanggal']));?>
<?php }?>" />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="bank" class="col-sm-2 control-label">Nama Bank</label>
                      <div class="col-sm-10">
                        <input type="text" class="validate[required] form-control" name="bank" id="bank" value="<?php echo $_smarty_tpl->getVariable('data_confirm')->value['bank'];?>
" placeholder="Cth : BCA, Mandiri, BII, BRI, Danamon, dll." />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="name" class="col-sm-2 control-label">Nama Pemilik Rekening</label>
                      <div class="col-sm-10">
                        <input type="text" class="validate[required] form-control" name="name" id="name" value="<?php echo $_smarty_tpl->getVariable('data_confirm')->value['name'];?>
" />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="no_rekening" class="col-sm-2 control-label">No.Rekening</label>
                      <div class="col-sm-10">
                        <input type="text" class="validate[required] form-control" name="no_rekening" id="no_rekening" value="<?php echo $_smarty_tpl->getVariable('data_confirm')->value['no_rekening'];?>
" />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="total" class="col-sm-2 control-label">Jumlah Bayar/transfer</label>
                      <div class="col-sm-10">
                        <input type="text" class="validate[required] form-control" name="total" id="total" value="<?php echo $_smarty_tpl->getVariable('data_confirm')->value['total'];?>
" />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="keterangan" class="col-sm-2 control-label">Keterangan Pengiriman</label>
                      <div class="col-sm-10">
                        <textarea class="form-control" name="keterangan" id="keterangan"  rows="3" ><?php echo $_smarty_tpl->getVariable('data_confirm')->value['keterangan'];?>
</textarea>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="keterangan" class="col-sm-2 control-label">
                        <span style="padding-top:5px; padding-bottom:20px;"><img width="80" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/libraries/securimage/securimage_show.php?sid=<?php echo md5(uniqid(time()));?>
" style="position:relative; height:28px; top:-1px;" /></span>  
                      </label>
                      <div class="col-sm-10">
                        <input class="validate[required] form-control" type="text" name="txtcaptcha" id="txtcaptcha" value="" placeholder="Captcha" />
                      </div>
                    </div>
                    <?php if ($_smarty_tpl->getVariable('data_headtrans')->value['status']=='prosessing'||$_smarty_tpl->getVariable('data_headtrans')->value['status']=='pending'){?>
                    <?php if ($_smarty_tpl->getVariable('count_confirm')->value>0){?>
                    <strong>Menunggu konfirmasi ..</strong>
                    <?php }else{ ?>
                    <div class="form-group">
                      <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-default" name="simpan" id="simpan">Kirim</button>
                      </div>
                    </div>
                    <?php }?>
                    <?php }?>
                    
                    <span id="loadbar" class="loader" style="display:none;">
                      <img src="images/icon/busy.gif" align="absmiddle" />
                      loading...
                    </span>
                  </form>
                  </div>
                
                <span style="display:none;" id="pesan">Konfirmasi anda telah disimpan. Terima kasih</span>
    </div>
</section>
      <!-- validation engine -->
      <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/jquery-ui-1.9.2.custom/js/jquery-ui-1.9.2.custom.min.js"></script>
      <link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/jquery-ui-1.9.2.custom/css/ui-lightness/jquery-ui-1.9.2.custom.min.css">
      <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/jquery.validationEngine.js"></script>
      <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
      <link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/css/validationEngine.jquery.css">
 
       
      <script type="text/javascript">
     

      $(document).ready(function(){
        initConfirmForm();
        $('.datepickers').datepicker({dateFormat : "dd-mm-yy"});
      }); 
      function initConfirmForm(){
        
        $("#frmconfirm").validationEngine({
          ajaxFormValidation : true,
          ajaxFormValidationMethod : 'POST',
          onBeforeAjaxFormValidation : function(formElm){
            disableThisForm(formElm);
          },
          onAjaxFormComplete : function(status, form, json, options){
            activateThisForm(form);
            //-- tampilkan pesan error nya.
            $.each(json, function(key, value){
              if(value[1] == false){
              toastr["error"](value[2]);
            }
            });
            if(status === true){
              toastr["success"]('Konfirmasi pembayaran anda telah dikirim.');
            // window.location = baseurl;
            }
          }
        });
      }

    
      </script>
  


<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>