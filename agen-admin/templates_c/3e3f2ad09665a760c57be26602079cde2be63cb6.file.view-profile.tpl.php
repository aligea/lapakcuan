<?php /* Smarty version Smarty-3.0.8, created on 2016-04-12 14:39:17
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\agen-admin/modules/profile/view-profile.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10186570ca625e0ee62-32444985%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3e3f2ad09665a760c57be26602079cde2be63cb6' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\agen-admin/modules/profile/view-profile.tpl',
      1 => 1460446755,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '10186570ca625e0ee62-32444985',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
   <div class="page-header">
     <h3>EDIT PROFILE</h3>
   </div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/user/validate">
  <input type="hidden" name="id" id="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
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
                  <input name="nama" type="text" id="nama" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" class="validate[required] form-control" />
                </div>
              </div>

              <div class="form-group">
                <label for="nama" class="col-md-4">Deskripsi usaha</label>
                <div class="col-md-8">
                  <textarea class="form-control" id="deskripsi" name="deskripsi"><?php echo $_smarty_tpl->getVariable('data')->value['deskripsi'];?>
</textarea>
                  <span class="help-block">Max. 200 karakter</span>
                </div>
              </div>
              
              <div class="form-group">
                <label class="col-md-4" for="">Password</label>
                <div class="col-md-8">
                  <input type="password" class="validate[required, minSize[6]] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
" id="password" name="password">
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4" for="">Confirm Password</label>
                <div class="col-md-8">
                  <input type="password" class="validate[required,equals[password]] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
" id="password2" name="password2">
                </div>
              </div>

            </div>

            <div class="col-md-6">

              <div class="form-group">
                <label class="col-md-4 control-label" for="gambar">Gambar Toko</label>
                <div class="col-md-8">

                  <div class="input-group">
                    <input type="text" class="favico form-control validate[]" id="gambar" placeholder="url gambar" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['gambar']);?>
" name="gambar" onchange="document.getElementById('view-gambar').src = this.value;">
                    <span class="input-group-btn">
                      <a href="javascript:browseImage('gambar');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                    </span>
                  </div>
                  <img id="view-gambar" class="img-responsive img-thumbnail thumbnail" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['gambar']);?>
"  style="width:113px;height:113px;" />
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
" class="validate[required] form-control" />
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="kota">Kota</label>
              <div class="col-md-8">
                <input name="kota" type="text" id="kota" value="<?php echo $_smarty_tpl->getVariable('data')->value['kota'];?>
" class="validate[required] form-control" />
              </div>
            </div>
            
            <div class="form-group">
              <label class="col-md-4" for="alamat">Alamat</label>
              <div class="col-md-8">
                <textarea name="alamat" id="alamat" type="text" class="form-control" ><?php echo $_smarty_tpl->getVariable('data')->value['alamat'];?>
</textarea>
              </div>
            </div>

          </div>
          <div class="col-md-6">

              <div class="form-group">
                <label class="col-md-4 control-label" for="kodepos">Kode Pos</label>
                <div class="col-md-8">
                  <input name="kodepos" type="text" id="kodepos" class="form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['kodepos'];?>
" />
                </div>
              </div>

              <div class="form-group">
                <label class="col-md-4 control-label" for="ktp">KTP</label>
                <div class="col-md-8">

                  <div class="input-group">
                    <input type="text" class="favico form-control validate[]" id="ktp" placeholder="url ktp" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['ktp']);?>
" name="ktp" onchange="document.getElementById('view-ktp').src = this.value;">
                    <span class="input-group-btn">
                      <a href="javascript:browseImage('ktp');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                    </span>
                  </div>
                  <img id="view-ktp" class="img-responsive img-thumbnail thumbnail" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['ktp']);?>
"  style="width:113px;height:113px;" />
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
                  <select name="bank_master" id="bank_master" class="validate[required] form-control">
                      <option value="">-Pilih Bank-</option>
                    <?php  $_smarty_tpl->tpl_vars['bank'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('masterbank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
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
                <input name="nama_rekening" type="text" id="nama_rekening" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama_rekening'];?>
" class="validate[required] form-control" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-4" for="no_rekening">No Rekening</label>
              <div class="col-md-8">
                <input name="no_rekening" type="text" id="no_rekening" value="<?php echo $_smarty_tpl->getVariable('data')->value['no_rekening'];?>
" class="validate[required] form-control" />
              </div>
            </div>

          </div>
          <div class="col-md-6">
          
            <div class="form-group">
              <label class="col-md-4 control-label" for="gambar_rekening">Gambar Rekening</label>
              <div class="col-md-8">

                <div class="input-group">
                  <input type="text" class="favico form-control validate[]" id="gambar_rekening" placeholder="url gambar rekening" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['gambar_rekening']);?>
" name="gambar_rekening" onchange="document.getElementById('view-gambar_rekening').src = this.value;">
                  <span class="input-group-btn">
                    <a href="javascript:browseImage('gambar_rekening');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                  </span>
                </div>
                <img id="view-gambar_rekening" class="img-responsive img-thumbnail thumbnail" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['gambar_rekening']);?>
"  style="width:113px;height:113px;" />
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
  $('#myfile').change(handleFileSelect);
  $('#myfile').hide();
});
function showUploader(){
	$('#myfile').show();
	$('#preview_wrapper-1').hide();
}
function handleFileSelect(event) {
  var selectedFile = event.target.files[0];
  var formElm = $('#inputform');

  if(selectedFile.type != 'image/jpeg' && selectedFile.type != 'image/png'){
  	$('#inputform')[0].reset();
    alert('File harus berektensi gambar .jpg atau .png');
	return false;
  }
  	var showImage = function(image){
		$('#myfile').hide();
		$('#preview_wrapper-1').show();
		$('#preview_wrapper-1 img').remove();
		$('#gambar').val(image);
		$('#preview_wrapper-1').append('<img src="'+image+'" class="img-responsive">');
	}
	var formData = new FormData();
	formData.append("file", selectedFile);
	
	$.ajax({
	  url: "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/uploadimage",
	  type: "POST",
	  data: formData,
	  processData: false,  // tell jQuery not to process the data
	  contentType: false,   // tell jQuery not to set contentType
	  beforeSend : function(){
	    disableThisForm(formElm);
	  },
	  complete: function(){
	    activateThisForm(formElm);
	  },
	  success: function(response){
	  	var result = $.parseJSON(response);
		if(result.status == 'OK'){
		  showImage(result.response);
		}else{
		  toastr["error"](result.response);
		}
	  }
	});
}

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/profile/query-update',	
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

