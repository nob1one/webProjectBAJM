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

                    <button class="button button--primary reveal-up" onclick="openResellerModal('Umum')" data-delay="400" id="btn-daftar-reseller">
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
                            <button class="button button--primary button--block" onclick="openResellerModal('Paket 50 Juta')" id="resellermodalpaket">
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

                </div>
            </div>
        </section>
    </main>

    <div class="reseller-modal" id="resellerModal">
        <div class="reseller-modal__content content-wide"> <span class="reseller-modal__close" onclick="closeResellerModal()">&times;</span>

            <div class="reseller-modal__header mb-2">
                <h3>Formulir Registrasi Mitra Bengkel</h3>
                <p>Lengkapi data bengkel Anda untuk validasi kemitraan.</p>
            </div>

            <form id="resellerForm">
                <div class="form-group" style="background: #f0f4f8; padding: 10px; border-radius: 8px; border: 1px dashed #ccc;">
                    <label style="color: #003049; font-weight: bold;">Paket Kemitraan Pilihan:</label>
                    <select name="paket_usaha" id="paketSelect" class="form-control" style="width: 100%; padding: 8px; margin-top: 5px;">
                        <option value="Umum">-- Saya Ingin Konsultasi Dulu --</option>
                        <option value="Paket Starter (50 Juta)">Paket Starter (50 Juta)</option>
                        <option value="Paket Growing (60 Juta)">Paket Growing (60 Juta)</option>
                    </select>
                    <small class="text-muted">*Anda bisa mengubah pilihan ini jika ragu.</small>
                </div>
                <div class="form-section-title">Data Pemilik & Kontak</div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Nama Lengkap Pemilik <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pemilik" required placeholder="Sesuai KTP">
                    </div>
                    <div class="form-group">
                        <label>No. WhatsApp Aktif <span class="text-danger">*</span></label>
                        <input type="tel" name="no_wa" required placeholder="Contoh: 0812xxxx">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat Email (Opsional)</label>
                    <input type="email" name="email" placeholder="email@bengkelanda.com">
                </div>


                <div class="form-section-title mt-2">Profil Bengkel</div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Nama Bengkel <span class="text-danger">*</span></label>
                        <input type="text" name="nama_bengkel" required placeholder="Contoh: Bengkel Maju Jaya">
                    </div>
                    <div class="form-group">
                        <label>Tanggal Berdiri Bengkel</label>
                        <input type="date" name="tanggal_berdiri">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Kota / Kabupaten <span class="text-danger">*</span></label>
                        <input type="text" name="kota_kabupaten" id="kota" required placeholder="Lokasi bengkel">
                    </div>
                    <div class="form-group">
                        <label>Tipe Bengkel <span class="text-danger">*</span></label>
                        <select name="tipe_bengkel" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="Bengkel Umum">Bengkel Umum</option>
                            <option value="Bengkel Spesialis Matic">Spesialis Matic</option>
                            <option value="Bengkel Spesialis Sport">Spesialis Motor Sport</option>
                            <option value="Bengkel Restorasi/Custom">Restorasi / Custom</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap Bengkel <span class="text-danger">*</span></label>
                    <textarea name="alamat_lengkap" rows="2" required placeholder="Nama jalan, RT/RW, Kelurahan, Kecamatan..."></textarea>
                </div>


                <div class="form-section-title mt-2">Detail Operasional</div>

                <div class="form-group">
                    <label class="mb-0-5">Tipe Kendaraan yang Ditangani (Bisa pilih > 1)</label>
                    <div class="checkbox-group-container">
                        <label class="checkbox-pill">
                            <input type="checkbox" name="tipe_kendaraan[]" value="Matic"> Matic
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="tipe_kendaraan[]" value="Bebek/Cub"> Bebek (Cub)
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="tipe_kendaraan[]" value="Sport/Naked"> Sport / Naked
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="tipe_kendaraan[]" value="Trail/Offroad"> Trail
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="mb-0-5">Fokus Merek Pabrikan (Bisa pilih > 1)</label>
                    <div class="checkbox-group-container">
                        <label class="checkbox-pill">
                            <input type="checkbox" name="merek_ditangani[]" value="Honda"> Honda
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="merek_ditangani[]" value="Yamaha"> Yamaha
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="merek_ditangani[]" value="Suzuki"> Suzuki
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="merek_ditangani[]" value="Kawasaki"> Kawasaki
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="merek_ditangani[]" value="Vespa/Piaggio"> Vespa
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="mb-0-5">Layanan Utama Bengkel (Bisa pilih > 1)</label>
                    <div class="checkbox-group-container">
                        <label class="checkbox-pill">
                            <input type="checkbox" name="layanan_tersedia[]" value="Servis Ringan/Tuneup"> Servis Ringan
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="layanan_tersedia[]" value="Servis Besar/Turun Mesin"> Servis Besar
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="layanan_tersedia[]" value="Ganti Oli & Ban"> Ganti Oli & Ban
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="layanan_tersedia[]" value="Kelistrikan"> Kelistrikan
                        </label>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="layanan_tersedia[]" value="Modifikasi"> Modifikasi
                        </label>
                    </div>
                </div>

                <div class="form-grid-2 mt-2">
                    <div class="form-group">
                        <label>Catatan Kebutuhan Stok Awal</label>
                        <textarea name="kebutuhan_stok" rows="2" placeholder="Misal: Butuh fokus di Ban dan Oli dulu..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Kode Undangan (Jika ada)</label>
                        <input type="text" name="kode_undangan" placeholder="Masukkan kode referral sales">
                        <div class="form-text text-muted small mt-1">Kosongkan jika tidak ada.</div>
                    </div>
                </div>

                <div class="form-check mt-2 mb-2">
                    <input type="checkbox" class="form-check-input" id="agreement" required>
                    <label class="form-check-label small" for="agreement">Saya menyatakan data di atas adalah benar dan bersedia mengikuti ketentuan kemitraan BAJM.</label>
                </div>

                <button type="submit" class="button button--primary button--block" id="btnSubmit">
                    <span id="btnText">Ajukan Pendaftaran Mitra</span>
                    <i class='bx bx-paper-plane'></i>
                </button>
            </form>
        </div>
    </div>

    <?php include "footer.php" ?>

    <a href="#" class="scrollup" id="scroll-up"><i class='bx bx-up-arrow-alt scrollup__icon'></i></a>
    <script src="script.js"></script>
</body>

</html>