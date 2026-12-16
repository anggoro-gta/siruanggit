<?= $this->extend('layouts/template_landing'); ?>
<?= $this->section('content'); ?>
<style>
 /* Hilangkan batas container Bootstrap */
#hero > .container {
    width: 100%;
    max-width: none;
    padding: 0;
    margin: 0;
}
/* ========================================
   HERO SLIDER
======================================== */

#hero {
    padding-top: 95px !important;
}

#hero > .container {
    width: 100%;
    max-width: none;
    padding: 0;
    margin: 0;
}


/* Container utama slider */
#heroSlideshow,
#hero .hero-carousel {
    width: 100vw;
    max-width: 100vw;

    margin-left: calc(50% - 50vw);
    margin-right: calc(50% - 50vw);
    margin-top: 20px;

    /* tinggi slider */
    height: 620px;

    /* jangan gunakan padding di container utama */
    padding: 0;

    background: #808080;

    border-radius: 0;
    overflow: hidden;
    box-sizing: border-box;
}


/* Area slide */
#hero .carousel-inner {
    width: 100%;
    height: 100%;
}


/* Setiap item */
#hero .carousel-item {
    width: 100%;
    height: 100%;
}


/* Row Bootstrap */
#hero .carousel-item .row {
    width: 100%;
    height: 100%;
    margin: 0;
}


/* Column Bootstrap */
#hero .carousel-item .col-lg-12 {
    width: 100%;
    height: 100%;

    /*
     * atas    10px
     * kanan   10px
     * bawah   40px untuk indikator
     * kiri    10px
     */
    padding: 10px 10px 40px 10px;
}


/* Wrapper gambar */
#hero .hero-image {
    width: 100%;
    height: 100%;

    margin: 0;
    padding: 0;

    overflow: hidden;
}


/* Gambar */
#hero .hero-image img,
#hero .hero-slider-image {
    display: block;

    width: 100% !important;
    height: 100% !important;

    max-width: none !important;
    max-height: none !important;

    margin: 0;
    padding: 0;

    object-fit: cover;
    object-position: center;
}


/* Navigasi */
#hero .carousel-control-prev,
#hero .carousel-control-next {
    width: 4%;
}


/* Indicator */
#hero .carousel-indicators {
    bottom: 8px;
    margin-bottom: 0;
}


body {
    overflow-x: hidden;
}

/* Filter ruang pada kalender */
.calendar-filter-row {
    display: flex;
    justify-content: center;
    margin-bottom: 22px;
}

.calendar-room-filter {
    width: min(100%, 520px);
}

.calendar-room-filter label {
    display: block;
    margin-bottom: 7px;
    color: #294d73;
    font-size: 0.85rem;
    font-weight: 700;
}

.calendar-room-select {
    position: relative;
}

.calendar-room-select .bi-building {
    position: absolute;
    top: 50%;
    left: 15px;
    z-index: 2;
    color: #2f6db2;
    font-size: 1.05rem;
    pointer-events: none;
    transform: translateY(-50%);
}

