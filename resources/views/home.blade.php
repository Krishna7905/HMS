@extends('layouts.app2')

@section('content')

<section class="hero position-relative text-center text-white">
  <img src="{{ asset('images/Hospital.jpg') }}"
    class="w-100"
    alt="Hospital Banner"
    style="height: 90vh; object-fit: cover;">

  <div class="position-absolute top-0 start-0 w-100 h-100"
    style="background: rgba(0, 0, 0, 0.45);">
  </div>

  <div class="container position-absolute top-50 start-50 translate-middle text-center background: rgba(0, 0, 0, 0.45)">
    <h1 class="display-3 fw-bold mb-4"
      style="color: #ffffff; text-shadow: 2px 2px 8px rgba(0,0,0,0.6); ">
      Welcome to <span style="color:#17a2b8;">KrishnaG Hospital</span>
    </h1>
    <p class="lead mb-4"
      style="font-size: 1.3rem; color: #f8f9fa; text-shadow: 1px 1px 4px rgba(0,0,0,0.5);">
      Compassionate Care | Advanced Technology | Trusted Doctors
    </p>
    <a href="#about"
      class="btn px-4 py-2"
      style="background: linear-gradient(135deg, #17a2b8, #0d6efd); 
          border: none; 
          border-radius: 40px; 
          color: #fff; 
          font-weight: 500; 
          font-size: 16px;
          letter-spacing: 0.4px;
          box-shadow: 0 4px 10px rgba(0,0,0,0.25); 
          transition: all 0.3s ease;">
      Learn More
    </a>

  </div>
</section>




<section id="about" class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">

      <div class="col-lg-6 mb-4">
        <img src="{{ asset('images/Team.jpg') }}"
          alt="Hospital Building"
          class="img-fluid rounded shadow-lg w-100">
        <div class="d-flex justify-content-center mt-3">
          <img src="{{ asset('images/Hospital.jpg') }}"
            alt="Doctor Team"
            class="rounded-circle shadow"
            style="width:120px; height:120px; object-fit:cover;">
        </div>
      </div>

      <div class="col-lg-6">
        <h2 class="fw-bold text-primary mb-3">About Our Hospital</h2>
        <h5 class="text-muted fst-italic mb-4">Compassion. Care. Cure.</h5>

        <p class="lead">
          Established with a vision to provide <b>affordable world-class healthcare</b>,
          our hospital combines <b>state-of-the-art technology</b> with a team of
          <b>150+ experienced doctors</b>. With <b>500+ beds</b>, advanced ICUs, and
          modern operation theatres, we ensure that every patient receives
          <b>personalized treatment</b> with compassion.
        </p>

        <div class="row text-center my-4">
          <div class="col-6 col-md-3 mb-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <i class="fas fa-procedures fa-2x text-primary mb-2"></i>
                <h5 class="fw-bold">500+</h5>
                <p class="mb-0 small">Beds</p>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3 mb-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <i class="fas fa-user-md fa-2x text-success mb-2"></i>
                <h5 class="fw-bold">150+</h5>
                <p class="mb-0 small">Doctors</p>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3 mb-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <i class="fas fa-ambulance fa-2x text-danger mb-2"></i>
                <h5 class="fw-bold">24/7</h5>
                <p class="mb-0 small">Emergency</p>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3 mb-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <i class="fas fa-globe fa-2x text-info mb-2"></i>
                <h5 class="fw-bold">Global</h5>
                <p class="mb-0 small">Care</p>
              </div>
            </div>
          </div>
        </div>

        <div>
          <a href="#contact" class="btn btn-primary btn-lg me-2">
            <i class="fas fa-calendar-check me-2"></i> Book Appointment
          </a>
          <a href="#" class="btn btn-outline-primary btn-lg">
            <i class="fas fa-info-circle me-2"></i> Learn More
          </a>
        </div>
      </div>
    </div>
  </div>
</section>



