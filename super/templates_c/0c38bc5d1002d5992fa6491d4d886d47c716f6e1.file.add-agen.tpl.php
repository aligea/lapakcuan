<?php /* Smarty version Smarty-3.0.8, created on 2016-03-15 20:33:20
         compiled from "/home/izywebhost/public_html/demo-lapakcuan/super/modules/agen/add-agen.tpl" */ ?>
<?php /*%%SmartyHeaderCode:66997494656e80f20f2da89-53934087%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0c38bc5d1002d5992fa6491d4d886d47c716f6e1' => 
    array (
      0 => '/home/izywebhost/public_html/demo-lapakcuan/super/modules/agen/add-agen.tpl',
      1 => 1457021298,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '66997494656e80f20f2da89-53934087',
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
                  <input name="nama" type="text" class="validate[required] form-control" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4" for="email">Email</label>
                <div class="col-md-8">
                  <input name="email" id="email" type="text" class="validate[required, custom[email]] form-control" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4" for="telp">Telpon</label>
                <div class="col-md-8">
                  <input name="telp" type="text" class="validate[required] form-control" />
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

            </div>

        </div>
      </div>
      <div class="tab-pane" id="tab-kontak">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-4" for="kota">Kota</label>
                <div class="col-md-8">
                  <input name="kota" type="text" class="validate[required] form-control" />
                </div>
              </div>
              <div class="form-group">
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
              </div>

              <div class="form-group">
                <label class="col-md-4" for="alamat">Alamat</label>
                <div class="col-md-8">
                  <textarea name="alamat" type="text" class="form-control" ></textarea>
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4" for="kodepos">Kode Pos</label>
                <div class="col-md-8">
                  <input name="kodepos" type="text" class="form-control" />
                </div>
              </div>
          </div>
          <div class="col-md-6"></div>
        </div>
      </div>
      <div class="tab-pane" id="tab-lainnya">
        <div class="row">
          <div class="col-md-6">
             <div class="form-group">
                <label class="col-md-4" for="nama_bank">Nama Bank</label>
                <div class="col-md-8">
                  <input name="nama_bank" type="text" class="form-control" />
                </div>
              </div>
             <div class="form-group">
                <label class="col-md-4" for="nama_rekening">Nama Rekening</label>
                <div class="col-md-8">
                  <input name="nama_rekening" type="text" class="form-control" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4" for="no_rekening">No Rekening</label>
                <div class="col-md-8">
                  <input name="no_rekening" type="text" class="form-control" />
                </div>
              </div>
          </div>
          <div class="col-md-6"></div>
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

