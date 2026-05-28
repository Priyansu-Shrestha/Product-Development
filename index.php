<?php
/**
 * NextGen Software Solutions
 * Main Index File
 */

require_once __DIR__ . '/config.php';

// Get page request
$page = isset($_GET['page']) ? Security::sanitize($_GET['page']) : 'home';

// Log page view
Logger::info("Page viewed: $page");

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NextGen Software Solutions - PHP</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">
  
  <meta property="og:title" content="<?php echo SITE_NAME; ?>">
  <meta property="og:description" content="Scalable software solutions for modern businesses">
  <meta property="og:image" content="<?php echo SITE_URL; ?>/images/og-image.png">
</head>
<body>

  <!-- ================= LOADER ================= -->
  <div class="loader" id="loader">
    <div class="spinner-border text-primary" role="status">
      <span class="visually-hidden">Loading...</span>
    </div>
    <p class="loader-text mt-3">Loading experience</p>
  </div>

  <!-- ================= NAVIGATION ================= -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top border-bottom">
    <div class="container-fluid px-4 px-lg-5">
      
      <!-- Logo -->
      <a class="navbar-brand fw-bold text-primary" href="<?php echo SITE_URL; ?>">
        <i class="fas fa-code me-2"></i><?php echo SITE_NAME; ?>
      </a>

      <!-- Mobile Toggle -->
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navigation Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="#home">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#services">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#technology">Technology</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#portfolio">Portfolio</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contact">Contact</a>
          </li>
        </ul>

        <!-- Theme Toggle -->
        <button class="btn btn-sm btn-outline-primary ms-3" id="themeToggle" title="Toggle dark mode">
          <i class="fas fa-moon"></i>
        </button>
      </div>

    </div>
  </nav>

  <!-- ================= HERO SECTION ================= -->
  <section class="hero-section py-5" id="home">
    <div class="container-fluid px-4 px-lg-5">
      <div class="row align-items-center min-vh-100">
        
        <!-- Hero Content -->
        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="badge bg-primary bg-opacity-10 text-primary mb-4 animate-fade-in">
            <span class="badge-pulse"></span>
            <span>AI Powered Solutions</span>
          </div>

          <h1 class="display-3 fw-bold lh-1 mb-4">
            Build the
            <span class="gradient-text">future today</span>
          </h1>

          <p class="lead text-secondary mb-4">
            Scalable web platforms, intelligent AI systems, enterprise software, and modern cloud solutions designed for the next generation of businesses.
          </p>

          <!-- Action Buttons -->
          <div class="d-flex flex-wrap gap-3 mb-5">
            <button class="btn btn-primary btn-lg" onclick="document.getElementById('contact').scrollIntoView({behavior: 'smooth'})">
              Start Project
              <i class="fas fa-arrow-right ms-2"></i>
            </button>
            <button class="btn btn-outline-primary btn-lg" onclick="alert('Demo video would open here')">
              <i class="fas fa-play me-2"></i>
              Watch Demo
            </button>
          </div>

          <!-- Stats -->
          <div class="row g-4 border-top pt-5">
            <div class="col-6 col-md-3">
              <div class="stat">
                <h3 class="h4 text-primary fw-bold">500+</h3>
                <p class="text-secondary small">Projects</p>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="stat">
                <h3 class="h4 text-primary fw-bold">50+</h3>
                <p class="text-secondary small">Clients</p>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="stat">
                <h3 class="h4 text-primary fw-bold">99%</h3>
                <p class="text-secondary small">Satisfaction</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Hero Image -->
        <div class="col-lg-6">
          <div class="position-relative">
            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1200&auto=format&fit=crop" alt="Software development" class="img-fluid rounded-4 shadow-lg">
            <div class="image-overlay position-absolute top-0 start-0 w-100 h-100 rounded-4"></div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= TECH STACK SECTION ================= -->
  <section class="py-5 bg-light" id="technology">
    <div class="container-fluid px-4 px-lg-5">
      
      <div class="text-center mb-5">
        <h2 class="display-5 fw-bold mb-3">Tech Stack</h2>
        <p class="lead text-secondary">Modern technologies powering modern solutions</p>
      </div>

      <div class="row g-4" id="techGrid">
        <!-- Tech cards will be loaded here via JavaScript -->
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 tech-card">
            <div class="card-body text-center py-5">
              <i class="fab fa-react text-primary mb-3" style="font-size: 3rem;"></i>
              <h5 class="card-title">React</h5>
              <p class="card-text text-secondary">Frontend framework</p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 tech-card">
            <div class="card-body text-center py-5">
              <i class="fab fa-node-js text-primary mb-3" style="font-size: 3rem;"></i>
              <h5 class="card-title">Node.js</h5>
              <p class="card-text text-secondary">Backend runtime</p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 tech-card">
            <div class="card-body text-center py-5">
              <i class="fab fa-python text-primary mb-3" style="font-size: 3rem;"></i>
              <h5 class="card-title">Python</h5>
              <p class="card-text text-secondary">AI & ML tools</p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 tech-card">
            <div class="card-body text-center py-5">
              <i class="fas fa-database text-primary mb-3" style="font-size: 3rem;"></i>
              <h5 class="card-title">MongoDB</h5>
              <p class="card-text text-secondary">NoSQL database</p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 tech-card">
            <div class="card-body text-center py-5">
              <i class="fab fa-aws text-primary mb-3" style="font-size: 3rem;"></i>
              <h5 class="card-title">AWS</h5>
              <p class="card-text text-secondary">Cloud platform</p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 tech-card">
            <div class="card-body text-center py-5">
              <i class="fab fa-docker text-primary mb-3" style="font-size: 3rem;"></i>
              <h5 class="card-title">Docker</h5>
              <p class="card-text text-secondary">Containerization</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= SERVICES SECTION ================= -->
  <section class="py-5" id="services">
    <div class="container-fluid px-4 px-lg-5">
      
      <div class="text-center mb-5">
        <h2 class="display-5 fw-bold mb-3">Our Services</h2>
        <p class="lead text-secondary">Comprehensive solutions for modern enterprises</p>
      </div>

      <div class="row g-4" id="servicesGrid">
        <!-- Services will be loaded here via JavaScript -->
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 service-card">
            <div class="card-body p-5">
              <i class="fas fa-globe text-primary mb-4" style="font-size: 2.5rem;"></i>
              <h5 class="card-title fw-bold">Web Development</h5>
              <p class="card-text text-secondary mb-4">High-performance, responsive web applications built with cutting-edge technologies.</p>
              <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Responsive Design</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Progressive Web Apps</li>
                <li><i class="fas fa-check text-success me-2"></i>Performance Optimization</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 service-card">
            <div class="card-body p-5">
              <i class="fas fa-mobile-screen text-primary mb-4" style="font-size: 2.5rem;"></i>
              <h5 class="card-title fw-bold">Mobile Apps</h5>
              <p class="card-text text-secondary mb-4">Native and cross-platform mobile applications with seamless user experiences.</p>
              <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>iOS & Android</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Cross-platform</li>
                <li><i class="fas fa-check text-success me-2"></i>Push Notifications</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 service-card">
            <div class="card-body p-5">
              <i class="fas fa-cloud text-primary mb-4" style="font-size: 2.5rem;"></i>
              <h5 class="card-title fw-bold">Cloud Solutions</h5>
              <p class="card-text text-secondary mb-4">Scalable cloud infrastructure, deployment, and maintenance with enterprise-grade security.</p>
              <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Auto-scaling</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>CDN Integration</li>
                <li><i class="fas fa-check text-success me-2"></i>24/7 Monitoring</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 service-card">
            <div class="card-body p-5">
              <i class="fas fa-brain text-primary mb-4" style="font-size: 2.5rem;"></i>
              <h5 class="card-title fw-bold">AI Integration</h5>
              <p class="card-text text-secondary mb-4">Custom AI solutions including machine learning models, chatbots, and predictive analytics.</p>
              <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Machine Learning</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Natural Language</li>
                <li><i class="fas fa-check text-success me-2"></i>Computer Vision</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 service-card">
            <div class="card-body p-5">
              <i class="fas fa-lock text-primary mb-4" style="font-size: 2.5rem;"></i>
              <h5 class="card-title fw-bold">Security</h5>
              <p class="card-text text-secondary mb-4">Comprehensive security solutions including penetration testing, audits, and compliance.</p>
              <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Penetration Testing</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Compliance</li>
                <li><i class="fas fa-check text-success me-2"></i>SSL/TLS</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 shadow-sm h-100 service-card">
            <div class="card-body p-5">
              <i class="fas fa-chart-line text-primary mb-4" style="font-size: 2.5rem;"></i>
              <h5 class="card-title fw-bold">Consulting</h5>
              <p class="card-text text-secondary mb-4">Strategic technology consulting to transform your business with digital innovation.</p>
              <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Tech Strategy</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Architecture</li>
                <li><i class="fas fa-check text-success me-2"></i>Training</li>
              </ul>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- ================= PORTFOLIO SECTION ================= -->
  <section class="py-5 bg-light" id="portfolio">
    <div class="container-fluid px-4 px-lg-5">
      
      <div class="text-center mb-5">
        <h2 class="display-5 fw-bold mb-3">Featured Projects</h2>
        <p class="lead text-secondary">Showcase of our latest work</p>
      </div>

      <div class="row g-4">
        
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 overflow-hidden shadow-sm portfolio-card h-100">
            <div class="position-relative overflow-hidden" style="height: 250px;">
              <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=800&auto=format&fit=crop" alt="Project 1" class="img-fluid w-100 h-100" style="object-fit: cover;">
            </div>
            <div class="card-body">
              <span class="badge bg-info text-dark mb-3">Web App</span>
              <h5 class="card-title fw-bold">SaaS Platform</h5>
              <p class="card-text text-secondary">Enterprise SaaS platform with real-time analytics and user management.</p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 overflow-hidden shadow-sm portfolio-card h-100">
            <div class="position-relative overflow-hidden" style="height: 250px;">
              <img src="https://images.unsplash.com/photo-1460925895917-afdab75c5dcd?q=80&w=800&auto=format&fit=crop" alt="Project 2" class="img-fluid w-100 h-100" style="object-fit: cover;">
            </div>
            <div class="card-body">
              <span class="badge bg-success text-white mb-3">Mobile App</span>
              <h5 class="card-title fw-bold">Fitness Tracker</h5>
              <p class="card-text text-secondary">Cross-platform mobile app with wearable integration and AI coaching.</p>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 rounded-4 overflow-hidden shadow-sm portfolio-card h-100">
            <div class="position-relative overflow-hidden" style="height: 250px;">
              <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=800&auto=format&fit=crop" alt="Project 3" class="img-fluid w-100 h-100" style="object-fit: cover;">
            </div>
            <div class="card-body">
              <span class="badge bg-warning text-dark mb-3">AI Solution</span>
              <h5 class="card-title fw-bold">ML Predictive Engine</h5>
              <p class="card-text text-secondary">Machine learning system for demand forecasting with 95% accuracy.</p>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- ================= CONTACT SECTION ================= -->
  <section class="py-5" id="contact">
    <div class="container-fluid px-4 px-lg-5">
      
      <div class="text-center mb-5">
        <h2 class="display-5 fw-bold mb-3">Let's Work Together</h2>
        <p class="lead text-secondary">Ready to transform your business? Get in touch with us today.</p>
      </div>

      <div class="row g-5">
        
        <div class="col-lg-5">
          
          <div class="mb-5">
            <div class="d-flex gap-3 mb-4">
              <div class="flex-shrink-0">
                <i class="fas fa-map-marker-alt text-primary" style="font-size: 1.5rem;"></i>
              </div>
              <div>
                <h5 class="fw-bold">Location</h5>
                <p class="text-secondary">San Francisco, CA</p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-4">
              <div class="flex-shrink-0">
                <i class="fas fa-envelope text-primary" style="font-size: 1.5rem;"></i>
              </div>
              <div>
                <h5 class="fw-bold">Email</h5>
                <p class="text-secondary"><?php echo SITE_EMAIL; ?></p>
              </div>
            </div>

            <div class="d-flex gap-3">
              <div class="flex-shrink-0">
                <i class="fas fa-phone text-primary" style="font-size: 1.5rem;"></i>
              </div>
              <div>
                <h5 class="fw-bold">Phone</h5>
                <p class="text-secondary">+1 (555) 123-4567</p>
              </div>
            </div>
          </div>

          <div>
            <h5 class="fw-bold mb-3">Follow Us</h5>
            <div class="d-flex gap-3">
              <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                <i class="fab fa-twitter"></i>
              </a>
              <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                <i class="fab fa-linkedin"></i>
              </a>
              <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                <i class="fab fa-github"></i>
              </a>
              <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                <i class="fab fa-instagram"></i>
              </a>
            </div>
          </div>

        </div>

        <div class="col-lg-7">
          <form class="contact-form" id="contactForm" novalidate>
            
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label for="name" class="form-label fw-bold">Full Name</label>
                <input type="text" class="form-control form-control-lg" id="name" placeholder="Your name" required>
                <div class="form-text text-danger" id="nameError"></div>
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label fw-bold">Email Address</label>
                <input type="email" class="form-control form-control-lg" id="email" placeholder="Your email" required>
                <div class="form-text text-danger" id="emailError"></div>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label for="phone" class="form-label fw-bold">Phone Number</label>
                <input type="tel" class="form-control form-control-lg" id="phone" placeholder="Your phone" required>
                <div class="form-text text-danger" id="phoneError"></div>
              </div>
              <div class="col-md-6">
                <label for="company" class="form-label fw-bold">Company Name</label>
                <input type="text" class="form-control form-control-lg" id="company" placeholder="Company name" required>
                <div class="form-text text-danger" id="companyError"></div>
              </div>
            </div>

            <div class="mb-3">
              <label for="service" class="form-label fw-bold">Service</label>
              <select class="form-select form-select-lg" id="service" required>
                <option value="">Select a service</option>
                <option value="web">Web Development</option>
                <option value="mobile">Mobile Apps</option>
                <option value="cloud">Cloud Solutions</option>
                <option value="ai">AI Integration</option>
                <option value="other">Other</option>
              </select>
              <div class="form-text text-danger" id="serviceError"></div>
            </div>

            <div class="mb-4">
              <label for="message" class="form-label fw-bold">Message</label>
              <textarea class="form-control form-control-lg" id="message" rows="5" placeholder="Tell us about your project" required></textarea>
              <div class="form-text text-danger" id="messageError"></div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">
              Send Inquiry
              <i class="fas fa-paper-plane ms-2"></i>
            </button>

            <p class="mt-3 text-center fw-bold" id="formStatus"></p>

          </form>
        </div>

      </div>

    </div>
  </section>

  <!-- ================= FOOTER ================= -->
  <footer class="bg-dark text-light py-5">
    <div class="container-fluid px-4 px-lg-5">
      
      <div class="row g-4 mb-4 pb-4 border-bottom">
        
        <div class="col-md-6 col-lg-3">
          <h5 class="fw-bold mb-3"><?php echo SITE_NAME; ?></h5>
          <p class="text-secondary">Transforming businesses through innovative software solutions and cutting-edge technology.</p>
        </div>

        <div class="col-md-6 col-lg-3">
          <h5 class="fw-bold mb-3">Quick Links</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="#home" class="text-secondary text-decoration-none">Home</a></li>
            <li class="mb-2"><a href="#services" class="text-secondary text-decoration-none">Services</a></li>
            <li class="mb-2"><a href="#portfolio" class="text-secondary text-decoration-none">Portfolio</a></li>
            <li class="mb-2"><a href="#contact" class="text-secondary text-decoration-none">Contact</a></li>
          </ul>
        </div>

        <div class="col-md-6 col-lg-3">
          <h5 class="fw-bold mb-3">Services</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="#services" class="text-secondary text-decoration-none">Web Development</a></li>
            <li class="mb-2"><a href="#services" class="text-secondary text-decoration-none">Mobile Apps</a></li>
            <li class="mb-2"><a href="#services" class="text-secondary text-decoration-none">Cloud Solutions</a></li>
            <li class="mb-2"><a href="#services" class="text-secondary text-decoration-none">AI Services</a></li>
          </ul>
        </div>

        <div class="col-md-6 col-lg-3">
          <h5 class="fw-bold mb-3">Legal</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Privacy Policy</a></li>
            <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Terms of Service</a></li>
            <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Cookie Policy</a></li>
          </ul>
        </div>

      </div>

      <div class="row align-items-center">
        <div class="col-md-6">
          <p class="text-secondary mb-0">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-md-end">
          <a href="#" class="text-secondary text-decoration-none me-3">Privacy</a>
          <a href="#" class="text-secondary text-decoration-none me-3">Terms</a>
          <a href="#" class="text-secondary text-decoration-none">Sitemap</a>
        </div>
      </div>

    </div>
  </footer>

  <!-- ================= SCROLL TO TOP BUTTON ================= -->
  <button class="btn btn-primary rounded-circle scroll-top" id="scrollTop" style="position: fixed; bottom: 30px; right: 30px; width: 50px; height: 50px; display: none; z-index: 1000;">
    <i class="fas fa-arrow-up"></i>
  </button>

  <!-- ================= CHAT WIDGET ================= -->
  <div class="chat-widget" style="position: fixed; bottom: 30px; left: 30px; z-index: 1000;">
    <button class="btn btn-primary rounded-circle chat-toggle" id="chatToggle" style="width: 56px; height: 56px; font-size: 1.5rem; position: relative;">
      <i class="fas fa-comments"></i>
      <span class="badge bg-danger rounded-circle" style="position: absolute; top: -5px; right: -5px; width: 24px; height: 24px; font-size: 0.7rem;">1</span>
    </button>

    <div class="card border-0 rounded-4 shadow-lg chat-box" id="chatBox" style="position: absolute; bottom: 80px; left: 0; width: 360px; max-height: 500px; display: none; flex-direction: column; z-index: 1;">
      
      <div class="card-header bg-primary text-white rounded-4 rounded-bottom-0 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">NextGen AI Assistant</h6>
        <button class="btn-close btn-close-white" id="chatClose"></button>
      </div>

      <div class="card-body overflow-y-auto flex-grow-1" id="chatMessages" style="height: 300px;">
        <div class="d-flex mb-3">
          <div class="bg-light rounded-3 p-3" style="max-width: 80%;">
            <p class="mb-0 text-secondary">👋 Hello! How can we help you today?</p>
          </div>
        </div>
      </div>

      <div class="card-footer border-0 d-flex gap-2 p-3">
        <input type="text" class="form-control form-control-sm" id="chatInput" placeholder="Type message..." style="border-radius: 20px;">
        <button class="btn btn-primary btn-sm rounded-circle" id="chatSend" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
          <i class="fas fa-paper-plane"></i>
        </button>
      </div>

    </div>
  </div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
  
  <!-- Custom JS -->
  <script src="script.js"></script>
</body>
</html>