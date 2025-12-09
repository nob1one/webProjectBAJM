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
                </div>

                <div class="apparel__container grid">

                    <article class="apparel__card mix tshirt reveal-up">
                        <div class="apparel__img-box">
                            <img src="https://placehold.co/400x400/00032B/DFC1A5?text=Kaos+BAJM+V1" alt="Kaos BAJM" class="apparel__img">
                            <div class="apparel__tag">Best Seller</div>
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">T-Shirt BAJM Official V1</h3>
                            <span class="apparel__category">Kaos & Jersey</span>
                            <span class="apparel__price">Rp 120.000</span>
                            <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20T-Shirt%20Official%20V1" target="_blank" class="button button--primary apparel__button">
                                Beli Sekarang <i class='bx bx-shopping-bag'></i>
                            </a>
                        </div>
                    </article>

                    <article class="apparel__card mix outerwear reveal-up" data-delay="100">
                        <div class="apparel__img-box">
                            <img src="https://placehold.co/400x400/333/FFF?text=Hoodie+Sunmori" alt="Hoodie Sunmori" class="apparel__img">
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Hoodie Sunmori "Gaspol"</h3>
                            <span class="apparel__category">Jaket & Hoodie</span>
                            <span class="apparel__price">Rp 250.000</span>
                            <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Hoodie%20Sunmori" target="_blank" class="button button--primary apparel__button">
                                Beli Sekarang <i class='bx bx-shopping-bag'></i>
                            </a>
                        </div>
                    </article>

                    <article class="apparel__card mix gear reveal-up" data-delay="200">
                        <div class="apparel__img-box">
                            <img src="https://placehold.co/400x400/555/FFF?text=Gloves+Racing" alt="Gloves" class="apparel__img">
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Sarung Tangan Full Finger</h3>
                            <span class="apparel__category">Riding Gear</span>
                            <span class="apparel__price">Rp 85.000</span>
                            <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Sarung%20Tangan" target="_blank" class="button button--primary apparel__button">
                                Beli Sekarang <i class='bx bx-shopping-bag'></i>
                            </a>
                        </div>
                    </article>

                    <article class="apparel__card mix acc reveal-up">
                        <div class="apparel__img-box">
                            <img src="https://placehold.co/400x400/000/FFF?text=Topi+Snapback" alt="Topi" class="apparel__img">
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Topi Snapback BAJM</h3>
                            <span class="apparel__category">Aksesoris</span>
                            <span class="apparel__price">Rp 65.000</span>
                            <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Topi" target="_blank" class="button button--primary apparel__button">
                                Beli Sekarang <i class='bx bx-shopping-bag'></i>
                            </a>
                        </div>
                    </article>

                    <article class="apparel__card mix tshirt reveal-up" data-delay="100">
                        <div class="apparel__img-box">
                            <img src="https://placehold.co/400x400/222/FFF?text=Jersey+Trail" alt="Jersey" class="apparel__img">
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Jersey Trail Dry-Fit</h3>
                            <span class="apparel__category">Kaos & Jersey</span>
                            <span class="apparel__price">Rp 150.000</span>
                            <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Jersey" target="_blank" class="button button--primary apparel__button">
                                Beli Sekarang <i class='bx bx-shopping-bag'></i>
                            </a>
                        </div>
                    </article>

                    <article class="apparel__card mix acc reveal-up" data-delay="200">
                        <div class="apparel__img-box">
                            <img src="https://placehold.co/400x400/444/FFF?text=Keychain" alt="Keychain" class="apparel__img">
                        </div>
                        <div class="apparel__content">
                            <h3 class="apparel__title">Gantungan Kunci Karet</h3>
                            <span class="apparel__category">Aksesoris</span>
                            <span class="apparel__price">Rp 15.000</span>
                            <a href="https://wa.me/6287723477387?text=Halo%20BAJM,%20saya%20mau%20pesan%20Gantungan%20Kunci" target="_blank" class="button button--primary apparel__button">
                                Beli Sekarang <i class='bx bx-shopping-bag'></i>
                            </a>
                        </div>
                    </article>

                </div>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <a href="#" class="scrollup" id="scroll-up">
        <i class='bx bx-up-arrow-alt scrollup__icon'></i>
    </a>

    <script src="script.js"></script>
</body>

</html>