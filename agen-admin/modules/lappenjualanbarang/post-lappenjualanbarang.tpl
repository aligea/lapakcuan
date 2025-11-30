<table class="table table-bordered table-detail" id="table-data" width="100%">
<thead>
  <tr>
    <th width="10">No.</th>
    {if $jenis == 'ringkasan'}
    <th>Nama Produk</th>
    <th>Total Qty</th>
    <th>Total Harga</th>
    {else}
    <th>Tgl</th>
    <th>No.Fak</th>
    <th>Email</th>
    <th>Nama Barang</th>
    <th>Qty</th>
    <th>Total Harga</th>
    {/if}
  </tr>
</thead>
<tbody>
  {counter start=0 print=false}
  {$grand_total = 0}{$jumlah_barang = 0}
  {if $jenis == 'ringkasan'}
      {foreach from = $datalaporan item=data}
        <tr>
          <td>{counter}.</td>
          <td>{$data['name']}</td>
          <td style="text-align:right;">{$data['jumlah']|number_format:0}</td>
          <td style="text-align:right;">{$data['total']|number_format:0}</td>
        </tr>
        {$grand_total = $grand_total + $data['total']}{$jumlah_barang = $jumlah_barang + $data['jumlah']}
      {/foreach}
   {else}
   	  {foreach from = $datalaporan item=data}
        <tr>
          <td>{counter}.</td>
          <td>{$data.tanggal}</td>
          <td>{$data.nofak}</td>
          <td>{$data.email}</td>
          <td>{$data.nama_barang}</td>
          <td style="text-align:right;">{$data.qty|number_format:0}</td>
          <td style="text-align:right;">{$data.totalharga|number_format:0}</td>
        </tr>
        {$grand_total = $grand_total + $data.totalharga}{$jumlah_barang = $jumlah_barang + $data.qty}
      {/foreach}
   {/if}

</tbody>
<tfoot>
  <tr>
    <td colspan="{if $jenis == 'ringkasan'}2{else}5{/if}">Total</td>
    <td style="text-align:right;">{$jumlah_barang|number_format:0} produk</td>
    <td style="text-align:right;">Rp. <strong>{$grand_total|number_format:0}</strong></td>
  </tr>
</tfoot>
</table>

