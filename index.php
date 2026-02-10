<?php
$wa_number = "6289685755103"; 
$site_url = "https://twins-transport.com"; // Sesuaikan jika sudah ada domain
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Twins Transport Bali | Luxury Private Driver</title>
    <link rel="icon" type="image/x-icon" href="assets/image/logo.ico" sizes="32x32">

    <meta name="description" content="Twins Transport Bali offers luxury private driver services, airport transfers, and customized Bali tours. Professional English-speaking guides and clean cars.">
    <meta name="keywords" content="Bali private driver, Bali airport transfer, Ubud tour driver, Bali transport service, twins transport bali">
    <meta name="author" content="Twins Transport Bali">
    
    <meta property="og:title" content="Twins Transport Bali | Luxury Private Driver">
    <meta property="og:description" content="Affordable & Professional Driver in Bali. Book your private tour now!">
    <meta property="og:image" content="assets/image/bali.webp">
    <meta property="og:url" content="<?php echo $site_url; ?>">
    <meta property="og:type" content="website">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-white">

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-800 fs-3 text-primary d-flex align-items-center" href="#">
            <img src="assets/image/logo.jpg" 
                 alt="Logo Twins Transport" 
                 width="45" 
                 height="45" 
                 class="rounded-circle d-inline-block align-text-top me-2 shadow-sm"
                 style="object-fit: cover;"> TWINS<span class="text-dark">TRANSPORT</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fw-600">
                <li class="nav-item px-3"><a class="nav-link text-dark" href="#">Home</a></li>
                <li class="nav-item px-3"><a class="nav-link text-dark" href="#destinations">Destinations</a></li>
                <li class="nav-item px-3">
                    <a class="nav-link btn btn-primary text-white rounded-pill px-4" href="#booking">Book Now</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<header class="hero-gradient d-flex align-items-center text-white text-center">
    <div class="container">
        <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold">#1 Trusted Private Driver in Bali</span>
        <h1 class="display-2 fw-800 mb-4">Your Journey, Your Way.</h1>
        <p class="lead fs-4 mb-5 opacity-90 mx-auto" style="max-width: 700px;">Experience Bali with a professional private driver. Premium cars, English-speaking guide, and transparent pricing.</p>
        <a href="#booking" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold shadow-lg">Start Planning My Trip</a>
    </div>
</header>

<section class="py-5 border-bottom">
    <div class="container text-center">
        <div class="row g-4">
            <div class="col-md-4">
                <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                <h2 class="h5 fw-bold">Safe & Reliable</h2>
                <p class="text-muted">Fully insured vehicles and experienced local Bali drivers.</p>
            </div>
            <div class="col-md-4">
                <i class="fas fa-car fa-3x text-primary mb-3"></i>
                <h2 class="h5 fw-bold">Premium Fleet</h2>
                <p class="text-muted">Modern Air-Conditioned cars like Avanza, Xpander, or Hiace.</p>
            </div>
            <div class="col-md-4">
                <i class="fas fa-tags fa-3x text-primary mb-3"></i>
                <h2 class="h5 fw-bold">No Hidden Fees</h2>
                <p class="text-muted">All-inclusive pricing: petrol, parking, and driver meals.</p>
            </div>
        </div>
    </div>
</section>

