<?php
/**
 * components/footer.php
 * Site footer with brand, nav links, social icons, copyright
 */
?>
<!-- ===================== FOOTER ===================== -->
<footer id="footer" aria-label="Site footer">
  <div class="footer-inner">
    <div class="footer-grid">

      <!-- Brand -->
      <div class="footer-brand">
        <a href="#hero" class="nav-logo">FELMETA TOLA</a>
        <p>Frontend Developer &amp; CS Student at Jimma University (JIT Campus). Building clean, performant, and beautiful web experiences.</p>
        <div class="footer-social-row">
          <a href="https://github.com/FalmiTola"  target="_blank" rel="noopener" class="social-link" aria-label="GitHub">
            <i class="fab fa-github"></i>
          </a>
          <a href="https://www.linkedin.com/in/falmeta-tola-760a02344" target="_blank" rel="noopener" class="social-link" aria-label="LinkedIn">
            <i class="fab fa-linkedin-in"></i>
          </a>
          <a href="https://t.me/falmione" target="_blank" rel="noopener" class="social-link" aria-label="Telegram">
            <i class="fab fa-telegram-plane"></i>
          </a>
          <a href="https://facebook.com/FalmiiTolaa" target="_blank" rel="noopener" class="social-link" aria-label="Facebook">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="https://instagram.com/FalmiiTolaa" target="_blank" rel="noopener" class="social-link" aria-label="Instagram">
            <i class="fab fa-instagram"></i>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h3 class="footer-col-title">Quick Links</h3>
        <ul class="footer-links">
          <li><a href="#hero">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#skills">Skills</a></li>
          <li><a href="#projects">Projects</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h3 class="footer-col-title">Get In Touch</h3>
        <ul class="footer-links">
          <li><a href="tel:+251940891260"><i class="fas fa-phone-alt mr-2"></i>+251 940 891 260</a></li>
          <li><a href="https://t.me/falmione" target="_blank" rel="noopener"><i class="fab fa-telegram-plane mr-2"></i>@falmione</a></li>
          <li><a href="https://github.com/FalmiTola" target="_blank" rel="noopener"><i class="fab fa-github mr-2"></i>github.com/FalmiTola</a></li>
          <li><a href="https://www.linkedin.com/in/falmeta-tola-760a02344" target="_blank" rel="noopener"><i class="fab fa-linkedin-in mr-2"></i>LinkedIn</a></li>
        </ul>
      </div>

    </div><!-- /.footer-grid -->

    <!-- Bottom Bar -->
    <div class="footer-bottom">
      <p class="footer-copy">
        &copy; <?= date('Y') ?> <span>FELMETA TOLA</span>. Crafted with
        <i class="fas fa-heart text-pink-500 mx-1"></i> &amp; lots of coffee.
      </p>
      <a href="#hero" class="back-to-top" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
      </a>
    </div>

  </div>
</footer>
