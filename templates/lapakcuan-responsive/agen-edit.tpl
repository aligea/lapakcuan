{include file = "templates/{$path_user}/common/header.tpl"}

<div class="container">
  <div class="row">
    <form id="frmregister" class="inline-form" action="{$baseurl}/agen/validate" method="POST">
      <input type="hidden" name="id" value="{$agen.id}" />
        <h2>Daftar Agen</h2><hr>
      <div class="col-md-6">


        <div class="form-group">
          <label for="nama">Nama Toko</label>
          <input name="nama" type="text" value="{$agen.nama}" class="validate[required] form-control" />
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input name="email" id="email" type="text" value="{$agen.username}" class="validate[required, custom[email]] form-control" />
        </div>
        <div class="form-group">
          <label for="telp">Telpon</label>
          <input name="telp" type="text" value="{$agen.telp}" class="validate[required] form-control" />
        </div>
        <div class="form-group">
          <label for="kota">Kota</label>
          <input name="kota" type="text" value="{$agen.kota}" class="validate[required] form-control" />
        </div>
        <div class="form-group">
          <label for="kecamatan">Kecematan</label>
          <select name="kecamatan" class="form-control">
            <option value="">--Pilih Kecematan--</option>
            <option value="1" {if ($agen.kecamatan == 1)} selected="selected" {/if} >Sei Kambing</option>
            <option value="2" {if ($agen.kecamatan == 2)} selected="selected" {/if}>Medan Baru</option>
          </select>
        </div>
        <div class="form-group">
          <label for="kelurahan">Kelurahan</label>
          <select name="kelurahan" class="form-control">
            <option value="">--Pilih Kelurahan--</option>
            <option value="1" {if ($agen.kelurahan == 1)} selected="selected" {/if}>Rambung</option>
            <option value="2" {if ($agen.kelurahan == 2)} selected="selected" {/if}>Padang Hilir</option>
          </select>
        </div>
        <div class="form-group">
          <label for="alamat">Alamat</label>
          <textarea name="alamat" type="text" value="{$agen.alamat}" class="form-control" >{$agen.alamat}</textarea>
        </div>
        <div class="form-group">
          <label for="kodepos">Kode Pos</label>
          <input name="kodepos" type="text" class="form-control" value="{$agen.kodepos}" />
        </div>
        <div class="form-group">
          <button id="simpan" class="btn btn-danger" type="submit">Submit</button>
        </div>

      </div>

      <div class="col-md-6">

        <div class="form-group">
          <label for="nama_rekening">Nama Rekening</label>
          <input name="nama_rekening" type="text" value="{$agen.nama_rekening}" class="form-control" />
        </div>
        <div class="form-group">
          <label for="no_rekening">No Rekening</label>
          <input name="no_rekening" type="text" value="{$agen.no_rekening}" class="form-control" />
        </div>
        

        <div class="form-group">
          <label for="">Password</label>
          <input type="password" class="validate[required, minSize[6]] form-control" value="{$agen.password}" id="password" name="password">
        </div>
        <div class="form-group">
          <label for="">Confirm Password</label>
          <input type="password" class="validate[required,equals[password]] form-control" value="{$agen.password}" id="password2" name="password2">
        </div>


      </div>
    </form>
  </div>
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
  $("#frmregister").validationEngine({
    ajaxFormValidation : true,
  onBeforeAjaxFormValidation : function(formElm){
    disableThisForm(formElm);
  },
  onAjaxFormComplete : function(status, form, json, options){
    activateThisForm(form);
    console.log(json)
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
    url : '{$baseurl}/agen/update', 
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