<section id="destinations" class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="fw-800 mb-0">Popular Bali Destinations</h2>
                <p class="text-muted">Explore Bali's best spots with our private tour service.</p>
            </div>
            <a href="#booking" class="btn btn-outline-primary rounded-pill d-none d-md-block">Request Custom Trip</a>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card card-destination h-100 shadow-sm rounded-4 border-0">
                    <div class="position-relative">
                        <img src="assets/image/airport.webp" class="card-img-top rounded-4" alt="Bali Airport Transfer Service - Twins Transport">
                        <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark shadow-sm">24/7 Service</span>
                    </div>
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold">Airport Transfer</h3>
                        <p class="text-muted small">Reliable door-to-door service from Ngurah Rai Airport (DPS) to your hotel. No waiting, no stress.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card card-destination h-100 shadow-sm rounded-4 border-0">
                    <a href="https://unsplash.com/photos/green-rice-field-during-daytime-m9S76Y_WvXU" target="_blank">
                        <img src="assets/image/monkey-forest.webp" class="card-img-top rounded-4" alt="Ubud Private Tour - Rice Terrace & Monkey Forest">
                    </a>
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold">Ubud Soul & Nature</h3>
                        <p class="text-muted small">Visit Tegalalang rice terraces, sacred monkey forest, and artisan villages with a local guide.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card card-destination h-100 shadow-sm rounded-4 border-0">
                    <a href="https://unsplash.com/photos/brown-rock-formation-near-body-of-water-during-daytime-LpByS_8_f3I" target="_blank">
                        <img src="assets/image/tari-kecak.webp" class="card-img-top rounded-4" alt="Uluwatu Temple Sunset Tour and Kecak Dance">
                    </a>
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold">The Southern Cliff</h3>
                        <p class="text-muted small">Experience majestic Uluwatu Temple, breathtaking sunsets, and the famous Kecak Fire Dance.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-destination h-100 shadow-sm rounded-4 border-0">
                    <img src="assets/image/shopping.webp" class="card-img-top rounded-4" alt="Shopping and Tattoo tour in Bali">
                    <div class="card-body p-3">
                        <h3 class="h6 fw-bold">Tattoo & Shopping</h3>
                        <p class="text-muted x-small mb-0">Find Bali's best tattoo artists and shop in Kuta or Seminyak markets.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-destination h-100 shadow-sm rounded-4 border-0">
                    <img src="assets/image/harbor.webp" class="card-img-top rounded-4" alt="Fast boat harbor transfer Bali">
                    <div class="card-body p-3">
                        <h3 class="h6 fw-bold">Harbor Transfer</h3>
                        <p class="text-muted x-small mb-0">Fast boat connections to Nusa Penida or Gili Islands via Sanur/Padang Bai.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-destination h-100 shadow-sm rounded-4 border-0">
                    <img src="assets/image/tanah-lot.webp" class="card-img-top rounded-4" alt="Tanah Lot Temple Sunset Tour">
                    <div class="card-body p-3">
                        <h3 class="h6 fw-bold">Tanah Lot Temple</h3>
                        <p class="text-muted x-small mb-0">Witness the iconic sea temple sits on a rock formation for spiritual sunset views.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-destination h-100 shadow-sm rounded-4 border-0">
                    <img src="assets/image/waterfall.webp" class="card-img-top rounded-4" alt="Bali Secret Waterfall Private Tour">
                    <div class="card-body p-3">
                        <h3 class="h6 fw-bold">Secret Waterfalls</h3>
                        <p class="text-muted x-small mb-0">Chasing hidden gems like Kanto Lampo or Tukad Cepung waterfalls.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="booking" class="py-5 bg-light">
    <div class="container py-4">
        <div class="row align-items-center bg-white rounded-5 shadow-lg overflow-hidden border-0">
            <div class="col-lg-6 d-none d-lg-block p-0">
                <img src="assets/image/bali.webp" class="img-fluid h-100" style="object-fit: cover; min-height: 700px;" alt="Travel to Bali with Twins Transport">
            </div>
            <div class="col-lg-6 p-5">
                <h2 class="fw-800 mb-4 text-dark">Book Your Bali Adventure</h2>
                <p class="text-muted mb-4">Leave your details and our team will reach out via WhatsApp within minutes.</p>
                <form id="waForm">
                    <input type="hidden" id="waNumber" value="<?php echo $wa_number; ?>">

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="name" placeholder="Name" required>
                        <label>Your Full Name</label>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="tel" class="form-control" id="phone" placeholder="Phone" required>
                                <label>WhatsApp Number</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="email" placeholder="Email">
                                <label>Email Address (Optional)</label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="service">
                                    <option selected>Airport Transfer</option>
                                    <option>Full Day Tour (10H)</option>
                                    <option>Half Day Tour (6H)</option>
                                    <option>Custom Tour</option>
                                </select>
                                <label>Service Type</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="date" required>
                                <label>Date</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="time" class="form-control" id="pickup_time" required>
                                <label>Time</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-floating mb-4">
                        <textarea class="form-control" id="location" style="height: 100px" placeholder="Address" required></textarea>
                        <label>Hotel / Pickup Address</label>
                    </div>

                    <button type="submit" class="btn btn-whatsapp w-100 py-3 rounded-pill fw-bold fs-5 shadow-sm text-white" style="background-color: #25D366;">
                        <i class="fab fa-whatsapp me-2"></i> Book via WhatsApp
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<footer class="py-5 text-center bg-dark text-white">
    <div class="container">
        <h2 class="h3 fw-800 text-primary mb-3">TWINS TRANSPORT BALI</h2>
        <p class="text-secondary small mb-4">Your Most Reliable Private Transportation Partner in Bali.</p>
        <div class="d-flex justify-content-center gap-4 mb-4 fs-4">
            <a href="#" class="text-primary"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-primary"><i class="fab fa-facebook"></i></a>
            <a href="#" class="text-primary"><i class="fab fa-tripadvisor"></i></a>
        </div>
        <hr class="border-secondary opacity-25">
        <p class="small text-secondary mb-0">&copy; <?php echo date("Y"); ?> Twins Transport Bali. All Rights Reserved.</p>
    </div>
</footer>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TravelAgency",
  "name": "Twins Transport Bali",
  "description": "Premium private driver and airport transfer service in Bali.",
  "url": "<?php echo $site_url; ?>",
  "telephone": "+<?php echo $wa_number; ?>",
  "areaServed": "Bali",
  "priceRange": "$$"
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/index.js"></script>
</body>
</html>