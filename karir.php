<?php
// ==========================================================
// 1. KONFIGURASI LINK & DATA LOWONGAN
// ==========================================================
$link_google_form = "https://forms.gle/CONTOH_LINK_GOOGLE_FORM_ANDA";

// Daftar Lowongan (Status: true = Buka, false = Tutup)
$jobs = [
    [
        "id" => "admin",
        "title" => "Staff Admin",
        "status" => true, // Sedang DIBUKA
        "icon" => "bx-desktop",
        "specs" => "
            <li>Wanita, Usia Max 27 Tahun.</li>
            <li>Pendidikan Min. SMA/SMK/D3.</li>
            <li>Menguasai Ms. Office (Excel & Word).</li>
            <li>Teliti, jujur, dan komunikatif.</li>
            <li>Mampu membuat laporan pembukuan dasar.</li>"
    ],
    [
        "id" => "kasir",
        "title" => "Kasir",
        "status" => false, // Sedang DITUTUP
        "icon" => "bx-money",
        "specs" => "
            <li>Wanita, Usia Max 25 Tahun.</li>
            <li>Jujur, teliti, dan bertanggung jawab.</li>
            <li>Berpenampilan menarik & ramah.</li>
            <li>Terbiasa menghitung uang tunai & non-tunai.</li>"
    ],
    [
        "id" => "manajer",
        "title" => "Manajer Operasional",
        "status" => false,
        "icon" => "bx-briefcase-alt-2",
        "specs" => "
            <li>Pria/Wanita, Usia Max 35 Tahun.</li>
            <li>Pengalaman memimpin tim minimal 1 tahun.</li>
            <li>Paham alur bisnis bengkel & sparepart.</li>
            <li>Problem solver & target oriented.</li>"
    ],
    [
        "id" => "gudang",
        "title" => "Staff Gudang",
        "status" => true,
        "icon" => "bx-package",
        "specs" => "
            <li>Pria, Fisik kuat & sehat.</li>
            <li>Teliti dalam stok opname & checking barang.</li>
            <li>Rapih dan terorganisir.</li>
            <li>Mampu bekerja di bawah tekanan.</li>"
    ],
    [
        "id" => "marketing",
        "title" => "Marketing",
        "status" => true,
        "icon" => "bx-line-chart",
        "specs" => "
            <li>Pria/Wanita, Komunikatif & Supel.</li>
            <li>Aktif di Media Sosial.</li>
            <li>Memiliki kemampuan negosiasi yang baik.</li>
            <li>Target oriented.</li>"
    ],
    [
        "id" => "media",
        "title" => "Media Produksi / Kreatif",
        "status" => true,
        "icon" => "bx-camera-movie",
        "specs" => "
            <li>Menguasai Videografi & Fotografi dasar.</li>
            <li>Bisa editing video (CapCut/Premiere/VN).</li>
            <li>Kreatif membuat konten Reels/Tiktok.</li>
            <li>Wajib melampirkan Portofolio.</li>"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karir - Brader Alby Jaya Motor</title>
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
                <h1 class="page-header__title reveal-fade">Gabung Tim BAJM</h1>
                <p class="page-header__subtitle reveal-fade" data-delay="100">Jadilah bagian dari keluarga besar kami</p>
            </div>
        </section>

        <section class="career section" id="career">
            <div class="container">
                <div class="section__title-center reveal-fade">
                    <h2>Posisi Tersedia</h2>
                </div>

                <div class="career-list reveal-up">

                    <?php foreach ($jobs as $job): ?>
                        <div class="career-item">
                            <div class="career-item__left">
                                <div class="career-item__icon">
                                    <i class='bx <?php echo $job['icon']; ?>'></i>
                                </div>
                                <div class="career-item__info">
                                    <h3 class="career-item__title"><?php echo $job['title']; ?></h3>
                                    <?php if ($job['status']): ?>
                                        <span class="career-badge open">Dibuka</span>
                                    <?php else: ?>
                                        <span class="career-badge closed">Ditutup</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <button class="button button--primary career-detail-btn"
                                data-title="<?php echo $job['title']; ?>"
                                data-status="<?php echo $job['status'] ? 'true' : 'false'; ?>"
                                data-specs="<?php echo htmlspecialchars($job['specs']); ?>"
                                data-link="<?php echo $link_google_form; ?>">
                                Lihat Detail <i class='bx bx-chevron-right'></i>
                            </button>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </section>
    </main>

    <div class="modal" id="career-modal">
        <div class="modal__content career-modal-content">
            <i class='bx bx-x modal__close' id="career-modal-close"></i>

            <h3 class="modal__title" id="career-modal-title">Judul Posisi</h3>
            <span id="career-modal-status" class="career-badge">Status</span>

            <div class="career-modal__body">
                <h4>Kualifikasi:</h4>
                <ul class="career__list" id="career-modal-specs">
                </ul>
            </div>

            <div class="career-modal__footer" id="career-modal-footer">
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>

</html>