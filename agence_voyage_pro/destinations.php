<?php include 'includes/header.php'; ?>

<div class="page-content">

  <div class="page-hero">
    <div class="page-hero-inner">
      <span class="section-label">Explorez le monde</span>
      <h1>Toutes nos destinations</h1>
      <p>Des escapades culturelles aux aventures exotiques — trouvez votre prochaine histoire.</p>
    </div>
  </div>

  <section>
    <div class="search-bar">
      <input type="text" id="search" placeholder="Rechercher une destination…" autocomplete="off">
      <button type="button" aria-label="Rechercher">🔍</button>
    </div>

    <div class="filter-tabs">
      <button class="filter-tab active" data-filter="all">Tout</button>
      <button class="filter-tab" data-filter="europe">Europe</button>
      <button class="filter-tab" data-filter="moyen-orient">Moyen-Orient</button>
      <button class="filter-tab" data-filter="asie">Asie</button>
      <button class="filter-tab" data-filter="afrique">Afrique</button>
      <button class="filter-tab" data-filter="ameriques">Amériques</button>
    </div>

    <div id="destinations" class="cards-grid">

      <div class="card dest-card reveal" data-name="paris france" data-category="europe">
        <div class="card-image">
          <img src="assets/paris.jpg" alt="Paris">

        </div>
        <div class="card-body">
          <h3>Paris</h3>
          <div class="card-meta"><span>🌍 Europe</span><span>🕐 7 jours</span><span>⭐ 4.9</span></div>
          <div class="card-footer">
            <div class="card-price">999dt <small>/pers.</small></div>
            <a href="reservation.php" class="btn-primary" style="padding:.5rem 1rem;font-size:.75rem;">Réserver</a>
          </div>
        </div>
      </div>

      <div class="card dest-card reveal" data-name="dubai eau" data-category="moyen-orient">
        <div class="card-image" >
        <img src="assets/Dubai.jpg" alt="Dubai">  
        <span class="card-badge">Populaire</span></div>
        <div class="card-body">
          <h3>Dubaï</h3>
          <div class="card-meta"><span>🌍 Moyen-Orient</span><span>🕐 10 jours</span><span>⭐ 4.8</span></div>
          <div class="card-footer">
            <div class="card-price">1 500dt <small>/pers.</small></div>
            <a href="reservation.php" class="btn-primary" style="padding:.5rem 1rem;font-size:.75rem;">Réserver</a>
          </div>
        </div>
      </div>

      <div class="card dest-card reveal" data-name="rome italie" data-category="europe">
        <div class="card-image" >
          <img src="assets/rome.jpg" alt="Rome">
          <span class="card-badge">Coup de cœur</span>
        </div>
        <div class="card-body">
          <h3>Rome</h3>
          <div class="card-meta"><span>🌍 Europe</span><span>🕐 5 jours</span><span>⭐ 4.7</span></div>
          <div class="card-footer">
            <div class="card-price">800dt<small>/pers.</small></div>
            <a href="reservation.php" class="btn-primary" style="padding:.5rem 1rem;font-size:.75rem;">Réserver</a>
          </div>
        </div>
      </div>

      <div class="card dest-card reveal" data-name="tokyo japon" data-category="asie">
        <div class="card-image">
          <img src="assets/tokyo.jpg" alt="Tokyo">
        <span class="card-badge">Nouveau</span></div>
        <div class="card-body">
          <h3>Tokyo</h3>
          <div class="card-meta"><span>🌍 Asie</span><span>🕐 12 jours</span><span>⭐ 4.9</span></div>
          <div class="card-footer">
            <div class="card-price">2 100dt <small>/pers.</small></div>
            <a href="reservation.php" class="btn-primary" style="padding:.5rem 1rem;font-size:.75rem;">Réserver</a>
          </div>
        </div>
      </div>

      <div class="card dest-card reveal" data-name="marrakech maroc" data-category="afrique">
        <div class="card-image" >
          <img src="assets/marrakch.jpg" alt="Marrakech">
        </div>
        <div class="card-body">
          <h3>Marrakech</h3>
          <div class="card-meta"><span>🌍 Afrique</span><span>🕐 6 jours</span><span>⭐ 4.6</span></div>
          <div class="card-footer">
            <div class="card-price">750dt <small>/pers.</small></div>
            <a href="reservation.php" class="btn-primary" style="padding:.5rem 1rem;font-size:.75rem;">Réserver</a>
          </div>
        </div>
      </div>

      <div class="card dest-card reveal" data-name="new york usa amerique" data-category="ameriques">
        <div class="card-image" >
          <img src="assets/new-york.jpg" alt="New-York ">
        </div>
        <div class="card-body">
          <h3>New York</h3>
          <div class="card-meta"><span>🌍 Amériques</span><span>🕐 8 jours</span><span>⭐ 4.8</span></div>
          <div class="card-footer">
            <div class="card-price">1 800dt <small>/pers.</small></div>
            <a href="reservation.php" class="btn-primary" style="padding:.5rem 1rem;font-size:.75rem;">Réserver</a>
          </div>
        </div>
      </div>

    </div>

    <div id="no-results" style="display:none;text-align:center;padding:4rem 0;color:#7a7570;">
      <p style="font-size:2rem;margin-bottom:.8rem;">🔍</p>
      <p>Aucune destination trouvée pour votre recherche.</p>
    </div>
  </section>

</div>

<script src="js/main.js"></script>
<script src="js/filter.js"></script>
<?php include 'includes/footer.php'; ?>