.calendar-room-select select {
    min-height: 48px;
    padding-left: 42px;
    border: 1px solid #d6e0eb;
    border-radius: 12px;
    background-color: #fff;
    color: #294d73;
    font-weight: 600;
    box-shadow: 0 5px 15px rgba(40, 77, 115, 0.06);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.calendar-room-select select:focus {
    border-color: #2f6db2;
    box-shadow: 0 0 0 0.2rem rgba(47, 109, 178, 0.14);
}

@media (max-width: 575.98px) {
    .calendar-filter-row {
        justify-content: stretch;
    }

    .calendar-room-filter {
        width: 100%;
    }
}
</style>
<!-- Hero Section -->
    <section id="hero" class="hero section p-0">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
      <?php $slidercount = count($sliderdata); ?>

        <div id="heroSlideshow" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="4500">                 

          <div class="carousel-indicators">
          <?php $j = 1; ?>
          <?php for ($i = 0; $i < $slidercount; $i++) { ?>            
            <?php $j++; ?>
            <?php if ($i == 0){ ?> 
              <button type="button" data-bs-target="#heroSlideshow" data-bs-slide-to="<?= $i; ?>" class="active" aria-current="true" aria-label="Slide <?= $j; ?>"></button>
            <?php } else if($i != 0) { ?>
              <button type="button" data-bs-target="#heroSlideshow" data-bs-slide-to="<?= $i; ?>" aria-label="Slide <?= $j; ?>"></button>
            <?php } ?>            
          <?php } ?>
            <!-- <button type="button" data-bs-target="#heroSlideshow" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroSlideshow" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroSlideshow" data-bs-slide-to="2" aria-label="Slide 3"></button> -->
          </div>

          <div class="carousel-inner">
          <?php $j = 1; ?>
          <?php for ($i = 0; $i < $slidercount; $i++) { ?>            
            <?php $j++; ?>
            <?php if ($i == 0){ ?>
            <div class="carousel-item active">
              <div class="row align-items-center">
                <div class="col-lg-12"><div class="hero-image"><img src="<?= base_url('upload/slider/') ?><?= $sliderdata[$i]['file_slider']; ?>" alt="" class="img-fluid"></div></div>
              </div>
            </div>
            <?php } else if ($i != 0) { ?>
              <div class="carousel-item">
                <div class="row align-items-center">
                  <div class="col-lg-12"><div class="hero-image"><img src="<?= base_url('upload/slider/') ?><?= $sliderdata[$i]['file_slider']; ?>" alt="" class="img-fluid"></div></div>
                </div>
              </div>
            <?php } ?>
            <!-- <div class="carousel-item active">
              <div class="row align-items-center">
                <div class="col-lg-12"><div class="hero-image"><img src="<?= base_url('landing/assets/') ?>img/SLD-0000003_20260811010353.jpeg" alt="Ilustrasi SiRuang" class="img-fluid"></div></div>
              </div>
            </div>

            <div class="carousel-item">
              <div class="row align-items-center">
                <div class="col-lg-12"><div class="hero-image"><img src="<?= base_url('landing/assets/') ?>img/SLD-0000005_20260811010450.png" alt="Fitur pengelolaan SiRuang" class="img-fluid"></div></div>
              </div>
            </div>

            <div class="carousel-item">
              <div class="row align-items-center">
                <div class="col-lg-12"><div class="hero-image"><img src="<?= base_url('landing/assets/') ?>img/SLD-0000004_20260811010438.png" alt="Tampilan aplikasi SiRuang" class="img-fluid"></div></div>
              </div>
            </div> -->            
          <?php } ?>
          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#heroSlideshow" data-bs-slide="prev" aria-label="Slide sebelumnya"><span class="carousel-control-prev-icon" aria-hidden="true"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#heroSlideshow" data-bs-slide="next" aria-label="Slide berikutnya"><span class="carousel-control-next-icon" aria-hidden="true"></span></button>
        </div>

        <!-- <div class="row stats-row gy-4 mt-5" data-aos="fade-up" data-aos-delay="500">
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-trophy"></i>
              </div>
              <div class="stat-content">
                <h4>3x Won Awards</h4>
                <p class="mb-0">Vestibulum ante ipsum</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-briefcase"></i>
              </div>
              <div class="stat-content">
                <h4>6.5k Faucibus</h4>
                <p class="mb-0">Nullam quis ante</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-graph-up"></i>
              </div>
              <div class="stat-content">
                <h4>80k Mauris</h4>
                <p class="mb-0">Etiam sit amet orci</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-award"></i>
              </div>
              <div class="stat-content">
                <h4>6x Phasellus</h4>
                <p class="mb-0">Vestibulum ante ipsum</p>
              </div>
            </div>
          </div>
        </div> -->

      </div>

    </section><!-- /Hero Section -->

    <!-- Kalender Section -->
    <section id="kalender" class="testimonials section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Peminjaman Yang Diverifikasi Oleh Admin</h2>
        <p>Setelah anda mengisi formulir peminjaman maka akan diverifikasi oleh admin, jika admin mengizinkan maka data peminjaman anda akan ditampilkan sesuai tanggal peminjaman yang anda lakukan</p>
      </div><!-- End Section Title -->

      <div class="container">
        <div class="calendar-filter-row">
            <div class="calendar-room-filter">
                <select id="calendarRoom" class="form-select" name="ruang_id">
                  <option value="">Semua Ruang</option>
                  <?php
                      foreach ($ruangdata as $item) {
                          $selected = ($ruang_id ?? '') === $item['kode_ruang'] ? ' selected' : '';
                          echo '<option value="' . esc($item['kode_ruang']) . '"' . $selected . '>' . esc($item['nama_ruang']) . '</option>';
                      }
                  ?>
                </select>
            </div>
        </div>
        <div class="d-flex justify-content-center">
          <div class="calendar-container">
            <div id="calendar"></div>
          </div>
        </div>

      </div>

    </section><!-- /Kalender Section -->

    <!-- Daftar Ruang Section -->
    <section id="daftar-ruang" class="features section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Daftar Ruang</h2>
        <p>Dibawah adalah daftar Ruang yang bisa dipinjam pada sistem ini dan melihat status ketersediaannya apakah saat ini ada atau sedang dipinjam</p>
      </div><!-- End Section Title -->

      <div class="container">

        <form class="room-search" role="search" onsubmit="return false;">
          <label class="visually-hidden" for="roomSearch">Cari ruangan</label>
          <input id="roomSearch" type="search" placeholder="Cari ruang berdasarkan nama atau alamat..." autocomplete="off">
          <button type="submit" aria-label="Cari ruangan"><i class="bi bi-search" aria-hidden="true"></i></button>
        </form>

        <div id="roomList" class="row g-4 room-grid">
          <?php foreach ($ruangdata as $item): ?>
              <?php
                  $roomKey = url_title($item['nama_ruang'], '-', true);
              ?>

              <div
                  class="col-xl-3 col-lg-4 col-md-6 room-card-item"
                  data-room="<?= esc($roomKey) ?>"
                  data-search="<?= esc(strtolower($item['nama_ruang'] . ' ' . $item['alamat'])) ?>"
              >
                  <article class="room-card">
                      <img
                          src="<?= base_url('upload/ruang/' . $item['foto1']) ?>"
                          alt="<?= esc($item['nama_ruang']) ?>"
                          loading="lazy"
                      >

                      <div class="room-card-body">
                          <h3 class="fw-semibold">
                              <?= esc(mb_strimwidth($item['nama_ruang'], 0, 25, '...')) ?>
                          </h3>

                          <a
                              href="javascript:void(0)"
                              class="btn btn-outline-primary btn-detail-ruang"
                              data-room="<?= esc($roomKey) ?>"
                          >
                              Lihat Selengkapnya
                              <i class="bi bi-arrow-right"></i>
                          </a>
                      </div>
                  </article>
              </div>
            <?php endforeach; ?>
        </div>

        <p id="roomEmptyState" class="room-empty-state" hidden>Ruangan tidak ditemukan.</p>

        <div class="d-flex justify-content-center">
        </div>

      </div>

    </section><!-- /Daftar Ruang Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 align-items-center justify-content-between">

          <div class="col-xl-12" data-aos="fade-up" data-aos-delay="200">

            <span class="about-meta">TENTANG KAMI</span>

            <h2 class="about-title">
                <?= $tentangkamidata[0]['judul'] ?? 'Tentang Kami' ?>
            </h2>

            <p class="about-description">
                <?= $tentangkamidata[0]['isi'] ?? 'Tentang Kami' ?>
            </p>

            <div class="row feature-list-wrapper">

                <!-- <div class="col-md-6">
                    <ul class="feature-list">

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Informasi ruangan yang lengkap
                        </li>

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Informasi fasilitas ruangan
                        </li>

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Lokasi ruangan terintegrasi peta
                        </li>

                    </ul>
                </div> -->

                <!-- <div class="col-md-6">
                    <ul class="feature-list">

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Proses pemesanan lebih mudah
                        </li>

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Informasi ketersediaan ruangan
                        </li>

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Pengelolaan ruangan lebih terorganisir
                        </li>

                    </ul>
                </div> -->

            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    

    <section class="faq-9 faq section light-background" id="faq">

      <div class="container">
        <div class="row">

          <div class="col-lg-5 aos-init aos-animate" data-aos="fade-up">
            <h2 class="faq-title">Pertanyaan Umum</h2>
            <p class="faq-description">Kumpulan pertanyaan yang sering muncul terkait layanan dan pemesanan ruang.</p>
            <div class="faq-arrow d-none d-lg-block aos-init aos-animate" data-aos="fade-up" data-aos-delay="200">
              <svg class="faq-arrow" width="200" height="211" viewBox="0 0 200 211" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M198.804 194.488C189.279 189.596 179.529 185.52 169.407 182.07L169.384 182.049C169.227 181.994 169.07 181.939 168.912 181.884C166.669 181.139 165.906 184.546 167.669 185.615C174.053 189.473 182.761 191.837 189.146 195.695C156.603 195.912 119.781 196.591 91.266 179.049C62.5221 161.368 48.1094 130.695 56.934 98.891C84.5539 98.7247 112.556 84.0176 129.508 62.667C136.396 53.9724 146.193 35.1448 129.773 30.2717C114.292 25.6624 93.7109 41.8875 83.1971 51.3147C70.1109 63.039 59.63 78.433 54.2039 95.0087C52.1221 94.9842 50.0776 94.8683 48.0703 94.6608C30.1803 92.8027 11.2197 83.6338 5.44902 65.1074C-1.88449 41.5699 14.4994 19.0183 27.9202 1.56641C28.6411 0.625793 27.2862 -0.561638 26.5419 0.358501C13.4588 16.4098 -0.221091 34.5242 0.896608 56.5659C1.8218 74.6941 14.221 87.9401 30.4121 94.2058C37.7076 97.0203 45.3454 98.5003 53.0334 98.8449C47.8679 117.532 49.2961 137.487 60.7729 155.283C87.7615 197.081 139.616 201.147 184.786 201.155L174.332 206.827C172.119 208.033 174.345 211.287 176.537 210.105C182.06 207.125 187.582 204.122 193.084 201.144C193.346 201.147 195.161 199.887 195.423 199.868C197.08 198.548 193.084 201.144 195.528 199.81C196.688 199.192 197.846 198.552 199.006 197.935C200.397 197.167 200.007 195.087 198.804 194.488ZM60.8213 88.0427C67.6894 72.648 78.8538 59.1566 92.1207 49.0388C98.8475 43.9065 106.334 39.2953 114.188 36.1439C117.295 34.8947 120.798 33.6609 124.168 33.635C134.365 33.5511 136.354 42.9911 132.638 51.031C120.47 77.4222 86.8639 93.9837 58.0983 94.9666C58.8971 92.6666 59.783 90.3603 60.8213 88.0427Z" fill="currentColor"></path>
              </svg>
            </div>
          </div>

          <div class="col-lg-7 aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">
            <div class="faq-container">
            <?php $pertanyaancount = count($pertanyaandata); ?>

              <?php $j = 1; ?>
              <?php for ($i = 0; $i < $pertanyaancount; $i++) { ?>            
              <?php $j++; ?>
                <?php if ($i == 0){ ?>
                <!-- FAQ 1 -->
                <div class="faq-item faq-active">

                    <h3><?= $pertanyaandata[$i]['pertanyaan']; ?></h3>

                    <div class="faq-content">
                        <p><?= $pertanyaandata[$i]['jawaban']; ?></p>
                    </div>

                    <i class="faq-toggle bi bi-chevron-right"></i>

                </div>
                <!-- End Faq item -->
                <?php } else if($i != 0) { ?>
                <!-- FAQ 2 -->
                <div class="faq-item">

                    <h3><?= $pertanyaandata[$i]['pertanyaan']; ?></h3>

                    <div class="faq-content">
                        <p><?= $pertanyaandata[$i]['jawaban']; ?></p>
                    </div>

                    <i class="faq-toggle bi bi-chevron-right"></i>

                </div>
                <!-- End Faq item -->
                <?php } ?>
              <?php } ?>

          </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Kontak Kami</h2>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4 g-lg-5">
          <div class="col-lg-5">
            <div class="info-box" data-aos="fade-up" data-aos-delay="200">
              <h3>Informasi Kontak</h3>
              <p>Hubungi kami untuk informasi dan bantuan lebih lanjut</p>

              <div class="info-item" data-aos="fade-up" data-aos-delay="300">
                <div class="icon-box">
                  <i class="bi bi-geo-alt"></i>
                </div>
                <div class="content">
                  <h4>Alamat</h4>
                  <p><?= $kontakkamidata[0]['alamat']; ?></p>
                </div>
              </div>

              <div class="info-item" data-aos="fade-up" data-aos-delay="400">
                <div class="icon-box">
                  <i class="bi bi-telephone"></i>
                </div>
                <div class="content">
                  <h4>Telepon</h4>
                  <p><?= $kontakkamidata[0]['telp']; ?></p>
                </div>
              </div>

              <div class="info-item" data-aos="fade-up" data-aos-delay="500">
                <div class="icon-box">
                  <i class="bi bi-envelope"></i>
                </div>
                <div class="content">
                  <h4>Email</h4>
                  <p><?= $kontakkamidata[0]['email']; ?></p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">

            <div class="contact-form"
                data-aos="fade-up"
                data-aos-delay="300" style="background-color: #f8f9fa; padding: 20px; border-radius: 10px;">

                <div style="
                    width: 100%;
                    height: 400px;
                    overflow: hidden;
                    border-radius: 10px;
                ">

                    <?php $latitude = $kontakkamidata[0]['latitude']; ?>
                    <?php $longitude = $kontakkamidata[0]['longitude']; ?>

                    <iframe
                        src="https://www.google.com/maps?q=<?= $latitude ?>,<?= $longitude ?>&output=embed"
                        width="100%"
                        height="400"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                </div>

                <div class="text-center mt-4">

                    <a
                        href="https://www.google.com/maps?q=<?= $latitude ?>,<?= $longitude ?>"
                        target="_blank"
                        class="btn">

                        <i class="bi bi-geo-alt"></i>
                        Buka di Google Maps

                    </a>

                </div>

            </div>

        </div>

        </div>

      </div>

    </section><!-- /Contact Section -->

<!-- / Content -->
<?= $this->endSection(); ?>
