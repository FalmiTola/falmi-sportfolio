<?php
/**
 * components/header.php
 * <head> block — loads Tailwind CDN, FA, Google Fonts, local CSS
 */
$pageTitle = $pageTitle ?? 'FELMETA TOLA — Frontend Developer';
$pageDesc  = $pageDesc  ?? 'Premium personal portfolio of Felmeta Tola, a Frontend Developer and Computer Science student at Jimma University (JIT Campus).';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>" />
  <meta name="author" content="Felmeta Tola" />
  <meta name="keywords" content="Felmeta Tola, Frontend Developer, Portfolio, Jimma University, JIT, PHP, HTML, Tailwind CSS" />

  <!-- Open Graph -->
  <meta property="og:title"       content="<?= htmlspecialchars($pageTitle) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>" />
  <meta property="og:type"        content="website" />

  <title><?= htmlspecialchars($pageTitle) ?></title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
        }
      }
    }
  </script>

  <!-- Font Awesome 6 -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Fira+Code:wght@400;500&display=swap"
        rel="stylesheet" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="/portfolio/assets/css/style.css" />

  <!-- Favicon (inline SVG data-URI) -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💻</text></svg>" />
</head>
<body>
  <!-- Particle Canvas -->
  <canvas id="particles-canvas"></canvas>
