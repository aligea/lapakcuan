{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container">
        <div id="slider-carousel" class="carousel slide" data-ride="carousel">
          <ol class="carousel-indicators">
            {$index = 0}
            {foreach from=$allbanner.atas key=myId item=itemBanner}
            <li data-target="#slider-carousel" data-slide-to="{$index}" {if $index==0} class="active" {/if}></li>
            {$index = $index + 1}
            {/foreach}
          </ol>
          <div class="carousel-inner"> {$index = 0}
            {foreach from=$allbanner.atas item=bannerobjek}
            <div class="item {if $index==0} active {/if}" style="padding-left:0;" align="center"> 
            	{$fakefile_url = Helper::create_fake_filename($bannerobjek.banner)}
            	<a class="fancybox" rel="gallery1" href="{$baseurl}/img/{$fakefile_url}" title="{$bannerobjek.title}"> 
                  <img class="img-responsive" src="{$baseurl}/img/resize?file={$fakefile_url}&w={$allsettings.image_banner_width}&h={$allsettings.image_banner_height}" alt="{$bannerobjek.title}" original="{$baseurl}/img/{$fakefile_url}"> 
                </a> 
            </div>
            {$index = $index + 1}
            {/foreach} </div>
          <a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev"> <i class="fa fa-angle-left"></i> </a> <a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next"> <i class="fa fa-angle-right"></i> </a> </div>

<div class="product-list">
{foreach from=$dataproductwithcatproduct item=catproduct}
{if count($catproduct.dataproduct) == 0}
	{continue}
{/if}  
  <div class="catproduct">
  	<div class="page-header">
      <h3>{$catproduct.name}</h3>
    </div>
  	<div class="row">
    {foreach from=$catproduct.dataproduct item=product}  
      <div class="col-md-3 col-sm-3 col-xs-6">
        <div class="product-wrapper" title="{$product.name}">
      	<a title="Click to see detail" href="{$baseurl}/product/{$product.alias}.html">
		  {$fakefile_url = Helper::create_fake_filename($product.images)}
      <img class="img-responsive img-thumbnail" alt="{$product.name}" src="{$baseurl}/img/resize?file={$fakefile_url}&w={$allsettings.image_product_width}&h={$allsettings.image_product_height}">
        </a>
        <h4 class="price">
          {if $product.spesial > 0}
            <del>Rp. {number_format($product.price)}</del>
            <ins>Rp. {number_format($product.spesial)}</ins>
          {else}
            Rp. {number_format($product.price)}  
          {/if}
        </h4>
        <div class="product-name">{$product.name}</div>
        <div class="action-product text-center">
        	<a href="javascript:void(0)" onClick="addItemToCart({$product.id})"  class="btn btn-danger btn-circle add-to-cart btn-cart" title="Tambahkan ke keranjang belanja anda"><i class="glyphicon glyphicon-shopping-cart"></i></a>
            <a href="javascript:void(0)" onClick="addItemToCart({$product.id})"  class="btn btn-default btn-circle btn-wishlist" title="Tambahkan produk ini ke daftar wishlist anda"><i class="glyphicon glyphicon-heart-empty"></i></a>
            <a class="btn btn-link btn-rating" title="Klik untuk memberikan rating pada produk ini." href="#"><i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i></a>
        </div>
        
        </div>
      </div>
    {/foreach}  
    </div>
  	
    <div class="text-right"> <a class="btn btn-danger btn-merah" href="{$baseurl}/product-list/{$catproduct.alias}" title="Liat selengkapnya {$catproduct.name}">Lihat Lainnya</a></div>
  </div>
{/foreach}  
</div>

</section>

<section class="bgmerahtua" id="benefit_wrapper">
  <div class="container" >
      <div class="row">
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-1.png" alt="Benefit">
            <h4>Jaminan 100% Aman</h4>
            <p>Payment system {$setting.nama} menjamin keamanan uang Anda dalam bertransaksi.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-2.png" alt="Benefit">
            <h4>Kemudahan Pembayaran</h4>
            <p>{$setting.nama} menyediakan berbagai metode pembayaran untuk bertransaksi.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-3.png" alt="Benefit">
            <h4>Customer Support yang Responsif</h4>
            <p>CS {$setting.nama} siap membantu Anda di Hubungi Bukalapak dan call center {$setting.telpon} selama 24 jam.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-4.png" alt="Benefit">
            <h4>Berbagai Jasa Pengiriman</h4>
            <p>{$setting.nama} menyediakan berbagai pilihan jasa pengiriman dengan jangkauan nasional.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-5.png" alt="Benefit">
            <h4>Manfaat untuk Mitra</h4>
            <p>Dapatkan <a href="{$baseurl}/page/manfaat-mitra.html">keuntungan</a> seperti akses ke komunitas Bukalapak serta tips dan trik berjualan online </p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/benefit-6.png" alt="Benefit">
            <h4>Kemudahan Akses Mobile</h4>
            <p>Desain website yang responsive sehingga compatible dengan semua device layar. Nikmati kemudahan jual beli dari gadget Anda.</p>
        </div>
      </div>
  </div>  
</section>

{include file = "templates/{$path_user}/common/section-metodepembayaran.tpl"}
{include file = "templates/{$path_user}/common/section-supplier.tpl"}
{include file = "templates/{$path_user}/common/footer.tpl"}