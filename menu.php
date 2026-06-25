<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu - Unlimited Grid</title>
    <style>
        /* Base Page Styles */
        body {
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Header Style */
        .menu-header {
            text-align: center;
            font-size: 2.5rem;
            color: #2d3436;
            margin-top: 40px;
            margin-bottom: 40px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 800;
        }

        /* Underline effect for the header */
        .menu-header::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: #2ecc71;
            margin: 10px auto 0;
            border-radius: 2px;
        }

        /* The Grid Container */
        .menu-container {
            display: flex;
            flex-wrap: wrap;       /* Allows unlimited rows */
            gap: 25px;             /* Space between cards */
            justify-content: center; /* Centers the grid */
            max-width: 1300px;
            margin: 0 auto 60px;   /* Bottom margin for breathing room */
        }

        /* The Individual Card */
        .menu-item {
            background: #ffffff;
            /* Logic for 4 columns */
            flex: 0 1 calc(25% - 20px); 
            min-width: 280px;      
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #eee;
            transition: all 0.3s ease;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
        }

        .menu-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
            border-color: #2ecc71; /* Highlight border on hover */
        }

        .menu-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        .menu-item h3 {
            margin: 15px 0 5px;
            font-size: 1.3rem;
            color: #1a1a1a;
        }

        .menu-item span {
            font-weight: 700;
            color: #2ecc71;
            font-size: 1.15rem;
            margin-bottom: 10px;
        }

        .menu-item p {
            font-size: 0.9rem;
            color: #666;
            line-height: 1.5;
            margin: 0;
            font-style: italic;
        }
        .Baverage-Pastry{
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            text-align: left;
            padding: 0 20px;
        }
        .Baverage-Pastry div{
        text-align: left;
        width: 45%;
        }
        .Baverage-Pastry div h4{
        font-size: 20px;
        color: aquamarine;
        }
        .Baverage-Pastry div ul li{
        display: flex;
        justify-content: space-between;
        margin: 5px 0;
        border-bottom: 1px solid beige;
        }

        /* Responsive: Single column for phones */
        @media (max-width: 650px) {
            .menu-item {
                flex: 1 1 100%;
            }
            .menu-header {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

    <h1 class="menu-header">OUR MENU</h1>

    <div class="menu-container">

        <div class="menu-item">
            <img src="https://media-assets.swiggy.com/swiggy/image/upload/fl_lossy,f_auto,q_auto,w_366/c583ca6ce40b426797a78ae2ac91f2ec" alt="Healthy-food">
            <h3>Wrap&Roll</h3>
            <span>$8</span>
            <p>"Wrap it up and let the flavors unfold!"</p>
        </div>

        <div class="menu-item">
            <img src="https://gobargingwp-s3.s3.eu-west-1.amazonaws.com/wp-content/uploads/2022/08/Top-Italian-Dishes-Fettuccine-al-Pomodoro.jpg" alt="italian-food">
            <h3>Gnocchi di Patate</h3>
            <span>$10</span>
            <p>"The art of Italian food lies in its simplicity and quality of ingredients."</p>
        </div>

        <div class="menu-item">
            <img src="https://shef.com/homemade-food/wp-content/uploads/mapo-tofu.jpeg" alt="Asian-food">
            <h3>Mapo tofu</h3>
            <span>$8</span>
            <p>"Mapo tofu, a spicy aromatic tofu stir-fry made with fresh herbs and umami-rich chicken stock."</p>
        </div>

        <div class="menu-item">
            <img src="https://www.tasteatlas.com/images/dishes/0791dc9b6f494ee09a196d8e82ccc49e.jpg" alt="Dessert">
            <h3>Sankya Lapov</h3>
            <span>$5</span>
            <p>"Sweet.Soft.Classic."</p>
        </div>

        <div class="menu-item">
            <img src="https://diabetesstrong.com/wp-content/uploads/2015/08/Stuffed-Chicken-Breast-Recipe.jpg" alt="healthy food">
            <h3>Healthy Stuffed Chicken Breast</h3>
            <span>$9</span>
            <p>"Healthy eating,happy living."</p>
        </div>
        <div class="menu-item">
            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400" alt="Italian food">
            <h3>Rustic Pizza</h3>
            <span>$12</span>
            <p>"Hand-tossed dough with signature pesto."</p>
        </div>
        <div class="menu-item">
            <img src="https://shef.com/homemade-food/wp-content/uploads/peking-duck.jpeg" alt="Asian-food">
            <h3>Peking Duck</h3>
            <span>$15</span>
            <p>"Every bite tells a story of flavor and tranditional."</p>
        </div>
        <div class="menu-item">
            <img src="https://images.squarespace-cdn.com/content/v1/60982df9899ff80ac258be5e/1631997324969-X5A8V24HIMZ6JZTGUJ1Q/EA6DABC4-53CE-4317-9C23-E7E6AA207881.jpg" alt="Dessert">
            <h3>Banh Ja'Neuk</h3>
            <span>$3</span>
            <p>"Khmer heritage in a humble rice cake."</p>
        </div>
        <div class="menu-item">
            <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400" alt="Healthy-food">
            <h3>Quinoa Bowl</h3>
            <span>$9</span>
            <p>"A healthy blend of protein and vitamins."</p>
        </div>
        <div class="menu-item">
            <img src="https://calista.com.tr/media/hdbhtgzd/calista-resort-hotel-blog-italyan-mutfagi-banner.jpg" alt="italian-food">
            <h3>Tortellini</h3>
            <span>$10</span>
            <p>"Tortellini, one of the egg pasta, is one of the world-famous dishes of Italy."</p>
        </div>
        <div class="menu-item">
            <img src="https://d1ubwt7z1ubyyw.cloudfront.net/uploads/sushi-is-a-traditional-famous-japanese-food-in-singapore-and-over-the-world-1681961415.jpg" alt="Asian-food">
            <h3>Sushi</h3>
            <span>$18</span>
            <p>"Chopstick and roll."</p>
        </div>
        <div class="menu-item">
            <img src="https://img.freepik.com/premium-photo/korean-sweets_112699-211.jpg" alt="Dessert">
            <h3>Bingsu</h3>
            <span>$8</span>
            <p>"Why stress when you can digest Bingsu"</p>
        </div>
        <div class="menu-item">
            <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=400" alt="Healthy-food">
            <h3>Pasta Primo</h3>
            <span>$10</span>
            <p>"Traditional pasta with seasonal herbs."</p>
        </div>
        <div class="menu-item">
            <img src="https://calista.com.tr/media/zfif2wfj/lazanya.jpg?rmode=max&width=500&height=265" alt="italian-food">
            <h3>Lasagne</h3>
            <span>$9</span>
            <p>"Lasagne,is an Italian dish that is among the local flavours of the country."</p>
        </div>
        <div class="menu-item">
            <img src="https://silkroadrecipes.com/wp-content/uploads/2024/08/Cambodian-Khmer-Fish-Amok-Recipe-12.jpg" alt="Asian-food">
            <h3>Amok</h3>
            <span>$8</span>
            <p>"A delicate harmony of coconut, spices, and trandition Cambodia on a plate."</p>
        </div>
        <div class="menu-item">
            <img src="https://www.allrecipes.com/thmb/y-S61IJkYyCUjTMGYqkaoJGwBrY=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/AR-228515-simple-creme-brulee-dessert-dmfs-4x3-821623e7a86548eeb89370ac23d5f251.jpg" alt="Dessert">
            <h3>Crème Brûlée </h3>
            <span>$6</span>
            <p>"Golden sugar, silky delight."</p>
        </div>
        <div class="menu-item">
            <img src="https://thehealthyfoodie.com/wp-content/uploads/2015/01/Taco-Style-Salad-8.jpg" alt="Healthy-food">
            <h3>Warm Taco Style Salad</h3>
            <span>$8</span>
            <p>"A bowl full of freshness and color"</p>
        </div>
        <div class="menu-item">
            <img src="https://images.rawpixel.com/image_png_800/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDI0LTA5L3Jhd3BpeGVsb2ZmaWNlMTJfcG9sa2FfZG90X3BhdHRlcm5fcGxhdGVfb2ZfYnJ1c2NoZXR0YV9pc29sYXRlZF9mNjBhNzM2OC04NjFlLTQzZmEtYjliNS0yZWM4NjY0NmE5MmMucG5n.png" alt="italian-food">
            <h3>Bruschetta</h3>
            <span>$8</span>
            <p>"Fresh tomatoes,fragrant basil,unforgettable taste."</p>
        </div>
        <div class="menu-item">
            <img src="https://hot-thai-kitchen.com/wp-content/uploads/2016/06/papaya-salad-new-sq.jpg" alt="Asian-food">
            <h3>Papaya Salad</h3>
            <span>$9</span>
            <p>"A perfect balance of sweet,sour and heat."</p>
        </div>

        <div class="menu-item">
            <img src="https://liliebakery.fr/wp-content/uploads/2024/09/recette-tiramisu-sans-oeuf-facile-lilie-bakery.jpg" alt="Dessert">
            <h3>Tiramisu</h3>
            <span>$7</span>
            <p>"Sweetness overload!"</p>
        </div>

        </div>
        <style>
    .menu-grid {
        display: grid;
        
        grid-template-columns: auto 1fr auto 1fr; 
        gap: 20px;
        align-items: start;
        max-width: 1000px;
        margin: 40px auto;
        font-family: Arial, sans-serif;
        padding: 20px;
        border: 1px solid #ddd;
    }

    h4 {
        margin: 0;
        padding-top: 5px;
        color: #8b4513; /* A warm brown color */
        text-transform: uppercase;
        font-size: 1.2rem;
        border-right: 2px solid #eee;
        padding-right: 15px;
    }

    ul {
        list-style: none;
        border: #666;
        padding: 0;
        margin: 0;
    }

    li {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        padding-right: 20px;
    }

    .price {
        font-weight: bold;
        color: #444;
        margin-left: 15px;
    }

    
    @media (max-width: 768px) {
        .menu-grid {
            grid-template-columns: 1fr;
        }
        h4 {
            border-right: none;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
    }
</style>

<div class="menu-grid">
    <h4>Beverages</h4>
    
    <ul>
        <li><span>Signature Cocktail</span> <span class="price">$5</span></li>
        <li><span>Classic Margarita</span> <span class="price">$5</span></li>
        <li><span>Pineapple Smoothie</span> <span class="price">$5</span></li>
        <li><span>Raspberry Mojito</span> <span class="price">$5</span></li>
        <li><span>Strawberry Soda</span> <span class="price">$4</span></li>
        <li><span>Mango Juice</span> <span class="price">$3</span></li>
    </ul>

    <h4>Pastry</h4>
    
    <ul>
        <li><span>Danish Pastry</span> <span class="price">$6</span></li>
        <li><span>Cinnamon Rolls</span> <span class="price">$4</span></li>
        <li><span>Homemade Croissants</span> <span class="price">$3</span></li>
        <li><span>Cream-Filled Donuts</span> <span class="price">$4</span></li>
        <li><span>Chocolate Éclair</span> <span class="price">$4</span></li>
        <li><span>Fruit Tart</span> <span class="price">$5</span></li>
    </ul>
</div>
</body>
</html>