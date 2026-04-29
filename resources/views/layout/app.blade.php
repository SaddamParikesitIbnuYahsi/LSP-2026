<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Article Manager | Perspective</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            background-color: #FAF9F6; /* Krem pucat estetik */
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #1A1A1A;
        }

        /* Navigasi Kapsul */
        .nav-container { display: flex; justify-content: center; padding: 25px; }
        .nav-capsule { 
            background: white; border-radius: 50px; padding: 8px 30px; 
            display: flex; gap: 20px; align-items: center; box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        }
        .nav-capsule a { 
            text-decoration: none; color: #666; font-weight: 500; font-size: 14px; transition: 0.3s;
        }
        .nav-capsule a:hover, .nav-capsule a.active { color: #1A1A1A; font-weight: 700; }
        .brand { font-weight: 800; border-right: 2px solid #EEE; padding-right: 20px; margin-right: 10px; color: #1A1A1A; }

        /* Style Card & Button */
        .card-custom { 
            background: white; border: none; border-radius: 35px; padding: 30px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        }
        .btn-main { 
            background: #1A1A1A; color: white; border-radius: 50px; 
            padding: 10px 25px; border: none; font-weight: 600; transition: 0.3s;
        }
        .btn-main:hover { background: #444; color: white; }
        .rounded-input { border-radius: 15px; border: 1px solid #EEE; padding: 12px 20px; }
    </style>
</head>
<body>

    <div class="nav-container">
        <div class="nav-capsule shadow-sm">
            <span class="brand">Article.</span>
            <a href="/" class="{{ Request::is('/') ? 'active' : '' }}">Home</a>
            <a href="/articles" class="{{ Request::is('articles*') ? 'active' : '' }}">Kelola Data</a>
            <a href="/contact" class="{{ Request::is('contact') ? 'active' : '' }}">Kontak</a>
        </div>
    </div>

    <div class="container mt-4">
        @yield('content')
    </div>

</body>
</html>