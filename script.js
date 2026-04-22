/* ==================== FUNGSI SAAT DOKUMEN SIAP ==================== */
// Definisikan variabel global yang akan dipakai banyak fungsi
const header = document.getElementById('header');
const navMenu = document.getElementById('nav-menu');

document.addEventListener("DOMContentLoaded", () => {

    // 1. Inisialisasi Navbar (Sticky & Mobile)
    initNavbar();

    initMobileDropdown();

    initEventModal();

    initCareerModal();

    // 2. Inisialisasi Scroll Up Button
    initScrollUp();

    // 3. Inisialisasi "Read More" Toggle (di Home)
    initProfileToggle();

    // 4. Inisialisasi Hero Slider (di Home)
    initHeroSlider();

    // 4.B Inisialisasi galeri auto silder (di home)
    initGaleriAutoScroll();

    // [BARU] Panggil fungsi data parts
    initPartsSlider();

    // 5. Inisialisasi Slider Generic (Galeri, Testimoni, Parts)
    initGenericSliders();

    // 6. Inisialisasi Animasi Scroll (AOS-style)
    initAnimateOnScroll();

    // 10. Inisialisasi Mitra Slider (BARU)
    initMitraSlider();

    // 11. Panggil fungsi form reseller yang baru
    initResellerForm();

    // 7. Inisialisasi Scrollspy (Highlight Nav Link)
    // Disesuaikan untuk halaman non-index
    if (document.body.contains(document.getElementById('home'))) {
        initScrollSpy();
    } else {
        // Halaman lain, hapus semua active-link kecuali yang relevan
        deactivateAllNavLinks();
        const currentPage = window.location.pathname.split('/').pop();
        const activeLink = document.querySelector(`.nav__link[href*="${currentPage}"]`);
        if (activeLink) {
            activeLink.classList.add('active-link');
        }
    }

    // 8. Inisialisasi Form Kontak (di Contact)
    initContactForm();

    // 9. Set Tahun di Footer
    initFooterYear();

    // 10. Inisialisasi Mitra Slider (BARU)
    initMitraSlider();

    // 11. Inisialisasi Filter & Modal Apparel
    initApparelFilter();
    initApparelModal();
});


/* ==================== 1. NAVBAR ==================== */
function initNavbar() {
    // const header = document.getElementById('header'); // <-- HAPUS DARI SINI
    // const navMenu = document.getElementById('nav-menu'); // <-- HAPUS DARI SINI
    const navToggle = document.getElementById('nav-toggle');
    const navClose = document.getElementById('nav-close');
    const navLinks = document.querySelectorAll('.nav__link');
    const clickableNavLinks = document.querySelectorAll('.nav__link:not(.nav__dropdown-link)');

    // Fungsi: Efek sticky navbar saat scroll
    const scrollHeader = () => {
        if (!header) return; // Tambahkan penjaga
        if (window.scrollY >= 50) {
            header.classList.add('header-scrolled');
        } else {
            header.classList.remove('header-scrolled');
        }
    };
    window.addEventListener('scroll', scrollHeader);

    // Fungsi: Tampilkan menu mobile (hamburger)
    if (navToggle) {
        navToggle.addEventListener('click', () => {
            if (navMenu) navMenu.classList.add('show-menu');
        });
    }

    // Fungsi: Sembunyikan menu mobile (tombol close)
    if (navClose) {
        navClose.addEventListener('click', () => {
            if (navMenu) navMenu.classList.remove('show-menu');
        });
    }

    // Fungsi: Sembunyikan menu mobile saat link diklik
    clickableNavLinks.forEach(link => { // Menggunakan variabel baru
        link.addEventListener('click', () => {
            if (navMenu) {
                navMenu.classList.remove('show-menu');
            }
        });
    });
}

/* ==================== 2. SCROLL UP BUTTON ==================== */
function initScrollUp() {
    const scrollUp = document.getElementById('scroll-up');
    if (!scrollUp) return;

    const showScrollUp = () => {
        if (window.scrollY >= 350) {
            scrollUp.classList.add('show-scroll');
        } else {
            scrollUp.classList.remove('show-scroll');
        }
    };
    window.addEventListener('scroll', showScrollUp);
}

/* ==================== 3. PROFILE "READ MORE" TOGGLE ==================== */
function initProfileToggle() {
    const toggleButton = document.getElementById('profile-toggle');
    const descriptionBox = document.getElementById('profile-desc');
    if (!toggleButton || !descriptionBox) return;

    toggleButton.addEventListener('click', () => {
        const isExpanded = descriptionBox.classList.toggle('expanded');

        if (isExpanded) {
            toggleButton.innerHTML = "Lebih Sedikit <i class='bx bx-chevron-up'></i>";
        } else {
            toggleButton.innerHTML = "Selengkapnya <i class='bx bx-chevron-right'></i>";
        }
    });
}

/* ==================== 4. HERO SLIDER (FADE) ==================== */
function initHeroSlider() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-nav-dot');
    if (slides.length === 0) return;

    let currentSlide = 0;
    const slideTime = 5000; // 5 detik

    function showSlide(index) {
        // Sembunyikan semua slide dan dot
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));

        // Tampilkan slide dan dot yang dipilih
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        currentSlide = index;
    }

    function nextSlide() {
        let next = (currentSlide + 1) % slides.length;
        showSlide(next);
    }

    // Klik dots
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
        });
    });

    // Auto-slide
    setInterval(nextSlide, slideTime);
}

/* ==================== 4.B GALERI AUTO-SCROLL ==================== */
function initGaleriAutoScroll() {
    const track = document.getElementById('galeri-track');
    if (!track) return;

    // Ambil semua slide asli
    const slides = Array.from(track.children);
    if (slides.length === 0) return;

    // Duplikasi semua slide
    slides.forEach(slide => {
        const clone = slide.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        track.appendChild(clone);
    });
}

