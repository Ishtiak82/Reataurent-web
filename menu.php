<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Menu - Fusion of Flavours</title>
  <link rel="stylesheet" href="css/style.css" />

  <style>
    :root{
      --wrap: 1200px;
      --xpad: 20px;
      --card-bg: #fff;
      --card-br: 12px;
      --card-shadow: 0 10px 30px rgba(0,0,0,.06);
      --line: #eef1f6;
      --muted:#6b7280;
      --ink:#0b0e17;
      --brand:#d4af37;
    }

    /* page container */
    .container{
      max-width: var(--wrap);
      margin-inline: auto;
      padding-inline: var(--xpad);
    }

    /* section header */
    .menu h2{
      margin: 12px 0 8px;
      font-size: clamp(22px, 3vw, 32px);
      font-weight: 800;
      letter-spacing: .2px;
    }

    /* category headings */
    .category-title{
      margin: 28px 0 14px;
      font-size: clamp(16px, 2vw, 20px);
      font-weight: 800;
      display:flex; align-items:center; gap:10px;
    }
    .category-title::after{
      content:"";
      flex:1; height:1px; background: var(--line);
      transform: translateY(2px);
    }

    /* responsive grid */
    .menu-items{
      display: grid;
      grid-template-columns: repeat( auto-fill, minmax(260px, 1fr) );
      gap: 16px;
    }

    /* cards */
    .menu-item{
      background: var(--card-bg);
      border-radius: var(--card-br);
      overflow:hidden;
      box-shadow: var(--card-shadow);
      display:grid;
      grid-template-rows: 190px auto; /* fixed image track + content track */
      height:100%;
    }

    /* perfectly aligned images */
    .menu-item img{
      width:100%;
      height:100%;
      object-fit: cover;
      display:block;
      aspect-ratio: 4 / 3; /* keeps heights consistent across categories */
    }

    /* content block */
    .menu-item-content{
      padding: 12px 14px 14px;
      display:grid;
      grid-template-rows: auto 1fr auto; /* title | description fills | price sticks bottom */
      gap: 6px;
    }

    .menu-item-content h3{
      margin:0;
      font-size: 1.05rem;
      line-height:1.25;
      font-weight: 800;
      color:#111827;
    }

    .menu-item-content p{
      margin:0;
      color: var(--muted);
      font-size: .95rem;
      line-height: 1.35;
      /* nice 2-line clamp to keep rows even */
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    /* price badge aligned bottom-right of each card */
    .price{
      justify-self: end;
      background: #111827;
      color:#fff;
      font-weight: 800;
      letter-spacing:.2px;
      padding: 6px 10px;
      border-radius: 999px;
      font-size: .9rem;
    }

    /* tighten spacing under nav (in case your nav is fixed) */
    .menu{ padding: 10px 0 32px; }

    /* small screens: slight tweaks */
    @media (max-width: 520px){
      .menu-item{ grid-template-rows: 170px auto; }
      .price{ justify-self: start; } /* easier thumb reach */
    }

    /* optional: subtle section separator at end */
    footer{ border-top:1px solid var(--line); margin-top: 28px; }
  </style>
</head>
<body>
  <header>
    <?php require __DIR__ . '/partials/nav.php'; ?>
  </header>

  <section class="menu">
    <div class="container">
      <h2>Our Menu</h2>

      <!-- Indian Dishes -->
      <h3 class="category-title">Indian Specialties</h3>
      <div class="menu-items">
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1565557623262-b51c2513a641?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Butter Chicken">
          <div class="menu-item-content">
            <h3>Butter Chicken</h3>
            <p>Tender chicken in a rich, creamy tomato and butter sauce, served with naan bread</p>
            <span class="price">550 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Biryani">
          <div class="menu-item-content">
            <h3>Vegetable Biryani</h3>
            <p>Fragrant basmati rice cooked with mixed vegetables and aromatic spices</p>
            <span class="price">650 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1631452180519-c014fe946bc7?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Paneer Tikka">
          <div class="menu-item-content">
            <h3>Paneer Tikka</h3>
            <p>Grilled cottage cheese cubes marinated in spices and yogurt</p>
            <span class="price">800 BDT</span>
          </div>
        </div>
      </div>

      <!-- Chinese Dishes -->
      <h3 class="category-title">Chinese Delights</h3>
      <div class="menu-items">
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Momo">
          <div class="menu-item-content">
            <h3>Momo</h3>
            <p>Stir-fried chicken with peanuts, vegetables, and chili peppers</p>
            <span class="price">400 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1603133872878-684f208fb84b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Fried Rice">
          <div class="menu-item-content">
            <h3>Chicken Fried Rice</h3>
            <p>Stir-fried rice with chicken and vegetables</p>
            <span class="price">350 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.squarespace-cdn.com/content/v1/61061bcca9b496204219ae67/1726192346781-D3JN3V6KF1L79LVFZY9N/veggie+eggroll+photos.jpg" alt="Vegetable Spring Rolls">
          <div class="menu-item-content">
            <h3>Vegetable Spring Rolls</h3>
            <p>Crispy rolls filled with fresh vegetables</p>
            <span class="price">280 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://cdn.sanity.io/images/2r0kdewr/production/4ba5d16bc37976b03c4404e678bff07890b6e228-1000x668.jpg" alt="Chow Mein">
          <div class="menu-item-content">
            <h3>Chicken Chow Mein</h3>
            <p>Stir-fried noodles with chicken and vegetables</p>
            <span class="price">380 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://www.awesomecuisine.com/wp-content/uploads/2008/01/chicken_manchurian.jpg" alt="Manchurian">
          <div class="menu-item-content">
            <h3>Chicken Manchurian</h3>
            <p>Chicken in spicy soy-based sauce</p>
            <span class="price">420 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://woonheng.com/wp-content/uploads/2021/03/Vegan-Hot-and-Sour-Soup-3-480x270.jpg" alt="Hot & Sour Soup">
          <div class="menu-item-content">
            <h3>Hot & Sour Soup</h3>
            <p>Spicy and tangy soup with vegetables</p>
            <span class="price">220 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://www.jocooks.com/wp-content/uploads/2023/01/szechuan-chicken-1-7.jpg" alt="Szechuan Chicken">
          <div class="menu-item-content">
            <h3>Szechuan Chicken</h3>
            <p>Spicy chicken with Szechuan peppers</p>
            <span class="price">450 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://www.simplyrecipes.com/thmb/2f9a6SuqiCbqRQ8XkI9O9Nl4kDU=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/__opt__aboutcom__coeus__resources__content_migration__simply_recipes__uploads__2008__11__broccoli-beef-horiz-800-8858018905644f3dadee462d7551876a.jpg" alt="Beef with Broccoli">
          <div class="menu-item-content">
            <h3>Beef with Broccoli</h3>
            <p>Tender beef stir-fried with fresh broccoli</p>
            <span class="price">480 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://www.cookwithkushi.com/wp-content/uploads/2021/09/best_veg_noodles_recipe-500x375.jpg" alt="Vegetable Noodles">
          <div class="menu-item-content">
            <h3>Vegetable Hakka Noodles</h3>
            <p>Stir-fried noodles with mixed vegetables</p>
            <span class="price">320 BDT</span>
          </div>
        </div>
      </div>

      <!-- Pizza & Italian -->
      <h3 class="category-title">Pizza & Italian</h3>
      <div class="menu-items">
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1604068549290-dea0e4a305ca?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Margherita Pizza">
          <div class="menu-item-content">
            <h3>Margherita Pizza</h3>
            <p>Classic pizza with fresh tomato sauce, mozzarella, and basil</p>
            <span class="price">900 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1628840042765-356cda07504e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Pepperoni Pizza">
          <div class="menu-item-content">
            <h3>Pepperoni Pizza</h3>
            <p>Classic pepperoni with mozzarella cheese and tomato sauce</p>
            <span class="price">1,100 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1595708684082-a173bb3a06c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="BBQ Chicken Pizza">
          <div class="menu-item-content">
            <h3>BBQ Chicken Pizza</h3>
            <p>Grilled chicken, BBQ sauce, red onions, and mozzarella</p>
            <span class="price">1,200 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Supreme Pizza">
          <div class="menu-item-content">
            <h3>Supreme Pizza</h3>
            <p>Pepperoni, mushrooms, bell peppers, onions, olives, and sausage</p>
            <span class="price">1,300 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1595708684082-a173bb3a06c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Hawaiian Pizza">
          <div class="menu-item-content">
            <h3>Hawaiian Pizza</h3>
            <p>Ham, pineapple, and mozzarella cheese</p>
            <span class="price">1,100 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1595854341625-f33ee10dbf94?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Vegetarian Pizza">
          <div class="menu-item-content">
            <h3>Vegetarian Pizza</h3>
            <p>Mushrooms, bell peppers, onions, olives, tomatoes, and corn</p>
            <span class="price">1,000 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1571407970349-bc81e7e96d47?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Cheese Lover's Pizza">
          <div class="menu-item-content">
            <h3>Cheese Lover's Pizza</h3>
            <p>Extra mozzarella, cheddar, parmesan, and feta cheese</p>
            <span class="price">1,150 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1593504049359-74330189a345?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Meat Lover's Pizza">
          <div class="menu-item-content">
            <h3>Meat Lover's Pizza</h3>
            <p>Pepperoni, sausage, ham, beef, and bacon</p>
            <span class="price">1,400 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1595708684082-a173bb3a06c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Spicy Chicken Pizza">
          <div class="menu-item-content">
            <h3>Spicy Chicken Pizza</h3>
            <p>Spicy chicken, jalapeños, onions, and hot sauce</p>
            <span class="price">1,250 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1571407970349-bc81e7e96d47?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Four Cheese Pizza">
          <div class="menu-item-content">
            <h3>Four Cheese Pizza</h3>
            <p>Mozzarella, parmesan, gorgonzola, and ricotta cheese</p>
            <span class="price">1,100 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1595708684082-a173bb3a06c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Mushroom Truffle Pizza">
          <div class="menu-item-content">
            <h3>Mushroom Truffle Pizza</h3>
            <p>Wild mushrooms, truffle oil, and mozzarella</p>
            <span class="price">1,350 BDT</span>
          </div>
        </div>
      </div>

      <!-- Salads -->
      <h3 class="category-title">Fresh Salads</h3>
      <div class="menu-items">
        <div class="menu-item">
          <img src="https://www.allrecipes.com/thmb/mXZ0Tulwn3x9_YB_ZbkiTveDYFE=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/229063-Classic-Restaurant-Caesar-Salad-ddmfs-4x3-231-89bafa5e54dd4a8c933cf2a5f9f12a6f.jpg" alt="Caesar Salad">
          <div class="menu-item-content">
            <h3>Caesar Salad</h3>
            <p>Crisp romaine lettuce with Caesar dressing, croutons, and parmesan</p>
            <span class="price">300 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Greek Salad">
          <div class="menu-item-content">
            <h3>Greek Salad</h3>
            <p>Fresh vegetables with feta cheese, olives, and olive oil dressing</p>
            <span class="price">450 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Quinoa Salad">
          <div class="menu-item-content">
            <h3>Quinoa Power Salad</h3>
            <p>Quinoa with roasted vegetables, nuts, and lemon herb dressing</p>
            <span class="price">420 BDT</span>
          </div>
        </div>
      </div>

      <!-- Beverages -->
      <h3 class="category-title">Beverages</h3>
      <div class="menu-items">
        <div class="menu-item">
          <img src="https://getcurried.com.au/wp-content/uploads/2020/08/mango-lassi-2.jpg" alt="Mango Lassi">
          <div class="menu-item-content">
            <h3>Mango Lassi</h3>
            <p>Refreshing yogurt-based drink with sweet mango</p>
            <span class="price">150 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Coffee">
          <div class="menu-item-content">
            <h3>Specialty Coffee</h3>
            <p>Freshly brewed coffee with your choice of milk</p>
            <span class="price">280 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1561047029-3000c68339ca?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Cafe Latte">
          <div class="menu-item-content">
            <h3>Cafe Latte</h3>
            <p>Rich espresso with steamed milk and light foam</p>
            <span class="price">320 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1572442388796-11668a67e53d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Cappuccino">
          <div class="menu-item-content">
            <h3>Cappuccino</h3>
            <p>Equal parts espresso, steamed milk, and foam</p>
            <span class="price">300 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1572490122747-3968b75cc699?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Oreo Coffee">
          <div class="menu-item-content">
            <h3>Oreo Cookie Blend</h3>
            <p>Creamy coffee with crushed Oreo cookies</p>
            <span class="price">380 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1564890369478-c89ca6d9cde9?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Iced Coffee">
          <div class="menu-item-content">
            <h3>Iced Americano</h3>
            <p>Chilled espresso shots over ice</p>
            <span class="price">250 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Vanilla Latte">
          <div class="menu-item-content">
            <h3>Vanilla Latte</h3>
            <p>Smooth latte with vanilla flavor syrup</p>
            <span class="price">340 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1517701604599-bb29b565090c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Hazelnut Coffee">
          <div class="menu-item-content">
            <h3>Hazelnut Coffee</h3>
            <p>Brewed coffee with hazelnut syrup</p>
            <span class="price">290 BDT</span>
          </div>
        </div>
      </div>

      <!-- Desserts -->
      <h3 class="category-title">Sweet Dish</h3>
      <div class="menu-items">
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Chocolate Cake">
          <div class="menu-item-content">
            <h3>Chocolate Cake</h3>
            <p>Rich, moist chocolate cake with chocolate frosting</p>
            <span class="price">900 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Cheesecake">
          <div class="menu-item-content">
            <h3>New York Cheesecake</h3>
            <p>Creamy cheesecake with berry compote topping</p>
            <span class="price">450 BDT</span>
          </div>
        </div>
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1499636136210-6f4ee915583e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Ice Cream">
          <div class="menu-item-content">
            <h3>Premium Ice Cream</h3>
            <p>Vanilla, chocolate, strawberry, or mango flavor</p>
            <span class="price">180 BDT</span>
          </div>
        </div>
      </div>

    </div>
  </section>

  <footer>
    <p>&copy; <?= date('Y'); ?> Fusion of Flavours. All rights reserved.</p>
  </footer>
</body>
</html>
