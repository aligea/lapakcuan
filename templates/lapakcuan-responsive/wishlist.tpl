{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container" id="">
    <h3>Wishlist</h3>
    
    <div class="row">
      <div class="col-xs-12">
        <div class="row">
        {foreach from=$resultdata key=myId item=data}
        {$product = $data}
          <div class="col-sm-6">
            <div class="row">
              <div class="col-xs-6">
              	<a title="Click to see detail" href="{$baseurl}/product/{$product.alias}.html">
		  			{$fakefile_url = Helper::create_fake_filename($product.images)}
      				<img class="img-responsive img-thumbnail" alt="{$product.name}" src="{$baseurl}/img/resize?file={$fakefile_url}&w={$allsettings.image_product_width}&h={$allsettings.image_product_height}">
        		</a>
              </div>
              <div class="col-xs-6">
                <a class="btn btn-rating" title="Klik untuk memberikan rating pada produk ini." href="#"><i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i></a>
                {if $data.disc > 0}
                  <div class="disc-box"><span>DISC<br> {$data.disc}%</span></div>
                {/if}
                <div class="product-name">{$product.name}</div>
                 <h5 class="price">
                  {if $product.spesial > 0}
                    <del>Rp. {number_format($product.price)}</del>
                    <ins>Rp. {number_format($product.spesial)}</ins>
                  {else}
                    Rp. {number_format($product.price)}  
                  {/if}
                </h5>
                <div class="row">
                  <div class="col-xs-6">
                    <button onClick="addItemToCart({$product.id})" type="button" class="btn btn-danger btn-circle add-to-cart btn-cart" title="Tambahkan ke keranjang belanja anda"><i class="glyphicon glyphicon-shopping-cart"></i></button>
                  </div>
                  <div class="col-xs-6"></div>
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


{include file = "templates/{$path_user}/common/footer.tpl"}