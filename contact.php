<!-- <?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Make sure path is correct

$contact_msg = "";

if (isset($_POST['send_message'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'swattickbhowmick0@gmail.com'; // Your Gmail
        $mail->Password   = 'kfjr bjyh agse cnmx';         // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        //Recipients
        $mail->setFrom('support@monersontosti.org', 'Moner Sontosti');
        $mail->addAddress('support@monersontosti.org'); // NGO inbox
        $mail->addReplyTo($email, $name);

        //Content
        $mail->isHTML(true);
        $mail->Subject = "Website Contact: $subject";
        $mail->Body    = "<strong>Name:</strong> $name <br>
                          <strong>Email:</strong> $email <br>
                          <strong>Message:</strong> <br>".nl2br(htmlspecialchars($message));

        $mail->send();
        $contact_msg = '<div class="alert alert-success">✅ Thank you! Your message has been sent.</div>';
    } catch (Exception $e) {
        $contact_msg = '<div class="alert alert-danger">⚠️ Message could not be sent. Error: ' . $mail->ErrorInfo . '</div>';
    }
}
?> -->




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Moner Sontosti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    body {
      font-family: 'marinda', cursive;
      background: #f9fafc;
      color: #333;
    }

    /* Modern Hero Banner */
    .contact-hero {
      height: 55vh;
      background: linear-gradient(135deg, #009688, #3f51b5);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
      position: relative;
      overflow: hidden;
    }

    .contact-hero::before {
      content: "";
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.15) 20%, transparent 70%);
      animation: rotateGlow 20s linear infinite;
    }
    @keyframes rotateGlow {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .hero-content {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(12px);
      padding: 40px 60px;
      border-radius: 18px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }

    .hero-content h1 {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 12px;
    }
    .hero-content p {
      font-size: 1.2rem;
      font-weight: 300;
      margin: 0;
    }

    /* Section heading */
    section h2 {
      font-weight: 600;
      text-align: center;
      margin-bottom: 2rem;
      position: relative;
    }
    section h2::after {
      content: "";
      display: block;
      width: 60px;
      height: 3px;
      background: #009688;
      margin: 12px auto 0;
      border-radius: 2px;
    }

    /* Cards */
    .contact-card {
      border-radius: 15px;
      padding: 25px;
      background: #fff;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .contact-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 28px rgba(0,0,0,0.15);
    }
    .contact-card h3 {
      font-size: 1.3rem;
      font-weight: 600;
      margin-bottom: 15px;
      color: #009688;
    }
    .contact-card p {
      margin: 6px 0;
    }

    iframe {
      width: 100%;
      height: 350px;
      border: 0;
      border-radius: 12px;
    }

    /* Footer */
    footer {
      background: #212529;
      color: #bbb;
    }
    footer p {
      margin: 0;
      font-size: 0.95rem;
    }
    .social-links a {
      color: #bbb;
      margin: 0 10px;
      font-size: 1.2rem;
      transition: color 0.3s;
    }
    .social-links a:hover {
      color: #fff;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="bi bi-heart-fill text-success me-2"></i> Moner Sontosti
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ngoNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="ngoNavbar">
      <!-- Left Nav Items -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="index.php"><i class="bi bi-house-door me-1"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php"><i class="bi bi-people me-1"></i> About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="projects.php"><i class="bi bi-lightbulb me-1"></i> Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="gallery.php"><i class="bi bi-envelope me-1"></i> Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php"><i class="bi bi-envelope me-1"></i> Contact</a></li>
      </ul>

      <!-- Right Side Buttons -->
      <div class="d-flex">
        <a class="btn btn-success text-white px-3 me-2" href="donate.php">
          <i class="bi bi-currency-rupee me-1"></i> Donate
        </a>
        <a class="btn btn-outline-light px-3" href="login.php">
          <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </a>
      </div>
    </div>
  </div>
</nav>
<!-- Hero Section -->
<section class="contact-hero">
  <div class="hero-content">
    <h1>Moner Sontosti</h1>
    <p>Spreading Smiles, Changing Lives</p>
  </div>
</section>

<!-- Contact Info -->
<section class="py-5">
  <div class="container">
    <h2>Get in Touch</h2>
    <div class="row g-4 justify-content-center">
      
      <!-- Address & Phone -->
      <div class="col-md-5">
        <div class="contact-card h-100">
          <h3>Our Office</h3>
          <p><i class="fas fa-map-marker-alt me-2 text-primary"></i><strong>Address:</strong> Moner Sontosti NGO, Khalna, Kolkata, West Bengal, India</p>
          <p><i class="fas fa-phone me-2 text-success"></i><strong>Phone:</strong> +91 9477487550</p>
          <p><i class="fas fa-envelope me-2 text-danger"></i><strong>Email:</strong> support@monersontosti.org</p>
          <p><i class="fas fa-clock me-2 text-warning"></i><strong>Working Hours:</strong> Mon - Sat (10 AM - 6 PM)</p>
        </div>
      </div>

      <!-- Google Map -->
      <div class="col-md-7">
        <div class="contact-card h-100">
          <h3>Find Us on Google Maps</h3>
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3683.5259052156973!2d88.36389571475963!3d22.57264648518113!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a0277126ac7b0cf%3A0x6ff9e63c3f5b5a0!2sKolkata%2C%20West%20Bengal!5e0!3m2!1sen!2sin!4v1693629000000!5m2!1sen!2sin" 
            allowfullscreen 
            loading="lazy">
          </iframe>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Contact Form Section -->
<section class="py-5">
  <div class="container">
    <h2>Send Us a Message</h2>
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="contact-card">
          <?php if($contact_msg) echo $contact_msg; ?>
          <form method="POST">
            <input type="hidden" name="send_message" value="1">
            <div class="mb-3">
              <label class="form-label fw-semibold">Name</label>
              <input type="text" name="name" class="form-control" placeholder="Your full name" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Your email address" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Subject</label>
              <input type="text" name="subject" class="form-control" placeholder="Subject" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Message</label>
              <textarea name="message" rows="5" class="form-control" placeholder="Write your message here..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i> Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Footer -->
<footer class="text-center py-4">
  <div class="container">
    <div class="social-links mb-3">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-twitter"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-linkedin-in"></i></a>
    </div>
    <footer class="text-center">
  <div class="container">
    <p>&copy; <?php echo date("Y"); ?> Moner Sontosti NGO. All Rights Reserved.</p><hr>
    
    <p><a href="#"><i class="bi bi-facebook fs-4 me-3"></i></a>..Made by Swattick Bhowmick ..<a href="#"><i class="bi bi-instagram fs-4 me-3"></i></a></p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
