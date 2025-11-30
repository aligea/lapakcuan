{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container" id="">
    <!--<div class="">
        <ol class="breadcrumb">
          <li><a href="{$baseurl}/">Home</a></li>
          <li><a href="{$baseurl}/product-list">Product List</a></li>
        </ol>
	</div>-->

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
      	<div class="row">
        	<img src="{str_replace('[baseurlroot]', $baseurlroot, $data_agen.gambar)}" class="img img-responsive"/>
        	<h3>{$data_agen.nama}</h3>
            <p>{$data_agen.alamat}</p>
        </div>
        <div class="row">
        	<h4style="padding:0;margin:0;">
            Kategori Produk :
            </h4>
            <ul class="nav nav-listing-produk">
              {foreach from=$datacatproductagen key=myId item=catproduct}
              {if $catproduct.jumlahsubcat > 0}
              <li class="dropdown"> <a data-toggle="collapse" data-parent="#accordian" href="#cat-{$catproduct.id}"> {strtoupper($catproduct.name)} <span class="caret"></span> </a>
                <ul class="nav collapse" id="cat-{$catproduct.id}">
                  {foreach from=$catproduct.datasubcat key=myId item=subcat}
                  <li><a href="{$baseurl}/toko-agen/{$kode_agen}/{$subcat.alias}">{strtoupper($subcat.name)}</a></li>
                  {/foreach}
                </ul>
              </li>
              {else}
              <li> <a href="{$baseurl}/toko-agen/{$kode_agen}/{$catproduct.alias}"> 
                <!--<i class="glyphicon glyphicon-menu-right"></i>--> 
                {strtoupper($catproduct.name)} </a> </li>
              {/if}
              {/foreach}
            </ul>
        </div>
      	
      </div>
      <div class="col-xs-9">
        <div class="row listing_product">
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
            <span class="rating">
              {for $counter=1 to 5}
                <i class="glyphicon glyphicon-star {if $counter <= $product.rating_hasil} rated {/if}"></i>
              {/for}
            </span>
                
                {if $data.disc > 0}
                  <div class="disc-box"><span>DISC<br> {$data.disc}%</span></div>
                {/if}
                <div class="product-name">{$product.name}</div>
                <div class="row">
                  <div class="col-xs-3"></div>
                  <div class="col-xs-9"></div>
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