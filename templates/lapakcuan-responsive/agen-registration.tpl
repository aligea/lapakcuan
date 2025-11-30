{include file = "templates/{$path_user}/common/header.tpl"}

<!-- validation engine -->
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/jquery.validationEngine.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
<link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/plugins/validation/css/validationEngine.jquery.css">

<div class="container">
  <div class="row">
    <form id="frmregister" enctype="multipart/form-data" class="inline-form" action="{$baseurl}/agen/validate" method="POST">
        <h2>Daftar Agen</h2><hr>
      <div class="col-md-6">


        <div class="form-group">
          <label for="nama">Nama Toko</label>
          <input name="nama" type="text" id="nama" class="validate[required] form-control" />
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input name="email" id="email" type="text" class="validate[required, custom[email]] form-control" />
        </div>
        <div class="form-group">
          <label for="telp">Telpon</label>
          <input name="telp" type="text" id="telp" class="validate[required] form-control" />
        </div>
        <div class="form-group">
          <label for="kota">Kota</label>
          <input name="kota" type="text" id="kota" class="validate[required] form-control" />
        </div>
        <div class="form-group">
          <label for="alamat">Alamat</label>
          <textarea name="alamat" type="text" id="alamat" class="form-control" ></textarea>
        </div>
        <!--<div class="form-group">
          <label for="kecamatan">Kecamatan</label>
          <select name="kecamatan" class="form-control">
            <option value="">--Pilih Kecematan--</option>
            <option value="1">Sei Kambing</option>
            <option value="2">Medan Baru</option>
          </select>
        </div>
        <div class="form-group">
          <label for="kelurahan">Kelurahan</label>
          <select name="kelurahan" class="form-control">
            <option value="">--Pilih Kelurahan--</option>
            <option value="1">Rambung</option>
            <option value="2">Padang Hilir</option>
          </select>
        </div>-->
		

      </div>

      <div class="col-md-6">
		
        <div class="form-group">
          <label for="kodepos">Kode Pos</label>
          <input name="kodepos" type="text" id="kode_pos" class="form-control" />
        </div>

        <div class="form-group">
          <label for="bank_master">Nama Bank</label>
          <select name="bank_master" id="bank_master" class="validate[required] form-control">
              <option value="">-Pilih Bank-</option>
            {foreach from=$databank item=bank}
              <option value="{$bank.id}">{$bank.nama}</option>
            {/foreach}
          </select> 
        </div>

        <div class="form-group">
          <label for="nama_rekening">Nama Rekening</label>
          <input name="nama_rekening" id="nama_rekening" type="text" class="validate[required] form-control" />
        </div>
        <div class="form-group">
          <label for="no_rekening">No Rekening</label>
          <input name="no_rekening" id="no_rekening" type="text" class="validate[required] form-control" />
        </div>
        
        <div class="form-group">
          <label class="file" for="myfile">Upload Rekening</label>
          <input type="file" id="myfile2" class="file" class="validate[required]" name="myfile" accept=".jpg,.jpeg,.bmp,.gif,.png" >
          <input type="hidden" name="rekening" id="rekening" class="validate[required]">
          <span class="file-custom"></span>
        </div>
        
        <div class="form-group">
          <label class="file" for="myfile">Upload KTP</label>
          <input type="file" id="myfile" class="file" class="validate[]" name="myfile" accept=".jpg,.jpeg,.bmp,.gif,.png" >
          <input type="hidden" name="ktp" id="ktp">
          <span class="file-custom"></span>
        </div>
        <!--<div class="form-group">
          <label for="">Password</label>
          <input type="password" class="validate[required, minSize[6]] form-control" id="password" name="password">
        </div>
        <div class="form-group">
          <label for="">Confirm Password</label>
          <input type="password" class="validate[required,equals[password]] form-control" id="password2" name="password2">
        </div>-->
      </div>
  </div>
  <div class="row">
  	<div class="col-md-12">
    	<div class="form-group" align="right">
          <button id="simpan" class="btn btn-danger" type="submit">Submit</button>
        </div>
    </div>
  </div>
  </form>
</div>

