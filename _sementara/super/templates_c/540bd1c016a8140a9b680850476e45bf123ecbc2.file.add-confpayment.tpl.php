<?php /* Smarty version Smarty-3.0.8, created on 2016-03-11 18:01:26
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/confpayment/add-confpayment.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1794656e2a586a39787-05711391%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '540bd1c016a8140a9b680850476e45bf123ecbc2' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/confpayment/add-confpayment.tpl',
      1 => 1451283761,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1794656e2a586a39787-05711391',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Payment Confirm</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment/validate">
  <div class="row">
    <div class="col-md-6">

     <div class="form-group">
        <label for="nofak" class="col-md-4 control-label">No Faktur</label>
        <div class="col-md-8">
          <input type="text" id="nofak" name="nofak" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label for="bank_tujuan" class="col-md-4 control-label">Rek.tujuan transfer</label>
        <div class="col-md-8">
          <select id="bank_tujuan" name="bank_tujuan" class="form-control validate[required]">
            <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('databank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['nama'];?>
, <?php echo $_smarty_tpl->tpl_vars['data']->value['rekening'];?>
 a/n <?php echo $_smarty_tpl->tpl_vars['data']->value['atas_nama'];?>
</option>
            <?php }} ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="tanggal" class="col-md-4 control-label">Tanggal Bayar/transfer</label>
        <div class="col-md-8">
          <input type="text" id="tanggal" name="tanggal"  placeholder="Format : dd-mm-yyyy" class="form-control validate[] datepickers" />
        </div>
      </div>
      
      <div class="form-group">
        <label for="bank" class="col-md-4 control-label">Nama Bank</label>
        <div class="col-md-8">
          <input type="text" class="form-control validate[required] form-control" name="bank" id="bank" placeholder="Cth : BCA, Mandiri, BII, BRI, Danamon, dll." />
        </div>
      </div>

      
      <div class="form-group">
        <label for="name" class="col-md-4 control-label">Nama Pemilik Rekening</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" name="name" id="name" />
        </div>
      </div>

      
      <div class="form-group">
        <label for="no_rekening" class="col-md-4 control-label">No. Rekening</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" name="no_rekening" id="no_rekening"/>
        </div>
      </div>

    </div>

    <div class="col-md-6">

      <div class="form-group">
        <label for="total" class="col-md-4 control-label">Jumlah Bayar / Transfer</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" name="total" id="total"/>
        </div>
      </div>

      <div class="form-group">
        <label for="keterangan" class="col-md-4 control-label">Keterangan Pengiriman</label>
        <div class="col-md-8">
          <textarea class="form-control" name="keterangan" id="keterangan"  rows="3" ></textarea>
        </div>
      </div>

      <div class="form-group">
        <label for="status" class="col-md-4 control-label">Status</label>
        <div class="col-md-8">
          <select id="status" name="status" class="form-control validate[required]">
            <option value="0">Belum dikonfirmasi</option>
            <option value="1">Terkonfirmasi</option>
            <option value="2">Ditolak</option>
          </select>
        </div>
      </div>

    </div>


  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment', 'Data Payment Confirmation')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
</form>

<script>
$(document).ready(function(){
  
  $('.datepickers').datepicker({dateFormat : "dd-mm-yy"});
  
  $("#inputform").validationEngine({
    ajaxFormValidation : true,
	onBeforeAjaxFormValidation : function(formElm){
	  disableThisForm(formElm);
	},
	onAjaxFormComplete : function(status, form, json, options){
	  activateThisForm(form);
	  if(status === true){
	    submitForm(form);
	  }
	}
  });
  //$('#berat').number(true, 2);
  //$('#disc').number(true, 2);
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment/query-insert',	
    type:'POST',
	data : $(formElm).serialize(),
	beforeSend : function(){
	  disableThisForm(formElm);
	},
	complete : function(){
	  activateThisForm(formElm);
	},
	error : function(response){
	  toastr["error"](response.statusText);
	},
	success: function(response){
	  var result = $.trim(response);
	  if(result == 'berhasil'){
	    toastr["success"]("Berhasil disimpan.");
		$(formElm)[0].reset();
	  }else{
	  	toastr["error"](response);
	  }
	}
  });
}
function disableThisForm(formElm){
	var btnsave = $(formElm).find("[type=submit]");
	btnsave.attr('disabled', 'disabled');
	$('#loader-form').show();
}
function activateThisForm(formElm){
	var btnsave = $(formElm).find("[type=submit]");
	btnsave.removeAttr('disabled', 'disabled');
	$('#loader-form').hide();
}
</script>

