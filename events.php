<?php
require_once 'db.php';
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC, created_at DESC");
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Events - Centre for Arid Zone and Wetlands Ecology (CAWE)</title>
  <meta name="description" content="Read about our latest activities, courtesy visits, and collaboration efforts at the Centre for Arid Zone and Wetlands Ecology.">
  <link rel="icon" type="image/png" href="images/emblem.png">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Header Section -->
  <header class="site-header">
    <div class="container nav-container">
      <a href="index.html" class="logo-link" id="logo-anchor">
        <img src="images/emblem.png" alt="CAWE Emblem" class="logo-img" id="nav-logo" style="border-radius: 50%;">
        <div class="logo-text">
          <span class="logo-title">CAWE-FUD</span>
          <span class="logo-subtitle" style="font-size: 0.65rem;">Where Dry Meets Wet, Life Thrives</span>
        </div>
      </a>
      
      <button class="nav-toggle" aria-label="Toggle Navigation" id="mobile-nav-toggle">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <nav class="nav-bar">
        <ul class="nav-menu" id="primary-nav-menu">
          <li><a href="index.html" class="nav-link" id="nav-home">Home</a></li>
          <li><a href="about.html" class="nav-link" id="nav-about">About Us</a></li>
          <li><a href="team.html" class="nav-link" id="nav-team">CAWE Team</a></li>
          <li><a href="projects.html" class="nav-link" id="nav-projects">Projects</a></li>
          <li><a href="events.php" class="nav-link" id="nav-gallery">Events</a></li>
          <li><a href="contact.html" class="nav-link" id="nav-contact">Contact</a></li>
          <li class="nav-socials" style="display: flex; gap: 0.8rem; align-items: center; margin-left: 1rem;">
            <a href="https://www.linkedin.com/in/centre-for-arid-zone-and-wetlands-ecology-126007349" target="_blank" title="LinkedIn" style="color: var(--primary-teal); transition: color 0.3s;"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
            <a href="https://www.facebook.com/share/18Wk1KqjZ5/?mibextid=wwXIfr" target="_blank" title="Facebook" style="color: var(--primary-teal); transition: color 0.3s;"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg></a>
            <a href="mailto:cawe@fud.edu.ng" title="Email" style="color: var(--primary-teal); transition: color 0.3s;"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M0 3v18h24v-18h-24zm6.623 7.929l-4.623 5.712v-9.458l4.623 3.746zm-4.141-5.929h19.035l-9.517 7.713-9.518-7.713zm5.694 7.188l3.824 3.099 3.83-3.104 5.612 6.817h-18.779l5.513-6.812zm9.208-1.264l4.616-3.741v9.348l-4.616-5.607z"/></svg></a>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Slim Hero Section -->
  <section class="slim-hero teal-bg" id="gallery-hero">
    <div class="container slim-hero-content">
      <span class="badge" style="background-color: var(--secondary-sand); color: white; border-color: transparent;">Outreach & Action</span>
      <h1>News & Gallery</h1>
      <p>Tracking recent events, institutional visits, and expanding stakeholder networks.</p>
    </div>
  </section>

  <!-- News & Gallery Section -->
  <main class="container section-padding">
    <div class="text-center gallery-section-title">
      <span class="badge">Events & Collaboration</span>
      <h2>Recent Activities</h2>
      <p style="max-width: 650px; margin: 1rem auto 0 auto; color: var(--text-muted);">
        CAWE contributes significantly to environmental education and public engagement by creating awareness and sensitizing the public through the celebration of key United Nations international days. This is achieved through the organization of public lectures, workshops, seminars, and webinars aimed at promoting knowledge, fostering dialogue, and encouraging active participation in addressing environmental challenges such as climate change, desertification, and biodiversity loss.
      </p>
    </div>

    <div class="gallery-grid" id="news-grid-container">
      <?php foreach ($events as $event): ?>
      <div class="gallery-card">
        <div class="gallery-img-wrapper" style="background-color: var(--bg-light); display: flex; align-items: center; justify-content: center; height: 250px; overflow: hidden;">
          <img src="<?php echo htmlspecialchars($event->image_url); ?>" alt="<?php echo htmlspecialchars($event->title); ?>" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div class="gallery-body">
          <h4 style="margin-top: 0; margin-bottom: 0.5rem; color: var(--primary-teal);"><?php echo htmlspecialchars($event->title); ?></h4>
          <?php if (!empty($event->event_date)): ?>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">
              <strong>Date:</strong> <?php echo htmlspecialchars(date('F j, Y', strtotime($event->event_date))); ?>
            </p>
          <?php endif; ?>
          <p class="gallery-text">
            <?php echo htmlspecialchars($event->description); ?>
          </p>
        </div>
      </div>
      <?php endforeach; ?>
      
      <?php if (empty($events)): ?>
        <p style="text-align: center; color: var(--text-muted); grid-column: 1 / -1; padding: 2rem;">No events have been published yet.</p>
      <?php endif; ?>
    </div>

    </div>
  </main>

  <!-- Footer Section -->
  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <div class="footer-logo">
          <img src="images/emblem.png" alt="CAWE Emblem" class="footer-logo-img" style="border-radius: 50%;">
          <span class="footer-logo-title">CAWE-FUD</span>
        </div>
        <p>
          Affiliated with the Federal University Dutse, CAWE is committed to promoting biodiversity conservation, restoring fragile dryland systems, and protecting wetland sanctuaries across Nigeria.
        </p>
      </div>

      <div>
        <h4 class="footer-title">Quick Links</h4>
        <ul class="footer-links">
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About Us</a></li>
          <li><a href="team.html">CAWE Team</a></li>
          <li><a href="projects.html">Projects</a></li>
          <li><a href="events.php">Gallery/News</a></li>
          <li><a href="contact.html">Contact Us</a></li>
        </ul>
      </div>

      <div>
        <h4 class="footer-title">Contact Info</h4>
        <div class="footer-contact">
          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
            <span>Ibrahim Aliyu Bypass, Dutse Jigawa State, Nigeria. P.M.B. 7156 Dutse.</span>
          </div>
          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.824-1.802-5.188-4.165-7-7l1.293-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
            </svg>
            <span>08033239823, 08060823804</span>
          </div>
          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
            </svg>
            <span><a href="mailto:cawe@fud.edu.ng">cawe@fud.edu.ng</a></span>
          </div>
        </div>

        <h4 class="footer-title" style="margin-top: 2rem;">Social Media</h4>
        <div class="footer-social-buttons" style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 1rem;">
          <a href="https://www.linkedin.com/in/centre-for-arid-zone-and-wetlands-ecology-126007349" target="_blank" class="social-btn" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
          <a href="https://www.facebook.com/share/18Wk1KqjZ5/?mibextid=wwXIfr" target="_blank" class="social-btn" aria-label="Facebook"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg></a>
          <a href="mailto:cawe@fud.edu.ng" class="social-btn" aria-label="Email"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M0 3v18h24v-18h-24zm6.623 7.929l-4.623 5.712v-9.458l4.623 3.746zm-4.141-5.929h19.035l-9.517 7.713-9.518-7.713zm5.694 7.188l3.824 3.099 3.83-3.104 5.612 6.817h-18.779l5.513-6.812zm9.208-1.264l4.616-3.741v9.348l-4.616-5.607z"/></svg></a>
        </div>
      </div>
    </div>
    
    <div class="container footer-bottom">
      <div class="footer-copy">
        &copy; 2026 Centre for Arid Zone and Wetlands Ecology (CAWE). All Rights Reserved.
      </div>
      <div class="footer-affiliation">
        Affiliated with Federal University Dutse | <a href="login.php" style="color: var(--primary-teal-light); text-decoration: none; font-weight: 600;">Admin Login</a>
      </div>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
