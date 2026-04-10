<?php
session_start();
require_once 'products_data.php';
$page_title = "Home";
?>
<?php include 'header.php'; ?>

<style>

.hero {
  position: relative; overflow: hidden;
  min-height: 90vh;
  display: flex; align-items: center;
  background: var(--black);
}
.hero::before {
  content: '';
  position: absolute; inset: 0;
  background: 
    radial-gradient(ellipse 60% 80% at 70% 50%, rgba(201,168,76,0.06) 0%, transparent 60%),
    repeating-linear-gradient(
      0deg,
      transparent,
      transparent 40px,
      rgba(255,255,255,0.015) 40px,
      rgba(255,255,255,0.015) 41px
    );
  pointer-events: none;
}
.hero-content {
  position: relative; z-index: 2;
  max-width: 1200px; margin: 0 auto; padding: 0 2rem;
  display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;
}
.hero-eyebrow {
  font-family: var(--ff-mono); font-size: 0.65rem;
  letter-spacing: 0.4em; text-transform: uppercase;
  color: var(--accent); margin-bottom: 1.5rem;
  display: flex; align-items: center; gap: 1rem;
}
.hero-eyebrow::before {
  content: ''; display: block; width: 40px; height: 1px;
  background: var(--accent);
}
.hero h1 {
  font-family: var(--ff-display);
  font-size: clamp(2.8rem, 6vw, 5rem);
  font-weight: 900; line-height: 1.05;
  margin-bottom: 1.5rem;
}
.hero h1 em {
  font-style: italic; color: var(--grey-500);
}
.hero-desc {
  font-size: 1.15rem; color: var(--grey-600);
  max-width: 420px; margin-bottom: 2.5rem; line-height: 1.8;
}
.hero-actions { display: flex; gap: 1rem; align-items: center; }
.hero-stat {
  font-family: var(--ff-mono); font-size: 0.65rem;
  letter-spacing: 0.15em; color: var(--grey-500);
}
.hero-stat strong {
  display: block; font-family: var(--ff-display);
  font-size: 2rem; color: var(--white); font-weight: 700;
}

.hero-mosaic {
  display: grid;
  grid-template-columns: 1fr 1fr;
  grid-template-rows: 200px 200px;
  gap: 0.5rem;
}
.hero-mosaic-img {
  overflow: hidden; position: relative;
}
.hero-mosaic-img:first-child { grid-row: span 2; }
.hero-mosaic-img img {
  width: 100%; height: 100%; object-fit: cover;
  filter: grayscale(30%);
  transition: transform 0.6s ease, filter 0.4s ease;
}
.hero-mosaic-img:hover img { transform: scale(1.05); filter: grayscale(0%); }
.hero-mosaic-img::after {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(0,0,0,0.2), transparent);
  pointer-events: none;
}


.marquee-strip {
  background: var(--white); color: var(--black);
  padding: 0.75rem 0; overflow: hidden;
  border-top: 1px solid var(--grey-700);
  border-bottom: 1px solid var(--grey-700);
}
.marquee-inner {
  display: flex; gap: 3rem;
  animation: marquee 30s linear infinite;
  white-space: nowrap;
}
.marquee-item {
  font-family: var(--ff-mono); font-size: 0.65rem;
  letter-spacing: 0.2em; text-transform: uppercase;
  display: flex; align-items: center; gap: 1rem; flex-shrink: 0;
}
.marquee-dot { width: 5px; height: 5px; background: var(--accent); border-radius: 50%; }
@keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }


.section-header {
  display: flex; justify-content: space-between; align-items: flex-end;
  margin-bottom: 2.5rem;
}
.section-title {
  font-family: var(--ff-display); font-size: clamp(1.8rem, 3vw, 2.5rem);
  font-weight: 700; line-height: 1.1;
}