/* ==================== 4.5. FUNGSI BARU UNTUK PARTS SLIDER ==================== */
function initPartsSlider() {
    const track = document.getElementById('parts-track');
    if (!track) return; // Keluar jika elemen tidak ditemukan

    // --- PUSAT DATA PART ANDA ---
    // Cukup tambahkan item baru di daftar ini.
    const partsData = [
        {
            img: 'ban_FDR.jpg',
            title: 'Ban FDR'
        },
        {
            img: 'FDR_champion.jpg',
            title: 'Ban FDR Champion'
        },
        {
            img: 'FDR_ultimate.jpg',
            title: 'Ban FDR Ultimate'
        },
        {
            img: 'cover_body.jpg',
            title: 'Cover Body Besar Beat 24'
        },
        {
            img: 'cover_body2.jpg',
            title: 'Cover Body Besar Beat 24'
        },
        {
            img: 'front_fender.jpg',
            title: 'Spakbor Beat 24'
        },
        {
            img: 'front_winker.jpg',
            title: 'Front Winker Stylo 160'
        },
        {
            img: 'KYTA_master_rem.jpg',
            title: 'Master Rem KYTA'
        },
        {
            img: 'KYTA_upside_down_aerox.jpg',
            title: 'Shockbreaker Depn Aerox'
        },
        {
            img: 'KYTA_upside_down_vario.jpg',
            title: 'Shockbreaker Depn Vario'
        },
        {
            img: 'KYTA_upside_down1.jpg',
            title: 'Shockbreaker Depn Aerox'
        },
        {
            img: 'legshield.jpg',
            title: 'Legshield Dalam Supra X'
        },
        {
            img: 'steering_cone.jpg',
            title: 'Stering Cone RPD'
        },
        {
            img: 'tutup_tangki.jpg',
            title: 'Tutup Tangki Cadangan Air Radiator'
        }

    ];
    // --- BATAS PUSAT DATA ---


    let htmlToInject = ''; // Siapkan string kosong

    // Loop data dan buat HTML string
    partsData.forEach(part => {
        // Ganti placeholder jika perlu
        const imageUrl = part.img.startsWith('https') ? part.img : `img/part_ekslusife/${part.img}`;

        htmlToInject += `
            <div class="slider-slide">
                <div class="parts__card">
                    <img src="${imageUrl}" alt="${part.title}" class="parts__img">
                    <h3 class="parts__title">${part.title}</h3>
                </div>
            </div>
        `;
    });

    // Masukkan semua HTML string ke dalam track
    track.innerHTML = htmlToInject;
}


/* ==================== 5. GENERIC SLIDER (CUSTOM MOBILE COLUMNS) ==================== */
function initGenericSliders() {
    const sliders = document.querySelectorAll('.slider-container');

    sliders.forEach(slider => {
        // Skip galeri auto-scroll
        if (slider.id === 'gallery-container') return;

        const track = slider.querySelector('.slider-track');
        if (!track) return;

        // Simpan elemen slide ASLI
        Array.from(track.children).forEach(child => {
            if (!child.classList.contains('clone-slide')) {
                child.classList.add('original-slide');
            }
        });

        // Fungsi build slider
        const buildSlider = () => {
            // 1. BERSIHKAN DUPLIKAT LAMA
            const oldClones = track.querySelectorAll('.clone-slide');
            oldClones.forEach(clone => clone.remove());

            // 2. AMBIL SLIDE ASLI
            const slides = Array.from(track.querySelectorAll('.original-slide'));
            const originalCount = slides.length;
            if (originalCount === 0) return;

            // 3. CEK APAKAH BUTUH LOOPING?
            const isBranch = slider.classList.contains('branch-slider');
            const isDesktop = window.innerWidth >= 768;
            let needsLoop = true;

            // Desktop Branch = Grid (Tanpa Slider)
            if (isBranch && isDesktop) {
                needsLoop = false;
                track.style.transform = 'none';
                track.style.transition = 'none';
                slides.forEach(s => s.style.flexBasis = 'auto');
                return;
            }

            // 4. PROSES CLONING
            if (needsLoop) {
                slides.forEach(slide => {
                    const clone = slide.cloneNode(true);
                    clone.classList.remove('original-slide');
                    clone.classList.add('clone-slide');
                    clone.setAttribute('aria-hidden', 'true');
                    track.appendChild(clone);
                });
            }

            // 5. ATUR SLIDES PER VIEW (INI BAGIAN YANG DIUBAH)
            let slidesPerView = 1;

            if (window.innerWidth >= 992) {
                // Desktop Large
                slidesPerView = parseInt(slider.getAttribute('data-slides-to-show')) || 4;
            } else if (window.innerWidth >= 768) {
                // Tablet
                slidesPerView = 3;
            } else {
                // --- MOBILE (< 768px) ---
                // Jika slider ini adalah PARTS atau TESTIMONI, tampilkan 2
                if (slider.classList.contains('parts-slider') || slider.classList.contains('testimoni-slider')) {
                    slidesPerView = 2;
                } else {
                    // Selain itu (Branch, dll) tetap 1
                    slidesPerView = 1;
                }
            }

            const containerWidth = slider.getBoundingClientRect().width;
            const slideWidth = containerWidth / slidesPerView;
            const allSlides = Array.from(track.children);

            allSlides.forEach(slide => {
                slide.style.flexBasis = `${slideWidth}px`;
                slide.style.flexShrink = '0';
                // Tambahkan padding sedikit agar tidak nempel antar kolom di mobile 2 grid
                if (window.innerWidth < 768 && slidesPerView === 2) {
                    slide.style.padding = '0 5px';
                }
            });

            return { slidesPerView, slideWidth, originalCount };
        };

        let sliderConfig = buildSlider();
        let currentIndex = 0;
        let isTransitioning = false;

        const moveToSlide = (index, animate = true) => {
            if (!sliderConfig) return;
            const { slideWidth } = sliderConfig;

            if (animate) {
                track.style.transition = 'transform 0.5s ease-in-out';
            } else {
                track.style.transition = 'none';
            }
            track.style.transform = `translateX(-${index * slideWidth}px)`;
            currentIndex = index;
        };

        window.addEventListener('resize', () => {
            setTimeout(() => {
                sliderConfig = buildSlider();
                currentIndex = 0;
                if (sliderConfig) moveToSlide(0, false);
            }, 200);
        });

        // Tombol Next & Prev (Sama seperti sebelumnya)
        const nextBtn = slider.querySelector('.slider-button.next');
        if (nextBtn) {
            const newNext = nextBtn.cloneNode(true);
            nextBtn.parentNode.replaceChild(newNext, nextBtn);
            newNext.addEventListener('click', () => {
                if (!sliderConfig || isTransitioning) return;
                isTransitioning = true;
                currentIndex++;
                moveToSlide(currentIndex);
                track.addEventListener('transitionend', () => {
                    if (currentIndex === sliderConfig.originalCount) moveToSlide(0, false);
                    isTransitioning = false;
                }, { once: true });
            });
        }

        const prevBtn = slider.querySelector('.slider-button.prev');
        if (prevBtn) {
            const newPrev = prevBtn.cloneNode(true);
            prevBtn.parentNode.replaceChild(newPrev, prevBtn);
            newPrev.addEventListener('click', () => {
                if (!sliderConfig || isTransitioning) return;
                isTransitioning = true;
                if (currentIndex === 0) {
                    moveToSlide(sliderConfig.originalCount, false);
                    setTimeout(() => {
                        currentIndex = sliderConfig.originalCount - 1;
                        moveToSlide(currentIndex, true);
                    }, 20);
                } else {
                    currentIndex--;
                    moveToSlide(currentIndex);
                }
                track.addEventListener('transitionend', () => { isTransitioning = false; }, { once: true });
            });
        }
    });
}

