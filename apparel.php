<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apparel & Merchandise - Brader Alby Jaya Motor</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <link rel="stylesheet" href="style2.css">
    <link rel="icon" type="image/png" href="img/logo only.png">
</head>

<body>

    <?php include 'header.php'; ?>

    <main class="main">
        <section class="page-header">
            <div class="page-header__container container">
                <h1 class="page-header__title reveal-fade">BAJM Official Apparel</h1>
                <p class="page-header__subtitle reveal-fade" data-delay="100">Tampil Keren Saat Sunmori & Harian</p>
            </div>
        </section>

        <section class="apparel section" id="apparel">
            <div class="container">
                <div class="section__title-center reveal-fade">
                    <h2>Katalog Produk</h2>
                    <span class="section__subtitle">Pilih Kategori</span>
                </div>

                <div class="apparel__filters reveal-fade">
                    <button class="apparel__item active-apparel" data-filter="all">Semua</button>
                    <button class="apparel__item" data-filter="tshirt">Kaos & Jersey</button>
                    <button class="apparel__item" data-filter="outerwear">Jaket & Hoodie</button>
                    <button class="apparel__item" data-filter="gear">Riding Gear</button>
                    <button class="apparel__item" data-filter="acc">Aksesoris</button>
                    <button class="apparel__item" data-filter="religi">Religion</button>
                </div>

                <div class="apparel__container grid">

                    <article class="apparel__card tshirt reveal-up"
                        data-name="T-Shirt BAJM Official V1"
                        data-category="Kaos &amp; Jersey"
                        data-price="Rp 105.000"
                        data-tag="Best Seller"
                        data-desc="Kaos resmi komunitas Brader Alby Jaya Motor edisi pertama. Berbahan Cotton Combed 30s yang nyaman dipakai harian maupun saat touring. Sablon plastisol tahan lama dengan logo BAJM di dada kiri dan grafis besar di punggung."
                        data-specs="Bahan: Cotton Combed 24s|Sablon: Plastisol (Tahan Lama)|Ukuran: S / M / L / XL / XXL|Warna: Navy &amp; Putih|Cara Cuci: Balik kiri, jangan diputar"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20T-Shirt%20Official%20V1"
                        data-images="img/apparel/Short Sleeve2.png|img/apparel/kaos tampak depan.png|img/apparel/kaos tampak kanan.png|img/apparel/kaos tampak belakang.png|img/apparel/kaos tampak kiri.png">
                        <div class="apparel__img-box">
                            <img src="img/apparel/Short Sleeve1.png" alt="Kaos BAJM" class="apparel__img">
                            <div class="apparel__tag">Best Seller</div>
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">T-Shirt BAJM Official V1</h3>
                            <span class="apparel__category">Kaos & Jersey</span>
                            <span class="apparel__price">Rp 105.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20T-Shirt%20Official%20V1" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>

                    <article class="apparel__card tshirt reveal-up"
                        data-name="T-Shirt BAJM Official V2"
                        data-category="Kaos &amp; Jersey"
                        data-price="Rp 125.000"
                        data-tag=""
                        data-desc="Kaos resmi komunitas Brader Alby Jaya Motor edisi pertama. Berbahan Cotton Combed 24s yang nyaman dipakai harian maupun saat touring. Sablon plastisol tahan lama dengan logo BAJM di dada kiri dan grafis besar di punggung."
                        data-specs="Bahan: Cotton Combed 24s|Sablon: Plastisol (Tahan Lama)|Ukuran: S / M / L / XL / XXL|Warna: Navy &amp; Putih|Cara Cuci: Balik kiri, jangan diputar"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20T-Shirt%20Official%20V1"
                        data-images="img/apparel/Long Sleeve1.png|img/apparel/Long Sleeve2.png">
                        <div class="apparel__img-box">
                            <img src="img/apparel/Long Sleeve1.png" alt="Kaos BAJM" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">T-Shirt BAJM Official V2</h3>
                            <span class="apparel__category">Kaos & Jersey</span>
                            <span class="apparel__price">Rp 125.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20T-Shirt%20Official%20V2" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>

                    <article class="apparel__card outerwear reveal-up" data-delay="100"
                        data-name='Hoodie Sunmori'
                        data-category="Jaket &amp; Hoodie"
                        data-price="Rp 250.000"
                        data-tag=""
                        data-desc="Hoodie premium edisi terbatas dengan tema Sunmori. Cocok untuk riding pagi hari atau sekadar nongkrong bareng komunitas. Terdapat kantong depan kangaroo pocket dan tali hoodie berwarna kontras."
                        data-specs="Bahan: Fleece Tebal 360gsm|Kantong: Kangaroo Pocket|Ukuran: S / M / L / XL / XXL|Warna: Biru Navy|Hoodie: Bertali, bisa diatur"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Hoodie%20Sunmori"
                        data-images="img/apparel/jaket1.png|img/apparel/jaket2.png">
                        <div class="apparel__img-box">
                            <img src="img/apparel/jaket1.png" alt="Hoodie Sunmori" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Jaket Sunmori "BAJM"</h3>
                            <span class="apparel__category">Jaket & Hoodie</span>
                            <span class="apparel__price">Rp 200.000</span>  
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Hoodie%20Sunmori" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>

                    <article class="apparel__card outerwear reveal-up" data-delay="100"
                        data-name='Hoodie Sunmori "BAJM"'
                        data-category="Jaket &amp; Hoodie"
                        data-price="Rp 650.000"
                        data-tag=""
                        data-desc="Hoodie premium edisi terbatas dengan tema petir dan latar belakang batik BAJM. Cocok untuk riding pagi hari atau sekadar nongkrong bareng komunitas. Terdapat kantong depan kangaroo pocket dan tali hoodie berwarna biru gelap."
                        data-specs="Bahan: Cotton Fleece Tebal 360gsm|Kantong: Kangaroo Pocket|Ukuran: S / M / L / XL / XXL-4XL + Rp10k|Warna: Hitam|Hoodie: Bertali, bisa diatur"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Hoodie%20Sunmori"
                        data-images="img/apparel/Hoodie2.png|img/apparel/apparel2/hoodie2.jpg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/hoodie.jpg" alt="Hoodie Sunmori" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Jaket Sunmori "BAJM"</h3>
                            <span class="apparel__category">Jaket & Hoodie</span>
                            <span class="apparel__price">Rp 650.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Hoodie%20Sunmori" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>

                    <article class="apparel__card gear reveal-up" data-delay="200"
                        data-name="Sarung Tangan Full Finger"
                        data-category="Riding Gear"
                        data-price="Rp 375.000"
                        data-tag=""
                        data-desc="Sarung tangan riding full finger dengan pelindung knuckle. Cocok untuk touring jarak jauh maupun harian. Material kulit sintetis di bagian luar dan fleece lembut di dalam untuk kenyamanan maksimal."
                        data-specs="Material Luar: Kulit Sintetis|Material Dalam: Fleece Lembut|Pelindung: Knuckle Hard Shell|Ukuran: S / M / L / XL|Cocok untuk: Trail &amp; Road Riding"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Sarung%20Tangan"
                        data-images="img/apparel/apparel2/sarung-tangan.jpg|img/apparel/sarungTangan.jpeg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/sarung-tangan.jpg" alt="Gloves" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Sarung Tangan Full Finger</h3>
                            <span class="apparel__category">Riding Gear</span>
                            <span class="apparel__price">Rp 375.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Sarung%20Tangan" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>

                    <article class="apparel__card acc reveal-up"
                        data-name="Tumbler BAJM"
                        data-category="Aksesoris"
                        data-price="Rp 200.000"
                        data-tag=""
                        data-desc="Tumbler resmi dari bengkel BAJM, dengan logo keren BAJM yang menarik. cocok untuk kamu yang suka bepergian tapi butuh sesuatu yang simple untuk air panas atau air dinginmu."
                        data-specs="Model: Tumbler Unisex|Logo: sablon|Bahan: Alumunium dan kaca|Ukuran: One Size Fits All"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Tumbler"
                        data-images="img/apparel/tumbler.png">
                        <div class="apparel__img-box">
                            <img src="img/apparel/tumbler.png" alt="Topi" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Tumbler BAJM</h3>
                            <span class="apparel__category">Aksesoris</span>
                            <span class="apparel__price">Rp 200.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Tumbler" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>

                    <article class="apparel__card acc reveal-up" data-delay="100"
                        data-name="Dompet Kulit BAJM"
                        data-category="Aksesoris"
                        data-price="Rp 300.000"
                        data-tag="New Arrival"
                        data-desc="Dompet ekslusif BAJM yang terbuat dari bahan kulit sintetis, cocok untuk kamu yang suka dengan gaya clasic dan old money."
                        data-specs="Bahan: Kulit sintetis|Ukuran: 9 x 10 cm"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Jersey"
                        data-images="img/apparel/apparel2/dompet.jpg|img/apparel/dompet.jpeg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/dompet.jpg" alt="Jersey" class="apparel__img">
                            <div class="apparel__tag">New Arrival</div>
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Dompet Kulit BAJM</h3>
                            <span class="apparel__category">Aksesoris</span>
                            <span class="apparel__price">Rp 300.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Dompet" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>

                    <article class="apparel__card acc reveal-up" data-delay="200"
                        data-name="Tas Slempang"
                        data-category="Aksesoris"
                        data-price="Rp 400.000"
                        data-tag=""
                        data-desc="Tas Slempang dengan warna Navy blue dan sedikit tambahan logo BAJM memberikan kesan elegan, cocok untuk harian dan dibawa sunmori. 1 kompartemen utama dan tambahan 2 kompartemen sebagai pendukung."
                        data-specs="Bahan : canvas | Pengguna : Unisex"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Tas20%Slempang"
                        data-images="img/apparel/apparel2/tas.jpg|img/apparel/tasSlempang.jpeg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/tas.jpg" alt="tasSlempang" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Tas Slempang</h3>
                            <span class="apparel__category">Aksesoris</span>
                            <span class="apparel__price">Rp 400.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Tas20%Slempang" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>

                    <article class="apparel__card religi reveal-up"
                        data-name="kemeja"
                        data-category="JReligion"
                        data-price="Rp 700.000"
                        data-tag=""
                        data-desc="Kemeja biru navy dengan sediikit acsen batik BAJM di bagian depan dan pergelangan tangan, serta logo BAJM di bagian belakang atau punggung"
                        data-specs="Bahan Luar: Cotton|Ukuran: M / L / XL / XXL|Warna: Navy x Cream"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Kemeja20%Koko"
                        data-images="img/apparel/apparel2/koko.jpg|img/apparel/apparel2/kokok2.jpg|img/apparel/Koko.png">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/Koko.jpg" alt="koko" class="apparel__img">
                            <div class="apparel__tag">Limited</div>
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Kemeja Koko BAJM Edition</h3>
                            <span class="apparel__category">Jaket & Hoodie</span>
                            <span class="apparel__price">Rp 700.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Kemeja%20Koko" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>

                    <article class="apparel__card gear reveal-up" data-delay="100"
                        data-name="ransel"
                        data-category="Riding Gear"
                        data-price="Rp 800.000"
                        data-tag=""
                        data-desc="Tas ransel universal cocok untuk berbagai kegiatan outdoor kamu, mulai dari hiking, sekolah, kuliah, atau sekedar pelengkap aksesoris harianmu. dengan bahan canvas dan strap berbusa sehingga nyaman untuk kegiatan harian."
                        data-specs="bahan : Canvas|Ukuran: One Size 30 Liter"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20ransel"
                        data-images="img/apparel/apparel2/tas-ransel.jpg|img/apparel/ransel.jpeg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/tas-ransel.jpg" alt="ransel" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Ransel BAJM</h3>
                            <span class="apparel__category">Riding Gear</span>
                            <span class="apparel__price">Rp 800.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Ransel" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card acc reveal-up" data-delay="100"
                        data-name="Totebag"
                        data-category="Aksesoris"
                        data-price="Rp 11.000"
                        data-tag=""
                        data-desc="Totebag berwarna biru navy dengan acsen batik dan logo BAJM cocok untuk kegiatan harian seperti belanja ringan."
                        data-specs="bahan : Canvas|Ukuran: One Size 30 Liter"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Totebag"
                        data-images="img/apparel/Totebag.png">
                        <div class="apparel__img-box">
                            <img src="img/apparel/Totebag.png" alt="Totebag" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Totebag BAJM</h3>
                            <span class="apparel__category">Aksesoris</span>
                            <span class="apparel__price">Rp 11.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Totebag" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card acc reveal-up" data-delay="100"
                        data-name="Topi"
                        data-category="Aksesoris"
                        data-price="Rp 105.000"
                        data-tag=""
                        data-desc="Topi harian yang kece dengan logo BAJM yang modern."
                        data-specs="bahan : Canvas"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20topi"
                        data-images="img/apparel/Topi.png">
                        <div class="apparel__img-box">
                            <img src="img/apparel/Topi.png" alt="topi" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Topi BAJM</h3>
                            <span class="apparel__category">Aksesoris</span>
                            <span class="apparel__price">Rp 105.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20topi" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card acc reveal-up" data-delay="100"
                        data-name="payung"
                        data-category="Aksesoris"
                        data-price="Rp 160.000"
                        data-tag=""
                        data-desc="Payung yang cukup lebar sangat cocok dipake dikala hujan atau panas, payung ini cocok banget buat kamu yang gengsi pake payung bikin nambah kece."
                        data-specs=""
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20payung"
                        data-images="img/apparel/Payung.png">
                        <div class="apparel__img-box">
                            <img src="img/apparel/Payung.png" alt="ransel" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Payung</h3>
                            <span class="apparel__category">Aksesoris</span>
                            <span class="apparel__price">Rp 160.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Payung" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card religi reveal-up" data-delay="100"
                        data-name="Peci"
                        data-category="Aksesoris"
                        data-price="Rp 150.000"
                        data-tag=""
                        data-desc="Perpaduan warna navy yang elegan dengan aksen motif labirin di bagian brim memberikan kesan eksklusif dan beda dari peci biasa. Pas banget buat kamu yang ingin tampil syar'i namun tetap berjiwa muda."
                        data-specs="Bahan: Katun adem | Adjustable: include | Versatile: Cocok buat ke masjid, kantor, atau sekadar kopi darat bareng temen"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Peci"
                        data-images="img/apparel/apparel2/miki.jpg|img/apparel/Peci.png">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/miki.jpg" alt="miki hat" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Miki Hat Premium</h3>
                            <span class="apparel__category">Aksesoris</span>
                            <span class="apparel__price">Rp 150.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Peci" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card religi reveal-up" data-delay="100"
                        data-name="Sarung"
                        data-category="Religion"
                        data-price="Rp 600.000"
                        data-tag=""
                        data-desc="Elevate your look with BAJM Sarung. ✨Perpaduan desain futuristik dan kenyamanan maksimal. Tampil beda di setiap momen ibadah atau acara formal."
                        data-specs="Bahan: adem | Versatile: Cocok buat ibadah sholat, ngaji, atau sekadar kopi darat bareng temen"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Sarug"
                        data-images="img/apparel/apparel2/sarung.jpg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/sarung.jpg" alt="miki hat" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Sarung</h3>
                            <span class="apparel__category">Kaos & Jersey</span>
                            <span class="apparel__price">Rp 600.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20sarung" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card gear reveal-up" data-delay="100"
                        data-name="Helmet"
                        data-category="Riding Gear"
                        data-price="Rp 1.500.000"
                        data-tag=""
                        data-desc="Ride with Pride, Protect with Style. BAJM Helm hadir dengan desain aerodinamis dan motif eksklusif yang bikin kamu jadi pusat perhatian di jalanan."
                        data-specs="Bahan: adem | Versatile: Cocok buat ibadah sholat, ngaji, atau sekadar kopi darat bareng temen"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Helmet"
                        data-images="img/apparel/apparel2/helm.jpg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/helm.jpg" alt="miki hat" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Helm full face</h3>
                            <span class="apparel__category">Aksesoris</span>
                            <span class="apparel__price">Rp 1.500.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Helmet" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card gear reveal-up" data-delay="100"
                        data-name="wearpack"
                        data-category="Riding Gear"
                        data-price="Rp 900.000"
                        data-tag=""
                        data-desc="Tampil profesional dan penuh gaya di lintasan dengan Racing Suit Custom BAJM. Dirancang khusus untuk memberikan kenyamanan maksimal dan tampilan eksklusif bagi para penggemar otomotif maupun tim balap."
                        data-specs="Bahan: American Drill | ukuran: S, M, L, XL | Big Size: XXL-4XL (tambahan biaya Rp10.000)."
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20wearpack"
                        data-images="img/apparel/apparel2/jaket-celana.jpg|img/apparel/apparel2/jaket-celana2.jpg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/jaket-celana.jpg" alt="miki hat" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Racing Suit Custom</h3>
                            <span class="apparel__category">Riding Gear</span>
                            <span class="apparel__price">Rp 900.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Wearpack" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card gear reveal-up" data-delay="100"
                        data-name="Celana Jeans"
                        data-category="Riding Gear"
                        data-price="Rp 550.000"
                        data-tag=""
                        data-desc="Tampil kasual dan tangguh dengan celana denim kustom yang dirancang khusus untuk komunitas otomotif. Menggabungkan gaya klasik stonewashed dengan detail identitas yang eksklusif."
                        data-specs="Bahan: Denim | ukuran: S, M, L, XL | Big Size: XXL-4XL (tambahan biaya Rp10.000)."
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Jeans"
                        data-images="img/apparel/apparel2/jeans.jpg|img/apparel/apparel2/jeans2.jpg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/jeans.jpg" alt="miki hat" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Denim Jeans</h3>
                            <span class="apparel__category">Riding Gear</span>
                            <span class="apparel__price">Rp 550.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Wearpack" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card religi reveal-up" data-delay="100"
                        data-name="Mukena"
                        data-category="Ibadah"
                        data-price="Rp 850.000"
                        data-tag=""
                        data-desc="Hadirkan kekhusyukan ibadah dengan sentuhan kemewahan dan kenyamanan maksimal. BAJM Mukena dirancang dengan estetika modern namun tetap menjaga nilai-nilai kesantunan."
                        data-specs="Ukuran: One size."
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20mukena"
                        data-images="img/apparel/apparel2/mukena.jpg|img/apparel/apparel2/mukena2.jpg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/mukena.jpg" alt="mukena" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Mukena</h3>
                            <span class="apparel__category">Peralatan Ibadah</span>
                            <span class="apparel__price">Rp 850.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Mukena" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card tshirt reveal-up" data-delay="100"
                        data-name="BAJM Polo T-shirt"
                        data-category="Kaos &amp; jersey "
                        data-price="Rp 300.000"
                        data-tag=""
                        data-desc="Tampil rapi namun tetap santai dengan BAJM Signature Polo Shirt. Didesain dengan sentuhan grafis khas yang memberikan kesan eksklusif dan profesional bagi penggunanya."
                        data-specs="Bahan: Cotton Pique CVC 24s | ukuran: S, M, L, XL | Big Size: XXL-4XL (tambahan biaya Rp10.000)."
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20kaos-polo"
                        data-images="img/apparel/apparel2/tshert.jpg|img/apparel/apparel2/tshert2.jpg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/tshert.jpg" alt="polo" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">BAJM Signature Polo T-Shirt</h3>
                            <span class="apparel__category">Kaos Casual</span>
                            <span class="apparel__price">Rp 300.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20kaos-polo" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card acc reveal-up" data-delay="100"
                        data-name="Aksesoris"
                        data-category="aksesoris"
                        data-price="Rp 50.000"
                        data-tag=""
                        data-desc="Lengkapi gaya otomotifmu dengan BAJM Gelang. Aksesori simpel namun ikonik yang dirancang khusus untuk menunjukkan identitasmu sebagai bagian dari komunitas Brader Alby Jaya Motor."
                        data-specs="Bahan: Silicone/Rubber"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20gelang"
                        data-images="img/apparel/apparel2/gelang.jpg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/gelang.jpg" alt="gelang" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">BAJM Signature Rubber Wristband</h3>
                            <span class="apparel__category">Aksespris Gelang</span>
                            <span class="apparel__price">Rp 50.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Gelang" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>
                    <article class="apparel__card acc reveal-up" data-delay="100"
                        data-name="Aksesoris"
                        data-category="aksesoris"
                        data-price="Rp 50.000"
                        data-tag=""
                        data-desc="Lengkapi gaya streetwear atau riding-mu dengan BAJM Kaus Kaki. Dirancang dengan material premium untuk memberikan kenyamanan ekstra di setiap langkah."
                        data-specs="Bahan: Cotton Combed yang lembut"
                        data-wa="Halo%20BAJM,%20saya%20mau%20pesan%20Kaos-Kaki"
                        data-images="img/apparel/apparel2/kaus kaki.jpg">
                        <div class="apparel__img-box">
                            <img src="img/apparel/apparel2/kaus kaki.jpg" alt="Kaos-Kaki" class="apparel__img">
                            <button class="apparel__quick-view" aria-label="Lihat Detail"><i class='bx bx-search-alt'></i></button>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">BAJM Signature Socks – Navy Edition</h3>
                            <span class="apparel__category">Aksespris</span>
                            <span class="apparel__price">Rp 50.000</span>
                            <div class="apparel__actions">
                                <button class="button button--outline apparel__detail-btn"><i class='bx bx-info-circle'></i> Detail</button>
                                <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Kaos-Kaki" target="_blank" class="button button--primary apparel__button"><i class='bx bxl-whatsapp'></i> Beli</a>
                            </div>
                        </div>
                    </article>

                </div>
            </div>
        </section>
    </main>

    <!-- ===== POPUP MODAL DETAIL PRODUK ===== -->
    <div class="apparel-modal" id="apparel-modal">
        <div class="apparel-modal__overlay" id="apparel-modal-overlay"></div>
        <div class="apparel-modal__box">
            <button class="apparel-modal__close" id="apparel-modal-close">
                <i class='bx bx-x'></i>
            </button>
            <div class="apparel-modal__content">
                <div class="apparel-modal__gallery">
                    <div class="apparel-modal__main-img-box">
                        <img src="" alt="" class="apparel-modal__main-img" id="modal-main-img">
                    </div>
                    <div class="apparel-modal__thumbs" id="modal-thumbs"></div>
                </div>
                <div class="apparel-modal__info">
                    <span class="apparel-modal__category" id="modal-category"></span>
                    <h2 class="apparel-modal__title" id="modal-title"></h2>
                    <span class="apparel-modal__price" id="modal-price"></span>
                    <p class="apparel-modal__desc" id="modal-desc"></p>
                    <div class="apparel-modal__specs-title"><i class='bx bx-list-check'></i> Spesifikasi</div>
                    <ul class="apparel-modal__specs" id="modal-specs"></ul>
                    <a href="#" target="_blank" class="button button--primary apparel-modal__cta" id="modal-cta">
                        <i class='bx bxl-whatsapp'></i> Beli via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <a href="#" class="scrollup" id="scroll-up">
        <i class='bx bx-up-arrow-alt scrollup__icon'></i>
    </a>

    <script src="script.js"></script>
</body>

</html>   