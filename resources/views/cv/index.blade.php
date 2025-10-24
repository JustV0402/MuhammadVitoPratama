@extends('layouts.main')
@section('title', 'Curriculum Vitae - Muhammad Vito Pratama')

@section('content')
<section id="profil" class="d-flex flex-wrap align-items-center justify-content-between">
  <div class="text-section" style="flex:1 1 55%;">
    <h4 class="fw-semibold" style="color:#9B59B6;">Halo, Nama Saya</h4>
    <h1 class="fw-bold fs-2 mb-2">Muhammad Vito Pratama</h1>
    <p>
      Saya adalah <strong>Mahasiswa Sistem Informasi</strong> yang memiliki semangat tinggi dalam mengembangkan solusi digital untuk masyarakat. 
      Fokus saya pada <strong>pengembangan web berbasis Laravel</strong>, analisis data, serta penerapan teknologi informasi untuk efisiensi bisnis dan pemberdayaan desa.
      Dengan pengalaman di dunia kerja, saya siap berkontribusi dalam lingkungan profesional yang dinamis.
    </p>
    <div class="mt-4">
      <a href="#pengalaman" class="btn btn-light fw-semibold me-2" style="background:#9B59B6;color:#fff;">Lihat Pengalaman</a>
      <a href="#kontak" class="btn btn-outline-light fw-semibold">Hubungi Saya</a>
    </div>
  </div>
  <div class="photo text-center" style="flex:1 1 30%;">
    <img src="{{ asset('images/vito.png') }}" alt="Foto Muhammad Vito Pratama" 
         class="rounded-3 mt-3" 
         style="width:200px;height:250px;object-fit:cover;box-shadow:0 0 25px #9B59B6;">
  </div>
</section>

<section id="pendidikan">
  <h2>Pendidikan</h2>
  <div class="card-custom">
    <strong>Universitas Teknologi Yogyakarta</strong><br>
    S1 Sistem Informasi (2021 - Sekarang)<br>
    Fokus: Rekayasa Perangkat Lunak & Sistem Informasi Bisnis
  </div>
  <div class="card-custom">
    <strong>SMK N 3 Yogyakarta</strong><br>
    Rekayasa Perangkat Lunak (2018 - 2021)<br>
    Lulus dengan keahlian utama dalam pemrograman dan pengembangan aplikasi desktop & web.
  </div>
</section>

<section id="keahlian">
  <h2>Keahlian</h2>
  <div class="card-custom">
    Laravel & PHP (Backend Development)<br>
    JavaScript & API Integration<br>
    UI/UX Design (Figma & Wireframe)<br>
    Database Design & Query Optimization (MySQL)<br>
    Project Management & Digital Literacy Training
  </div>
</section>

<section id="pengalaman">
  <h2>Pengalaman</h2>
  <div class="card-custom">
    <strong>Engineering Staff - Sheraton Mustika Yogyakarta (2023–2024)</strong><br>
    Bertanggung jawab dalam pemeliharaan jaringan listrik dan sistem daya hotel berbasis otomasi. Melakukan troubleshooting serta memastikan operasional berjalan optimal.
  </div>
  <div class="card-custom">
    <strong>PKM-RE: Pengembangan E-Commerce Magot Migunani</strong><br>
    Mengembangkan website e-commerce untuk meningkatkan penjualan produk magot di Dukuh Sinduharjo. Melibatkan analisis kebutuhan dan implementasi berbasis Laravel.
  </div>
  <div class="card-custom">
    <strong>HMSI Impact: Literasi Digital Desa Dukuh</strong><br>
    Pemateri pelatihan literasi digital untuk masyarakat dalam program Smart Village, mencakup Microsoft Office, manajemen data, dan pemanfaatan website desa.
  </div>
</section>

<section id="karier" class="row">
  <div class="col-md-6">
    <h2>Kesiapan Bekerja & Tujuan Karier</h2>
    <p>
      Saya siap bekerja baik secara individu maupun tim. Dengan latar belakang akademik dan pengalaman praktis, 
      saya memiliki kemampuan adaptasi yang cepat serta kontribusi nyata dalam pengembangan sistem berbasis teknologi informasi.
    </p>
    <p>
      Tujuan saya adalah mengembangkan karier sebagai <strong>Software Engineer</strong> atau <strong>System Analyst</strong> 
      yang tidak hanya berfokus pada aspek teknis, tetapi juga berdampak sosial melalui teknologi untuk kemajuan masyarakat.
    </p>
  </div>
  <div class="col-md-6" id="kontak">
    <h2>Kontak</h2>
    <p><strong>Email:</strong> vito.pratama@example.com</p>
    <p><strong>LinkedIn:</strong> <a href="https://linkedin.com/in/vito" target="_blank" style="color:#9B59B6;">linkedin.com/in/vito</a></p>
    <p><strong>Alamat:</strong> Calukan, Sinduharjo, Ngaglik, Sleman, Yogyakarta</p>
  </div>
</section>
@endsection