/* ==================== 6. ANIMATE ON SCROLL (AOS) ==================== */
function initAnimateOnScroll() {
    const revealElements = document.querySelectorAll('.reveal-fade, .reveal-left, .reveal-right, .reveal-up');

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Ambil data-delay jika ada
                const delay = entry.target.dataset.delay || 0;

                setTimeout(() => {
                    entry.target.classList.add('reveal-visible');
                }, delay);

                // Berhenti mengamati setelah animasi
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1 // 10% elemen terlihat
    });

    revealElements.forEach(el => {
        observer.observe(el);
    });
}

/* ==================== 7. SCROLLSPY (ACTIVE NAV LINK) ==================== */
function initScrollSpy() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav__link');

    const onScroll = () => {
        const scrollY = window.pageYOffset;

        sections.forEach(section => {
            const sectionHeight = section.offsetHeight;
            const sectionTop = section.offsetTop - (header.offsetHeight + 50); // Tambah offset
            const sectionId = section.getAttribute('id');

            const correspondingLink = document.querySelector(`.nav__link[href*="#${sectionId}"]`);

            if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                if (correspondingLink) {
                    deactivateAllNavLinks();
                    correspondingLink.classList.add('active-link');
                }
            }
        });

        // Cek jika di paling atas (Hero)
        if (scrollY < 300) {
            deactivateAllNavLinks();
            const homeLink = document.querySelector('.nav__link[href="index.html"]');
            if (homeLink) homeLink.classList.add('active-link');
        }
    };

    window.addEventListener('scroll', onScroll);
}

// Helper untuk Scrollspy
function deactivateAllNavLinks() {
    document.querySelectorAll('.nav__link').forEach(link => {
        link.classList.remove('active-link');
    });
}


/* ==================== 8. KONTAK FORM (DUMMY) ==================== */
function initContactForm() {
    const contactForm = document.getElementById('contact-form');
    if (!contactForm) return;

    contactForm.addEventListener('submit', (e) => {
        e.preventDefault(); // Mencegah form submit

        // Ambil data (opsional, untuk validasi)
        const name = contactForm.querySelector('input[name="name"]').value;
        const email = contactForm.querySelector('input[name="email"]').value;
        const message = contactForm.querySelector('textarea[name="message"]').value;

        if (!name || !email || !message) {
            alert('Harap isi semua kolom!');
            return;
        }

        // Tampilkan alert sukses (dummy)
        alert('Terima kasih! Pesan Anda telah terkirim (ini adalah simulasi).');

        // Reset form
        contactForm.reset();
    });
}

/* ==================== 9. FOOTER YEAR ==================== */
function initFooterYear() {
    const yearSpan = document.getElementById('footer-year');
    if (yearSpan) {
        yearSpan.textContent = new Date().getFullYear();
    }
}

/* ==================== 10. MITRA SLIDER (CLONING) ==================== */
function initMitraSlider() {
    const track = document.querySelector('.mitra__slider');
    if (!track) return;

    // Ambil semua logo asli
    const slides = Array.from(track.children);

    // Duplikasi semua logo
    slides.forEach(slide => {
        const clone = slide.cloneNode(true);
        // Tambahkan atribut 'aria-hidden' untuk aksesibilitas
        clone.setAttribute('aria-hidden', true);
        track.appendChild(clone);
    });
}


/* ==================== 11. MOBILE DROPDOWN TOGGLE ==================== */
function initMobileDropdown() {
    // Hanya jalankan logika ini jika layar mobile (< 768px)
    if (window.innerWidth >= 768) return;

    const dropdownToggles = document.querySelectorAll('.nav__dropdown-link');

    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            e.preventDefault(); // Mencegah link melompat ke atas (#)

            const parent = toggle.parentElement; // Ambil elemen <li> pembungkus (.nav__dropdown)

            // Tutup dropdown lain (opsional, agar rapi - accordion effect)
            document.querySelectorAll('.nav__dropdown').forEach(item => {
                if (item !== parent) {
                    item.classList.remove('active-dropdown');
                }
            });

            // Toggle dropdown yang diklik
            parent.classList.toggle('active-dropdown');
        });
    });
}

