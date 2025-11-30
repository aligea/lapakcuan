{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3>Riwayat Belanja Anda</h3>
    </div>
    <div class="table-responsive" align="">
		  <table cellspacing="0" cellpadding="0" class="table table-bordered table-hover table-condensed">
		    <thead>
		        <tr class="">
		            <th>No.Faktur</th>
		            <th>Tanggal</th>
		            <th>Total</th>
		            <th>Status</th>
		            <th>Tracking Pengriman</th>
		            <th>Pembayaran</th>
		        </tr>
		    </thead>
		    <tbody>
		    	{foreach from=$invoice item=data}
		    		<tr>
		    			<td><a href="{$baseurl}/customer/detail_transaksi/{$data.nofak}" >{$data.nofak}</a></td>
		    			<td>{$data.tanggal}</td>
		    			<td class="text-right">Rp.{$data.total|number_format}</td>
		    			<td>{$data.status}</td>
		    			<td>{$data.tracking}</td>
		    			<td>
		    				{if $data.status eq 'rejected' }
		    					Ditolak
		    				{else}
		    					<a href="{$baseurl}/customer/confirm/{$data.nofak}">Manual Transfer Bank</a>
                                |
<form name="order" method="post" action="https://apps.myshortcart.com/payment/request-payment/" class="form-inline" >
<input type=hidden name="BASKET" value="{$data.dokuform.basket}">
<input type=hidden name="STOREID" value="{$data.dokuform.storeid}">
<input type=hidden name="TRANSIDMERCHANT" value="{$data.dokuform.transidmerchant}">
<input type=hidden name="AMOUNT" value="{$data.dokuform.amount}">
<input type=hidden name="URL" value="{$data.dokuform.url}">
<input type=hidden name="WORDS" value="{$data.dokuform.words}">
<input type=hidden name="CNAME" value="{$data.dokuform.cname}">
<input type=hidden name="CEMAIL" value="{$data.dokuform.cemail}">
<input type=hidden name="CWPHONE" value="{$data.dokuform.cwphone}">
<input type=hidden name="CHPHONE" value="{$data.dokuform.chphone}">
<input type=hidden name="CMPHONE" value="{$data.dokuform.cmphone}">
<input type=hidden name="CADDRESS" value="{$data.dokuform.caddress}">
<input type=hidden name="CZIPCODE" value="{$data.dokuform.czipcode}">

<input type=hidden name="SADDRESS" value="{$data.dokuform.saddress}">
<input type=hidden name="SZIPCODE" value="{$data.dokuform.szipcode}">
<input type=hidden name="SCITY" value="{$data.dokuform.scity}">
<input type=hidden name="SSTATE" value="{$data.dokuform.sstate}">
<input type=hidden name="SCOUNTRY" value="{$data.dokuform.scountry}">
<input type=hidden name="BIRTHDATE" value="{$data.dokuform.birthdate}">

<button type="submit" class="btn btn-link">Pembayaran Online</button>
</form>
		    				{/if}
		    			</td>
		    		</tr>
		    	{/foreach}
		    </tbody>
		  </table>
    </div>
</section>


{include file = "templates/{$path_user}/common/footer.tpl"}