<?php
/**
 * index.php — FELMETA TOLA Personal Portfolio
 * Premium PHP + Tailwind CSS + Vanilla JS Portfolio
 * Designed for XAMPP / Apache
 */

$pageTitle = 'FELMETA TOLA — Frontend Developer | Portfolio';
$pageDesc  = 'Portfolio of Felmeta Tola — Frontend Developer & CS Student at Jimma University (JIT Campus). Specializing in HTML, CSS, Tailwind, JavaScript & PHP.';

// ─── Project Data ──────────────────────────────────────────
$projects = [
  [
    'id'    => 1,
    'title' => 'Kebele Management System',
    'desc'  => 'A comprehensive digital platform to manage local Kebele administrative services, resident records, and ID issuance workflows.',
    'tech'  => ['PHP','MySQL','HTML','CSS','JS'],
    'icon'  => '🏛️',
    'color' => 'from-purple-900 to-indigo-900',
    'github'=> 'https://github.com/FalmiTola',
    'demo'  => '#',
    'img'   => 'assets/img/kebele.jpg',
  ],
  [
    'id'    => 2,
    'title' => 'Hospital Management System',
    'desc'  => 'Full-featured hospital management solution covering patient registration, appointment scheduling, doctor assignments, and billing.',
    'tech'  => ['PHP','MySQL','Tailwind','JS'],
    'icon'  => '🏥',
    'color' => 'from-blue-900 to-cyan-900',
    'github'=> 'https://github.com/FalmiTola',
    'demo'  => '#',
    'img'   => 'assets/img/project1.png',
  ],
  [
    'id'    => 3,
    'title' => 'Personal Portfolio Website',
    'desc'  => 'This very portfolio — a premium, dark-themed personal website built with PHP, Tailwind CSS, and Vanilla JavaScript.',
    'tech'  => ['PHP','Tailwind','CSS','JS'],
    'icon'  => '💼',
    'color' => 'from-violet-900 to-purple-900',
    'github'=> 'https://github.com/FalmiTola',
    'demo'  => '#',
    'img'   => 'assets/img/project2.png',
  ],
  [
    'id'    => 4,
    'title' => 'Urjii Hotel Management System',
    'desc'  => 'Hotel management platform for Urjii Hotel with room booking, check-in/check-out, billing, and staff management modules.',
    'tech'  => ['PHP','MySQL','HTML','CSS'],
    'icon'  => '🏨',
    'color' => 'from-amber-900 to-orange-900',
    'github'=> 'https://github.com/FalmiTola',
    'demo'  => '#',
    'img'   => 'assets/img/project3.png',
  ],
  [
    'id'    => 5,
    'title' => 'Jimma City Auto Car Rental',
    'desc'  => 'An online car rental system for Jimma City with vehicle browsing, availability tracking, booking, and payment management.',
    'tech'  => ['PHP','MySQL','JS','CSS'],
    'icon'  => '🚗',
    'color' => 'from-green-900 to-teal-900',
    'github'=> 'https://github.com/FalmiTola',
    'demo'  => '#',
    'img'   => 'assets/img/project4.png',
  ],
  [
    'id'    => 6,
    'title' => 'Bacho Primary School System',
    'desc'  => 'School management system for Bacho Primary School covering student enrollment, grade management, attendance tracking, and reports.',
    'tech'  => ['PHP','MySQL','HTML','Tailwind'],
    'icon'  => '🏫',
    'color' => 'from-rose-900 to-pink-900',
    'github'=> 'https://github.com/FalmiTola',
    'demo'  => '#',
    'img'   => 'assets/img/project5.png',
  ],
];

// ─── Skills Data ───────────────────────────────────────────
$skillCategories = [
  [
    'title'  => 'Frontend',
    'icon'   => 'fa-brands fa-html5',
    'color'  => '#f97316',
    'skills' => [
      ['name'=>'HTML5',       'icon'=>'fa-brands fa-html5',    'color'=>'#f97316'],
      ['name'=>'CSS3',        'icon'=>'fa-brands fa-css3-alt', 'color'=>'#38bdf8'],
      ['name'=>'Tailwind CSS','icon'=>'fas fa-wind',           'color'=>'#06b6d4'],
      ['name'=>'JavaScript',  'icon'=>'fa-brands fa-js',       'color'=>'#facc15'],
    ],
  ],
  [
    'title'  => 'Programming',
    'icon'   => 'fas fa-code',
    'color'  => '#6c63ff',
    'skills' => [
      ['name'=>'PHP',         'icon'=>'fa-brands fa-php',      'color'=>'#7c3aed'],
      ['name'=>'Java',        'icon'=>'fa-brands fa-java',     'color'=>'#dc2626'],
    ],
  ],
  [
    'title'  => 'Tools & DevOps',
    'icon'   => 'fas fa-tools',
    'color'  => '#00d4ff',
    'skills' => [
      ['name'=>'Git',         'icon'=>'fa-brands fa-git-alt',  'color'=>'#f97316'],
      ['name'=>'GitHub',      'icon'=>'fa-brands fa-github',   'color'=>'#e2e8f0'],
      ['name'=>'VS Code',     'icon'=>'fas fa-code',           'color'=>'#38bdf8'],
      ['name'=>'XAMPP',       'icon'=>'fas fa-server',         'color'=>'#a78bfa'],
    ],
  ],
];