/* ==================== 12. LOGIKA MODAL DETAIL EVENT ==================== */
function initEventModal() {
    const modal = document.getElementById('event-detail-modal');
    if (!modal) return;

    const detailButtons = document.querySelectorAll('.event__detail-btn');
    const closeButton = document.getElementById('modal-close');
    const modalTitle = document.getElementById('modal-title');
    const modalDate = document.getElementById('modal-date');
    const modalDescription = document.getElementById('modal-description');
    const carouselTrack = document.getElementById('modal-carousel-track');
    const carouselDots = document.getElementById('modal-carousel-dots');
    const btnPrev = document.getElementById('modal-carousel-prev');
    const btnNext = document.getElementById('modal-carousel-next');

    let currentIndex = 0;
    let images = [];

    // Render ulang carousel sesuai daftar foto
    const buildCarousel = (imgList) => {
        images = imgList;
        currentIndex = 0;

        // Buat slide
        carouselTrack.innerHTML = imgList.map(src =>
            `<div class="modal__carousel-slide">
                <img src="${src}" alt="Foto Event" class="modal__image">
            </div>`
        ).join('');

        // Buat dots
        carouselDots.innerHTML = imgList.map((_, i) =>
            `<span class="modal__carousel-dot${i === 0 ? ' active' : ''}" data-index="${i}"></span>`
        ).join('');

        // Tampilkan/sembunyikan tombol navigasi
        const showNav = imgList.length > 1;
        btnPrev.style.display = showNav ? 'flex' : 'none';
        btnNext.style.display = showNav ? 'flex' : 'none';
        carouselDots.style.display = showNav ? 'flex' : 'none';

        goTo(0);
    };

    const goTo = (index) => {
        currentIndex = (index + images.length) % images.length;
        carouselTrack.style.transform = `translateX(-${currentIndex * 100}%)`;

        // Update dots
        carouselDots.querySelectorAll('.modal__carousel-dot').forEach((dot, i) => {
            dot.classList.toggle('active', i === currentIndex);
        });
    };

    btnPrev.addEventListener('click', () => goTo(currentIndex - 1));
    btnNext.addEventListener('click', () => goTo(currentIndex + 1));
    carouselDots.addEventListener('click', (e) => {
        if (e.target.dataset.index !== undefined) goTo(Number(e.target.dataset.index));
    });

    const openModal = (eventData) => {
        modalTitle.textContent = eventData.title;
        modalDate.textContent = eventData.date;
        modalDescription.innerHTML = eventData.description;

        // Pisah foto berdasarkan "|"
        const imgList = eventData.images.split('|').map(s => s.trim()).filter(Boolean);
        buildCarousel(imgList);

        modal.classList.add('show-modal');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.remove('show-modal');
        document.body.style.overflow = 'auto';
    };

    detailButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const eventData = {
                title: button.getAttribute('data-title'),
                date: button.getAttribute('data-date'),
                images: button.getAttribute('data-images') || button.getAttribute('data-image') || '',
                description: button.getAttribute('data-description'),
            };
            openModal(eventData);
        });
    });

    closeButton.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal')) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('show-modal')) closeModal();
    });
}

/* ==================== SERVICE MODAL LOGIC ==================== */

