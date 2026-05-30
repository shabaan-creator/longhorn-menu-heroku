<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Longhorn Steakhouse Menu | longhornmenuonline.com</title>
<meta name="description" content="View the full Longhorn Steakhouse menu with prices. Browse steaks, appetizers, salads, desserts and more at longhornmenuonline.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: 'Inter', sans-serif; background: #1a0a00; color: #f5e6d3; min-height: 100vh; }
  header { background: linear-gradient(135deg, #8B1A1A 0%, #5C0A0A 50%, #3a0606 100%); padding: 60px 20px 40px; text-align: center; border-bottom: 4px solid #c9a84c; }
  header h1 { font-family: 'Playfair Display', serif; font-size: clamp(28px, 5vw, 52px); color: #c9a84c; letter-spacing: 2px; margin-bottom: 10px; }
  header p { font-size: 16px; color: #f5e6d3; opacity: 0.85; max-width: 500px; margin: 0 auto 25px; line-height: 1.6; }
  .cta-btn { display: inline-block; background: #c9a84c; color: #3a0606; padding: 14px 36px; border-radius: 50px; font-weight: 700; font-size: 16px; text-decoration: none; }
  .section-title { text-align: center; padding: 30px 20px; }
  .section-title h2 { font-family: 'Playfair Display', serif; font-size: clamp(22px, 4vw, 36px); color: #c9a84c; margin-bottom: 8px; }
  .section-title p { color: #d4b896; font-size: 15px; }
  .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; padding: 0 20px 40px; max-width: 1100px; margin: 0 auto; }
  .menu-card { background: #2a0f05; border: 1px solid #5a2a0a; border-radius: 16px; padding: 24px; position: relative; }
  .menu-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, #c9a84c, #e8c76a, #c9a84c); }
  .card-icon { font-size: 36px; margin-bottom: 12px; display: block; }
  .menu-card h3 { font-family: 'Playfair Display', serif; font-size: 20px; color: #c9a84c; margin-bottom: 8px; }
  .menu-card p { font-size: 14px; color: #d4b896; line-height: 1.6; margin-bottom: 14px; }
  .price-tag { display: inline-block; background: #8B1A1A; color: #c9a84c; padding: 4px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; }
  .visit-section { background: #2a0f05; border-top: 2px solid #c9a84c33; border-bottom: 2px solid #c9a84c33; padding: 50px 20px; text-align: center; }
  .visit-section h2 { font-family: 'Playfair Display', serif; font-size: clamp(24px, 4vw, 40px); color: #c9a84c; margin-bottom: 15px; }
  .visit-section p { color: #d4b896; font-size: 16px; max-width: 500px; margin: 0 auto 30px; line-height: 1.7; }
  footer { background: #0d0400; border-top: 3px solid #c9a84c; padding: 30px 20px; text-align: center; }
  footer p { color: #d4b896; font-size: 14px; margin-bottom: 8px; }
  footer a { color: #c9a84c; text-decoration: none; font-weight: 600; }
</style>
</head>
<body>
<header>
  <span style="font-size:50px;display:block;margin-bottom:10px;">🤠</span>
  <h1>Longhorn Steakhouse Menu</h1>
  <p>Discover the finest steaks, fresh seafood, and signature dishes — all with prices updated daily.</p>
  <a href="https://longhornmenuonline.com" class="cta-btn">View Full Menu &rarr;</a>
</header>

<div class="section-title">
  <h2>Our Signature Menu</h2>
  <p>Hand-crafted dishes made with the finest ingredients</p>
</div>

<div class="menu-grid">
  <div class="menu-card">
    <span class="card-icon">🥩</span>
    <h3>Outlaw Ribeye</h3>
    <p>A massive 18 oz bone-in ribeye, seasoned with our signature Longhorn spice blend and grilled to perfection.</p>
    <span class="price-tag">From $32.99</span>
  </div>
  <div class="menu-card">
    <span class="card-icon">🍖</span>
    <h3>Flo's Filet</h3>
    <p>Our most tender cut — a 6 oz center-cut filet mignon wrapped in bacon, served with your choice of side.</p>
    <span class="price-tag">From $29.99</span>
  </div>
  <div class="menu-card">
    <span class="card-icon">🐟</span>
    <h3>Longhorn Salmon</h3>
    <p>Fresh Atlantic salmon grilled with lemon butter sauce, served with seasonal vegetables and rice pilaf.</p>
    <span class="price-tag">From $19.99</span>
  </div>
  <div class="menu-card">
    <span class="card-icon">🍤</span>
    <h3>Wild West Shrimp</h3>
    <p>Crispy hand-battered shrimp tossed in our zesty prairie sauce, served with ranch dipping sauce.</p>
    <span class="price-tag">From $14.99</span>
  </div>
  <div class="menu-card">
    <span class="card-icon">🍝</span>
    <h3>Prairie Pasta</h3>
    <p>Creamy fettuccine pasta loaded with grilled chicken, mushrooms, and sun-dried tomatoes in cream sauce.</p>
    <span class="price-tag">From $16.99</span>
  </div>
  <div class="menu-card">
    <span class="card-icon">🥗</span>
    <h3>Steakhouse Salads</h3>
    <p>Fresh garden salads, Caesar salads, and house specialties — the perfect start to your experience.</p>
    <span class="price-tag">From $8.99</span>
  </div>
</div>

<div class="visit-section">
  <h2>View Full Menu with Prices</h2>
  <p>Get the complete <strong style="color:#c9a84c;">Longhorn Steakhouse menu with prices</strong> including all appetizers, steaks, desserts and seasonal specials.</p>
  <a href="https://longhornmenuonline.com" class="cta-btn">Visit longhornmenuonline.com &rarr;</a>
</div>

<footer>
  <p>For the complete <strong>Longhorn Steakhouse Menu with Prices</strong>, visit:</p>
  <p><a href="https://longhornmenuonline.com">https://longhornmenuonline.com</a></p>
</footer>
</body>
</html>
