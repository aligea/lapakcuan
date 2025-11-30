{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3>INVOICE</h3>
    </div>
    <div class="table-responsive" align="">
		  <table cellspacing="0" cellpadding="0" class="table table-hover">
		    <thead>
		        <tr class="">
		            <th>INVOICE NO.</th>
		            <th>DATE.</th>
		            <th>TOTAL PRICE.</th>
		            <th>STATUS.</th>
		            <th>NO.TRACKING.</th>
		            <th>PAYMENT.</th>
		        </tr>
		    </thead>
		    <tbody>
		    	{foreach from=$invoice item=data}
		    		<tr>
		    			<td><a href="{$baseurl}/customer/detail_transaksi/{$data.nofak}" >{$data.nofak}</a></td>
		    			<td>{$data.tanggal}</td>
		    			<td>Rp. {$data.total|number_format}</td>
		    			<td>{$data.status}</td>
		    			<td>{$data.tracking}</td>
		    			<td>
		    				{if $data.status eq 'rejected' }
		    					Ditolak
		    				{else}
		    					Bank Transfer<br>[<a href="{$baseurl}/customer/confirm/{$data.nofak}">Confirm Payment</a>]
		    				{/if}
		    			</td>
		    		</tr>
		    	{/foreach}
		    </tbody>
		  </table>
    </div>
</section>


{include file = "templates/{$path_user}/common/footer.tpl"}