<div class="bgmerahtua" id="benefit_wrapper">
  <div class="container" >
      <div class="row">
        <div class="col-md-2 col-sm-4 col-xs-6">
          <img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-1.png" alt="Benefit">
            <h4>Jaminan 100% Aman</h4>
            <p>Payment system {$setting.nama} menjamin keamanan uang Anda dalam bertransaksi.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6">
          <img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-2.png" alt="Benefit">
            <h4>Kemudahan Pembayaran</h4>
            <p>{$setting.nama} menyediakan berbagai metode pembayaran untuk bertransaksi.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6">
          <img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-3.png" alt="Benefit">
            <h4>Customer Support yang Responsif</h4>
            <p>CS {$setting.nama} siap membantu Anda di Hubungi Bukalapak dan call center {$setting.telpon} selama 24 jam.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6">
          <img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-4.png" alt="Benefit">
            <h4>Berbagai Jasa Pengiriman</h4>
            <p>{$setting.nama} menyediakan berbagai pilihan jasa pengiriman dengan jangkauan nasional.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6">
          <img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-5.png" alt="Benefit">
            <h4>Manfaat untuk Mitra</h4>
            <p>Dapatkan <a href="{$baseurl}/page/manfaat-mitra.html">keuntungan</a> seperti akses ke komunitas Bukalapak serta tips dan trik berjualan online </p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6">
          <img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-6.png" alt="Benefit">
            <h4>Kemudahan Akses Mobile</h4>
            <p>Desain website yang responsive sehingga compatible dengan semua device layar. Nikmati kemudahan jual beli dari gadget Anda.</p>
        </div>
      </div>
  </div>  
</div>


<footer class="bgmerahmuda" id="footer">
    <div class="container">
      <div class="row">
        <div class="col-xs-6">Copyright &copy; {date('Y')} {$setting.nama}. All rights reserved.</div>
        <div class="col-xs-6">Powered  by <span><a target="_blank" href="http://izywebstore.com">IzywebStore.com</a></span></div>
      </div>
    </div>
</footer>

{$allsettings.script_body}

<script type="text/javascript">
$(document).ready(function(){
  $('#myfile').change(handleFileSelect);
  $('#myfile2').change(handleFileSelect_rekening);
  $("#frmregister").validationEngine({
    ajaxFormValidation : true,
  onBeforeAjaxFormValidation : function(formElm){
    disableThisForm(formElm);
  },
  onAjaxFormComplete : function(status, form, json, options){
    activateThisForm(form);
    console.log(json)
    if(status === true){
      //$("#frmregister").attr('action','{$baseurl}/agen/registration');
	  //$("#frmregister").submit(); 
	  submitForm(form);
	  //this.form.submit();
    }
  }
  });
});

function handleFileSelect(event) {
  var selectedFile = event.target.files[0];
  //console.log(selectedFile);
  if(selectedFile.type == ''){
  	//$('#inputform')[0].reset();
    alert('File harus ber ekstensi file gambar');
	return false;
  }
  
	var formData = new FormData();
  formData.append("myfile", selectedFile);
	
	$.ajax({
	  url: "{$baseurl}/agen/uploadFile/ktp",
	  type: "POST",
	  data: formData,
	  processData: false,  // tell jQuery not to process the data
	  contentType: false,   // tell jQuery not to set contentType
	  beforeSend : function(){
	    $('#loader-upload').show();
	  },
	  complete: function(){
	    $('#loader-upload').hide();
	  },
	  success: function(response){
        var result = $.trim(response);
        if(response != 'gagal'){
          $("#ktp").val(response);
        }else{
          toastr["error"]('file gagal di upload');
        }
    }
	});
}

function handleFileSelect_rekening(event) {
  var selectedFile = event.target.files[0];
  //console.log(selectedFile);
  if(selectedFile.type == ''){
  	//$('#inputform')[0].reset();
    alert('File harus ber ekstensi file gambar');
	return false;
  }
  
	var formData = new FormData();
  formData.append("myfile", selectedFile);
	
	$.ajax({
	  url: "{$baseurl}/agen/uploadFile/rekening",
	  type: "POST",
	  data: formData,
	  processData: false,  // tell jQuery not to process the data
	  contentType: false,   // tell jQuery not to set contentType
	  beforeSend : function(){
	    $('#loader-upload').show();
	  },
	  complete: function(){
	    $('#loader-upload').hide();
	  },
	  success: function(response){
        var result = $.trim(response);
        if(response != 'gagal'){
          $("#rekening").val(response);
        }else{
          toastr["error"]('file gagal di upload');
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
    url : '{$baseurl}/agen/registration', 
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



</body>
</html>