// 1. Data Service (Database Sederhana)
// Silakan ubah harga dan list item sesuai kebutuhan asli bengkel
const serviceData = {
    'tuneup': {
        title: "Tune Up / Servis Berkala / Service CVT",
        img: "img/service/tuneup.jpeg", // Ganti dengan foto servis yang relevan
        desc: "Pengerjaan meliputi pembersihan Throttle Body/Karburator, CVT, pengecekan filter udara, busi, sistem pengereman, kaki-kaki, tegangan aki, dan pelumasan rantai/CVT.",
        items: [
            { name: "Jasa Servis Ringan", price: "Rp 50.000 - 100.000" },
            { name: "Carb/Injector Cleaner", price: "Rp 18.000 - 35.000" },
            { name: "Grease/Pelumas CVT", price: "Rp 6.000 - 16.000" },
            { name: "Busi", price: "Rp 15.000 - 120.000" },
            { name: "Roller", price: "Rp 18.000 - 45.000" },
            { name: "Vanbelt", price: "Rp 60.000 - 200.000" },
            { name: "Slide Piece", price: "Rp 8.500 - 100.000" },
            { name: "Kampas Otomatis/Ganda", price: "Rp 50.000 - 465.000" },
            { name: "Filter Udara", price: "Rp 23.000 - 65.000" },
            { name: "Kampas Rem/Pirodo", price: "Rp 13.000 - 50.000" },
            { name: "Bearings", price: "Rp 6.000 - 50.000" }
        ]
    },
    'oli': {
        title: "Ganti Oli Mesin (Matic, Bebek, Sport) & Gardan",
        img: "img/service/gantii oli.jpg", // Bisa pakai logo oli atau foto ganti oli
        desc: "Penggantian oli mesin dan oli gardan menggunakan mesin sedot (vacum) atau manual drain untuk memastikan oli kotor terbuang maksimal.",
        items: [
            { name: "Jasa Ganti Oli", price: "5.000 - 15.000" },
            { name: "Oli Mesin", price: "------------" },
            { name: "Oli Yamalube", price: "Rp 45.000 - 76.000" },
            { name: "Oli AHM MPX", price: "Rp 45.000 - 66.000" },
            { name: "Oli AHM SPX", price: "Rp 55.000 - 79.000" },
            { name: "Oli Shell Advance", price: "Rp 41.000 - 60.000" },
            { name: "Oli Motul", price: "Rp 60.000 - 350.000" },
            { name: "Oli Deltalube", price: "Rp 69.000 - 102.000" },
            { name: "Oli Enduro", price: "Rp 38.000 - 58.000" },
            { name: "Oli Mesran", price: "Rp 35.000 - 63.000" },
            { name: "Oli Federal", price: "Rp 39.000 - 60.000" },
            { name: "Oli Evalube", price: "Rp 30.000 - 33.000" },
            { name: "Oli UniOil", price: "Rp 46.000 - 53.000" },
            { name: "Oli Castelube", price: "Rp 46.000 - 53.000" },
            { name: "Oli BM1", price: "Rp 68.000 - 79.000" },
            { name: "Oli Ecstar SZK", price: "Rp 40.000 - 77.000" },
            { name: "Oli Pikoli", price: "Rp 55.000 - 60.000" },
            { name: "Oli Gardan", price: "------------" },
            { name: "Oli Gardan Yamalube", price: "Rp 15.000 - 19.500" },
            { name: "Oli Gardan AHM", price: "Rp 16.500" },
            { name: "Oli Gardan Deltalube", price: "Rp 17.000" },
            { name: "Oli Gardan Federal", price: "Rp 13.000" },
            { name: "Oli Gardan Enduro", price: "Rp 15.000" },
            { name: "Oli Gardan BM1", price: "Rp 25.000" },
            { name: "Oli Gardan Shell", price: "Rp 16.000" },
            { name: "Oli Gardan Long Gold", price: "Rp 10.000" }
        ]
    },
    'cvt': {
        title: "Upgrade CVT",
        img: "img/service/upgrade cvt.jpg", // Ganti foto CVT
        desc: "Membersihkan area CVT dari debu dan kotoran, pemberian grease ulang, serta pengecekan roller, v-belt, dan kampas ganda. Tersedia paket upgrade anti-gredeg.",
        items: [
            { name: "Jasa Servis CVT", price: "Rp 50.000 - 250.000" },
            { name: "Grease CVT", price: "Rp 6.000 - 16.000" },
            { name: "Roller 1 set", price: "Rp 60.000 - 90.000" },
            { name: "V-Belt", price: "Rp 75.000 - 185.000" },
            { name: "Mangkok Ganda", price: "Rp 310.000 - 369.000" },
            { name: "Kampas Ganda", price: "Rp 150.000 - 370.000" },
            { name: "Per CVT", price: "Rp 100.000 - 170.000" },
            { name: "Per Sentri", price: "Rp 27.000 - 140.000" }
        ]
    },
    'rem': {
        title: "Servis Pengereman",
        img: "img/service/service pengereman.jpg",
        desc: "Pengecekan ketebalan kampas rem, pembersihan kaliper, penggantian minyak rem (bleeding) agar pengereman kembali pakem.",
        items: [
            { name: "Jasa Servis Rem", price: "Rp 40.000" },
            { name: "Minyak Rem Dot 4", price: "Rp 36.000" },
            { name: "Minyak Rem Dot 3", price: "Rp 6.000 - 22.000" },
            { name: "Disc Pad", price: "Rp 13.000 - 150.000" },
            { name: "Kampas Rem Trombol", price: "Rp 15.000 - 60.000" }
        ]
    },
    'mesin': {
        title: "Servis Berat / Turun Mesin",
        img: "img/service/turun mesin.jpg", // Foto mesin bongkar
        desc: "Perbaikan total untuk masalah ngebul, suara kasar, atau hilang kompresi. Meliputi skir klep, ganti seher, korter blok, hingga ganti stang seher.",
        items: [
            { name: "Jasa Turun Mesin Atas", price: "Mulai Rp 150.000" },
            { name: "Jasa Belah Mesin Total", price: "Mulai Rp 350.000" },
            { name: "Paking Top Set", price: "Rp 35.000 - 85.000" },
            { name: "Seher Kit (Piston)", price: "Tergantung Tipe" },
            { name: "Jasa Bubut / Korter", price: "Rp 45.000" }
        ]
    },
    'part': {
        title: "Ganti Ban Luar",
        img: "img/service/ban.jpg",
        desc: "Mengganti Ban luar depan belakang menggunakan mesin tire changer sehingga tidak akan bikin baret velg, Ban bisa beli di toko kita atau dekedar ikut ganti aja juga bisa.",
        items: [
            { name: "Pasang Ban (Mesin)", price: "Rp 5.000" },
            { name: "Berbagai Merk Ban :", price: "-----------------" },
            { name: "Tomimoto", price: "Mulai Rp 166.000-271.000" },
            { name: "Maxxis", price: "Rp 132.000-760.000" },
            { name: "Aspira", price: "Rp 293.000-890.000" },
            { name: "IRC", price: "Rp 127.000-560.000" },
            { name: "Kenda", price: "Rp 117.000-680.000" },
            { name: "Michelin", price: "Rp 335.000-680.000" },
            { name: "Federal", price: "Rp 150.000-225.000" },
            { name: "Mizzle", price: "Rp 130.000-337.000" },
            { name: "FDR", price: "Rp 135.000-740.000" },
            { name: "Firelli", price: "285.000-1.000.000" }
        ]
    },
    'konsul': {
        title: "Konsultasi Mekanik",
        img: "img/activity/9.jpg", // Foto mekanik ngobrol
        desc: "Diskusikan keluhan motor Anda sebelum melakukan servis. Kami akan memberikan estimasi biaya transparan di awal.",
        items: [
            { name: "Cek Fisik & Suara Mesin", price: "GRATIS" },
            { name: "Estimasi Biaya", price: "GRATIS" },
            { name: "Rekomendasi Part", price: "GRATIS" }
        ]
    },
    'visit': {
        title: "Layanan Mekanik Visit",
        img: "img/activity/8.jpg", // Foto mekanik di jalan/rumah
        desc: "Motor mogok atau tidak sempat ke bengkel? Mekanik kami siap datang ke rumah atau lokasi Anda (Radius max 5km dari bengkel).",
        items: [
            { name: "Sedang dalam Pengembangan", price: "----" }
        ]
    }
};

// 2. Fungsi Buka Modal
function openServiceModal(key) {
    const modal = document.getElementById('service-popup');
    const data = serviceData[key];

    if (!data) return; // Jika data tidak ditemukan

    // Isi Konten Modal
    document.getElementById('modal-service-title').textContent = data.title;
    document.getElementById('modal-service-img').src = data.img;
    document.getElementById('modal-service-desc').textContent = data.desc;

    // Generate Tabel Harga
    const tableBody = document.getElementById('modal-service-table');
    tableBody.innerHTML = ''; // Kosongkan dulu

    data.items.forEach(item => {
        const row = `
            <tr>
                <td>${item.name}</td>
                <td class="text-right">${item.price}</td>
            </tr>
        `;
        tableBody.innerHTML += row;
    });

    // Update Link WA
    const message = `Halo BAJM, saya tertarik dengan layanan *${data.title}*. Bisa info jadwal kosong?`;
    document.getElementById('modal-wa-link').href = `https://wa.me/6287723477387?text=${encodeURIComponent(message)}`;

    // Tampilkan Modal
    modal.classList.add('active');
    document.body.style.overflow = 'hidden'; // Matikan scroll body belakang
}

