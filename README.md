# 🚀 Felmeta Tola — Personal Developer Portfolio

A **premium, production-ready** personal developer portfolio built with PHP, Tailwind CSS, Vanilla JavaScript, and Font Awesome — styled dark, glassmorphic, and fully animated.

---

## 📁 Folder Structure

```
C:\xampp\htdocs\portfolio\
│
├── index.php                   ← Main entry point
│
├── components/
│   ├── header.php              ← HTML head, CDN links, Tailwind config
│   ├── navbar.php              ← Sticky responsive navigation
│   └── footer.php              ← Footer + social links + closes HTML
│
├── assets/
│   ├── css/
│   │   └── style.css           ← Custom CSS (animations, blobs, forms)
│   ├── js/
│   │   └── main.js             ← All JavaScript interactions
│   └── img/
│       ├── profile.png         ← Your profile image
│       ├── project1.png        ← Student Management System
│       ├── project2.png        ← Portfolio Website
│       ├── project3.png        ← JU Portal UI
│       ├── project4.png        ← Gadaa Culture App
│       └── project5.png        ← Online Exam Platform
│
└── README.md
```

---

## ⚡ Local Setup with XAMPP

### Step 1 — Install XAMPP
Download from [https://www.apachefriends.org](https://www.apachefriends.org) and install.

### Step 2 — Place the project
Copy the entire `portfolio` folder to:
```
C:\xampp\htdocs\portfolio\
```

### Step 3 — Start Apache
Open **XAMPP Control Panel** → Click **Start** next to **Apache**.

### Step 4 — Open in Browser
```
http://localhost/portfolio
```

---

## 🎨 Features

| Feature                   | Status |
|---------------------------|--------|
| Dark mode (default)       | ✅     |
| Glassmorphism UI          | ✅     |
| Blob gradient background  | ✅     |
| Typing animation          | ✅     |
| Smooth scroll             | ✅     |
| Scroll reveal animations  | ✅     |
| Sticky navbar + scrolled  | ✅     |
| Active nav highlighting   | ✅     |
| Hamburger mobile menu     | ✅     |
| Skill bars (animated)     | ✅     |
| Project filter tabs       | ✅     |
| Project card tilt effect  | ✅     |
| Contact form validation   | ✅     |
| Progress bar (scroll)     | ✅     |
| Back-to-top button        | ✅     |
| Cursor glow follower      | ✅     |
| PHP reusable components   | ✅     |
| Fully responsive          | ✅     |

---

## 🛠 Tech Stack

- **PHP 8+** — Templating & reusable components
- **HTML5** — Semantic structure
- **Tailwind CSS** (CDN v3) — Utility-first styling
- **Vanilla JavaScript** — All interactions
- **Font Awesome 6** — Icons
- **Google Fonts** — Inter + Fira Code

---

## 🌐 Deployment

### InfinityFree / 000webhost / Any Shared PHP Hosting

1. **Create a free account** at [infinityfree.net](https://infinityfree.net) or [000webhost.com](https://000webhost.com)
2. Log into **cPanel → File Manager**
3. Navigate to `public_html/`
4. **Upload all files** from your `portfolio/` folder directly into `public_html/`
5. Update asset paths in `header.php` and `footer.php`:
   - Change `/portfolio/assets/...` → `/assets/...`
6. Visit your domain (e.g., `https://yourname.infinityfreeapp.com`)

### Connecting a Custom Domain
1. Purchase a domain (e.g., Namecheap, GoDaddy)
2. In your hosting cPanel → **Addon Domains** or **Domain Manager**
3. Point your domain's **DNS nameservers** to your host's nameservers
4. Wait 24–48 hours for propagation

---

## ✏️ Customization

### Update personal info
Edit the top of **`index.php`**:
- `$projects` array — add/edit/remove projects
- `$skills` array — update your skill levels
- Social links — search for `https://github.com/`, etc.

### Replace profile image
Drop your photo into:
```
assets/img/profile.png
```
(Recommended: square, min 400×400px)

### Replace project images
```
assets/img/project1.png  through  project6.png
```

---

## 📬 Contact
**Felmeta Tola** — Frontend Developer | CS Student at Jimma University, JIT Campus

---

> Built with ❤️ using PHP · Tailwind CSS · Vanilla JavaScript
