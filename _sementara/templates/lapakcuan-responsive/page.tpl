{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3>{$detailpage.title}</h3>
    </div>
    <div class="" align="justify">
    	{Helper::fix_content_url($detailpage.content)}
    </div>
</section>


{include file = "templates/{$path_user}/common/footer.tpl"}