// 3. Fungsi Tutup Modal
function closeServiceModal() {
    const modal = document.getElementById('service-popup');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto'; // Hidupkan scroll body
}

// 4. Tutup Modal saat klik area luar (Overlay)
document.getElementById('service-popup').addEventListener('click', function (e) {
    if (e.target === this) {
        closeServiceModal();
    }
});

/* ==================== 13. APPAREL FILTER ==================== */
function initApparelFilter() {
    const filterBtns = document.querySelectorAll('.apparel__item');
    const products = document.querySelectorAll('.apparel__card');

    if (filterBtns.length === 0) return;

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active-apparel'));
            btn.classList.add('active-apparel');

            const filterValue = btn.getAttribute('data-filter');

            products.forEach(product => {
                if (filterValue === 'all' || product.classList.contains(filterValue)) {
                    product.classList.remove('hide-product');
                } else {
                    product.classList.add('hide-product');
                }
            });
        });
    });
}

/* ==================== 13B. APPAREL PRODUCT DETAIL MODAL ==================== */
function initApparelModal() {
    const modal = document.getElementById('apparel-modal');
    const overlay = document.getElementById('apparel-modal-overlay');
    const closeBtn = document.getElementById('apparel-modal-close');
    if (!modal) return;

    const mainImg = document.getElementById('modal-main-img');
    const thumbsContainer = document.getElementById('modal-thumbs');
    const modalCategory = document.getElementById('modal-category');
    const modalTitle = document.getElementById('modal-title');
    const modalPrice = document.getElementById('modal-price');
    const modalDesc = document.getElementById('modal-desc');
    const modalSpecs = document.getElementById('modal-specs');
    const modalCta = document.getElementById('modal-cta');

    function openModal(card) {
        const images = card.getAttribute('data-images').split('|');
        const specs = card.getAttribute('data-specs').split('|');
        const waText = card.getAttribute('data-wa');

        // Isi konten modal
        mainImg.src = images[0];
        mainImg.alt = card.getAttribute('data-name');
        modalCategory.textContent = card.getAttribute('data-category');
        modalTitle.innerHTML = card.getAttribute('data-name');
        modalPrice.textContent = card.getAttribute('data-price');
        modalDesc.textContent = card.getAttribute('data-desc');
        modalCta.href = `https://wa.me/6287723477387?text=${waText}`;

        // Spesifikasi
        modalSpecs.innerHTML = '';
        specs.forEach(spec => {
            const parts = spec.split(':');
            if (parts.length >= 2) {
                const li = document.createElement('li');
                li.innerHTML = `<span class="spec-key">${parts[0].trim()}</span><span class="spec-val">${parts.slice(1).join(':').trim()}</span>`;
                modalSpecs.appendChild(li);
            }
        });

        // Thumbnail gambar
        thumbsContainer.innerHTML = '';
        images.forEach((imgSrc, i) => {
            const thumb = document.createElement('img');
            thumb.src = imgSrc;
            thumb.alt = `Gambar ${i + 1}`;
            thumb.classList.add('apparel-modal__thumb');
            if (i === 0) thumb.classList.add('active-thumb');
            thumb.addEventListener('click', () => {
                mainImg.src = imgSrc;
                thumbsContainer.querySelectorAll('.apparel-modal__thumb').forEach(t => t.classList.remove('active-thumb'));
                thumb.classList.add('active-thumb');
            });
            thumbsContainer.appendChild(thumb);
        });

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Event: tombol Detail & quick-view
    document.addEventListener('click', (e) => {
        const detailBtn = e.target.closest('.apparel__detail-btn, .apparel__quick-view');
        if (detailBtn) {
            const card = detailBtn.closest('.apparel__card');
            if (card) openModal(card);
        }
    });

    // Event: tutup modal
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (overlay) overlay.addEventListener('click', closeModal);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeModal();
    });
}


