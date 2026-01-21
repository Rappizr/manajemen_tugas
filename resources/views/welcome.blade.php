<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>M - Tugas | Beranda</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="{{asset('enno/assets/img/favicon.png')}}" rel="icon">
  <link href="{{asset('enno/assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('enno/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('enno/assets/css/main.css') }}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: eNno
  * Template URL: https://bootstrapmade.com/enno-free-simple-bootstrap-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1 class="sitename">M - Tugas</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Beranda</a></li>
          <li><a href="#about">Tentang Kita</a></li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      @auth
        <a class="btn-getstarted" href="{{ route('dashboard') }}">Dashboard</a>
      @else
      <a class="btn-getstarted" href="{{ route('login') }}">Login</a>
      @endauth

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="fade-up">
            <h1>M - Tugas </h1>
            <p>Aplikasi Web untuk Manajemen Tugas</p>
            <div class="d-flex">
              @auth
                <a href="{{ route('dashboard') }}" class="btn-get-started">Dashboard</a>
              @else
              <a href="{{ route('login')}}" class="btn-get-started">Login</a>
              @endauth
            
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="100">
            <img src="{{ asset('enno/assets/img/hero-img.png') }}" class="img-fluid animated" alt="">
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span>Tentang Kita<br></span>
        <h2>Tentang Kita</h2>
        <p>Kita adalah sebuah tim yang memiliki semangat untuk berkembang dan berbagi. Dengan berlandaskan rasa percaya, kebersamaan, dan tujuan yang sama, kita berusaha menciptakan sesuatu yang bermanfaat bagi banyak orang.

Bagi kita, setiap langkah kecil adalah awal dari perubahan besar. Karena itu, kita terus belajar, berkolaborasi, dan mendukung satu sama lain agar bisa tumbuh bersama.

Visi kita adalah membangun lingkungan yang positif, kreatif, dan saling menginspirasi. Dengan misi untuk memberikan kontribusi nyata, kita ingin menjadi bagian dari perjalanan menuju masa depan yang lebih baik.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">
          <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
            <img src="assets/img/about.png" class="img-fluid" alt="">
            <a href="https://www.youtube.com/watch?v=vb07gXZfZUA" class="glightbox pulsating-play-btn"></a>
          </div>
          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
            <h3>Temukan informasi lengkap tentang tim kami hanya di website resmi ini.</h3>
            <p class="fst-italic">
              Dengan tampilan modern dan konten yang terupdate, website ini hadir untuk mengenalkan siapa kami, apa yang kami kerjakan, 
              dan bagaimana kami bisa memberikan kontribusi terbaik.
            </p>
            <ul>
              <li><i class="bi bi-check2-all"></i> <span>Website ini hadir sebagai cermin kekuatan teamwork kami. Di sini, kamu bisa mengenal bagaimana kolaborasi, 
                ide, dan kerja sama solid menjadi pondasi setiap karya yang kami hasilkan.</span></li>
              <li><i class="bi bi-check2-all"></i> <span>Kami percaya bahwa kerja sama tim adalah kunci sukses. Lewat website ini,
                 kamu bisa melihat bagaimana setiap anggota berkontribusi dan saling melengkapi untuk menciptakan hasil terbaik.</span></li>
              <li><i class="bi bi-check2-all"></i> <span>Nggak ada yang lebih keren dari teamwork! 💪 Di website ini, 
                kamu bakal lihat gimana kita bareng-bareng membangun ide, karya, dan mimpi jadi nyata.</span></li>
            </ul>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->


      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span>Team</span>
        <h2>Team</h2>
        <p>Tim kami terdiri dari individu-individu yang berdedikasi dan berpengalaman di bidangnya masing-masing.</p> 
          <p>Kami percaya bahwa kolaborasi adalah kunci untuk mencapai tujuan bersama.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-5">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
              <div class="pic"><img src="{{ asset('enno/assets/img/team/raffi.jpg') }}" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Mukhammad Raffi Zabra</h4>
                <span>Full Stack Developer</span>
                <div class="social">
                  <a href="https://github.com/Rappizr"><i class="bi bi-github"></i></a>
                  <a href="https://wa.me/+628883199088"><i class="bi bi-whatsapp"></i></a>
                  <a href="https://www.instagram.com/rappizr/"><i class="bi bi-instagram"></i></a>
                  <a href="https://www.linkedin.com/in/mukhammad-raffi-269164351"><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
              <div class="pic"><img src="{{ asset('enno/assets/img/team/reno.jpg') }}" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Reno Irvansyah</h4>
                <span>UI/UX Designer</span>
                <div class="social">
                  <a href="https://github.com/Syrnz"><i class="bi bi-github"></i></a>
                  <a href="https://wa.me/+6285846951117"><i class="bi bi-whatsapp"></i></a>
                  <a href="https://www.instagram.com/syrnz/"><i class="bi bi-instagram"></i></a>
                  <a href="https://www.linkedin.com/in/reno-irvansyah-a124592a2/?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app"><i class="bi bi-linkedin"></i></a>
                </div>  
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
              <div class="pic"><img src="{{ asset('enno/assets/img/team/adit.jpg') }}" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Aditia Ramadani</h4>
                <span>Network Engineer</span>
                <div class="social">
                  <a href=""><i class="bi bi-github"></i></a>
                  <a href="https://wa.me/+6285731683405"><i class="bi bi-whatsapp"></i></a>
                  <a href="https://www.instagram.com/4ramadni/"><i class="bi bi-instagram"></i></a>
                  <a href="#"><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

        </div>

      </div>

    </section><!-- /Team Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span>Contact</span>
        <h2>Contact</h2>
        <p>Hubungi aku kapan saja jika kamu membutuhkan bantuan, informasi, atau ingin berdiskusi lebih lanjut.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="collx-12">

            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Address</h3>
                  <p>Jl. Gamalama II No.3a, Pisang Candi, Kec. Sukun, Kota Malang, Jawa Timur 65146</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>Call Us</h3>
                  <p>+628883199088</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Email Us</h3>
                  <p>mukhammadraffi5@gmail.com</p>
                </div>
              </div><!-- End Info Item -->
              <iframe src="https://maps.google.com/?cid=7643851531334564536&g_mp=Cidnb29nbGUubWFwcy5wbGFjZXMudjEuUGxhY2VzLlNlYXJjaFRleHQ?q=Jl.%20Gamalama%20II%20No.3a,%20Pisang%20Candi,%20Kec.%20Sukun,%20Kota%20Malang,%20Jawa%20Timur%2065146&output=embed" 
              width="100%" height="270" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer">


    <div class="container copyright text-center mt-4">
      <p>© 2025 <strong class="px-1 sitename">TeamWorkID</strong>. All Rights Reserved.</p>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Distributed by <a href=“https://themewagon.com>ThemeWagon
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ asset ('enno/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset ('enno/assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset ('enno/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset ('enno/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset ('enno/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset ('enno/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset ('enno/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset ('enno/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('enno/assets/js/main.js') }}"></script>

</body>

</html>