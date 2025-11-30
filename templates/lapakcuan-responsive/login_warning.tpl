{include file = "templates/$path_user/common/header.tpl"}
      <section class="container" id="maincontent">
        <div class="page-header">
            <h3>Silahkan Login terlebih dahulu!</h3>
        </div>
        <div style="min-height:250px">
          <p>Anda harus <a href="{$baseurl}/customer/signin.html?redirect={$redirect}" title="">login</a> terlebih dahulu untuk melanjutkan. Jika bukan member , silahkan mendaftar terlebih dahulu.</p>
        </div>
    </section>
{include file = "templates/{$path_user}/common/footer.tpl"}

