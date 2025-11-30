<!DOCTYPE html>
<html lang="id">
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
{$allsettings.script_head}
</head>
<body>
<div class="overlay-loader" id="loader" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
<a href="#" class="scrollToTop" title="Kembali ke atas"><i class="glyphicon glyphicon-chevron-up"></i></a>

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
            	<!-- <a href="#" class="">Link 1</a> -->
              <a href="{$baseurl}/agen/daftar" class="">Daftar Agen</a>
              <a href="{$baseurl}/agen-admin" class="">Login Agen</a>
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
          <img class="img-responsive animated flip logo" src="{$logo}" alt="logo of {$allsettings.nama}">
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
      <div class="col-md-4 col-sm-6">
        <div id="wrapper-tombolnavatas">
        {if $login_customer.is_login}
            <a href="{$baseurl}/cart.html" class="btn btn-default"><i class="glyphicon glyphicon-shopping-cart"></i> Cart <span class="badge" id="jlhbarang">{$carts.headcart.jumlah_item}</span></a>
            <span class="dropdown">
              <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                {$login_customer.nama}
                <span class="caret"></span>
              </button>
              <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                <li><a href="{$baseurl}/cart/checkout.html">Checkout</a></li>
                <li><a href="{$baseurl}/customer/profile.html">Ubah profil</a></li>
                <li><a href="{$baseurl}/customer/invoice.html">Invoice</a></li>
                <li><a href="{$baseurl}/customer/wishlist.html">Wishlist</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="{$baseurl}/customer/logout">Logout</a></li>
              </ul>
            </span>
        {else}
        	<!--<a href="{$baseurl}/cart/checkout.html" class="btn btn-default"><i class="glyphicon glyphicon-user"></i> Checkout</a> -->
            <a href="{$baseurl}/cart.html" class="btn btn-default"><i class="glyphicon glyphicon-shopping-cart"></i> Cart <span class="badge" id="jlhbarang">{$carts.headcart.jumlah_item}</span></a>
            <a href="{$baseurl}/customer/signin.html{if ($redirect!="")}?redirect={$redirect}{/if}" class="btn btn-default"><i class="glyphicon glyphicon-user"></i> Login | Daftar</a>
        {/if}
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
            <li class="active"><a href="{$baseurl}/">Beranda</a></li>
            <li><a href="{$baseurl}/page/about.html">Tentang Kami</a></li>
            <li class="dropdown">
            	<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                	Produk <span class="caret"></span>
                </a>
                <ul class="dropdown-menu">
                  <!--
                	<li><a href="{$baseurl}/product-list">All Categories</a></li>
                    <li><a href="{$baseurl}/product-list/Audio">Audio</a></li>
                    <li class="dropdown-header">Display</li>
                    <li><a href="{$baseurl}/product-list/Monitor">-Monitor</a></li>
                    <li><a href="{$baseurl}/product-list/Projector">-Projector</a></li>
                    <li><a href="{$baseurl}/product-list/flashdisk">Flashdisk</a></li>
                  -->
                  <li><a href="{$baseurl}/product-list">Lihat Semua Produk</a></li>
               	  {foreach from=$datacatproduct key=myId item=catproduct}
                  	{if $catproduct.jumlahsubcat > 0}
                      {foreach from=$catproduct.datasubcat key=myId item=subcat}
                        <li> 
                        	<a href="{$baseurl}/product-list/{$catproduct.alias}"> 
                            <!--<i class="glyphicon glyphicon-menu-right"></i>--> 
                            {$catproduct.name} - {$subcat.name}
                            </a> 
                        </li>
                      {/foreach}
                    {else}
                        <li> 
                        	<a href="{$baseurl}/product-list/{$catproduct.alias}"> 
                            <!--<i class="glyphicon glyphicon-menu-right"></i>--> 
                            {$catproduct.name} 
                            </a> 
                        </li>
                    {/if}
                  {/foreach}  
                </ul>
            </li>
            <li><a href="{$baseurl}/page/howto.html">Bagaimana Berbelanja</a></li>
            <li><a href="{$baseurl}/news">Berita</a></li>
            <li><a href="{$baseurl}/page/contact.html">Kontak</a></li>
            <li><a href="{$baseurl}/page/promo.html">Promo</a></li>
          </ul>
        </div><!--/.nav-collapse -->
      </div>
    </nav>
</div>
</header>

