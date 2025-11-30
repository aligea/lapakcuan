{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container">
  <div class="vendor-list">
    <h3>Vendor</h3>
    <div class="row">
    {foreach from=$resultdata item=agen}  
      <div class="col-md-3 col-sm-3 col-xs-6">
        <div class="vendor-wrapper">
        <a title="klik untuk melihat agen" href="{$baseurlroot}/toko-agen/{$agen.id}">
          {$fakefile_url = Helper::create_fake_filename($agen.gambar)}
          <img class="img-responsive img-thumbnail" alt="{$agen.nama}" src="{$baseurl}/img/resize?file={$fakefile_url}&w={$allsettings.image_product_width}&h={$allsettings.image_product_height}">
        </a>
        <h4 class="vendor-name">{$agen.nama}</h4>
        <div class="vendor-address">{$agen.alamat}</div>
        <div class="vendor-phone">{$agen.telp}</div>

        </div>
      </div>
    {/foreach}  
    {include file = "templates/{$path_user}/common/pagination.tpl"}
    </div>
  </div>
</section>

{include file = "templates/{$path_user}/common/footer.tpl"}