<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>KrishnaG Hospital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- CSS & JS --}}
    <link rel="icon" href="{{ asset('Gemini_Generated_Image_rubsr7rubsr7rubs.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('Gemini_Generated_Image_rubsr7rubsr7rubs.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('Gemini_Generated_Image_rubsr7rubsr7rubs.png') }}">
    <link rel="Gemini_Generated_Image_rubsr7rubsr7rubs" sizes="180x180" href="{{ asset('Gemini_Generated_Image_rubsr7rubsr7rubs.png') }}">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('js/script.js') }}" defer></script>

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            margin: 0;
        }

        header {
            background: linear-gradient(90deg, #0062cc, #007bff);
            padding: 15px 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 20px;
            font-weight: 600;
            margin: 0;
            white-space: nowrap;
        }

        /* NAVIGATION */
        nav {
            display: flex;
            align-items: center;
        }

        nav a {
            color: white;
            margin-left: 18px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            font-size: 15px;
        }

        nav a:hover {
            color: #ffe082;
            transform: scale(1.05);
        }

        /* HAMBURGER MENU */
        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
            color: white;
        }

        .mobile-nav {
            display: none;
            flex-direction: column;
            background: #0056b3;
            position: absolute;
            top: 60px;
            right: 20px;
            width: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            animation: slideDown 0.3s ease;
        }

        .mobile-nav a {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .mobile-nav a:last-child {
            border-bottom: none;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        main {
            padding: 25px;
        }

        .alert {
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 500;
            animation: fadeIn 0.5s ease-in-out;
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
            border-left: 6px solid #28a745;
        }

        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border-left: 6px solid #dc3545;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        footer {
            background: #343a40;
            color: #ddd;
            padding: 15px;
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            nav {
                display: none;
            }

            .menu-toggle {
                display: block;
            }

            header h1 {
                font-size: 18px;
            }

            main {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>🏥 KrishnaG Hospital</h1>

        <!-- Desktop Navigation -->
        <nav class="desktop-nav">
            <a href="{{ route('patients.index') }}">📋 Patients</a>
            <a href="{{ route('patients.create') }}">➕ Admit</a>
            <a href="{{ route('doctors.index') }}">👨‍⚕️ Doctors</a>
            <a href="{{ route('beds.index') }}">🛏️ Beds</a>
            <a href="{{ route('medicines.index') }}">💊 Medicines</a>
        </nav>

        <button class="menu-toggle" onclick="toggleMenu()">☰</button>

        <!-- Mobile Menu -->
        <div class="mobile-nav" id="mobileNav">
            <a href="{{ route('patients.index') }}">📋 Patients</a>
            <a href="{{ route('patients.create') }}">➕ Admit</a>
            <a href="{{ route('doctors.index') }}">👨‍⚕️ Doctors</a>
            <a href="{{ route('beds.index') }}">🛏️ Beds</a>
            <a href="{{ route('medicines.index') }}">💊 Medicines</a>
        </div>
    </header>

    <main>
        @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} KrishnaG Hospital | All Rights Reserved
    </footer>

    <script>
        function toggleMenu() {
            const nav = document.getElementById('mobileNav');
            nav.style.display = nav.style.display === "flex" ? "none" : "flex";
        }
    </script>
</body>

</html>