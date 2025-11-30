{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3>Berita {$setting.nama}</h3>
    </div>
    <div class="" align="justify">
      {foreach from=$articlelist key=myId item=data}
		<div class="row">
          <div class="col-sm-4">
          	<a href="{$baseurl}/news/{$data.alias}">
              {$fakefile_url = Helper::create_fake_filename($data.images)} 
              <img src="{$baseurl}/img/resize?file={$fakefile_url}&w={$allsettings.image_product_width}&h={$allsettings.image_product_height}" alt="{$data.judul}" class="img-responsive img-thumbnail" />
            </a>
          </div>
          <div class="col-sm-8">
          	<h4>{$data.judul}</h4>
            <div class=""><i class="glyphicon glyphicon-calendar"></i> {$data.tanggal}</div>
            <div class="">{$data.simple}</div>
            <a  class="btn btn-primary"  href="{$baseurl}/news/{$data.alias}">Read More</a>
          </div>
        </div>
      {/foreach}
    </div>
</section>


{include file = "templates/{$path_user}/common/footer.tpl"}