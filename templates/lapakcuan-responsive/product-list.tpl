{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container" id="">
    <div class="">
        <ol class="breadcrumb">
          <li><a href="{$baseurl}/">Home</a></li>
          <li><a href="{$baseurl}/product-list">Product List</a></li>
        </ol>
	</div>

	<div class="row">
      <div class="col-xs-12" align="right">
            <form id="order" class="form-inline" method="get" action="{$_SERVER['PHP_SELF']}">
              <div class="form-group">
                <label for="dd_order">Urut berdasarkan : </label>
                <select name="order" class="form-control order_custom" id="dd_order" onchange='this.form.submit()'>
                    <option {if ($order_product=='newest')} selected="selected" {/if} value="newest" >Produk Terbaru</option>
                    <!--<option {if ($order_product=='oldest')} selected="selected" {/if} value="oldest" >Oldest Products</option>-->
                    <option {if ($order_product=='highest')} selected="selected" {/if} value="highest" >Harga termahal</option>
                    <option {if ($order_product=='lowest')} selected="selected" {/if} value="lowest" >Harga termurah</option>
                	<option {if ($order_product=='popularity')} selected="selected" {/if} value="popularity" >Popularitas</option>
                	<option {if ($order_product=='rating')} selected="selected" {/if} value="rating" >Rating</option>
                    <option {if ($order_product=='name')} selected="selected" {/if} value="name" >Alphabet (A-Z)</option>
                    <option {if ($order_product=='dname')} selected="selected" {/if} value="dname" >Alphabet (Z-A)</option>
                </select>
                <input type="hidden" name="q" value="{$smarty.get['q']}">
              </div>
            </form>
      </div>
    </div>
    
    <div class="row">
	  <div class="col-xs-3" id="sidekiriproduk">
      	{include file = "templates/{$path_user}/common/side-catproduct.tpl"}  
      </div>
      <div class="col-xs-9">
        <div class="row listing_product">
        {foreach from=$resultdata key=myId item=data}
        {$product = $data}
          <div class="col-sm-6 no-padding ">
            <div class="row thumbnail product-item div_shadow">
              <div class="col-xs-6">
              	<a title="Click to see detail" href="{$baseurl}/product/{$product.alias}.html">
		  			{$fakefile_url = Helper::create_fake_filename($product.images)}
      				<img class="img-responsive" alt="{$product.name}" src="{$baseurl}/img/resize?file={$fakefile_url}&w={$allsettings.image_product_width}&h={$allsettings.image_product_height}">
        		</a>
              </div>
              <div class="col-xs-6">
            {if $product.disc > 0}
              <div class="disc-box pull-right"><span>{$product.disc}%</span></div>
            {/if}
            <span class="rating">
              {for $counter=1 to 5}
                <i class="glyphicon glyphicon-star {if $counter <= $product.rating_hasil} rated {/if}"></i>
              {/for}
            </span>
                
                <div class="product-name">{$product.name}</div>
                <h5 class="price">
                  {if $product.spesial > 0}
                    <del>Rp. {number_format($product.price)}</del>
                    <ins>Rp. {number_format($product.spesial)}</ins>
                  {else}
                    Rp. {number_format($product.price)}  
                  {/if}
                </h5>
                  <div>
                    <button onClick="addItemToCart({$product.id})" type="button" class="btn btn-danger btn-circle add-to-cart btn-cart" title="Tambahkan ke keranjang belanja anda"><i class="glyphicon glyphicon-shopping-cart"></i></button>
                    {if $login_customer.is_login}
                        <a href="javascript:wishlist({$product.id})" id="wishlist_btn_{$product.id}"  class="btn {if $product.wishlist>0}btn-danger{else}btn-default{/if} btn-circle btn-wishlist" title=""><i class="glyphicon glyphicon-heart-empty"></i></a>
                    {/if}
                  </div>
              </div>
            </div>
          </div>
        {/foreach}
        </div>
      {include file = "templates/{$path_user}/common/pagination.tpl"} 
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

{include file = "templates/{$path_user}/common/footer.tpl"}