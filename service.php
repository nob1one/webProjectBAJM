<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kami - Brader Alby Jaya Motor</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="img/logo only.png">
    <link rel="stylesheet" href="style2.css">
</head>

<body>

    <?php include "header.php"; ?>

    <main class="main">
        <section class="page-header">
            <div class="page-header__container container">
                <h1 class="page-header__title reveal-fade">Layanan Kami</h1>
                <p class="page-header__subtitle reveal-fade" data-delay="200">Perawatan Profesional untuk Kendaraan Anda
                </p>
            </div>
        </section>

        <div class="page-content">
            <section class="service section" id="service-list">
                <div class="container">
                    <div class="service__grid reveal-fade">

                        <article class="service-card">
                            <div class="service-card__content">
                                <div class="service-card__icon-box"><i class='bx bxs-wrench'></i></div>
                                <div class="service-card__info">
                                    <h3 class="service-card__title">Tune Up / Servis Berkala</h3>
                                    <span class="service-card__price">Estimasi: 45 Menit</span>
                                </div>
                            </div>
                            <button class="service-card__button" onclick="openServiceModal('tuneup')">
                                Detail & Estimasi Harga <i class='bx bx-right-arrow-alt'></i>
                            </button>
                        </article>

                        <article class="service-card">
                            <div class="service-card__content">
                                <div class="service-card__icon-box"><i class='bx bxs-droplet'></i></div>
                                <div class="service-card__info">
                                    <h3 class="service-card__title">Ganti Oli Mesin & Gardan</h3>
                                    <span class="service-card__price">Estimasi: 15 Menit</span>
                                </div>
                            </div>
                            <button class="service-card__button" onclick="openServiceModal('oli')">
                                Detail & Estimasi Harga <i class='bx bx-right-arrow-alt'></i>
                            </button>
                        </article>

                        <article class="service-card">
                            <div class="service-card__content">
                                <div class="service-card__icon-box"><i class='bx bxs-cog'></i></div>
                                <div class="service-card__info">
                                    <h3 class="service-card__title">Servis & Upgrade CVT</h3>
                                    <span class="service-card__price">Estimasi: 1 Jam</span>
                                </div>
                            </div>
                            <button class="service-card__button" onclick="openServiceModal('cvt')">
                                Detail & Estimasi Harga <i class='bx bx-right-arrow-alt'></i>
                            </button>
                        </article>

                        <article class="service-card">
                            <div class="service-card__content">
                                <div class="service-card__icon-box"><i class='bx bxs-disc'></i></div>
                                <div class="service-card__info">
                                    <h3 class="service-card__title">Servis Pengereman</h3>
                                    <span class="service-card__price">Estimasi: 30 Menit</span>
                                </div>
                            </div>
                            <button class="service-card__button" onclick="openServiceModal('rem')">
                                Detail & Estimasi Harga <i class='bx bx-right-arrow-alt'></i>
                            </button>
                        </article>

                        <article class="service-card">
                            <div class="service-card__content">
                                <div class="service-card__icon-box"><i class='bx bxs-car-mechanic'></i></div>
                                <div class="service-card__info">
                                    <h3 class="service-card__title">Servis Berat / Turun Mesin</h3>
                                    <span class="service-card__price">Waktu: Kondisional</span>
                                </div>
                            </div>
                            <button class="service-card__button" onclick="openServiceModal('mesin')">
                                Detail & Estimasi Harga <i class='bx bx-right-arrow-alt'></i>
                            </button>
                        </article>

                        <article class="service-card">
                            <div class="service-card__content">
                                <div class="service-card__icon-box"><i class='bx bxs-component'></i></div>
                                <div class="service-card__info">
                                    <h3 class="service-card__title">Ganti Ban</h3>
                                    <span class="service-card__price">Estimasi : 15 menit</span>
                                </div>
                            </div>
                            <button class="service-card__button" onclick="openServiceModal('part')">
                                Detail & Estimasi Harga <i class='bx bx-right-arrow-alt'></i>
                            </button>
                        </article>

                        <article class="service-card">
                            <div class="service-card__content">
                                <div class="service-card__icon-box"><i class='bx bxs-chat'></i></div>
                                <div class="service-card__info">
                                    <h3 class="service-card__title">Konsultasi Mekanik</h3>
                                    <span class="service-card__price">Gratis</span>
                                </div>
                            </div>
                            <button class="service-card__button" onclick="openServiceModal('konsul')">
                                Detail & Estimasi Harga <i class='bx bx-right-arrow-alt'></i>
                            </button>
                        </article>

                        <article class="service-card">
                            <div class="service-card__content">
                                <div class="service-card__icon-box"><i class='bx bxs-home-heart'></i></div>
                                <div class="service-card__info">
                                    <h3 class="service-card__title">Layanan Mekanik Visit</h3>
                                    <span class="service-card__price">Hubungi Admin</span>
                                </div>
                            </div>
                            <button class="service-card__button" onclick="openServiceModal('visit')">
                                Detail & Estimasi Harga <i class='bx bx-right-arrow-alt'></i>
                            </button>
                        </article>

                    </div>
                </div>
            </section>

            <div id="service-popup" class="service-modal">
                <div class="service-modal__container">

                    <div class="service-modal__header">
                        <h3 id="modal-service-title">Nama Layanan</h3>
                        <button class="service-modal__close" onclick="closeServiceModal()">
                            <i class='bx bx-x'></i>
                        </button>
                    </div>

                    <div class="service-modal__body">
                        <div class="service-modal__left-col">
                            <div class="service-modal__img-wrapper">
                                <img id="modal-service-img" src="" alt="Foto Service">
                            </div>

                            <div class="service-modal__section">
                                <h4>Deskripsi Pengerjaan:</h4>
                                <p id="modal-service-desc">Keterangan pengerjaan...</p>
                            </div>
                        </div>

                        <div class="service-modal__section">
                            <h4>Estimasi Bahan & Harga:</h4>
                            <table class="price-table">
                                <thead>
                                    <tr>
                                        <th>Item / Jasa</th>
                                        <th class="text-right">Harga Satuan</th>
                                    </tr>
                                </thead>
                                <tbody id="modal-service-table">
                                </tbody>
                            </table>
                            <p class="service-modal__note">*Harga dapat berubah sewaktu-waktu tergantung tipe motor dan
                                merek part yang dipilih.</p>
                        </div>
                    </div>

                    <div class="service-modal__footer">
                        <a id="modal-wa-link" href="#" target="_blank" class="button button--primary button--block">
                            <i class='bx bxl-whatsapp'></i> Konsultasi & Booking
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <?php include "footer.php" ?>

    <a href="#" class="scrollup" id="scroll-up"><i class='bx bx-up-arrow-alt scrollup__icon'></i></a>
    <script src="script.js"></script>
</body>

</html>