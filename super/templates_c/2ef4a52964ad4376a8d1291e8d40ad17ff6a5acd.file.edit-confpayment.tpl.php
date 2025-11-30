<?php /* Smarty version Smarty-3.0.8, created on 2016-03-11 17:54:33
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/confpayment/edit-confpayment.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2752056e2a3e9caf0f8-80664189%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2ef4a52964ad4376a8d1291e8d40ad17ff6a5acd' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/confpayment/edit-confpayment.tpl',
      1 => 1451360127,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2752056e2a3e9caf0f8-80664189',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Payment Confirm</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment/validate">
  <input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <input type="hidden" id="hidden_nofak"  value="<?php echo $_smarty_tpl->getVariable('data')->value['inv_no'];?>
" name="nofak" />
  <div class="row">
    <div class="col-md-6">

     <div class="form-group">
        <label for="nofak" class="col-md-4 control-label">No Faktur</label>
        <div class="col-md-8">
          <input type="text" id="nofak"  value="<?php echo $_smarty_tpl->getVariable('data')->value['inv_no'];?>
" name="nofak" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label for="bank_tujuan" class="col-md-4 control-label">Rek.tujuan transfer</label>
        <div class="col-md-8">
          <select id="bank_tujuan" name="bank_tujuan" class="form-control validate[required]">
             <?php  $_smarty_tpl->tpl_vars['data_bank'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('databank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data_bank']->key => $_smarty_tpl->tpl_vars['data_bank']->value){
?>
              <option value="<?php echo $_smarty_tpl->tpl_vars['data_bank']->value['id'];?>
"  <?php if ($_smarty_tpl->getVariable('data')->value['bank_tujuan']==$_smarty_tpl->tpl_vars['data_bank']->value['id']){?> selected="selected" <?php }?> ><?php echo $_smarty_tpl->tpl_vars['data_bank']->value['nama'];?>
, <?php echo $_smarty_tpl->tpl_vars['data_bank']->value['rekening'];?>
 a/n <?php echo $_smarty_tpl->tpl_vars['data_bank']->value['atas_nama'];?>
</option>
             <?php }} ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="email" class="col-md-4 control-label">Username</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" name="email"  value="<?php echo $_smarty_tpl->getVariable('data')->value['email'];?>
" id="email" disabled>
        </div>
      </div>

      <div class="form-group">
        <label for="tanggal" class="col-md-4 control-label">Tanggal Bayar/transfer</label>
        <div class="col-md-8">
          <input type="text" id="tanggal" name="tanggal" value="<?php echo $_smarty_tpl->getVariable('data')->value['tanggal'];?>
"  placeholder="Format : dd-mm-yyyy" class="form-control validate[] datepickers" />
        </div>
      </div>
      
      <div class="form-group">
        <label for="bank" class="col-md-4 control-label">Nama Bank</label>
        <div class="col-md-8">
          <input type="text" class="form-control validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['bank'];?>
" name="bank" id="bank" placeholder="Cth : BCA, Mandiri, BII, BRI, Danamon, dll." />
        </div>
      </div>

      
      <div class="form-group">
        <label for="name" class="col-md-4 control-label">Nama Pemilik Rekening</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['name'];?>
" name="name" id="name" />
        </div>
      </div>

      
      <div class="form-group">
        <label for="no_rekening" class="col-md-4 control-label">No. Rekening</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['no_rekening'];?>
" name="no_rekening" id="no_rekening"/>
        </div>
      </div>

    </div>

    <div class="col-md-6">

      <div class="form-group">
        <label for="total" class="col-md-4 control-label">Jumlah Bayar / Transfer</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['total'];?>
" name="total" id="total"/>
        </div>
      </div>

      <div class="form-group">
        <label for="keterangan" class="col-md-4 control-label">Keterangan Pengiriman</label>
        <div class="col-md-8">
          <textarea class="form-control" name="keterangan" id="keterangan"  rows="3" ><?php echo $_smarty_tpl->getVariable('data')->value['keterangan'];?>
</textarea>
        </div>
      </div>

      <div class="form-group">
        <label for="status" class="col-md-4 control-label">Status</label>
        <div class="col-md-8">
          <select id="status" name="status" class="form-control validate[required]">
            <option value="0" <?php if ($_smarty_tpl->getVariable('data')->value['status']==0){?> selected="selected" <?php }?> >Belum dikonfirmasi</option>
            <option value="1" <?php if ($_smarty_tpl->getVariable('data')->value['status']==1){?> selected="selected" <?php }?> >Terkonfirmasi</option>
            <option value="2" <?php if ($_smarty_tpl->getVariable('data')->value['status']==2){?> selected="selected" <?php }?> >Ditolak</option>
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
/confpayment/query-update',	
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
		//$(formElm)[0].reset();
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

