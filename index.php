<?php

session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tasty Tracks | Experience Real Taste</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --primary: #0a524a;
      --accent: #94d2bd;
      --bg-color: #528f8a;
      --text-dark: #132a34;
      --text-light: #d3eff1;
      --white: #ffffff;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg-color);
      color: var(--text-dark);
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* --- Header & Navigation --- */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 10%;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      letter-spacing: 1px;
    }

    nav a {
      margin-left: 25px;
      text-decoration: none;
      color: var(--text-dark);
      font-weight: 500;
      font-size: 0.95rem;
      transition: color 0.3s;
    }

    nav a:hover {
      color: var(--white);
    }

    /* --- Hero Section --- */
    .hero {
      text-align: center;
      padding: 100px 20px;
    }

    .hero h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2.5rem, 8vw, 4rem);
      line-height: 1.1;
      margin-bottom: 30px;
      color: var(--white);
    }

    .hero button {
      padding: 15px 40px;
      border: none;
      background: var(--primary);
      color: var(--accent);
      font-weight: bold;
      font-size: 1rem;
      border-radius: 50px;
      cursor: pointer;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .hero button:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    /* --- Experience Section --- */
    .section {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 80px 10%;
      gap: 60px;
      flex-wrap: wrap;
    }

    .text {
      flex: 1;
      min-width: 300px;
    }

    .text h3 {
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem;
      margin-bottom: 20px;
      font-style: italic;
      justify-content: center;
      color: #386456;
    }

    .text p {
      font-size: 1.1rem;
      color: var(--text-light);
      margin-bottom: 20px;
    }

    .oval-container {
      flex: 1;
      min-width: 300px;
      max-width: 550px;
      height: 350px;
      border-radius: 200px;
      overflow: hidden;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
    }

    .oval-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .oval-container:hover img {
      transform: scale(1.1);
    }

    /* --- Categories Grid --- */
    .categories {
      padding: 80px 10%;
      background: rgba(0,0,0,0.05);
      text-align: center;
    }

    .categories h3 {
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem;
      margin-bottom: 50px;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }

    .card {
      background: var(--white);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
      transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 30px rgba(0,0,0,0.15);
    }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .card p {
      padding: 20px;
      font-weight: 600;
      color: var(--primary);
      font-size: 1.1rem;
    }
    #contact {
  padding: 80px 20px;
  background-color: #2e6d68;
  text-align: center;
  font-family: 'Inter', sans-serif;
}

.contact-text h3 {
  font-size: 2.5rem;
  margin-bottom: 40px;
  color: #222;
}

.info-group {
  margin-bottom: 25px;
}

.info-group b {
  display: block;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 0.8rem;
  color: #9fd8d5;
  margin-bottom: 5px;
}

.info-group p {
  font-size: 1.2rem;
  color: #333;
  margin: 0;
}

.social-simple {
  margin-top: 40px;
}

.social-simple a {
  margin: 0 15px;
  text-decoration: none;
  color: #bb7c33; /* A tasty accent color */
  font-weight: 600;
  transition: opacity 0.3s;
}

.social-simple a:hover {
  opacity: 0.7;
}

    /* --- Footer --- */
    footer {
      padding: 60px;
      text-align: center;
      color: var(--text-light);
      font-size: 0.9rem;
      letter-spacing: 1px;
    }

    /* --- Responsive Fixes --- */
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        gap: 15px;
        padding: 20px;
      }
      nav a {
        margin: 0 10px;
      }
      .section {
        flex-direction: column-reverse;
        text-align: center;
      }
      .oval-container {
        height: 250px;
        width: 100%;
      }
    }
  </style>
</head>

<body>

<header>
  <h1>Tasty Tracks</h1>
  <nav>
    <a href="#">Menu</a>
    <a href="#">About us</a>
    <a href="#">contact</a>
  </nav>
</header>

<section class="hero">
  <h2>Made With Love<br>Served With Care</h2>
  <a href="menu.php">
    <button>Explore Our Menu</button>
  </a>
</section>

<section class="section">
  <div class="oval-container">
    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836" alt="food platter">
  </div>
  
  <div class="text">
    <h3>Experience real taste</h3>
    <p>
      Exploring new flavors and creating delicious memories with us. 
      Because we believe that "Good food leads to a Good mood."
    </p>
  
  </div>
</section>

<section class="categories">
  <h3>Our Categories</h3>
  <div class="grid">
    <div class="card">
      <img src="https://img.freepik.com/free-photo/high-angle-shot-plates-salad-fresh-fruits-vegetable-wooden-surface_181624-46700.jpg?w=740" alt="Healthy Food">
      <p>Healthy Food</p>
    </div>

    <div class="card">
      <img src="https://www.chenabgourmet.com/wp-content/uploads/2021/06/italian-food.jpeg" alt="Italian Food">
      <p>Italian Food</p>
    </div>

    <div class="card">
      <img src="https://www.thestreetfoodguy.com/wp-content/uploads/2024/12/bbab54c699d8ac151e6c36627e6b2a76.jpg" alt="Asian Food">
      <p>Asian Food</p>
    </div>

    <div class="card">
      <img src="https://kbcbakery.com/wp-content/uploads/A-Comprehensive-Guide-to-the-Different-Types-of-Pastries-1.png" alt="Pastry">
      <p>Pastry</p>
    </div>

    <div class="card">
      <img src="https://malis.thalias.com.kh/wp-content/uploads/2015/12/khmer-dessert.jpg" alt="Desserts">
      <p>Desserts</p>
    </div>

    <div class="card">
      <img src="https://images.unsplash.com/photo-1544145945-f90425340c7e" alt="Drinks">
      <p>Baverage</p>
    </div>
  </div>
</section>

<section class="contact-simple" id="contact">
  <div class="contact-text">
    <h3>Visit Us</h3>
    
    <div class="info-group">
      <b>Address</b>
      <p>Sihanoukville,Cambodia.</p>
    </div>

    <div class="info-group">
      <b>Phone</b>
      <p>+885 (99 998 053)</p>
    </div>

    <div class="info-group">
      <b>Email</b>
      <p>hello@Iamtastytracks.com</p>
    </div>

    <div class="social-simple">
      <a href="#">Instagram</a>
      <a href="#">Facebook</a>
      <a href="#">TikTok</a>
    </div>
  </div>
</section>

<footer>
  <p>&copy;Tasty Tracks. Made with passion for flavor.</p>
</footer>

</body>
</html>