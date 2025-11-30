<!DOCTYPE html>
<html lang="id" xml:lang="en" prefix="og: http://ogp.me/ns#" xmlns:og="http://ogp.me/ns#" xmlns:fb="http://www.facebook.com/2008/fbml">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

<meta name="description" content="{$meta_description}" />
<meta name="keywords" content="{$meta_keyword}" />
<meta name="author" content="izywebstore">

<meta property="og:type" content="{$og.type}" />
<meta property="og:title" content="{$og.title}" />
<meta property="og:url" content="{$og.url}" />
<meta property="og:image" content="{$og.image}" />
<meta property="og:description" content="{$og.description}" />
<meta property="og:site_name" content="{$og.site_name}" />

<title>{$meta_title}</title>
<link href="{$baseurl}/templates/{$path_user}/assets/bootstrap-3.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
<!--<link href="{$baseurl}/templates/{$path_user}/assets/font-awesome-4.5.0/css/font-awesome.min.css" rel="stylesheet">-->
<link href="{$baseurl}/templates/{$path_user}/assets/css/animate.css" rel="stylesheet">
<link href="{$baseurl}/templates/{$path_user}/assets/css/style.css" rel="stylesheet">

<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
<!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

<link rel="icon" type="image/png" href="{$favico}" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='{$favico}'/>
<link rel="icon" href='{$favico}' type="image/x-icon" />
<link rel="shortcut icon" href='{$favico}' type="image/x-icon" />

<script src="{$baseurl}/templates/{$path_user}/assets/js/jquery.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/js/script.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/js/jquery.number.min.js"></script>
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/js/izycart.js"></script>
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/js/numeral.min.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/js/bootstrap.min.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/toastr/toastr.min.js"></script>
<link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/plugins/toastr/toastr.min.css">

<!-- validation engine -->
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/jquery.validationEngine.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
<link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/plugins/validation/css/validationEngine.jquery.css">

{$allsettings.script_head}
</head>
<body>
<header id="header" class="">
<div class="bgmerahmuda" id="wrapper_navlinkatas">
    <div class="container">
      <div class="row">
        <div class="col-sm-6">
        	<div id="runningtext">
        	<marquee>{$runningtext}</marquee>
        	</div>
        </div>
        <div class="col-sm-6">
        	<div id="navlinkatas" class="text-right">
            	<a href="#" class="">Link 1</a>
                <a href="#" class="">Link 2</a>
                <a href="#" class="">Link 3</a>
            </div>
        </div>
      </div>
    </div>
</div>

<div class="bgmerahtua">
  <div class="container">
    <div class="row">
      <div class="col-md-4 col-sm-6">
        <div class="wrapper-logo">
          <img class="img-responsive animated bounceIn logo" src="{$logo}" align="{$allsettings.nama}">
        </div>
      </div>
      <div class="col-md-4 col-sm-6" align="right">
          <form class="form-inline" method="get" action="{$baseurl}/search" id="frmsearch">
            <div class="input-group">
                <input type="text" value="" id="q" name="q" placeholder="Cari barang disini..." class="form-control">
                <span class="input-group-btn">
                  <button type="submit" class="btn btn-danger"><i class="glyphicon glyphicon-search"></i></button>
                </span>
            </div>
            <input type="hidden" value="" name="order">
          </form>
      </div>
      <div class="col-md-4 col-sm-6" align="right">
        <div id="wrapper-tombolnavatas">
        	<!--<a href="{$baseurl}/cart/checkout.html" class="btn btn-default"><i class="glyphicon glyphicon-user"></i> Checkout</a> -->
            <a href="{$baseurl}/cart.html" class="btn btn-default"><i class="glyphicon glyphicon-shopping-cart"></i> Cart</a>
            <a href="{$baseurl}/customer/signin.html" class="btn btn-default"><i class="glyphicon glyphicon-user"></i> Login | Daftar</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="wrapper-nav">
    <nav class="navbar navbar-default" >
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <!--<a class="navbar-brand" href="#">Project name</a>-->
        </div>
        <div id="navbar" class="collapse navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="active"><a href="{$baseurl}/">Home</a></li>
            <li><a href="{$baseurl}/page/about.html">About Us</a></li>
            <li class="dropdown">
            	<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                	Products <span class="caret"></span>
                </a>
                <ul class="dropdown-menu">
                	<li><a href="{$baseurl}/product-list">All Categories</a></li>
                    <li><a href="{$baseurl}/product-list/Audio">Audio</a></li>
                    <li class="dropdown-header">Display</li>
                    <li><a href="{$baseurl}/product-list/Monitor">-Monitor</a></li>
                    <li><a href="{$baseurl}/product-list/Projector">-Projector</a></li>
                    <li><a href="{$baseurl}/product-list/flashdisk">Flashdisk</a></li>
                </ul>
            </li>
            <li><a href="{$baseurl}/page/howto.html">How To Shop</a></li>
            <li><a href="{$baseurl}/news">News</a></li>
            <li><a href="{$baseurl}/page/contact.html">Contact</a></li>
            <li><a href="{$baseurl}/page/promo.html">Promo</a></li>
          </ul>
        </div><!--/.nav-collapse -->
      </div>
    </nav>
</div>
</header>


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