<section id="services" class="bg-light py-5">
  <div class="container">
    <h2 class="text-center mb-5">Our Specialties</h2>
    <div class="row g-4">
      <div class="col-md-3 text-center">
        <div class="p-4 bg-white rounded shadow h-100">
          <h1>🩺</h1>
          <h5>General Medicine</h5>
          <p>Comprehensive healthcare for all age groups with a focus on prevention & cure.</p>
        </div>
      </div>
      <div class="col-md-3 text-center">
        <div class="p-4 bg-white rounded shadow h-100">
          <h1>❤️</h1>
          <h5>Cardiology</h5>
          <p>Advanced heart care with modern diagnostic & surgical facilities.</p>
        </div>
      </div>
      <div class="col-md-3 text-center">
        <div class="p-4 bg-white rounded shadow h-100">
          <h1>🧠</h1>
          <h5>Neurology</h5>
          <p>Expert treatment for stroke, brain injuries, and neurological disorders.</p>
        </div>
      </div>
      <div class="col-md-3 text-center">
        <div class="p-4 bg-white rounded shadow h-100">
          <h1>👶</h1>
          <h5>Pediatrics</h5>
          <p>Specialized care for newborns, children, and adolescents.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 bg-light" id="doctors">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 text-primary">👨‍⚕️ Our Expert Doctors</h2>
    <div class="row g-4">

      <div class="col-md-3 col-sm-6">
        <div class="card text-center shadow-lg h-100 border-0 doctor-card">
          <div class="card-body">
            <div class="circle-wrapper">
              <img src="{{ asset('images/Doctor1.jpg') }}"
                class="rounded-circle mb-3 doctor-img"
                alt="Doctor">
              <span class="circle-border"></span>
            </div>
            <h5 class="card-title fw-bold">Dr. A. Sharma</h5>
            <p class="text-muted mb-2">Cardiologist</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card text-center shadow-lg h-100 border-0 doctor-card">
          <div class="card-body">
            <div class="circle-wrapper">
              <img src="{{ asset('images/Doctor2.jpg') }}"
                class="rounded-circle mb-3 doctor-img"
                alt="Doctor">
              <span class="circle-border"></span>
            </div>
            <h5 class="card-title fw-bold">Dr. R. Mehta</h5>
            <p class="text-muted mb-2">Neurologist</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card text-center shadow-lg h-100 border-0 doctor-card">
          <div class="card-body">
            <div class="circle-wrapper">
              <img src="{{ asset('images/Doctor3.jpg') }}"
                class="rounded-circle mb-3 doctor-img"
                alt="Doctor">
              <span class="circle-border"></span>
            </div>
            <h5 class="card-title fw-bold">Dr. S. Patel</h5>
            <p class="text-muted mb-2">Pediatrician</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card text-center shadow-lg h-100 border-0 doctor-card">
          <div class="card-body">
            <div class="circle-wrapper">
              <img src="{{ asset('images/Doctor4.jpg') }}"
                class="rounded-circle mb-3 doctor-img"
                alt="Doctor">
              <span class="circle-border"></span>
            </div>
            <h5 class="card-title fw-bold">Dr. V. Nair</h5>
            <p class="text-muted mb-2">General Medicine</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<style>
  .doctor-card {
    transition: all 0.3s ease-in-out;
    border-radius: 15px;
    background: #fff;
  }

  .doctor-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }

  .circle-wrapper {
    position: relative;
    display: inline-block;
  }

  .doctor-img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    position: relative;
    z-index: 2;
  }


  .circle-border {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    width: 165px;
    height: 165px;
    border-radius: 50%;
    border: 3px solid transparent;
    border-right: 3px solid #007bff;
    transform: translate(-50%, -50%) rotate(0deg);
    z-index: 1;
    transition: transform 1s ease;
  }


  .circle-wrapper:hover .circle-border {
    transform: translate(-50%, -50%) rotate(360deg);
    border-color: transparent transparent transparent #28a745;
  }
</style>





