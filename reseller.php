<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Reseller - Brader Alby Jaya Motor</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="img/logo only.png">
    <link rel="stylesheet" href="style2.css">
</head>

<body>

    <?php include "header.php" ?>

    <main class="main">

        <section class="page-header page-header--reseller">
            <div class="page-header__container">
                <h1 class="page-header__title reveal-up">Program Reseller</h1>
                <span class="page-header__subtitle reveal-up" data-delay="100">Solusi Stok Sparepart Bengkel Terpercaya</span>
            </div>
        </section>

        <section class="reseller-hero section">
            <div class="container reseller-hero__container">
                <div class="reseller-hero__content">
                    <span class="reseller-hero__badge reveal-fade">Mitra Resmi BAJM</span>
                    <h1 class="reseller-hero__title reveal-fade" data-delay="100">
                        100+ Mitra Bengkel <br>
                        <span style="color: var(--gold-color);">Telah Bergabung</span>
                    </h1>
                    <p class="reseller-hero__desc reveal-fade" data-delay="200">
                        Lebih dari 100 mitra telah terdaftar dan siap menggunakan layanan suplai sparepart dari Brader Alby Jaya Motor untuk meningkatkan omset bengkel tanpa ribet stok barang.
                    </p>

                    <div class="reseller-hero__stats grid reveal-fade" data-delay="300">
                        <div class="stat-item">
                            <h3>150+</h3>
                            <p>Item Ready</p>
                        </div>
                        <div class="stat-item">
                            <h3>24/7</h3>
                            <p>Support Admin</p>
                        </div>
                        <div class="stat-item">
                            <h3>High</h3>
                            <p>Margin Profit</p>
                        </div>
                    </div>

                    <button class="button button--primary reveal-up" onclick="openResellerModal('Umum')" data-delay="400">
                        Daftar Jadi Mitra <i class='bx bx-right-arrow-alt'></i>
                    </button>
                </div>

                <div class="reseller-hero__image reveal-left" data-delay="200">
                    <img src="img/LOGO ALBI.jpg" alt="Mitra BAJM" class="hero-img-rounded">
                </div>
            </div>
        </section>

        <section class="section bg-light">
            <div class="container">
                <div class="section__header text-center mb-2">
                    <h2 class="section__title-center">Keuntungan Bermitra</h2>
                    <p class="section__subtitle text-center">Kenapa memilih BAJM sebagai supplier utama Anda?</p>
                </div>

                <div class="unggulan__container grid">
                    <article class="unggulan__card reveal-fade" data-delay="100">
                        <div class="icon-box-reseller"><i class='bx bx-line-chart'></i></div>
                        <h3 class="unggulan__title">Margin Tinggi</h3>
                        <p class="unggulan__description">Dapatkan harga grosir tier 1 yang memungkinkan Anda menjual kembali dengan profit maksimal.</p>
                    </article>
                    <article class="unggulan__card reveal-fade" data-delay="200">
                        <div class="icon-box-reseller"><i class='bx bx-package'></i></div>
                        <h3 class="unggulan__title">Stok Terjamin</h3>
                        <p class="unggulan__description">Barang fast-moving selalu ready. Tidak perlu khawatir kehabisan stok item vital.</p>
                    </article>
                    <article class="unggulan__card reveal-fade" data-delay="300">
                        <div class="icon-box-reseller"><i class='bx bx-support'></i></div>
                        <h3 class="unggulan__title">Konsultasi Bisnis</h3>
                        <p class="unggulan__description">Bimbingan gratis manajemen stok dan rekomendasi barang paling laku di pasaran.</p>
                    </article>
                    <article class="unggulan__card reveal-fade" data-delay="400">
                        <div class="icon-box-reseller"><i class='bx bxs-truck'></i></div>
                        <h3 class="unggulan__title">Pengiriman Prioritas</h3>
                        <p class="unggulan__description">Dukungan pengiriman cepat untuk wilayah Tasikmalaya dan ekspedisi murah ke luar kota.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="paket-usaha">
            <div class="container">
                <h2 class="section__title-center reveal-fade">Pilihan Paket Usaha</h2>
                <p class="text-center mb-2 reveal-fade">Pilih paket sesuai budget awal Anda. Semua paket bisa disesuaikan.</p>

                <div class="pricing__container grid">

                    <div class="pricing__card reveal-up" data-delay="100">
                        <div class="pricing__header">
                            <span class="pricing__subtitle">Starter</span>
                            <h3 class="pricing__title">Rp 50 Juta</h3>
                            <p class="pricing__desc">Cocok untuk bengkel pemula / rintisan.</p>
                        </div>
                        <ul class="pricing__list">
                            <li><i class='bx bx-check'></i> 20 Pcs Ban FDR (Campur)</li>
                            <li><i class='bx bx-check'></i> 2 Karton Oli Motul/Shell</li>
                            <li><i class='bx bx-check'></i> 1 Set Kampas Rem (Depan/Blk)</li>
                            <li><i class='bx bx-check'></i> 1 Set Filter Udara</li>
                            <li><i class='bx bx-check'></i> <b>Bonus:</b> Spanduk Bengkel</li>
                        </ul>
                        <div class="pricing__actions">
                            <a href="LINK_GOOGLE_DRIVE_50JT_DISINI" target="_blank" class="button button--link small">
                                <i class='bx bxs-download'></i> Download List Detail
                            </a>
                            <button class="button button--primary button--block" onclick="openResellerModal('Paket 50 Juta')">
                                Pilih Paket Ini
                            </button>
                        </div>
                    </div>

                    <div class="pricing__card pricing__card-active reveal-up" data-delay="200">
                        <div class="pricing__badge">Paling Laris</div>
                        <div class="pricing__header">
                            <span class="pricing__subtitle">Growing</span>
                            <h3 class="pricing__title">Rp 60 Juta</h3>
                            <p class="pricing__desc">Lengkap untuk bengkel menengah.</p>
                        </div>
                        <ul class="pricing__list">
                            <li><i class='bx bx-check'></i> 35 Pcs Ban FDR (Lengkap)</li>
                            <li><i class='bx bx-check'></i> 4 Karton Oli (Matic & Sport)</li>
                            <li><i class='bx bx-check'></i> Paket CVT Upgrade (Roller/Belt)</li>
                            <li><i class='bx bx-check'></i> Sparepart Fast Moving Lengkap</li>
                            <li><i class='bx bx-check'></i> <b>Bonus:</b> Kaos & Tools Kit</li>
                        </ul>
                        <div class="pricing__actions">
                            <a href="LINK_GOOGLE_DRIVE_60JT_DISINI" target="_blank" class="button button--link small">
                                <i class='bx bxs-download'></i> Download List Detail
                            </a>
                            <button class="button button--primary button--block" onclick="openResellerModal('Paket 60 Juta')">
                                Pilih Paket Ini
                            </button>
                        </div>
                    </div>

                    <div class="pricing__card reveal-up" data-delay="300">
                        <div class="pricing__header">
                            <span class="pricing__subtitle">Professional</span>
                            <h3 class="pricing__title">Rp 80 Juta+</h3>
                            <p class="pricing__desc">Stok penuh siap grand opening.</p>
                        </div>
                        <ul class="pricing__list">
                            <li><i class='bx bx-check'></i> Stok Ban & Oli Komplit</li>
                            <li><i class='bx bx-check'></i> Part Modifikasi (Shock/Master Rem)</li>
                            <li><i class='bx bx-check'></i> Body Part & Aksesoris</li>
                            <li><i class='bx bx-check'></i> Kelistrikan & Aki</li>
                            <li><i class='bx bx-check'></i> <b>Bonus:</b> Neon Box & Branding</li>
                        </ul>
                        <div class="pricing__actions">
                            <a href="LINK_GOOGLE_DRIVE_80JT_DISINI" target="_blank" class="button button--link small">
                                <i class='bx bxs-download'></i> Download List Detail
                            </a>
                            <button class="button button--primary button--block" onclick="openResellerModal('Paket 80 Juta+')">
                                Pilih Paket Ini
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <div class="reseller-modal" id="resellerModal">
        <div class="reseller-modal__content">
            <span class="reseller-modal__close" onclick="closeResellerModal()">&times;</span>

            <div class="reseller-modal__header">
                <h3>Formulir Mitra Reseller</h3>
                <p>Silakan isi data diri Anda. Data akan tersimpan aman.</p>
            </div>

            <form id="resellerForm" class="reseller-form">
                <input type="hidden" id="selectedPackage" name="package" value="">

                <div class="form-group">
                    <label>Nama Lengkap / Nama Bengkel</label>
                    <input type="text" name="nama" required placeholder="Contoh: Budi (Bengkel Maju Jaya)">
                </div>

                <div class="form-group grid-2">
                    <div>
                        <label>No. WhatsApp</label>
                        <input type="tel" name="whatsapp" required placeholder="0812xxxx">
                    </div>
                    <div>
                        <label>Kota Domisili</label>
                        <input type="text" name="kota" required placeholder="Tasikmalaya">
                    </div>
                </div>

                <div class="form-group">
                    <label>Kebutuhan / Budget</label>
                    <textarea name="kebutuhan" rows="3" placeholder="Ceritakan kebutuhan stok Anda atau budget yang tersedia (Misal: Saya butuh stok Ban dan Oli saja, budget 10jt)."></textarea>
                </div>

                <div class="form-group">
                    <label>Upload List Belanja (Opsional)</label>
                    <p style="font-size:0.75rem; color:#666; margin-bottom:5px;">Punya catatan sendiri? Upload foto/excel list barang yang diinginkan.</p>
                    <input type="file" id="fileUpload" name="file" accept=".pdf, .jpg, .jpeg, .png, .xlsx">
                    <input type="hidden" name="fileData" id="fileData"> <input type="hidden" name="fileName" id="fileName">
                    <input type="hidden" name="mimeType" id="mimeType">
                </div>

                <button type="submit" class="button button--primary button--block" id="btnSubmit">
                    <span id="btnText">Kirim Pendaftaran</span>
                    <i class='bx bx-send'></i>
                </button>
                <p class="form-note">*Setelah kirim, Anda akan diarahkan ke WhatsApp Admin untuk konfirmasi.</p>
            </form>
        </div>
    </div>

    <?php include "footer.php" ?>

    <a href="#" class="scrollup" id="scroll-up"><i class='bx bx-up-arrow-alt scrollup__icon'></i></a>
    <script src="script.js"></script>
</body>

</html>