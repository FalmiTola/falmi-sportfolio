<?php
/**
 * components/navbar.php
 * Sticky transparent navbar with logo, navigation links, mobile menu
 */
?>
<!-- ===================== NAVBAR ===================== -->
<nav id="navbar" aria-label="Main navigation">
  <!-- Logo -->
  <a href="#hero" class="nav-logo" aria-label="Felmeta Tola — Home">
    <img src="assets/img/profile.jpg" alt="Felmeta Tola Logo" class="nav-logo-img" />
  </a>

  <!-- Desktop Links -->
  <ul class="nav-links" role="list">
    <li><a href="#hero"     id="nav-home">Home</a></li>
    <li><a href="#about"    id="nav-about">About</a></li>
    <li><a href="#skills"   id="nav-skills">Skills</a></li>
    <li><a href="#projects" id="nav-projects">Projects</a></li>
    <li><a href="#contact"  id="nav-contact" class="nav-cta">Contact</a></li>
  </ul>

  <!-- Mobile Toggle -->
  <button id="nav-toggle" aria-label="Toggle mobile menu" aria-expanded="false">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- Mobile Menu -->
<div id="mobile-menu" role="navigation" aria-label="Mobile navigation">
  <a href="#hero">🏠 Home</a>
  <a href="#about">👤 About</a>
  <a href="#skills">⚡ Skills</a>
  <a href="#projects">🚀 Projects</a>
  <a href="#contact">📬 Contact</a>
</div>
