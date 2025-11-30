<section class="container" align="center"> 
  <div class="row">
  	<div class="col-xs-12 judul text-center">MITRA KAMI DALAM MENYEDIAKAN PRODUK :</div>
  </div>
  <div class="row" id="wrapper_agen">
  {foreach from=$dataagen item=vendor}
    <div class="col-md-2 col-sm-4 col-xs-6" align="center"><a href="{$baseurl}/toko-agen/{$vendor.id}" title="{$vendor.nama}"><img src="{str_replace('[baseurlroot]', $baseurlroot, $vendor.gambar)}" class="img-responsive" /></a> {$vendor.nama}</div>
   {/foreach}

  </div>
  <div class="text-right"><a class="btn btn-danger btn-merah" href="{$baseurlroot}/agen" title="Liat selengkapnya Mitra">Lihat Lainnya</a></div>
  </div>

</section>