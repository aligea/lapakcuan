
<section class="bgmerahmuda" id="socialmedia_wrapper">
  <div class="container">
    <div class="row">
        <div class="col-sm-6"><img class="img-responsive animated fadeIn logo" src="{$logo}" alt="logo of {$allsettings.nama}"></div>
        <div class="col-sm-6">
            <div class="">Temukan kami di jejaring sosial :</div>
            <div class=""><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/social-media.png" /></div>
        </div>
  	</div>
  </div>
</section>

<section class="container">
  <div class="row" id="">
    <div class="col-md-3">
    	<a href="#form-contact"  class="btn btn-block btn-danger">
    		<i class="glyphicon glyphicon-envelope"></i> Kontak Kami
        </a>
    	<a href="{$baseurl}/page/panduan-lapak-cuan" title="Klik untuk melihat panduan" class="btn btn-block btn-default">
    		<i class="glyphicon glyphicon-book"></i> Panduan {$setting.nama}
        </a>
    	<a href="{$baseurl}/page/panduan-keamanan" title="Klik untuk melihat tips keamanan " class="btn btn-block btn-default">
    		<i class="glyphicon glyphicon-globe"></i> Panduan Keamanan
        </a>
    </div>
    <div class="col-md-6">
    	<div class="row" id="wrapper_navlinkbawah">
        	<div class="col-xs-4">
            	<div class="judul">{$setting.nama}</div>
                <ul>
                	<li><a href="{$baseurl}/page/about">Tentang Kami</a></li>
                    <li><a href="{$baseurl}/page/aturan-penggunaan">Aturan Penggunaan</a></li>
                    <li><a href="{$baseurl}/page/kebijakan-privasi">Kebijakan Privasi</a></li>
                    <li><a href="{$baseurl}/page/berita-dan-pengunguman">Berita &amp; Pengumuman</a></li>
                </ul>
            </div>
            <div class="col-xs-4">
            	<div class="judul">Pembeli</div>
                <ul>
                	<li><a href="{$baseurl}/page/cara-belanja">Cara Belanja</a></li>
                    <li><a href="{$baseurl}/page/pembayaran">Pembayaran</a></li>
                    <li><a href="{$baseurl}/page/jaminan-aman">Jaminan Aman</a></li>
                    <li><a href="{$baseurl}/page/tips-belanja">Tips Belanja</a></li>
                </ul>
            
            </div>
            <div class="col-xs-4">
            	<div class="judul">Mitra Kami</div>
                <ul>
                	<li><a href="{$baseurl}/page/cara-berjualan">Cara Berjualan</a></li>
                    <li><a href="{$baseurl}/page/tips-berjualan">Tips Berjualan</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-3">
      <div class="row" id="callcenter_wrapper">
      	<div class="col-xs-2 text-right"><div class="glyphicon glyphicon-earphone"></div></div>
        <div class="col-xs-10">
            <div class="phone">{$setting.telpon}</div>
            <div class="">Call center kami siap membantu Anda 24 jam</div>
        </div>
        <div align="center"><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/meme-callcenter.png" /></div>
      </div>
    </div>
  </div>
</section>

<footer class="bgmerahmuda" id="footer">
    <div class="container">
      <div class="row">
        <div class="col-xs-6">Copyright &copy; {date('Y')} {$setting.nama}. All rights reserved.</div>
        <div class="col-xs-6 text-right">Powered  by <span><a target="_blank" href="http://izywebstore.com">IzywebStore.com</a></span></div>
      </div>
    </div>
</footer>

{$allsettings.script_body}
</body>
</html>
