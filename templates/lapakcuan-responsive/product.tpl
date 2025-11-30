{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3>{$product.name}</h3>
    </div>
           <div class="breadcrumbs">
           <ol class="breadcrumb">
              <!--<li><a href="{$baseurl}">Home</a></li>-->
              <li><a href="{$baseurl}/product-list">Products</a></li>
              <li><a href="{$baseurl}/product-list/{$product.category_alias}">{$product.category_name}</a></li>
              <li class="active">{$product.name}</li>
          </ol>
       	  </div>

    <div class="" align="justify">
    	<script src="{$baseurl}/templates/{$path_user}/assets/plugins/jcarousel/jquery.jcarousel.min.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/jcarousel/jcarousel.responsive.js"></script>
<link type="text/css" rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/jcarousel/jcarousel.responsive.css" />

  <!-- Add fancyBox -->
  <link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.css?v=2.1.5" type="text/css" media="screen" />
  <script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.pack.js?v=2.1.5"></script> 
  
  <!-- validation engine -->
  <script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/jquery.validationEngine.js"></script>
  <script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
  <link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/plugins/validation/css/validationEngine.jquery.css">


  <script>
$(document).ready(function() {
	$(".fancybox").fancybox({
		padding : 0
	});
});
</script> 
<script>
$(document).ready(function(){
  $('.swapToPreview').click(function(){
	  var thumb = $(this).attr('thumb');
	  var original = $(this).attr('original');
	  
	  var thumb2 = $('#preview-image').attr('thumb');
	  var original2 = $('#preview-image').attr('original');
	 
	 $(this).attr('thumb', thumb2);
	 $(this).attr('src', thumb2); 
	 $(this).attr('original', original2); 
	 
	 $('#preview-image').attr('thumb', thumb);
	 $('#preview-image').attr('src', original); 
	 $('#preview-image').attr('original', original); 
	 
	 $('#preview-image').parent().attr('href', original);
  });

    var text_max = 99;
    $('#textarea_deskripsi').html(text_max + ' characters remaining');
    $('#deskripsi').keyup(function() {
        var text_length = $('#deskripsi').val().length;
        var text_remaining = text_max - text_length;
        // $('#textarea_deskripsi').html(text_remaining + ' characters remaining');
    });

  $("#frmrating").validationEngine({
    ajaxFormValidation : true,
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

  function submitForm(formElm){
    var konfirm = confirm('Yakin simpan data ini?');
    if(!konfirm){
      return false;
    }
    $.ajax({
      url : '{$baseurl}/rating/add', 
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
        $('#sectiom-rating').hide();
      }else{
        toastr["error"](response);
      }
    }
    });
  }

});
</script>      

       <div class="row">
         <div class="col-md-6">
           {$fakefile_url = Helper::create_fake_filename($product.images)}
           <a href="{$baseurl}/img/{$fakefile_url}" class="fancybox"  title="{$product.name}">
         	<img id="preview-image" class="img-responsive img-thumbnail" src="{$baseurl}/img/{$fakefile_url}" thumb="{$baseurl}/img/resize?file={$fakefile_url}&w={$allsettings.image_product_width}&h={$allsettings.image_product_height}" original="{$baseurl}/img/{$fakefile_url}" />
           </a>
         </div>
         <div class="col-md-6">
            <div class="product-information">
            {if !empty($product.merek) }
              <h5>Merek : {$product.merek}</h5>
            {/if}
            
            <h5>Stok tersedia ({$product.qty})</h5>
            
            <div class="row">
            {if !empty($atribut) OR !empty($atribut2) }
              <div class="col-md-6">
                {if !empty($atribut)}
                <div class="control-group inline">
                  <label for="value_atribut" class="control-label">{strtoupper($atribut.name)}</label>
                  <div class="controls">
                    <input type="hidden" name="nama_atribut" id="nama_atribut" value="{$atribut.name}" />
                    <select name="value_atribut" class="form-control" id="value_atribut">
                    {foreach from=$atribut.data item=atr}
                        <option value="{($atr)}">{strtoupper($atr)}</option>
                    {/foreach}
                    </select>
                  </div>
                </div>
                {/if}
			  </div>
              <div class="col-md-6">
                {if !empty($atribut)}
                <div class="control-group inline">
                  <label for="value_atribut2" class="control-label">{strtoupper($atribut2.name)}</label>
                  <div class="controls">
                    <input type="hidden" name="nama_atribut2" id="nama_atribut2" value="{$atribut2.name}" />
                    <select name="value_atribut2" class="form-control" id="value_atribut2">
                    {foreach from=$atribut2.data item=atr}
                        <option value="{($atr)}">{strtoupper($atr)}</option>
                    {/foreach}
                    </select>
                  </div>
                </div>
                {/if}
              </div>
            {/if}
            </div>
            
            <div class="">
        <h4 class="price">
          {if $product.spesial > 0}
            <del>Rp. {number_format($product.price)}</del>
            <ins>Rp. {number_format($product.spesial)}</ins>
          {else}
            Rp. {number_format($product.price)}  
          {/if}
        </h4>
          
              <div class="form-group">
            <button onClick="addItemToCart({$product.id})" class="btn btn-default cart" type="button"> <i class="glyphicon glyphicon-shopping-cart"></i> Tambahkan ke keranjang </button>
            {if $login_customer.is_login}
                <a href="javascript:wishlist({$product.id})" onclick="" id="wishlist_btn"  class="btn {if $product.wishlist>0}btn-danger{else}btn-default{/if} btn-circle btn-wishlist" title=""><i class="glyphicon glyphicon-heart-empty"></i></a>
            {/if}
            
            <span class="rating">
              {for $counter=1 to 5}
                <i class="glyphicon glyphicon-star {if $counter <= $product.rating_hasil} rated {/if}"></i>
              {/for}
            </span>

              </div>
            
            </div>

            <div class="">
              {if !empty($datatag)}tag :{/if}
              {foreach from=$datatag item=tag}
                <a href="{$baseurl}/product-list/tag/{$tag}">#{$tag}
                </a>
              {/foreach}
            </div>
            
            </div>
         
         
          {$add_images = json_decode($product.images_additional, true)}
          {$jumlah_add_img = count($add_images)}
          {if $allsettings.setadd == 1 and $jumlah_add_img > 0}
            <div class="jcarousel-wrapper">
                <div class="jcarousel">
                    <ul>
                      {foreach from=$add_images item=image}
						<li>
                        	<a href="javascript:;">
                            	{$fakefile_url = Helper::create_fake_filename($image)}
                            	<img  class="img-thumbnail swapToPreview" src="{$baseurl}/img/{$fakefile_url}" thumb="{$baseurl}/img/resize?file={$fakefile_url}&w={$allsettings.image_product_width}&h={$allsettings.image_product_height}" original="{$baseurl}/img/{$fakefile_url}" />
                            </a>
                        </li>
                      {/foreach}
                    </ul>
                </div>

                <a href="#" class="jcarousel-control-prev">&lsaquo;</a>
                <a href="#" class="jcarousel-control-next">&rsaquo;</a>
            </div>
          {/if}
          
          	{if $product.agen_id > 0 }
         		<div class="">
                	<div class="">Disediakan oleh : </div>
                	<h4><a href="{$baseurl}/toko-agen/{$product.agen_info.id}">{$product.agen_info.nama}</a></h4>
                </div>
            {/if}
         </div>
       </div>
    
      <div class="row">
        <div class="col-xs-12" align="justify" >
          {str_replace('[baseurlroot]', $baseurl, $product.description)}
        </div>
      </div>


      {if ($product.rating &&  $login_customer.is_login) } <!-- kalau nilainya true berati bisa membuat rating -->
      <div class="row" id="sectiom-rating">
       <form role="form" id="frmrating" action="{$baseurl}/rating/validate" method="POST">
       	  <div class="row">
         <input type="hidden" name="id_produk" value="{$product.id}">
            <div class="col-md-4 col-xs-4">
                <div class="form-group">
                  <label for="rating">Rating</label>
                  <select name="rating" id="rating" class="validate[required] form-control">
                    <option value="">-Pilih rating-</option>
                    <option value="1">1 Star</option>
                    <option value="2">2 Star</option>
                    <option value="3">3 Star</option>
                    <option value="4">4 Star</option>
                    <option value="5">5 Star</option>
                  </select>
                </div>
            </div>
            
            <div class="col-md-4 col-xs-4">
                <div class="form-group">
                  <label for="judul">Judul</label>
                  <input class="validate[required] form-control" name="judul" id="judul">
                </div>
            </div>
            
            <div class="col-md-4 col-xs-4">
                <div class="form-group">
                  <label for="deskripsi">Deskripsi</label>
                  <input class="form-control" name="deskripsi" id="deskripsi">
                  <!-- <div id="textarea_deskripsi"></div> -->
                </div>
            </div>

           </div>

           <div class="row">
         		
            <div class="col-md-12" align="right">
            	<button class="btn btn-default">Kirim</button>
            </div>

           </div>

       </form>
      </div>
      {/if}

      <!-- bagian komentar yang pernah di post -->
      <section class="container" id="maincontent">
        <h3>Rating Produk</h3>
        {if count($ratingproduct) == 0}<p>Tidak ada rating pada produk ini</p> {/if}
        <!-- tempat semua ratingan , ada 5 rating terakhir yang ditampilkan -->
        {foreach from=$ratingproduct item=rating}
          <div class="col-md-12">
            <h4>{$rating.nama}</h4>
            <span class="rating">
              {for $counter=1 to 5}
                <i class="glyphicon glyphicon-star {if $counter <= $rating.rating} rated {/if}"></i>
              {/for}
              on {$rating.tanggal}
            </span>
            <p><strong>{$rating.title}</strong></p>
            <p>{$rating.description}</p>
          </div>
        {/foreach}
      </section>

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
        $("#wishlist_btn").attr('class', 'btn btn-danger btn-circle btn-wishlist');
      }else{
        toastr["success"]("remove from wishlist.");
        $("#wishlist_btn").attr('class', 'btn btn-default btn-circle btn-wishlist');
      }
    }
    });
  }
  </script>

{include file = "templates/{$path_user}/common/footer.tpl"}