<?php 
session_start(); 
include 'db.php'; // Database connection eka

// 1. Categories tika database eken gannawa
$category_query = "SELECT * FROM categories";
$all_categories = $conn->query($category_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAMP-RENT | Premium Adventure Gear</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #27ae60;
            --dark-bg: #0f172a;
            --glass-bg: rgba(15, 23, 42, 0.8);
            --text-white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: var(--dark-bg); color: white; overflow-x: hidden; }
        html { scroll-behavior: smooth; }

        /* ================= NAVIGATION ================= */
        .navbar {
            position: fixed;
            top: 0; width: 100%;
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 8%;
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 1000;
        }
        .logo { font-size: 1.8rem; font-weight: 800; color: #fff; text-transform: uppercase; text-decoration: none; }
        .logo span { color: var(--primary-color); }

        .nav-links {
            display: flex; list-style: none; align-items: center;
        }
        .nav-links li { margin-left: 30px; }
        .nav-links a { text-decoration: none; color: #ccc; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: var(--primary-color); }

        /* Hamburger for Mobile */
        .hamburger {
            display: none; flex-direction: column; cursor: pointer;
        }
        .hamburger span {
            height: 3px; width: 25px; background: white; margin: 4px 0; border-radius: 3px; transition: 0.3s;
        }

        /* User Profile */
        .user-profile-container { position: relative; list-style: none; }
        .user-avatar {
            width: 40px; height: 40px;
            background: var(--primary-color);
            color: white; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; cursor: pointer;
            border: 2px solid rgba(255,255,255,0.1); transition: 0.3s;
        }
        .user-dropdown {
            display: none; position: absolute; right: 0; top: 55px;
            background: #1e293b; min-width: 180px; padding: 15px;
            border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); z-index: 2000;
        }
        .user-dropdown.show { display: block; animation: fadeIn 0.3s ease; }
        .user-dropdown p { font-size: 0.85rem; margin-bottom: 5px; }
        .user-dropdown a { display: block; padding: 10px 0; color: #cbd5e1; font-size: 0.9rem; border-top: 1px solid rgba(255,255,255,0.05); text-decoration: none; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        /* ================= HERO ================= */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
            url('https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1350&q=80');
            background-size: cover; background-position: center;
            display: flex; align-items: center; justify-content: center; text-align: center;
        }
        .hero-content h1 { font-size: 4.5rem; font-weight: 800; margin-bottom: 20px; }
        .btn-primary { display: inline-block; padding: 15px 40px; background: var(--primary-color); color: white; text-decoration: none; border-radius: 50px; font-weight: 600; transition: 0.3s; box-shadow: 0 10px 25px rgba(39, 174, 96, 0.4); }

        /* ================= SECTIONS ================= */
        .about, .categories, .contact { padding: 100px 8%; }
        .section-title { text-align: center; font-size: 2.5rem; margin-bottom: 60px; }
        .section-title span { color: var(--primary-color); }

        .grid-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; }
        .card { background: #1e293b; border-radius: 20px; overflow: hidden; transition: 0.4s; border: 1px solid rgba(255,255,255,0.05); text-align: center; }
        .card:hover { transform: translateY(-10px); border-color: var(--primary-color); }

        .img-box { 
            height: 220px; 
            overflow: hidden; 
            background: #ffffff; 
            display: flex; align-items: center; justify-content: center; padding: 10px; 
        }
        .img-box img { max-width: 100%; max-height: 100%; object-fit: contain; transition: 0.5s; }
        .card:hover .img-box img { transform: scale(1.05); }

        .details { padding: 25px; }
        .rent-btn { display: block; padding: 10px; border: 1px solid var(--primary-color); color: var(--primary-color); text-decoration: none; border-radius: 10px; transition: 0.3s; margin-top: 15px; font-weight: 600; }
        .rent-btn:hover { background: var(--primary-color); color: white; }

        /* ================= CONTACT ================= */
        .contact-container { display: grid; grid-template-columns: 1fr 1fr; gap: 50px; background: rgba(255,255,255,0.03); padding: 50px; border-radius: 25px; backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.08); }
        .contact-form input, .contact-form textarea { width: 100%; padding: 15px; margin-bottom: 15px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); background: #1e293b; color: white; }
        .contact-form button { padding: 14px 30px; background: var(--primary-color); border: none; border-radius: 30px; color: white; font-weight: 600; cursor: pointer; transition: 0.3s; }

        /* ================= FOOTER ================= */
        .footer { background: #0b1120; padding: 70px 8%; }
        .footer-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; }
        .footer p, .footer a { color: #94a3b8; font-size: 0.95rem; text-decoration: none; display: block; margin-bottom: 10px; }
        .social-icons a { display: inline-block; margin-right: 10px; font-size: 18px; color: #94a3b8; transition: 0.3s; }
        .footer-bottom { text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.05); color: #64748b; }

        /* ================= MEDIA QUERIES ================= */
        @media (max-width: 992px) {
            .nav-links { 
                position: fixed; top: 0; right: -100%; height: 100vh; width: 250px; background: var(--dark-bg); 
                flex-direction: column; align-items: flex-start; padding: 100px 20px; gap: 20px; transition: 0.3s;
                z-index: 1500;
            }
            .nav-links.show { right: 0; }
            .hamburger { display: flex; }
        }
        @media (max-width: 768px) { .contact-container { grid-template-columns: 1fr; } }
        @media (max-width: 480px) { .hero-content h1 { font-size: 3rem; } .btn-primary { padding: 12px 30px; } }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">CAMP<span>RENT</span></a>
    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <ul class="nav-links" id="navLinks">
        <li><a href="index.php">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#rent">Rent Now</a></li>
        <li><a href="#contact">Contact</a></li>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <li class="user-profile-container">
                <div class="user-avatar" id="avatarBtn"><?php echo strtoupper($_SESSION['username'][0]); ?></div>
                <div class="user-dropdown" id="userDropdown">
                    <p>Welcome, <b><?php echo $_SESSION['username']; ?></b></p>
                    <a href="my_bookings.php">My Bookings</a>
                    <a href="logout.php" style="color: #ff4757;">Logout</a>
                </div>
            </li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php" style="color: var(--primary-color);">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>

<header class="hero">
    <div class="hero-content" data-aos="zoom-out">
        <h1>Adventure Awaits. <br>Rent the Best Gear.</h1>
        <p>High-quality camping items for your next trip, starting from Rs.500/day.</p>
        <br>
        <a href="#rent" class="btn-primary">Start Renting</a>
    </div>
</header>

<section id="about" class="about">
    <div class="grid-container" style="grid-template-columns: 1fr 1fr; align-items: center;">
        <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=60" style="width: 100%; border-radius: 20px;" data-aos="fade-right">
        <div data-aos="fade-left">
            <h2 class="section-title" style="text-align: left;">About <span>CAMPRENT</span></h2>
            <p style="color: #94a3b8; line-height: 1.8;">Sri Lanka’s trusted camping gear rental platform. We provide premium tents, backpacks, and outdoor essentials at affordable daily rates. Adventure starts here.</p>
        </div>
    </div>
</section>

<section id="rent" class="categories">
    <h2 class="section-title" data-aos="fade-up">Equipment <span>Categories</span></h2>
    <div class="grid-container">
        
        <?php 
        if($all_categories->num_rows > 0):
            while($cat = $all_categories->fetch_assoc()): 
        ?>
            <div class="card" data-aos="fade-up">
                <div class="img-box">
                    <img src="images/<?php echo $cat['image']; ?>" alt="<?php echo $cat['name']; ?>">
                </div>
                <div class="details">
                    <h3><?php echo $cat['name']; ?></h3>
                    <p style="color: #94a3b8; font-size: 0.8rem; margin-top: 5px;">Quality gear for your <?php echo strtolower($cat['name']); ?> needs.</p>
                    <a href="items.php?cat=<?php echo $cat['id']; ?>" class="rent-btn">Browse <?php echo $cat['name']; ?></a>
                </div>
            </div>
        <?php 
            endwhile; 
        else:
            echo "<p style='text-align:center; width:100%; color:#94a3b8;'>No categories found. Add some from Admin Dashboard!</p>";
        endif;
        ?>

    </div>
</section>

<section id="contact" class="contact">
    <h2 class="section-title">Contact <span>Us</span></h2>
    <div class="contact-container">
        <div class="contact-info">
            <h3>Get in Touch</h3>
            <p>📍 Negombo, Sri Lanka</p>
            <p>📞 +94 77 123 4567</p>
            <p>📧 info@camprent.lk</p>
        </div>
        <form class="contact-form">
            <input type="text" placeholder="Your Name" required>
            <input type="email" placeholder="Your Email" required>
            <textarea rows="5" placeholder="Your Message"></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>
</section>

<footer class="footer">
    <div class="footer-container">
        <div>
            <h3>CAMPRENT</h3>
            <p>Your trusted camping gear rental partner in Sri Lanka.</p>
        </div>
        <div>
            <h3>Quick Links</h3>
            <a href="#about">About Us</a>
            <a href="#rent">Rent Gear</a>
            <a href="#contact">Contact</a>
        </div>
        <div>
            <h3>Follow Us</h3>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">© 2026 CAMPRENT. All Rights Reserved.</div>
</footer>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });

    // User dropdown
    const avatarBtn = document.getElementById("avatarBtn");
    const userDropdown = document.getElementById("userDropdown");
    if(avatarBtn) {
        avatarBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            userDropdown.classList.toggle("show");
        });
    }
    window.addEventListener("click", () => {
        if(userDropdown) userDropdown.classList.remove("show");
    });

    // Hamburger menu
    const hamburger = document.getElementById("hamburger");
    const navLinks = document.getElementById("navLinks");
    hamburger.addEventListener("click", () => {
        navLinks.classList.toggle("show");
    });
</script>

</body>
</html>