include __DIR__ . '/components/header.php';
?>

<?php include __DIR__ . '/components/navbar.php'; ?>

<main id="main-content">

  <!-- ====================================================
       HERO SECTION
       ==================================================== -->
  <section id="hero" aria-label="Hero — Introduction">
    <!-- Background Orbs -->
    <div class="hero-bg-orb orb-1" aria-hidden="true"></div>
    <div class="hero-bg-orb orb-2" aria-hidden="true"></div>
    <div class="hero-bg-orb orb-3" aria-hidden="true"></div>

    <div class="hero-inner">
      <!-- Left: Text -->
      <div class="hero-text">
        <div class="hero-tag hero-animate">
          <span class="dot" aria-hidden="true"></span>
          Available for work
        </div>

        <h1 class="hero-name hero-animate">
          Hi, I'm<br />
          <span class="gradient-text">Felmeta Tola</span>
        </h1>

        <p class="hero-title hero-animate">
          I'm a <span class="typed-text"></span><span class="cursor-blink" aria-hidden="true"></span>
        </p>

        <p class="hero-bio hero-animate">
          Passionate Computer Science student at <strong class="text-white">Jimma University (JIT Campus)</strong>,
          crafting elegant, responsive web experiences with modern technologies.
          I turn ideas into pixel-perfect, performant digital products.
        </p>

        <!-- CTA Buttons -->
        <div class="hero-buttons hero-animate">
          <a href="#projects" class="btn btn-primary" id="hero-view-projects">
            <i class="fas fa-rocket"></i>
            View Projects
          </a>
          <a href="#contact" class="btn btn-outline" id="hero-contact">
            <i class="fas fa-paper-plane"></i>
            Contact Me
          </a>
          <a href="/portfolio/assets/img/cv-placeholder.pdf" download class="btn btn-ghost" id="hero-download-cv">
            <i class="fas fa-download"></i>
            Download CV
          </a>
        </div>

        <!-- Social Links -->
        <div class="hero-socials hero-animate">
          <a href="https://github.com/FalmiTola" target="_blank" rel="noopener" class="social-link" aria-label="GitHub profile">
            <i class="fab fa-github"></i>
          </a>
          <a href="https://www.linkedin.com/in/falmeta-tola-760a02344" target="_blank" rel="noopener" class="social-link" aria-label="LinkedIn profile">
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
      </div><!-- /.hero-text -->

      <!-- Right: Visual -->
      <div class="hero-visual hero-animate">
        <div class="hero-avatar-wrap">
          <!-- Spinning ring -->
          <div class="hero-avatar-ring" aria-hidden="true"></div>

          <!-- Avatar inner -->
          <div class="hero-avatar-inner" style="background: none; border: 4px solid var(--color-border);">
            <img src="assets/img/profile.jpg" alt="Felmeta Tola" class="w-full h-full object-cover" />
          </div><!-- /.hero-avatar-inner -->

          <!-- Floating Badges -->
          <div class="float-badge badge-1" aria-hidden="true">
            <div class="badge-icon" style="background: rgba(250,204,21,0.15); color:#facc21">
              <i class="fab fa-js"></i>
            </div>
            JavaScript
          </div>

          <div class="float-badge badge-2" aria-hidden="true">
            <div class="badge-icon" style="background: rgba(6,182,212,0.15); color:#06b6d4">
              <i class="fas fa-wind"></i>
            </div>
            Tailwind CSS
          </div>

          <div class="float-badge badge-3" aria-hidden="true">
            <div class="badge-icon" style="background: rgba(139,92,246,0.15); color:#a78bfa">
              <i class="fab fa-php"></i>
            </div>
            PHP Dev
          </div>
        </div><!-- /.hero-avatar-wrap -->
      </div><!-- /.hero-visual -->
    </div><!-- /.hero-inner -->
  </section>


  <!-- ====================================================
       ABOUT SECTION
       ==================================================== -->
  <section id="about" aria-label="About Felmeta Tola">
    <div class="section-container">
      <div class="about-grid">

        <!-- LEFT: Image card -->
        <div class="about-img-wrap reveal-left">
          <!-- Experience badge -->
          <div class="about-exp-badge" aria-label="2+ years of experience">
            <span class="exp-num">2+</span>
            <span class="exp-label">Years<br/>Learning</span>
          </div>

          <div class="about-img-card">
            <img src="assets/img/profile.jpg" alt="Felmeta Tola" class="w-full h-full object-cover" />

            <!-- Code snippet overlay -->
            <div class="about-code-snippet" aria-label="Code snippet decoration">
              <span style="color:#6c63ff">const</span> dev = {<br/>
              &nbsp;&nbsp;<span style="color:#00d4ff">name</span>: <span style="color:#ff6b9d">"Felmeta"</span>,<br/>
              &nbsp;&nbsp;<span style="color:#00d4ff">role</span>: <span style="color:#ff6b9d">"Frontend"</span>,<br/>
              &nbsp;&nbsp;<span style="color:#00d4ff">status</span>: <span style="color:#4ade80">"open"</span><br/>
              }
            </div>
          </div>
        </div><!-- /.about-img-wrap -->

        <!-- RIGHT: Content -->
        <div class="about-content reveal-right">
          <div class="section-badge">
            <i class="fas fa-user" aria-hidden="true"></i>
            About Me
          </div>
          <h2 class="section-title">
            Crafting Digital<br/>
            <span class="gradient-text">Experiences</span>
          </h2>
          <div class="section-divider" aria-hidden="true"></div>

          <p>
            Hello! I'm <strong class="text-white">Felmeta Tola</strong>, a passionate frontend developer and Computer Science student at
            <strong class="text-white">Jimma University, JIT Campus</strong> in Ethiopia. I specialize in building clean, performant,
            and visually stunning web interfaces.
          </p>
          <p>
            My journey into programming started with curiosity — I wanted to understand how websites worked. That curiosity
            grew into a deep passion for writing code and solving real-world problems through technology. I enjoy every phase
            of building a project, from wireframing and design to deployment.
          </p>
          <p>
            I'm particularly excited about the intersection of <strong class="text-white">design and engineering</strong> —
            creating interfaces that are not just functional but truly enjoyable to use.
            Outside of coding, I explore open-source projects, UI design trends, and new programming concepts.
          </p>

          <!-- Info Grid -->
          <div class="about-info-grid">
            <div class="about-info-item">
              <div class="info-label">Name</div>
              <div class="info-value">Felmeta Tola</div>
            </div>
            <div class="about-info-item">
              <div class="info-label">University</div>
              <div class="info-value">Jimma University</div>
            </div>
            <div class="about-info-item">
              <div class="info-label">Campus</div>
              <div class="info-value">JIT Campus</div>
            </div>
            <div class="about-info-item">
              <div class="info-label">Degree</div>
              <div class="info-value">Computer Science</div>
            </div>
            <div class="about-info-item">
              <div class="info-label">Speciality</div>
              <div class="info-value">Frontend Dev</div>
            </div>
            <div class="about-info-item">
              <div class="info-label">Phone</div>
              <div class="info-value">+251 940 891 260</div>
            </div>
          </div>

          <a href="#contact" class="btn btn-primary" id="about-hire-me" style="display:inline-flex">
            <i class="fas fa-handshake"></i>
            Hire Me
          </a>
        </div><!-- /.about-content -->

      </div><!-- /.about-grid -->
    </div>
  </section><!-- /#about -->


  <!-- ====================================================
       SKILLS SECTION
       ==================================================== -->
  <section id="skills" aria-label="Skills">
    <div class="section-container">
      <div class="text-center reveal">
        <div class="section-badge mx-auto">
          <i class="fas fa-bolt" aria-hidden="true"></i>
          My Skills
        </div>
        <h2 class="section-title mt-2">Technologies I <span class="gradient-text">Work With</span></h2>
        <div class="section-divider mx-auto"></div>
        <p class="section-subtitle mx-auto">
          A curated set of tools and technologies I use to build modern, scalable web applications.
        </p>
      </div>

      <div class="skills-categories">
        <?php foreach ($skillCategories as $idx => $category): ?>
          <div class="skill-category-card reveal delay-<?= $idx + 1 ?>" id="skill-cat-<?= $idx + 1 ?>">
            <div class="skill-cat-header">
              <div class="skill-cat-icon" style="color: <?= htmlspecialchars($category['color']) ?>; background: <?= htmlspecialchars($category['color']) ?>20">
                <i class="<?= htmlspecialchars($category['icon']) ?>" aria-hidden="true"></i>
              </div>
              <span class="skill-cat-title"><?= htmlspecialchars($category['title']) ?></span>
            </div>
            <div class="skill-tags">
              <?php foreach ($category['skills'] as $skill): ?>
                <span class="skill-tag">
                  <i class="<?= htmlspecialchars($skill['icon']) ?>"
                     style="color: <?= htmlspecialchars($skill['color']) ?>"
                     aria-hidden="true"></i>
                  <?= htmlspecialchars($skill['name']) ?>
                </span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </section><!-- /#skills -->


  <!-- ====================================================
       PROJECTS SECTION
       ==================================================== -->
  <section id="projects" aria-label="Projects">
    <div class="section-container">
      <div class="text-center reveal">
        <div class="section-badge mx-auto">
          <i class="fas fa-rocket" aria-hidden="true"></i>
          Portfolio
        </div>
        <h2 class="section-title mt-2">Featured <span class="gradient-text">Projects</span></h2>
        <div class="section-divider mx-auto"></div>
        <p class="section-subtitle mx-auto">
          A showcase of real-world projects I've built — from management systems to interactive web applications.
        </p>
      </div>

      <div class="projects-grid">
        <?php foreach ($projects as $idx => $project): ?>
          <article class="project-card reveal delay-<?= ($idx % 3) + 1 ?>" id="project-<?= $project['id'] ?>" aria-label="Project: <?= htmlspecialchars($project['title']) ?>">

            <!-- Image / Visual -->
            <div class="project-img">
              <div class="project-img-inner <?= !empty($project['img']) ? '' : 'bg-gradient-to-br ' . htmlspecialchars($project['color']) ?>">
                <?php if (!empty($project['img'])): ?>
                  <img src="<?= htmlspecialchars($project['img']) ?>" alt="<?= htmlspecialchars($project['title']) ?>" class="w-full h-full object-cover relative z-10" />
                <?php else: ?>
                  <span style="position:relative;z-index:3;filter:drop-shadow(0 4px 12px rgba(0,0,0,0.5))"><?= $project['icon'] ?></span>
                <?php endif; ?>
              </div>
              <span class="project-num"><?= str_pad($project['id'], 2, '0', STR_PAD_LEFT) ?></span>
            </div>

            <!-- Body -->
            <div class="project-body">
              <h3 class="project-title"><?= htmlspecialchars($project['title']) ?></h3>
              <p class="project-desc"><?= htmlspecialchars($project['desc']) ?></p>

              <!-- Tech Badges -->
              <div class="tech-badges" aria-label="Technologies used">
                <?php foreach ($project['tech'] as $t): ?>
                  <span class="tech-badge"><?= htmlspecialchars($t) ?></span>
                <?php endforeach; ?>
              </div>

              <!-- Action Buttons -->
              <div class="project-actions">
                <a href="<?= htmlspecialchars($project['github']) ?>"
                   target="_blank" rel="noopener"
                   class="btn btn-outline btn-sm"
                   id="project-<?= $project['id'] ?>-github">
                  <i class="fab fa-github" aria-hidden="true"></i>
                  GitHub
                </a>
                <a href="<?= htmlspecialchars($project['demo']) ?>"
                   class="btn btn-primary btn-sm"
                   id="project-<?= $project['id'] ?>-demo"
                   <?= $project['demo'] === '#' ? 'onclick="event.preventDefault();alert(\'Live Demo coming soon!\')"' : '' ?>>
                  <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                  Live Demo
                </a>
              </div>
            </div><!-- /.project-body -->
          </article>
        <?php endforeach; ?>
      </div>

    </div>
  </section><!-- /#projects -->


  <!-- ====================================================
       CONTACT SECTION
       ==================================================== -->
  <section id="contact" aria-label="Contact">
    <div class="section-container">
      <div class="text-center reveal">
        <div class="section-badge mx-auto">
          <i class="fas fa-envelope" aria-hidden="true"></i>
          Contact
        </div>
        <h2 class="section-title mt-2">Let's <span class="gradient-text">Work Together</span></h2>
        <div class="section-divider mx-auto"></div>
        <p class="section-subtitle mx-auto">
          Got a project idea, collaboration, or just want to say hi? Drop me a message!
        </p>
      </div>

      <div class="contact-grid">

        <!-- LEFT: Contact Info -->
        <div class="contact-info-card reveal-left" id="contact-info">
          <h3 style="font-size:1.1rem;font-weight:700;color:#fff;margin-bottom:1.5rem">
            Contact Information
          </h3>

          <div class="contact-item">
            <div class="contact-icon">
              <i class="fas fa-phone-alt" aria-hidden="true"></i>
            </div>
            <div>
              <div class="contact-item-label">Phone</div>
              <div class="contact-item-value">
                <a href="tel:+251940891260">+251 940 891 260</a>
              </div>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-icon" style="background:rgba(0,212,255,0.1);color:var(--color-secondary)">
              <i class="fab fa-github" aria-hidden="true"></i>
            </div>
            <div>
              <div class="contact-item-label">GitHub</div>
              <div class="contact-item-value">
                <a href="https://github.com/FalmiTola" target="_blank" rel="noopener">github.com/FalmiTola</a>
              </div>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-icon" style="background:rgba(14,118,168,0.15);color:#0a66c2">
              <i class="fab fa-linkedin-in" aria-hidden="true"></i>
            </div>
            <div>
              <div class="contact-item-label">LinkedIn</div>
              <div class="contact-item-value">
                <a href="https://www.linkedin.com/in/falmeta-tola-760a02344" target="_blank" rel="noopener">Falmeta Tola</a>
              </div>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-icon" style="background:rgba(0,136,204,0.12);color:#29a8e9">
              <i class="fab fa-telegram-plane" aria-hidden="true"></i>
            </div>
            <div>
              <div class="contact-item-label">Telegram</div>
              <div class="contact-item-value">
                <a href="https://t.me/falmione" target="_blank" rel="noopener">@falmione</a>
              </div>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-icon" style="background:rgba(24,119,242,0.12);color:#1877f2">
              <i class="fab fa-facebook-f" aria-hidden="true"></i>
            </div>
            <div>
              <div class="contact-item-label">Facebook</div>
              <div class="contact-item-value">
                <a href="https://facebook.com/FalmiiTolaa" target="_blank" rel="noopener">Falmii Tolaa</a>
              </div>
            </div>
          </div>

          <div class="contact-item" style="border-bottom:none;padding-bottom:0;margin-bottom:0">
            <div class="contact-icon" style="background:rgba(225,48,108,0.12);color:#e1306c">
              <i class="fab fa-instagram" aria-hidden="true"></i>
            </div>
            <div>
              <div class="contact-item-label">Instagram</div>
              <div class="contact-item-value">
                <a href="https://instagram.com/FalmiiTolaa" target="_blank" rel="noopener">@FalmiiTolaa</a>
              </div>
            </div>
          </div>
        </div><!-- /.contact-info-card -->

        <!-- RIGHT: Contact Form -->
        <div class="contact-form-card reveal-right" id="contact-form-wrap">
          <h3 style="font-size:1.1rem;font-weight:700;color:#fff;margin-bottom:1.5rem">
            Send Me a Message
          </h3>

          <form id="contact-form" novalidate aria-label="Contact form">
            <div class="form-group">
              <label for="c-name" class="form-label">Full Name <span style="color:#ff6b9d">*</span></label>
              <input type="text" id="c-name" name="name" class="form-input"
                     placeholder="e.g. Abebe Girma" autocomplete="name" required />
            </div>

            <div class="form-group">
              <label for="c-email" class="form-label">Email Address <span style="color:#ff6b9d">*</span></label>
              <input type="email" id="c-email" name="email" class="form-input"
                     placeholder="abebe@example.com" autocomplete="email" required />
            </div>

            <div class="form-group">
              <label for="c-message" class="form-label">Message <span style="color:#ff6b9d">*</span></label>
              <textarea id="c-message" name="message" class="form-textarea"
                        placeholder="Hi Felmeta, I'd love to work with you on…" required></textarea>
            </div>

            <button type="submit" class="form-submit" id="contact-submit">
              <i class="fas fa-paper-plane" aria-hidden="true"></i>
              Send Message
            </button>

            <div id="form-msg" role="alert" aria-live="polite"></div>
          </form>
        </div><!-- /.contact-form-card -->

      </div><!-- /.contact-grid -->
    </div>
  </section><!-- /#contact -->

</main><!-- /#main-content -->

<?php include __DIR__ . '/components/footer.php'; ?>

<!-- Main JS -->
<script src="/portfolio/assets/js/main.js"></script>
</body>
</html>