.products-section { padding: 5rem 0; }
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 1.5rem;
}
.product-card {
  background: var(--grey-100);
  border: 1px solid var(--grey-200);
  transition: transform var(--transition), border-color var(--transition);
  position: relative; overflow: hidden;
}
.product-card:hover { transform: translateY(-4px); border-color: var(--grey-400); }
.product-card-image {
  width: 100%; aspect-ratio: 4/3; overflow: hidden;
  position: relative;
}
.product-card-image img {
  width: 100%; height: 100%; object-fit: cover;
  filter: grayscale(20%);
  transition: transform 0.5s ease, filter 0.4s ease;
}
.product-card:hover .product-card-image img {
  transform: scale(1.06); filter: grayscale(0%);
}
.product-badge {
  position: absolute; top: 0.75rem; left: 0.75rem; z-index: 2;
}
.product-card-body { padding: 1.25rem; }
.product-category {
  font-family: var(--ff-mono); font-size: 0.6rem;
  letter-spacing: 0.25em; text-transform: uppercase;
  color: var(--grey-500); margin-bottom: 0.4rem;
}
.product-name {
  font-family: var(--ff-display); font-size: 1.2rem;
  font-weight: 700; margin-bottom: 0.5rem; line-height: 1.2;
}
.product-name a { color: var(--white); text-decoration: none; }
.product-name a:hover { color: var(--grey-700); }
.product-desc {
  font-size: 0.9rem; color: var(--grey-500); line-height: 1.5;
  margin-bottom: 1rem;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.product-footer {
  display: flex; justify-content: space-between; align-items: center;
  padding-top: 1rem; border-top: 1px solid var(--grey-200);
}
.add-to-cart-btn {
  background: var(--white); color: var(--black);
  border: none; padding: 0.5rem 1rem; cursor: pointer;
  font-family: var(--ff-mono); font-size: 0.6rem;
  letter-spacing: 0.15em; text-transform: uppercase;
  transition: background var(--transition), color var(--transition);
}
.add-to-cart-btn:hover { background: var(--accent); color: var(--white); }


.categories-section { padding: 4rem 0; border-top: 1px solid var(--grey-200); }
.category-grid {
  display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;
  margin-top: 2rem;
}
.category-card {
  background: var(--grey-100); border: 1px solid var(--grey-200);
  padding: 2rem 1.5rem; text-align: center;
  text-decoration: none; color: var(--white);
  transition: all var(--transition);
  display: flex; flex-direction: column; align-items: center; gap: 0.75rem;
}
.category-card:hover { background: var(--grey-200); border-color: var(--white); }
.category-icon { font-size: 2rem; }
.category-name {
  font-family: var(--ff-display); font-size: 1.05rem; font-weight: 700;
}
.category-count {
  font-family: var(--ff-mono); font-size: 0.6rem;
  letter-spacing: 0.2em; color: var(--grey-500);
}


.promo-banner {
  background: var(--white); color: var(--black);
  padding: 4rem 2rem; text-align: center; margin: 3rem 0;
}
.promo-banner h2 {
  font-family: var(--ff-display); font-size: clamp(1.8rem, 3vw, 2.8rem);
  font-weight: 900; margin-bottom: 0.75rem;
}
.promo-banner p { font-size: 1.05rem; color: var(--grey-300); margin-bottom: 1.5rem; }
.promo-banner .btn-primary { background: var(--black); color: var(--white); }
.promo-banner .btn-primary:hover { background: var(--accent); }
</style>


<section class="hero">
  <div class="hero-content">
    <div class="hero-text">
      <div class="hero-eyebrow">Mountain Kingdom Collection</div>
      <h1>Royal<br><em>Basotho</em><br>Legacy Crafts</h1>
      <p class="hero-desc">
        Handmade goods from the highlands of Lesotho — traditional blankets, Seshoeshoe, pottery, and jewelry. Every piece tells a story.
      </p>
      <div class="hero-actions">
        <a href="products.php" class="btn btn-primary">Shop Collection</a>
        <a href="#featured" class="btn btn-outline">View Featured</a>
      </div>
      <div style="display:flex;gap:3rem;margin-top:3rem;padding-top:2rem;border-top:1px solid var(--grey-200)">
        <div class="hero-stat"><strong>8+</strong>Product Categories</div>
        <div class="hero-stat"><strong>100%</strong>Locally Made</div>
        <div class="hero-stat"><strong>Free</strong>Shipping Over M500</div>
      </div>
    </div>
    <div class="hero-mosaic">
      <?php
      $hero_imgs = ["bLANKET.jpeg", "mokorotlo.jpeg", "Seshoeshoe dress.jpeg"];
      foreach (array_slice($hero_imgs, 0, 3) as $img):
      ?>
      <div class="hero-mosaic-img">
        <img src="images/<?= htmlspecialchars($img) ?>" alt="Basotho Craft">
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<div class="marquee-strip">
  <div class="marquee-inner">
    <?php
    $items = ["Free Shipping Over M500", "Authentically Handmade", "Basotho Heritage", "100% Local Artisans", "Traditional Crafts", "Mountain Kingdom", "Premium Quality", "Cultural Treasures", "Free Shipping Over M500", "Authentically Handmade", "Basotho Heritage", "100% Local Artisans", "Traditional Crafts", "Mountain Kingdom", "Premium Quality", "Cultural Treasures"];
    foreach ($items as $item):
    ?>
    <span class="marquee-item"><span class="marquee-dot"></span><?= $item ?></span>
    <?php endforeach; ?>
  </div>
</div>


<section class="products-section" id="featured">
  <div class="container">
    <div class="section-header">
      <div>
        <div class="section-label">Featured Collection</div>
        <h2 class="section-title">Handpicked<br>for You</h2>
      </div>
      <a href="products.php" class="btn btn-outline">View All Products</a>
    </div>

    <div class="product-grid">
    <?php foreach ($products as $pid => $product): ?>
      <div class="product-card">
        <div class="product-card-image">
          <a href="product.php?id=<?= urlencode($pid) ?>">
            <img src="<?= htmlspecialchars($product['image']) ?>" 
                 alt="<?= htmlspecialchars($product['name']) ?>"
                 loading="lazy">
          </a>
          <?php if (!empty($product['badge'])): ?>
          <div class="product-badge">
            <span class="badge <?= ($product['badge']=='Best Seller'||$product['badge']=='National Symbol') ? 'badge-gold' : '' ?>">
              <?= htmlspecialchars($product['badge']) ?>
            </span>
          </div>
          <?php endif; ?>
        </div>
        <div class="product-card-body">
          <div class="product-category"><?= htmlspecialchars($product['category']) ?></div>
          <h3 class="product-name">
            <a href="product.php?id=<?= urlencode($pid) ?>"><?= htmlspecialchars($product['name']) ?></a>
          </h3>
          <div class="rating-row" style="margin-bottom:0.75rem;">
            <span class="stars"><?= str_repeat('★', floor($product['rating'])) ?><?= ($product['rating'] - floor($product['rating']) >= 0.5) ? '½' : '' ?></span>
            <span class="rating-count"><?= $product['rating'] ?> (<?= $product['reviews'] ?>)</span>
          </div>
          <p class="product-desc"><?= htmlspecialchars($product['description']) ?></p>
          <div class="product-footer">
            <span class="price price-small">M <?= number_format($product['price'], 2) ?></span>
            <form method="POST" action="cart.php" style="margin:0;">
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="product_id" value="<?= htmlspecialchars($pid) ?>">
              <input type="hidden" name="qty" value="1">
              <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  </div>
</section>


<section class="categories-section">
  <div class="container">
    <div class="section-label">Browse by</div>
    <h2 class="section-title">Categories</h2>
    <div class="category-grid">
      <?php
      $cats = [
        ["Blankets","🧣","1 item"],
        ["Traditional Clothing","👘","1 item"],
        ["Jewelry","💎","1 item"],
        ["Pottery","🏺","1 item"],
        ["Hats","🎩","1 item"],
        ["Bags","👜","1 item"],
        ["Accessories","🪡","1 item"],
        ["Footwear","👟","1 item"],
      ];
      foreach ($cats as $c):
      ?>
      <a href="products.php?cat=<?= urlencode($c[0]) ?>" class="category-card">
        <div class="category-icon"><?= $c[1] ?></div>
        <div class="category-name"><?= $c[0] ?></div>
        <div class="category-count"><?= $c[2] ?></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<div class="container">
  <div class="promo-banner">
    <h2>Free Shipping on Orders Over M500</h2>
    <p>Plus an extra 10% off when you order 3 or more items. Use code <strong>BASOTHO10</strong> at checkout.</p>
    <a href="products.php" class="btn btn-primary">Shop Now &rarr;</a>
  </div>
</div>

<?php include 'footer.php'; ?>
