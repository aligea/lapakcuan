<?php /* Smarty version Smarty-3.0.8, created on 2016-04-16 12:48:51
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/agen/approval-agen.tpl" */ ?>
<?php /*%%SmartyHeaderCode:134245711d243e69dd2-70582907%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cc63fa5c743a8d028a5c59a06bc2ba14110d589c' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/agen/approval-agen.tpl',
      1 => 1460785702,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '134245711d243e69dd2-70582907',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" onsubmit="submitForm_popup()">
  <input type="hidden" name="status" id="status_approval" value="">
  <input type="hidden" name="id" id="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
   <div class="nav-tabs-custom">  
    <ul class="nav nav-tabs" id="myTab">
      <li class="active"><a href="#tab-utama">Informasi Toko</a></li>
      <li><a href="#tab-kontak">Kontak</a></li>
    </ul>
    
    <div class="tab-content">
      <div class="tab-pane active" id="tab-utama">
        <div class="row">
            <div class="col-md-6">

              <div class="form-group">
                <label class="col-md-4" for="nama">Nama Toko</label>
                <div class="col-md-8">
                  <input name="nama" type="text" id="nama" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" class="validate[required] form-control" disabled/>
                </div>
              </div>

              <div class="form-group">
                <label for="nama" class="col-md-4">Deskripsi usaha</label>
                <div class="col-md-8">
                  <textarea class="form-control" id="deskripsi" name="deskripsi" disabled><?php echo $_smarty_tpl->getVariable('data')->value['deskripsi'];?>
</textarea>
                  <span class="help-block">Max. 200 karakter</span>
                </div>
              </div>
              
              <div class="form-group">
                <label class="col-md-4" for="">Set Password</label>
                <div class="col-md-8">
                  <input type="text" class="validate[minSize[6]] form-control" value="<?php if (($_smarty_tpl->getVariable('data')->value['password']!='')){?><?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
<?php }else{ ?>123456<?php }?>" id="password" name="password">
                  <span class="help-block">Min. 6 karakter</span>
                </div>
              </div>

            </div>

            <div class="col-md-6">

              <div class="form-group">
                <label class="col-md-4" for="bank_master">Nama Bank</label>
                <div class="col-md-8">
                  <select name="bank_master" id="bank_master" class="validate[required] form-control" disabled>
                      <option value="">-Pilih Bank-</option>
                    <?php  $_smarty_tpl->tpl_vars['bank'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('databank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['bank']->key => $_smarty_tpl->tpl_vars['bank']->value){
?>
                      <option <?php if ($_smarty_tpl->getVariable('data')->value['bankmaster_id']==$_smarty_tpl->tpl_vars['bank']->value['id']){?>  selected="selected" <?php }?> value="<?php echo $_smarty_tpl->tpl_vars['bank']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['bank']->value['nama'];?>
</option>
                    <?php }} ?>
                  </select>
                </div>
              </div>

               <div class="form-group">
                <label class="col-md-4" for="nama_rekening">Nama Rekening</label>
                <div class="col-md-8">
                  <input name="nama_rekening" type="text" id="nama_rekening" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama_rekening'];?>
" class="validate[required] form-control" disabled/>
                </div>
              </div>

              <div class="form-group">
                <label class="col-md-4" for="no_rekening">No Rekening</label>
                <div class="col-md-8">
                  <input name="no_rekening" type="text" id="no_rekening" value="<?php echo $_smarty_tpl->getVariable('data')->value['no_rekening'];?>
" class="validate[required] form-control" disabled/>
                </div>
              </div>

              <div class="form-group">
                <label class="col-md-4 control-label" for="gambar_rekening">Gambar Rekening</label>
                <div class="col-md-8">
                  <img id="view-gambar_rekening" class="img-responsive img-thumbnail thumbnail" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['gambar_rekening']);?>
" />
                </div>
              </div>

            </div>

        </div>
      </div>
      <div class="tab-pane" id="tab-kontak">
        <div class="row">
          <div class="col-md-6">

            <div class="form-group">
              <label class="col-md-4" for="email">Email</label>
              <div class="col-md-8">
                <input name="email" id="email" type="text" value="<?php echo $_smarty_tpl->getVariable('data')->value['username'];?>
" class="validate[required, custom[email]] form-control" disabled="disabled" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-4" for="telp">Telpon</label>
              <div class="col-md-8">
                <input name="telp" type="text" id="telp" value="<?php echo $_smarty_tpl->getVariable('data')->value['telp'];?>
" class="validate[required] form-control" disabled/>
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="kota">Kota</label>
              <div class="col-md-8">
                <input name="kota" type="text" id="kota" value="<?php echo $_smarty_tpl->getVariable('data')->value['kota'];?>
" class="validate[required] form-control" disabled/>
              </div>
            </div>
            
            <div class="form-group">
              <label class="col-md-4" for="alamat">Alamat</label>
              <div class="col-md-8">
                <textarea name="alamat" id="alamat" type="text" class="form-control" disabled><?php echo $_smarty_tpl->getVariable('data')->value['alamat'];?>
</textarea>
              </div>
            </div>

          </div>
          <div class="col-md-6">


              <div class="form-group">
                <label class="col-md-4 control-label" for="kodepos">Kode Pos</label>
                <div class="col-md-8">
                  <input name="kodepos" type="text" id="kodepos" class="form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['kodepos'];?>
" disabled/>
                </div>
              </div>

              <div class="form-group">
                <label class="col-md-4 control-label" for="ktp">KTP</label>
                <div class="col-md-8">
                  <img id="view-ktp" class="img-responsive img-thumbnail thumbnail" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['ktp']);?>
"  style="width:100%;height:100%" />
                </div>
              </div>

          </div>
        </div>
      </div>
    </div>
   </div>

    <div class="row">
      <div class="col-md-12">
        <div class="box-footer" align="center">
            <button type="submit" class="btn btn-primary" onclick="approve_agen();">Proses</button>
            <button type="submit" class="btn btn-danger" onclick="reject_agen();">Reject</button>
        </div>
      </div>
    </div>
  
</form>

<script>
  $('#myTab a').click(function(e) {
  e.preventDefault();
  $(this).tab('show');
  });
</script>


<script>
$(document).ready(function(){
  $("#inputform").validationEngine({
    ajaxFormValidation : true,
  onBeforeAjaxFormValidation : function(formElm){
    disableThisForm(formElm);
  },
  onAjaxFormComplete : function(status, form, json, options){
    activateThisForm(form);
    if(status === true){
      // submitForm_popup(form);
    }
  }
  });
});

function submitForm_popup(){
  var formElm = $('#inputform');
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/agen/approval', 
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
      //pesan di pop up
      var username = $("#email").val();
      var status = $("#status_approval").val();
      toastr["success"]("berhasil "+status+" untuk Approval user "+username );

    }else{
      toastr["error"](response);
    }
    $("#modal").modal("hide");
    izydata(0);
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

function approve_agen(){
  var konfirm = confirm('Setujui transaksi ini ?');
  var formElm = $('#inputform');
  if(konfirm){
    disableThisForm(formElm)
    $('#status_approval').val('approve');
    // formElm.submit();
  }
}
function reject_agen(){
  var konfirm = confirm('Batalkan transaksi ini ?');
  var formElm = $('#inputform');
  if(konfirm){
    disableThisForm(formElm)
    $('#status_approval').val('reject');
    
    // formElm.submit();
  }
}

</script>
