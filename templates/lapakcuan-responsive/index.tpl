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
          <a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev"> <i class="fa fa-angle-left"></i> </a> <a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next"> <i class="fa fa-angle-right"></i> </a> 
  <!-- Add fancyBox -->
  <link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.css?v=2.1.5" type="text/css" media="screen" />
  <script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.pack.js?v=2.1.5"></script> 
  <script>
$(document).ready(function() {
	$(".fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none',
		padding : 0
	});
});
</script> 
          </div>

{if count($allbanner.tengah) > 1}
<div class="promo-list">
  <div class="page-header">
    <h3>Promo Hari ini</h3>
  </div>
  <div class="row">
  {$allbanner.tengah =  array_slice($allbanner.tengah, 0, 4)}
  {foreach from=$allbanner.tengah item=promo}  
    <div class="col-md-3 col-sm-3 col-xs-6">
      <div class="promo-wrapper">
      <a title="Click to see detail" href="{$promo.link}">
    {$fakefile_url = Helper::create_fake_filename($promo.gambar)}
    <img class="img-responsive img-thumbnail" alt="{$promo.title}" src="{$baseurl}/img/resize?file={$fakefile_url}&w={$allsettings.image_product_width}&h={$allsettings.image_product_height}">
      </a>
      </div>
    </div>
  {/foreach}  
  </div>
</div>
{/if}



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
        	<button onClick="addItemToCart({$product.id})" type="button" class="btn btn-danger btn-circle add-to-cart btn-cart" title="Tambahkan ke keranjang belanja anda"><i class="glyphicon glyphicon-shopping-cart"></i></button>
              {if $login_customer.is_login}
                  <a href="javascript:wishlist({$product.id})" id="wishlist_btn_{$product.id}"  class="btn {if $product.wishlist>0}btn-danger{else}btn-default{/if} btn-circle btn-wishlist" title=""><i class="glyphicon glyphicon-heart-empty"></i></a>
              {/if}
            <span class="rating">
              {for $counter=1 to 5}
                <i class="glyphicon glyphicon-star {if $counter <= $product.rating_hasil} rated {/if}"></i>
              {/for}
            </span>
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

<script type="text/javascript">

function wishlist(product_id){
  $.ajax({
    url : '{$baseurl}/customer/wishlist/set/'+product_id, 
    type:'GET',
  success: function(response){
    var result = $.trim(response);
    if(result == 'wish'){
      toastr["success"]("add to wishlist.");
      $("#wishlist_btn_"+product_id).attr('class', 'btn btn-danger btn-circle btn-wishlist');
    }else{
      toastr["success"]("remove from wishlist.");
      $("#wishlist_btn_"+product_id).attr('class', 'btn btn-default btn-circle btn-wishlist');
    }
  }
  });
}

</script>

{include file = "templates/{$path_user}/common/section-metodepembayaran.tpl"}
{include file = "templates/{$path_user}/common/section-supplier.tpl"}
{include file = "templates/{$path_user}/common/footer.tpl"}