<section id="testimonials" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 text-primary">💬 What Our Patients Say</h2>
    <div class="row g-4">


      <div class="col-md-4">
        <div class="testimonial-card bg-white shadow-lg rounded p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <img src="https://i.pravatar.cc/60?img=1" class="rounded-circle me-3" alt="Patient">
            <div>
              <h6 class="mb-0 fw-bold">Amit Gupta</h6>
              <small class="text-muted">Recovered Patient</small>
            </div>
          </div>
          <p class="fst-italic">"The doctors here saved my life. The facilities are world-class."</p>
          <div class="text-warning">⭐ ⭐ ⭐ ⭐ ⭐</div>
        </div>
      </div>


      <div class="col-md-4">
        <div class="testimonial-card bg-white shadow-lg rounded p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <img src="https://i.pravatar.cc/60?img=2" class="rounded-circle me-3" alt="Patient">
            <div>
              <h6 class="mb-0 fw-bold">Neha Singh</h6>
              <small class="text-muted">Child’s Mother</small>
            </div>
          </div>
          <p class="fst-italic">"Best hospital for child care. My daughter received excellent treatment."</p>
          <div class="text-warning">⭐ ⭐ ⭐ ⭐</div>
        </div>
      </div>


      <div class="col-md-4">
        <div class="testimonial-card bg-white shadow-lg rounded p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <img src="https://i.pravatar.cc/60?img=3" class="rounded-circle me-3" alt="Patient">
            <div>
              <h6 class="mb-0 fw-bold">Rajesh Kumar</h6>
              <small class="text-muted">Emergency Patient</small>
            </div>
          </div>
          <p class="fst-italic">"Emergency services are quick and efficient. Highly recommended!"</p>
          <div class="text-warning">⭐ ⭐ ⭐ ⭐ ⭐</div>
        </div>
      </div>

    </div>
  </div>
</section>


<style>
  .testimonial-card {
    transition: all 0.3s ease;
  }

  .testimonial-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
  }
</style>



<section id="contact" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center fw-bold text-primary mb-5">📞 Get in Touch With Us</h2>
    <div class="row g-4">

      <div class="col-lg-6">
        <form class="p-4 bg-white rounded shadow-lg">
          <div class="mb-3">
            <label class="form-label fw-semibold">Full Name</label>
            <div class="input-group">
              <span class="input-group-text bg-primary text-white">👤</span>
              <input type="text" class="form-control" placeholder="Enter your full name">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>
            <div class="input-group">
              <span class="input-group-text bg-primary text-white">✉</span>
              <input type="email" class="form-control" placeholder="Enter your email">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Message</label>
            <textarea class="form-control" rows="4" placeholder="Write your message..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100 fw-bold">Send Message</button>
        </form>

      </div>

      <div class="col-lg-6 d-flex flex-column justify-content-between">
        <div class="card shadow-sm p-3 mb-3">
          <h5>📍 Address</h5>
          <p class="mb-0">123 Main Street, Vapi, India</p>
        </div>
        <div class="card shadow-sm p-3 mb-3">
          <h5>📞 Phone</h5>
          <p class="mb-0">+91 9876543210</p>
        </div>

        <div class="card shadow-sm p-3 mb-3">
          <h5>✉ Email</h5>
          <p class="mb-0">info@krishnaghospital.com</p>
        </div>
        <div class="ratio ratio-16x9 shadow rounded">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3709.686407627669!2d72.90699917535496!3d20.371132509393372!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be0f72a5e69bcb9%3A0x82d9b6d68e6a2b64!2sVapi%2C%20Gujarat%20396091!5e0!3m2!1sen!2sin!4v1723813500000!5m2!1sen!2sin"
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
          </iframe>


        </div>
      </div>

    </div>
  </div>
</section>

<style>
  #contact .input-group-text {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
  }

  #contact input,
  #contact textarea {
    border-left: none;
    box-shadow: none !important;
  }

  #contact .card {
    border-left: 4px solid #0d6efd;
  }
</style>



@endsection