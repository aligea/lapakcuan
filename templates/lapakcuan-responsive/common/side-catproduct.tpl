<h4 style="padding:0;margin:0; margin-bottom: 10px;">KATEGORI</h4>
<ul class="nav nav-listing-produk">
  <li><a style="padding-left: 20px;" href="{$baseurl}/product-list">Semua Produk</a></li>
  {foreach from=$datacatproduct key=myId item=catproduct}
    {if $catproduct.jumlahsubcat > 0}
      <li class="dropdown"> <a style="padding-left: 20px;" data-toggle="collapse" data-parent="#accordian" href="#cat-{$catproduct.id}"> {$catproduct.name} <span class="caret"></span> </a>
        <ul class="nav collapse" id="cat-{$catproduct.id}">
          {foreach from=$catproduct.datasubcat key=myId item=subcat}
            <li class="sub-list"><a  style="margin-left: 8px"  href="{$baseurl}/product-list/{$subcat.alias}">{$subcat.name}</a></li>
          {/foreach}
        </ul>
      </li>
    {else}
      <li> <a style="padding-left: 20px;" href="{$baseurl}/product-list/{$catproduct.alias}"> {$catproduct.name}</a> </li>
    {/if}
  {/foreach}
</ul>
