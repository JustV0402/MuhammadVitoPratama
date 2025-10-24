<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Curriculum Vitae - Muhammad Vito Pratama')</title>

  {{-- Bootstrap --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  {{-- Font --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --accent: #9B59B6;
      --bg-dark: #121212;
      --bg-card: #1E1E1E;
      --text-main: #EAEAEA;
      --text-sub: #B0B0B0;
    }

    * { font-family: "Poppins", sans-serif; box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background: var(--bg-dark);
      color: var(--text-main);
      font-size: 16px;
      line-height: 1.6;
    }

    header {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 999;
      background: rgba(18, 18, 18, 0.9);
      backdrop-filter: blur(8px);
      padding: 1.2rem 6%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    header .logo {
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--accent);
    }

    nav a {
      color: var(--text-main);
      margin-left: 2rem;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover,
    nav a.active { color: var(--accent); }

    main {
      padding-top: 100px;
      max-width: 1100px;
      margin: auto;
      padding-inline: 5%;
    }

    footer {
      background: #0a0a0a;
      color: var(--text-sub);
      text-align: center;
      padding: 1.2rem 0;
      font-size: 0.9rem;
      margin-top: 5rem;
      border-top: 1px solid rgba(255,255,255,0.1);
    }

    /* Card & Section */
    section { margin-bottom: 5rem; }
    section h2 {
      font-size: 2rem;
      font-weight: 600;
      border-bottom: 2px solid var(--accent);
      display: inline-block;
      padding-bottom: 0.4rem;
      margin-bottom: 2rem;
    }

    .card-custom {
      background: var(--bg-card);
      border-radius: 10px;
      padding: 1.5rem 1.8rem;
      margin-bottom: 1.2rem;
      border: 1px solid rgba(255,255,255,0.08);
      transition: 0.3s;
    }

    .card-custom:hover {
      border-color: var(--accent);
      box-shadow: 0 0 15px rgba(155, 89, 182, 0.3);
    }

    /* Responsive */
    @media (max-width: 768px) {
      nav a { margin-left: 1rem; font-size: 0.95rem; }
      main { padding-top: 80px; }
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">JustV</div>
    <nav>
      <a href="#profil" class="active">Profil</a>
      <a href="#pendidikan">Pendidikan</a>
      <a href="#keahlian">Keahlian</a>
      <a href="#pengalaman">Pengalaman</a>
      <a href="#kontak">Kontak</a>
    </nav>
  </header>

  <main>
    @yield('content')
  </main>

  <footer>
    © 2025 Muhammad Vito Pratama | All Rights Reserved
  </footer>
</body>
</html>