/* ==================== 14. LOGIKA MODAL KARIR & FORM WA (UPDATED) ==================== */
function initCareerModal() {
    // --- BAGIAN 1: MODAL DETAIL (View Specs) ---
    const modalDetail = document.getElementById('career-modal');
    if (!modalDetail) return;

    const detailBtns = document.querySelectorAll('.career-detail-btn');
    const closeBtnDetail = document.getElementById('career-modal-close');
    const mTitle = document.getElementById('career-modal-title');
    const mStatus = document.getElementById('career-modal-status');
    const mSpecs = document.getElementById('career-modal-specs');
    const mFooter = document.getElementById('career-modal-footer');

    // --- BAGIAN 2: MODAL FORMULIR (Input Data) ---
    const modalForm = document.getElementById('careerFormModal');
    const closeBtnForm = document.getElementById('careerFormClose');
    const formPositionTitle = document.getElementById('formPositionTitle');
    const careerForm = document.getElementById('careerApplicationForm');
    const btnSubmit = document.getElementById('btnCareerSubmit');

    // Container Dinamis
    const expContainer = document.getElementById('experience-container');
    const eduContainer = document.getElementById('education-container');
    const btnAddExp = document.getElementById('btnAddExp');
    const btnAddEdu = document.getElementById('btnAddEdu');

    // Variabel Posisi
    let currentPosition = "";

    // --- FUNGSI HELPER: TAMBAH PENGALAMAN KERJA ---
    const addExperienceRow = () => {
        const div = document.createElement('div');
        div.classList.add('dynamic-card');
        div.innerHTML = `
            <div class="dynamic-header">
                <span>Pengalaman</span>
                <button type="button" class="btn-delete-row"><i class='bx bx-trash'></i></button>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>Posisi</label>
                    <input type="text" class="inp-exp-posisi" placeholder="Contoh: Staff Gudang">
                </div>
                <div class="form-group">
                    <label>Nama Perusahaan</label>
                    <input type="text" class="inp-exp-perusahaan" placeholder="PT. Mencari Cinta">
                </div>
            </div>
            <div class="form-grid-2" style="margin-top:0.5rem;">
                <div class="form-group">
                    <label>Mulai</label>
                    <input type="date" class="inp-exp-start">
                </div>
                <div class="form-group">
                    <label>Selesai</label>
                    <input type="date" class="inp-exp-end">
                </div>
            </div>
            <div class="form-group" style="margin-top:0.5rem;">
                <label>Alasan Berhenti</label>
                <input type="text" class="inp-exp-alasan" placeholder="Habis kontrak / Resign...">
            </div>
             <div class="form-group" style="margin-top:0.5rem;">
                <label>Deskripsi Singkat</label>
                <textarea class="inp-exp-desc" rows="2" placeholder="Tugas utama saya adalah..."></textarea>
            </div>
        `;
        expContainer.appendChild(div);

        // Pasang event listener untuk tombol hapus di row ini
        div.querySelector('.btn-delete-row').addEventListener('click', () => div.remove());
    };

    // --- FUNGSI HELPER: TAMBAH PENDIDIKAN ---
    const addEducationRow = () => {
        const div = document.createElement('div');
        div.classList.add('dynamic-card');
        div.innerHTML = `
            <div class="dynamic-header">
                <span>Pendidikan</span>
                <button type="button" class="btn-delete-row"><i class='bx bx-trash'></i></button>
            </div>
            <div class="form-group">
                <label>Nama Instansi / Sekolah</label>
                <input type="text" class="inp-edu-sekolah" placeholder="SMK N 2 Tasikmalaya">
            </div>
            <div class="form-grid-2" style="margin-top:0.5rem;">
                <div class="form-group">
                    <label>Jurusan</label>
                    <input type="text" class="inp-edu-jurusan" placeholder="Teknik Otomotif">
                </div>
                <div class="form-group">
                    <label>Tahun Lulus</label>
                    <input type="number" class="inp-edu-lulus" placeholder="2020">
                </div>
            </div>
        `;
        eduContainer.appendChild(div);
        div.querySelector('.btn-delete-row').addEventListener('click', () => div.remove());
    };

    // --- EVENT LISTENER MODAL & TOMBOL ---
    if (btnAddExp) btnAddExp.addEventListener('click', addExperienceRow);
    if (btnAddEdu) btnAddEdu.addEventListener('click', addEducationRow);

    const openCareerModal = (btn) => {
        const title = btn.getAttribute('data-title');
        const status = btn.getAttribute('data-status');
        const specs = btn.getAttribute('data-specs');
        currentPosition = title;

        mTitle.textContent = title;
        mSpecs.innerHTML = specs;

        if (status === 'true') {
            mStatus.textContent = "Lowongan Dibuka";
            mStatus.className = "career-badge open";
            mFooter.innerHTML = `<button class="button button--primary button--block" id="btnOpenForm">Lamar Sekarang <i class='bx bx-send'></i></button>`;

            setTimeout(() => {
                document.getElementById('btnOpenForm').addEventListener('click', () => {
                    closeCareerModal();
                    openFormModal();
                });
            }, 100);
        } else {
            mStatus.textContent = "Lowongan Ditutup";
            mStatus.className = "career-badge closed";
            mFooter.innerHTML = `<button class="button button--disabled" disabled style="width:100%">Pendaftaran Belum Dibuka</button>`;
        }

        modalDetail.classList.add('show-modal');
        document.body.style.overflow = 'hidden';
    };

    const closeCareerModal = () => {
        modalDetail.classList.remove('show-modal');
        document.body.style.overflow = 'auto';
    };

    const openFormModal = () => {
        if (modalForm) {
            formPositionTitle.textContent = currentPosition;
            modalForm.classList.add('active');
            document.body.style.overflow = 'hidden';

            // Reset Container & Tambah 1 row default jika kosong
            if (expContainer.children.length === 0) addExperienceRow();
            if (eduContainer.children.length === 0) addEducationRow();
        }
    };

    const closeFormModal = () => {
        if (modalForm) {
            modalForm.classList.remove('active');
            document.body.style.overflow = 'auto';
            careerForm.reset();
            expContainer.innerHTML = ''; // Bersihkan dynamic field
            eduContainer.innerHTML = '';
        }
    };

    detailBtns.forEach(btn => btn.addEventListener('click', () => openCareerModal(btn)));
    if (closeBtnDetail) closeBtnDetail.addEventListener('click', closeCareerModal);
    if (closeBtnForm) closeBtnForm.addEventListener('click', closeFormModal);

    window.addEventListener('click', (e) => {
        if (e.target === modalDetail) closeCareerModal();
        if (e.target === modalForm) closeFormModal();
    });

    // --- LOGIKA SUBMIT FORM KE WHATSAPP (LOGIKA BARU) ---
    if (careerForm) {
        careerForm.addEventListener('submit', function (e) {
            e.preventDefault();

            // 1. Loading State
            const originalBtnText = btnSubmit.innerHTML;
            btnSubmit.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Menyusun Data...";
            btnSubmit.disabled = true;

            // 2. Ambil Data Statis
            const formData = new FormData(this);

            // 3. Susun Pesan WA
            let msg = `*LAMARAN KERJA - BAJM TASIKMALAYA*\n`;
            msg += `================================\n`;
            msg += `*POSISI DILAMAR: ${currentPosition}*\n\n`;

            msg += `*A. DATA PRIBADI*\n`;
            msg += `Nama: ${formData.get('nama_pelamar')}\n`;
            msg += `Email: ${formData.get('email_pelamar')}\n`;
            msg += `WhatsApp: ${formData.get('wa_pelamar')}\n`;
            msg += `Summary: ${formData.get('summary_pribadi') || '-'}\n\n`;

            // 4. Loop Data Pengalaman Kerja (Dynamic)
            msg += `*B. PENGALAMAN KERJA*\n`;
            const expCards = expContainer.querySelectorAll('.dynamic-card');
            if (expCards.length === 0) {
                msg += "- Belum ada pengalaman / Fresh Graduate\n";
            } else {
                expCards.forEach((card, index) => {
                    const pos = card.querySelector('.inp-exp-posisi').value;
                    const pt = card.querySelector('.inp-exp-perusahaan').value;
                    const start = card.querySelector('.inp-exp-start').value;
                    const end = card.querySelector('.inp-exp-end').value;
                    const desc = card.querySelector('.inp-exp-desc').value;

                    if (pos || pt) { // Hanya masukkan jika ada isinya
                        msg += `${index + 1}. *${pos}* di ${pt}\n`;
                        msg += `   (${start} s/d ${end})\n`;
                        msg += `   Desc: ${desc}\n\n`;
                    }
                });
            }
            msg += `\n`;

            // 5. Loop Data Pendidikan (Dynamic)
            msg += `*C. PENDIDIKAN*\n`;
            const eduCards = eduContainer.querySelectorAll('.dynamic-card');
            eduCards.forEach((card, index) => {
                const school = card.querySelector('.inp-edu-sekolah').value;
                const major = card.querySelector('.inp-edu-jurusan').value;
                const year = card.querySelector('.inp-edu-lulus').value;

                if (school) {
                    msg += `${index + 1}. ${school} (${major})\n`;
                    msg += `   Lulus: ${year}\n`;
                }
            });
            msg += `\n`;

            // 6. Keahlian
            msg += `*D. KEAHLIAN*\n`;
            msg += `${formData.get('keahlian') || '-'}\n`;

            msg += `================================\n`;
            msg += `Saya menyatakan data di atas benar. Mohon dicek.`;

            // 7. Kirim
            const adminNumber = "6287723477387"; // Ganti No WA HRD
            const waLink = `https://wa.me/${adminNumber}?text=${encodeURIComponent(msg)}`;

            window.open(waLink, '_blank');

            setTimeout(() => {
                btnSubmit.innerHTML = originalBtnText;
                btnSubmit.disabled = false;
                closeFormModal();
            }, 1000);
        });
    }
}


