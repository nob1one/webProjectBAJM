<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Brader Alby Jaya Motor</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="img/logo only.png">

    <link rel="stylesheet" href="style2.css">
</head>

<body>

    <?php include "header.php";?>

    <main class="main">
        <section class="page-header">
            <div class="page-header__container container">
                <h1 class="page-header__title reveal-fade">Tentang Kami</h1>
                <p class="page-header__subtitle reveal-fade" data-delay="200">Sejarah, Visi, dan Misi Brader Alby Jaya
                    Motor</p>
            </div>
        </section>

        <div class="page-content">
            <section class="profile section" id="about-profile">
                <div class="profile__container container grid">
                    <div class="profile__data reveal-left">
                        <span class="section__subtitle">Profil Perusahaan</span>
                        <h2 class="section__title">Brader Alby Jaya Motor (BAJM)</h2>

                        <div class="profile__description expanded">
                            <p class="profile__desc-full">
                                Berdiri sejak tahun 2010, Brader Alby Jaya Motor (BAJM) telah menjadi pilar utama dalam
                                pemenuhan kebutuhan sparepart dan servis otomotif di Tasikmalaya. Kami bermula dari toko
                                kecil dengan mimpi besar: memberikan solusi otomotif yang jujur, berkualitas, dan
                                terjangkau.
                                <br><br>
                                Kini, BAJM telah berkembang menjadi distributor sparepart terkemuka sekaligus bengkel
                                modern yang dipercaya ribuan pelanggan. Kami berkomitmen menyediakan produk orisinal
                                dari berbagai merek ternama dan layanan servis profesional dengan mekanik berpengalaman.
                                Dedikasi kami adalah memastikan setiap kendaraan mendapatkan perawatan terbaik dan
                                setiap pelanggan mendapatkan kepuasan.
                            </p>
                        </div>
                    </div>

                    <div class="profile__image-wrapper reveal-right">
                        <img src="img/LOGO ALBI.jpg" alt="Foto Tim BAJM" class="profile__image">
                    </div>
                </div>
            </section>

            <section class="visi-misi section" id="visi-misi">
                <div class="container grid">
                    <div class="visi-misi__container reveal-left" data-delay="200">
                        <h3 class="visi-misi__title">Visi Kami</h3>
                        <p>Menjadi bengkel motor yang jujur dan berkualitas, dengan tetap berusaha taat kepada Allah, bekerja secara profesional, serta menggunakan rezeki yang diperoleh untuk kebaikan dan ibadah.</p>
                    </div>

                    <div class="visi-misi__container reveal-right" data-delay="400">
                        <h3 class="visi-misi__title">Misi Kami</h3>
                        <ul class="visi-misi__list">
                            <li>Menjual suku cadang (spare part) motor yang berkualitas dan asli.</li>
                            <li>Melayani pelanggan dengan ramah, cepat, dan jujur.</li>
                            <li>Menyediakan penjualan melalui toko offline dan online agar mudah diakses oleh semua orang.</li>
                            <li>Menjalin kerja sama dengan bengkel serta komunitas motor.</li>
                            <li>belajar dan memperbaiki diri agar menjadi lebih baik dari waktu ke waktu.</li>
                            <li>Menggunakan hasil usaha untuk zakat, infak, dan sedekah.</li>
                            <li>Membahagiakan orang tua, keluarga, dan sesama.</li>
                        </ul>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <?php include "footer.php";?>

    <a href="#" class="scrollup" id="scroll-up">
        <i class='bx bx-up-arrow-alt scrollup__icon'></i>
    </a>

    <script src="script.js"></script>
</body>

</html>