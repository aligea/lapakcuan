<?php /* Smarty version Smarty-3.0.8, created on 2016-04-19 15:19:53
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/agen/add-agen.tpl" */ ?>
<?php /*%%SmartyHeaderCode:102725715ea2944b345-72325931%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1c5768472557b779df78092ca018e707a59a8642' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/agen/add-agen.tpl',
      1 => 1460444750,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '102725715ea2944b345-72325931',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Data Agen</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/agen/validate">
   <div class="nav-tabs-custom">  
    <ul class="nav nav-tabs" id="myTab">
      <li class="active"><a href="#tab-utama">Informasi Toko</a></li>
      <li><a href="#tab-kontak">Kontak</a></li>
      <li><a href="#tab-lainnya">Lainnya</a></li>
    </ul>
    
    <div class="tab-content">
      <div class="tab-pane active" id="tab-utama">
        <div class="row">
            <div class="col-md-6">

              <div class="form-group">
                <label class="col-md-4" for="nama">Nama Toko</label>
                <div class="col-md-8">
                  <input name="nama" type="text" id="nama" class="validate[required] form-control" />
                </div>
              </div>
              
              <div class="form-group">
                <label for="deskripsi" class="col-md-4">Deskripsi usaha</label>
                <div class="col-md-8">
                  <textarea class="form-control" id="deskripsi" name="deskripsi"></textarea>
                  <span class="help-block">Max. 200 karakter</span>
                </div>
              </div>
              
              <div class="form-group">
                <label class="col-md-4" for="password">Password</label>
                <div class="col-md-8">
                  <input type="password" class="validate[required, minSize[6]] form-control" id="password" name="password">
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4" for="password2">Confirm Password</label>
                <div class="col-md-8">
                  <input type="password" class="validate[required,equals[password]] form-control" id="password2" name="password2">
                </div>
              </div>

            </div>

            <div class="col-md-6">

              <div class="form-group">
                <label for="status_agen" class="col-md-4 control-label">Status Agen</label>
                <div class="col-md-8">
                  <select id="status_agen" name="status_agen" class="form-control">
                    <option value="0">Tidak Aktif</option>
                    <option value="1">Aktif</option>
                  </select>
                </div>
              </div>     

              <div class="form-group">
                <label class="col-md-4 control-label" for="gambar">Gambar Toko</label>
                <div class="col-md-8">

                  <div class="input-group">
                    <input type="text" class="favico form-control validate[]" id="gambar" placeholder="url gambar" name="gambar" onchange="document.getElementById('view-gambar').src = this.value;">
                    <span class="input-group-btn">
                      <a href="javascript:browseImage('gambar');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                    </span>
                  </div>
                  <img id="view-gambar" class="img-responsive img-thumbnail thumbnail"  style="width:113px;height:113px;" />
                </div>
              </div>

              <div class="form-group">
                <label class="col-md-4 control-label" for="status_agen">Status Agen</label>
                <div class="col-md-8">
                  <select name="status_agen" class="form-control">
                    <option value="pending">Pending</option>
                    <option value="approve">Approve</option>
                    <option value="reject">Reject</option>
                  </select>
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
                  <input name="email" id="email" id="email" type="text" class="validate[required, custom[email]] form-control" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4" for="telp">Telpon</label>
                <div class="col-md-8">
                  <input name="telp" type="text" id="telp" class="validate[required] form-control" />
                </div>
              </div>

              <div class="form-group">
                <label class="col-md-4" for="kota">Kota</label>
                <div class="col-md-8">
                  <input name="kota" type="text" id="kota" class="validate[required] form-control" />
                </div>
              </div>
              <!-- <div class="form-group">
                <label class="col-md-4" for="kecamatan">Kecematan</label>
                <div class="col-md-8">
                  <select name="kecamatan" class="form-control">
                    <option value="">--Pilih Kecematan--</option>
                    <option value="1">Sei Kambing</option>
                    <option value="2">Medan Baru</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4" for="kelurahan">Kelurahan</label>
                <div class="col-md-8">
                  <select name="kelurahan" class="form-control">
                    <option value="">--Pilih Kelurahan--</option>
                    <option value="1">Rambung</option>
                    <option value="2">Padang Hilir</option>
                  </select>
                </div>
              </div> -->


              <div class="form-group">
                <label class="col-md-4" for="alamat">Alamat</label>
                <div class="col-md-8">
                  <textarea name="alamat" id="alamat" type="text" class="form-control" ></textarea>
                </div>
              </div>
          </div>
          <div class="col-md-6">


            <div class="form-group">
              <label class="col-md-4 control-label" for="kodepos">Kode Pos</label>
              <div class="col-md-8">
                <input name="kodepos" type="text" id="kodepos" class="form-control" />
              </div>
            </div>

            <div class="form-group">
                <label class="col-md-4 control-label" for="ktp">KTP</label>
                <div class="col-md-8">

                  <div class="input-group">
                    <input type="text" class="favico form-control validate[]" id="ktp" placeholder="url ktp" name="ktp" onchange="document.getElementById('view-ktp').src = this.value;">
                    <span class="input-group-btn">
                      <a href="javascript:browseImage('ktp');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                    </span>
                  </div>
                  <img id="view-ktp" class="img-responsive img-thumbnail thumbnail"  style="width:113px;height:113px;" />
                </div>

            </div>

          </div>
        </div>
      </div>
      <div class="tab-pane" id="tab-lainnya">
        <div class="row">
          <div class="col-md-6">

              <div class="form-group">
                <label class="col-md-4" for="bank_master">Nama Bank</label>
                <div class="col-md-8">
                  <select name="bank_master" id="bank_master" class="form-control">
                      <option value="">-Pilih Bank-</option>
                    <?php  $_smarty_tpl->tpl_vars['bank'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('databank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['bank']->key => $_smarty_tpl->tpl_vars['bank']->value){
?>
                      <option value="<?php echo $_smarty_tpl->tpl_vars['bank']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['bank']->value['nama'];?>
</option>
                    <?php }} ?>
                  </select>
                </div>
              </div>

             <div class="form-group">
                <label class="col-md-4" for="nama_rekening">Nama Rekening</label>
                <div class="col-md-8">
                  <input name="nama_rekening" id="nama_rekening" type="text" class="form-control" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4" for="no_rekening">No Rekening</label>
                <div class="col-md-8">
                  <input name="no_rekening" id="no_rekening" type="text" class="form-control" />
                </div>
              </div>
              

          </div>
          <div class="col-md-6">

            <div class="form-group">
                <label class="col-md-4" for="gambar_rekening">Gambar Rekening</label>
                <div class="col-md-8">

                  <div class="input-group">
                    <input type="text" class="favico form-control validate[]" id="gambar_rekening" placeholder="url gambar rekening" name="gambar_rekening" onchange="document.getElementById('view-gambar_rekening').src = this.value;">
                    <span class="input-group-btn">
                      <a href="javascript:browseImage('gambar_rekening');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                    </span>
                  </div>
                  <img id="view-gambar_rekening" class="img-responsive img-thumbnail thumbnail"  style="width:113px;height:113px;" />
                </div>
            </div>
            
          
          </div>
        </div>
      </div>
    </div>
   </div>

   <div class="box-footer" align="right">
    <div class="form-group">
      <div class="controls">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/agen', 'Data Kategori Produk')" title="View Data"><i class="fa fa-list"></i></button>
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
    validateNonVisibleFields: true,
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
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/agen/query-insert',	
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
		$("#view-ktp").removeAttr('src');
    $("#view-gambar").removeAttr('src');
    $("#gambar_rekening").removeAttr('src');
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

