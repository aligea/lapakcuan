{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container" id="maincontent">
    <div class="">
        <ol class="breadcrumb">
          <li><a href="{$baseurl}/">Home</a></li>
          <li><a href="{$baseurl}/content/news">Berita</a></li>
          <li class="active">{$content.name}</li>
        </ol>
	</div>
    
    <div class="page-header">
    	<h3>{$content.name}</h3>
    </div>
    <div class="">
    	<i class="glyphicon glyphicon-calendar"></i>
    	{Helper::namahari_indo($content.tanggal)}, 
        {date('d', strtotime($content.tanggal))}
        {Helper::namabulan_indo($content.tanggal)}
        {date('Y', strtotime($content.tanggal))}
    </div>
    
    <div class="" align="justify">
      {include file = "templates/{$path_user}/common/sharebutton.tpl"}
   	  {Helper::fix_content_url($content.description)}	
    </div>
</section>


{include file = "templates/{$path_user}/common/footer.tpl"}