/* ==================== 14. LOGIKA FORM RESELLER (LANGSUNG KE WA) ==================== */
function initResellerForm() {
    const modal = document.getElementById('resellerModal');
    const form = document.getElementById('resellerForm');
    const submitBtn = document.getElementById('btnSubmit');
    const paketSelect = document.getElementById('paketSelect');

    // Jika elemen vital tidak ditemukan, hentikan fungsi
    if (!modal || !form || !submitBtn) return;

    // --- A. DEFINISI FUNGSI BUKA MODAL ---
    window.openResellerModal = function (jenisPaket) {
        modal.classList.add('active');
        if (paketSelect) {
            paketSelect.value = 'Umum'; // Default
            if (jenisPaket === 'Paket 10 Juta') {
                paketSelect.value = 'Paket Starter (50 Juta)';
            } else if (jenisPaket === 'Paket 60 Juta') {
                paketSelect.value = 'Paket Growing (60 Juta)';
            }
        }
    };

    // --- B. DEFINISI FUNGSI TUTUP MODAL ---
    window.closeResellerModal = function () {
        modal.classList.remove('active');
    };

    // Tutup saat klik area gelap (Overlay)
    modal.addEventListener('click', (e) => {
        if (e.target.classList.contains('reseller-modal')) {
            window.closeResellerModal();
        }
    });

    // --- C. LOGIKA SUBMIT FORM KE WHATSAPP ---
    form.addEventListener('submit', function (e) {
        e.preventDefault(); // Mencegah reload halaman

        // 1. Ubah tombol jadi loading sebentar
        const originalText = document.getElementById('btnText') ? document.getElementById('btnText').innerText : 'Kirim';
        submitBtn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Memproses...";
        submitBtn.disabled = true;

        // 2. Ambil Data Form
        const formData = new FormData(this);

        // Helper untuk mengambil checkbox (karena bisa pilih lebih dari 1)
        const getMultipleValues = (name) => {
            const values = formData.getAll(name);
            return values.length > 0 ? values.join(', ') : '-';
        };

        // 3. Susun Pesan WhatsApp
        // Menggunakan format *Teks* untuk bold di WA dan %0A untuk enter (diurus encodeURIComponent)
        let message = `*FORMULIR PENDAFTARAN MITRA RESELLER BAJM TASIKMALAYA*\n\n`;
        message += `*=====================================================*`

        message += `*PAKET PILIHAN:* ${formData.get('paket_usaha')}\n`;
        message += `----------------------------------\n`;

        message += `*DATA PEMILIK*\n`;
        message += `1.) Nama  : ${formData.get('nama_pemilik')}\n`;
        message += `2.) No WA : ${formData.get('no_wa')}\n`;
        message += `3.) Email : ${formData.get('email') || '-'}\n\n`;

        message += `*PROFIL BENGKEL*\n`;
        message += `1.) Nama Bengkel: ${formData.get('nama_bengkel')}\n`;
        message += `2.) Berdiri: ${formData.get('tanggal_berdiri') || '-'}\n`;
        message += `3.) Kota   : ${formData.get('kota_kabupaten')}\n`;
        message += `4.) Tipe   : ${formData.get('tipe_bengkel')}\n`;
        message += `5.) Alamat : ${formData.get('alamat_lengkap')}\n\n`;

        message += `*DETAIL OPERASIONAL*\n`;
        message += `1.) Kendaraan: ${getMultipleValues('tipe_kendaraan[]')}\n`;
        message += `2.) Merek    : ${getMultipleValues('merek_ditangani[]')}\n`;
        message += `3.) Layanan  : ${getMultipleValues('layanan_tersedia[]')}\n\n`;

        message += `*TAMBAHAN*\n`;
        message += `1.) Kebutuhan Stok: ${formData.get('kebutuhan_stok') || '-'}\n`;
        message += `2.) Kode Undangan : ${formData.get('kode_undangan') || '-'}\n`;

        message += `----------------------------------\n`;
        message += `Halo Admin, saya sudah mengisi form di website. Mohon dibantu proses selanjutnya. Terima kasih.`;

        // 4. Kirim ke WhatsApp
        const adminNumber = "6287723477387"; // Nomor Admin Anda
        const waLink = `https://wa.me/${adminNumber}?text=${encodeURIComponent(message)}`;

        // Buka WA di tab baru
        window.open(waLink, '_blank');

        // 5. Reset Form & Tutup Modal
        setTimeout(() => {
            submitBtn.innerHTML = `<span id="btnText">${originalText}</span> <i class='bx bx-paper-plane'></i>`;
            submitBtn.disabled = false;
            form.reset();
            window.closeResellerModal();
        }, 1000);
    });
}