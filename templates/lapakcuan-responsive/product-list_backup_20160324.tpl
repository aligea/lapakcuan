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
                    <option {if ($smarty.get['order']=='name')} selected="selected" {/if} value="name" >Alphabet (A-Z)</option>
                    <option {if ($smarty.get['order']=='dname')} selected="selected" {/if} value="dname" >Alphabet (Z-A)</option>
                    <option {if ($smarty.get['order']=='newest')} selected="selected" {/if} value="newest" >Produk Terbaru</option>
                    <!--<option {if ($smarty.get['order']=='oldest')} selected="selected" {/if} value="oldest" >Oldest Products</option>-->
                    <option {if ($smarty.get['order']=='highest')} selected="selected" {/if} value="highest" >Harga termahal</option>
                    <option {if ($smarty.get['order']=='lowest')} selected="selected" {/if} value="lowest" >Harga termurah</option>
                	<option {if ($smarty.get['order']=='popularity')} selected="selected" {/if} value="lowest" >Harga termurah</option>
                </select>
                <input type="hidden" name="q" value="{$smarty.get['q']}">
              </div>
            </form>
      </div>
    </div>
    
    <div class="row">
	  <div class="col-xs-3" id="sidekiriproduk">
  <div class="panel">
    
    
    <div class="panel-group category-products" id="accordian"><!--category-productsr--> 
      {foreach from=$datacatproduct key=myId item=catproduct}
      {if $catproduct.jumlahsubcat > 0}
      <div class="panel panel-default">
        <div class="panel-heading">
          <h4 class="panel-title"> 
          	<a data-toggle="collapse" data-parent="#accordian" href="#cat-{$catproduct.id}"> <span class="badge pull-right"><i class="fa fa-plus"></i></span> {$catproduct.name} </a> </h4>
        </div>
        <div id="cat-{$catproduct.id}" class="panel-collapse collapse">
          <div class="panel-body">
            <ul class="nav ">
              {foreach from=$catproduct.datasubcat key=myId item=subcat}
              <li><a href="{$baseurl}/product-list/{$subcat.alias}">{$subcat.name}</a></li>
              {/foreach}
            </ul>
          </div>
        </div>
      </div>
      {else}
      <div class="panel panel-default">
        <div class="panel-heading">
          <h4 class="panel-title"><a href="{$baseurl}/product-list/{$catproduct.alias}">{$catproduct.name}</a></h4>
        </div>
      </div>
      {/if}
      {/foreach} </div>
    <!--/category-products--> 
  </div>
      </div>
      <div class="col-xs-9">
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
                <div class="row">
                  <div class="col-xs-3"></div>
                  <div class="col-xs-9"></div>
                </div>
              </div>
            </div>
          </div>
        {/foreach}
        </div>
      </div>
    </div>
</section>


{include file = "templates/{$path_user}/common/footer.tpl"}