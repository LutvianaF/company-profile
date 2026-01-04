<?php
$lang = session()->get('lang') ?? 'id'; 
$current_url = uri_string();
$query_string = $_SERVER['QUERY_STRING'] ?? ''; 
$segments = explode('/', $current_url);
$lang_segment = $segments[0] ?? ''; 
if ($lang_segment !== 'en' && $lang_segment !== 'id') {
    $lang_segment = 'id'; 
}
$homeLink    = ($lang_segment === 'en') ? '/' : '/';
$aboutLink   = ($lang_segment === 'en') ? 'about' : 'tentang';
$contactLink = ($lang_segment === 'en') ? 'contact' : 'kontak';
$articleLink = ($lang_segment === 'en') ? 'article' : 'artikel';
$activityLink = ($lang_segment === 'en') ? 'activity' : 'aktivitas';
$productLink = ($lang_segment === 'en') ? 'product' : 'produk';
array_shift($segments); 
$url_without_lang = implode('/', $segments); 
$new_lang = ($lang_segment === 'en') ? 'id' : 'en';
$replace_map = [
    'tentang' => 'about',
    'kontak' => 'contact',
    'artikel' => 'article',
    'aktivitas' => 'activity',
    'produk' => 'product',
];
foreach ($replace_map as $id => $en) {
    if ($lang_segment === 'en') {
        $url_without_lang = str_replace($en, $id, $url_without_lang);
    } else {
        $url_without_lang = str_replace($id, $en, $url_without_lang);
    }
}
$clean_url = ($url_without_lang !== '') ? "$new_lang/$url_without_lang" : $new_lang;
if (!empty($query_string)) {
    $clean_url .= '?' . $query_string;
}
$english_url = base_url($clean_url);
$indonesia_url = base_url($clean_url);
$categoryLinks = [];
if (!empty($categories)) {
    foreach ($categories as $cat) {
        $slug = ($lang === 'id') ? $cat['slug_kategori_id'] : $cat['slug_kategori_en'];
        $name = ($lang === 'id') ? $cat['nama_kategori_id'] : $cat['nama_kategori_en'];
        $categoryLinks[] = [
            'url' => base_url("$lang/$articleLink/$slug"),
            'name' => $name
        ];
    }
}
$kategoriAktivitasLinks = [];
if (!empty($categoriesAktivitas)) {
    foreach ($categoriesAktivitas as $cat) {
        $slug = ($lang === 'id') ? $cat['slug_kategori_id'] : $cat['slug_kategori_en'];
        $name = ($lang === 'id') ? $cat['nama_kategori_id'] : $cat['nama_kategori_en'];
        $kategoriAktivitasLinks[] = [
            'url' => base_url("$lang/$activityLink/$slug"),
            'name' => $name
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="<?= session()->get('lang') ?? 'id'; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (isset($metaCategory)): ?>
        <title><?= $lang == 'id' ? $metaCategory['title_id'] : $metaCategory['title_en']; ?></title>
        <meta name="description" content="<?= $lang == 'id' ? $metaCategory['meta_desc_id'] : $metaCategory['meta_desc_en']; ?>">
    <?php else: ?>
        <title><?= $lang == 'id' ? $meta['title_id'] : $meta['title_en']; ?></title>
        <meta name="description" content="<?= $lang == 'id' ? $meta['meta_desc_id'] : $meta['meta_desc_en']; ?>">
    <?php endif; ?>
    <link rel="canonical" href="<?= isset($canonical) && !empty($canonical) ? $canonical : base_url() ?>">
    <link href=" <?= base_url('hijabea.ico'); ?>" rel="icon">
    <link rel="icon" href="<?= base_url('assets/img/logo2.jpeg'); ?>">
    <link href="<?= base_url('assets/css/styles.css'); ?>" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>

<header class="header-area header-sticky">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <nav class="main-nav">
          <!-- LOGO dan Brand -->
          <a href="/" class="logo">
            <img src="<?= base_url('assets/img/profil/' . $profil['logo_perusahaan']); ?>" width="30px" style="margin-right:10px" alt="<?= $profil['nama_perusahaan']; ?>">
            <?= $profil['nama_perusahaan']; ?>
          </a>

          <!-- MENU -->
          <ul class="nav">
            <li><a href="<?= base_url($lang . '/') ?>" class="<?= isset($data['activeMenu']) && $data['activeMenu'] === 'home' ? 'active' : '' ?>"><?= lang('bahasa.Beranda'); ?></a></li>
            <li><a href="<?= base_url($lang . '/' . $aboutLink) ?>" class="<?= isset($data['activeMenu']) && $data['activeMenu'] === 'about' ? 'active' : '' ?>"><?= lang('bahasa.Tentang'); ?></a></li>
            <li><a href="<?= base_url($lang . '/' . $productLink) ?>" class="<?= isset($activeMenu) && $activeMenu === 'product' ? 'active' : '' ?>"><?= lang('bahasa.Produk'); ?></a></li>

            <!-- Aktivitas Dropdown -->
            <li class="has-sub">
              <a href="javascript:void(0)" class="<?= (uri_string() === 'activity' || str_contains(uri_string(), 'activity')) ? 'active' : '' ?>"><?= lang('bahasa.Aktivitas'); ?></a>
              <ul class="sub-menu">
                <li><a href="<?= base_url($lang . '/' . $activityLink) ?>"><?= $lang == 'id' ? 'Semua Aktivitas' : 'All Activity'; ?></a></li>
                <?php if (!empty($kategoriAktivitasLinks)): foreach ($kategoriAktivitasLinks as $kategori): ?>
                  <li><a href="<?= $kategori['url']; ?>"><?= $kategori['name']; ?></a></li>
                <?php endforeach; endif; ?>
              </ul>
            </li>

            <!-- Artikel Dropdown -->
            <li class="has-sub">
              <a href="javascript:void(0)" class="<?= (uri_string() === 'article' || str_contains(uri_string(), 'article')) ? 'active' : '' ?>"><?= lang('bahasa.Artikel'); ?></a>
              <ul class="sub-menu">
                <li><a href="<?= base_url($lang . '/' . $articleLink) ?>"><?= $lang == 'id' ? 'Semua Artikel' : 'All Article'; ?></a></li>
                <?php if (!empty($categoryLinks)): foreach ($categoryLinks as $kategori): ?>
                  <li><a href="<?= $kategori['url']; ?>"><?= $kategori['name']; ?></a></li>
                <?php endforeach; endif; ?>
              </ul>
            </li>

            <li><a href="<?= base_url($lang . '/' . $contactLink) ?>" class="<?= isset($activeMenu) && $activeMenu === 'contact' ? 'active' : '' ?>"><?= lang('bahasa.Kontak'); ?></a></li>

            <!-- Language Dropdown -->
            <li class="has-sub">
              <a href="#"><span><?= $lang === 'en' ? 'English' : 'Indonesia'; ?></span></a>
                <ul class="sub-menu">
                    <li>
                    <a href="<?= $indonesia_url; ?>" class="<?= $lang === 'id' ? 'active disabled' : '' ?>">
                        <img src="<?= base_url('assets/img/logo/indonesia.jpg'); ?>" alt="Indonesia" style="width:20px; margin-right:5px;">
                        Indonesia
                    </a>
                    </li>
                    <li>
                    <a href="<?= $english_url; ?>" class="<?= $lang === 'en' ? 'active disabled' : '' ?>">
                        <img src="<?= base_url('assets/img/logo/english.jpg'); ?>" alt="English" style="width:20px; margin-right:5px;">
                        English
                    </a>
                    </li>
                </ul>
            </li>
          </ul>
          <a class='menu-trigger'>
            <span>Menu</span>
          </a>
        </nav>
      </div>
    </div>
  </div>
</header>    

    <?= $this->renderSection('content'); ?>

    <section id="footer" class="footer-section">
        <div class="container-fluid">
            <div class="container">
                <div class="row text-center text-lg-start">
                    <div class="col-lg-4 col-md-6 mb-4">
                        <h5 class="title">
                            <a href="/">
                                <img src="<?= base_url('assets/img/profil/' . $profil['logo_perusahaan']); ?>" alt="<?= $lang == 'id' ? $profil['alt_logo_perusahaan_id'] : $profil['alt_logo_perusahaan_en']; ?>" style="width: 30px; margin-right: 10px;">
                            </a>Hijabea
                        </h5>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5><?= lang('bahasa.headerLink'); ?></h5>
                        <ul class="list-unstyled">
                            <li>
                                <a href="<?= base_url($lang . '/' . $homeLink) ?>"
                                    class="<?= isset($data['activeMenu']) && $data['activeMenu'] === 'home' ? 'active' : '' ?>" style="color: white; text-decoration: none;">
                                    <?= lang('bahasa.Beranda'); ?>
                                </a>
                            </li>
                            <li><a style="color: white; text-decoration: none;" href="<?= base_url($lang . '/' . $aboutLink) ?>" class="<?= isset($data['activeMenu']) && $data['activeMenu'] === 'about' ? 'active' : '' ?>"><?= lang('bahasa.Tentang'); ?></a></li>
                            <li><a style="color: white; text-decoration: none;" style="color: white; text-decoration: none;" href="<?= base_url($lang . '/' . $articleLink) ?>" class="<?= isset($data['activeMenu']) && $data['activeMenu'] === 'article' ? 'active' : '' ?>"><?= lang('bahasa.Artikel'); ?></a></li>
                            <li><a style="color: white; text-decoration: none;" href="<?= base_url($lang . '/' . $productLink) ?>" class="<?= isset($activeMenu) && $activeMenu === 'product' ? 'active' : '' ?>"><?= lang('bahasa.Produk'); ?></a></li>
                            <li><a style="color: white; text-decoration: none;" href="<?= base_url($lang . '/' . $contactLink) ?>" class="<?= isset($data['activeMenu']) && $data['activeMenu'] === 'contact' ? 'active' : '' ?>"><?= lang('bahasa.Kontak'); ?></a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5><?= lang('bahasa.headerService'); ?></h5>
                        <ul class="list-unstyled">
                            <?php if (!empty($kategori_teratas) && is_array($kategori_teratas)): ?>
                                <?php foreach ($kategori_teratas as $kategori): ?>
                                    <li>
                                        <a style="color: white; text-decoration: none;" href="<?= base_url("id/artikel/" . $kategori['slug_kategori_id']) ?>">
                                            <?= $kategori['nama_kategori_id']; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>No categories available</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4 text-center text-lg-start">
                        <h5><?= lang('bahasa.sosmedLink'); ?></h5>
                        <ul class="list-unstyled">
                            <?php if (!empty($sosmed) && is_array($sosmed)): ?>
                                <?php foreach ($sosmed as $s): ?>
                                    <li>
                                        <a style="color: white; text-decoration: none;" href="<?= $s['link_sosmed']; ?>" target="_blank">
                                            <img src="<?= base_url('assets/img/logo/' . $s['logo_sosmed']); ?>" alt="<?= $s['nama_sosmed']; ?>" style="width: 20px; height: 20px; margin-right: 5px;">
                                            <?= $s['nama_sosmed']; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>No social media available</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4 text-center text-lg-start">
                        <h5><?= lang('bahasa.marketplaceLink'); ?></h5>
                        <ul class="list-unstyled">
                            <?php if (!empty($marketplace) && is_array($marketplace)): ?>
                                <?php foreach ($marketplace as $s): ?>
                                    <li>
                                        <a style="color: white; text-decoration: none;" href="<?= $s['link_marketplace']; ?>" target="_blank">
                                            <img src="<?= base_url('assets/img/logo/' . $s['logo_marketplace']); ?>" alt="<?= $s['nama_marketplace']; ?>" style="width: 20px; height: 20px; margin-right: 5px;">
                                            <?= $s['nama_marketplace']; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>No social media available</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="deskripsi text-center">
                        <p>Copyright © 2022 EduWell Co., Ltd. All Rights Reserved.</p>
                        <p>Design: TemplateMo</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/isotope.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/owl-carousel.js') ?>"></script>
    <script src="<?= base_url('assets/js/lightbox.js') ?>"></script>
    <script src="<?= base_url('assets/js/tabs.js') ?>"></script>
    <script src="<?= base_url('assets/js/video.js') ?>"></script>
    <script src="<?= base_url('assets/js/slick-slider.js') ?>"></script>
    <script src="<?= base_url('assets/js/custom.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let navLinks = document.querySelectorAll(".nav-link");

            navLinks.forEach(link => {
                if (link.href === window.location.href) {
                    link.classList.add("active");
                }

                link.addEventListener("click", function() {
                    navLinks.forEach(nav => nav.classList.remove("active"));

                    this.classList.add("active");
                });
            });
        });
    </script>
</body>

</html>