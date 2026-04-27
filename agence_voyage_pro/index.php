<?php include 'includes/header.php'; ?>

<!-- ── Hero ── -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-particles"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">
      <span>Agence de voyage premium</span>
    </div>
    <h1>Découvrez vos<br><em>destinations de rêve</em></h1>
    <p class="hero-sub">Des expériences de voyage exceptionnelles, soigneusement sélectionnées pour les voyageurs les plus exigeants.</p>
    <div class="hero-actions">
      <a class="btn-primary" href="destinations.php">Explorer les destinations</a>
      <a class="btn-outline" href="reservation.php">Réserver maintenant</a>
    </div>
  </div>
  <div class="hero-scroll">Défiler</div>
</section>

<!-- ── Stats ── -->
<div class="stats-bar">
  <div class="stats-inner">
    <div class="stat reveal">
      <span class="stat-number" data-target="120" data-suffix="+">0+</span>
      <span class="stat-label">Destinations</span>
    </div>
    <div class="stat reveal">
      <span class="stat-number" data-target="15000" data-suffix="+">0+</span>
      <span class="stat-label">Voyageurs satisfaits</span>
    </div>
    <div class="stat reveal">
      <span class="stat-number" data-target="18" data-suffix=" ans">0 ans</span>
      <span class="stat-label">D'expérience</span>
    </div>
    <div class="stat reveal">
      <span class="stat-number" data-target="98" data-suffix="%">0%</span>
      <span class="stat-label">Clients recommandent</span>
    </div>
  </div>
</div>

<!-- ── Promotions ── -->
<section class="promo-section">
  <div class="section-header reveal">
    <div>
      <span class="section-label">Offres exclusives</span>
      <h2>Destinations en vedette</h2>
    </div>
    <a href="destinations.php" class="btn-dark">Voir toutes →</a>
  </div>

  <div class="cards-grid">

    <div class="card reveal">
      <div class="card-image" >
        <img src="assets/paris.jpg" alt="Paris">
        <span class="card-badge">Promo</span>
      </div>
      <div class="card-body">
        <h3>Paris</h3>
        <div class="card-meta">
          <span>🕐 7 jours</span>
          <span>✈️ Vol inclus</span>
          <span>⭐ 4.9</span>
        </div>
        <div class="card-footer">
          <div class="card-price">999dt <small>/pers.</small></div>
          <a href="reservation.php" class="btn-primary" style="padding:.55rem 1.2rem;font-size:.75rem;">Réserver</a>
        </div>
      </div>
    </div>

    <div class="card reveal">
      <div class="card-image" >
        <img src="assets/Dubai.jpg" alt="Dubai">
        
        <span class="card-badge">Populaire</span>
      </div>
      <div class="card-body">
        <h3>Dubaï</h3>
        <div class="card-meta">
          <span>🕐 10 jours</span>
          <span>✈️ Vol inclus</span>
          <span>⭐ 4.8</span>
        </div>
        <div class="card-footer">
          <div class="card-price">1 500dt <small>/pers.</small></div>
          <a href="reservation.php" class="btn-primary" style="padding:.55rem 1.2rem;font-size:.75rem;">Réserver</a>
        </div>
      </div>
    </div>

    <div class="card reveal">
      <div class="card-image" >
        <img src="assets/rome.jpg" alt="Rome ">
        <span class="card-badge">Coup de cœur</span>
      </div>
      <div class="card-body">
        <h3>Rome</h3>
        <div class="card-meta">
          <span>🕐 5 jours</span>
          <span>✈️ Vol inclus</span>
          <span>⭐ 4.7</span>
        </div>
        <div class="card-footer">
          <div class="card-price">800dt <small>/pers.</small></div>
          <a href="reservation.php" class="btn-primary" style="padding:.55rem 1.2rem;font-size:.75rem;">Réserver</a>
        </div>
      </div>
    </div>

  </div>
</section>

<script src="js/main.js"></script>
<?php include 'includes/footer.php'; ?>
