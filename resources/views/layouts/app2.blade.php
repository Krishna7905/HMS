<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
     <link rel="icon" href="{{ asset('Gemini_Generated_Image_rubsr7rubsr7rubs.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('Gemini_Generated_Image_rubsr7rubsr7rubs.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('Gemini_Generated_Image_rubsr7rubsr7rubs.png') }}">
    <link rel="Gemini_Generated_Image_rubsr7rubsr7rubs" sizes="180x180" href="{{ asset('Gemini_Generated_Image_rubsr7rubsr7rubs.png') }}">


    <style>

        body { font-family: 'Segoe UI', sans-serif; }
        .hero { height: 80vh; background: url('/images/hospital.jpg') no-repeat center center/cover; color: white; display: flex; align-items: center; justify-content: center; text-align: center; }
        .hero h1 { font-size: 4rem; font-weight: bold; }
        footer { background: #222; color: #fff; padding: 20px 0; }
    </style>
</head>
<body>
   
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
    <div class="container">
      
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            🏥 KrishnaG Hospital
        </a>

        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

    
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="#about" class="nav-link">About Us</a>
                </li>
                <li class="nav-item">
                    <a href="#services" class="nav-link">Specialties</a>
                </li>
                <li class="nav-item">
                    <a href="#doctors" class="nav-link">Doctors</a>
                </li>
                <li class="nav-item">
                    <a href="#contact" class="nav-link">Contact</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a href="{{ route('admin.login') }}" class="btn btn-outline-light">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>


   
    <main class="mt-5 pt-4">
        @yield('content')
    </main>
<footer class="bg-dark text-light pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row">

           
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold">🏥 KrishnaG Hospital</h5>
                <p class="small">
                    Providing world-class healthcare services with compassion and advanced medical facilities.
                </p>
            </div>

            
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#about" class="text-light text-decoration-none">About Us</a></li>
                    <li><a href="#services" class="text-light text-decoration-none">Specialties</a></li>
                    <li><a href="#doctors" class="text-light text-decoration-none">Our Doctors</a></li>
                    <li><a href="#contact" class="text-light text-decoration-none">Contact</a></li>
                </ul>
            </div>

            <div class="col-md-3 mb-4">
                <h5 class="fw-bold">Contact Us</h5>
                <p class="small mb-1">📍 Vapi, Valsad District, Gujarat</p>
                <p class="small mb-1">📞 +91 9876543210</p>
                <p class="small mb-1">✉ info@myhospital.com</p>
            </div>


            <div class="col-md-3 mb-4">
                <h5 class="fw-bold text-danger">🚨 Emergency</h5>
                <p class="small mb-1">📞 24x7 Helpline: +91 9876543211</p>
                <p class="small mb-1">📞 Ambulance: +91 9876543222</p>
                <p class="small mb-1">🏥 Trauma & ICU Available</p>
            </div>
        </div>

        <hr class="border-light">

      
        <div class="text-center small">
            <p class="mb-0">&copy; {{ date('Y') }} KrishnaG Hospital. All Rights Reserved.</p>
        </div>
    </div>
</footer>

</body>
</html>
