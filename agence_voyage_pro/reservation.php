<?php
include 'db.php';

$submitted = false;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $destination = trim($_POST['destination'] ?? '');
    $personnes = intval($_POST['personnes'] ?? 1);
    $date_depart = $_POST['date_depart'] ?? null;
    $date_retour = $_POST['date_retour'] ?? null;
    $notes = trim($_POST['notes'] ?? '');

    // validation simple
    if ($nom && $email && $destination && $date_depart && $date_retour) {

        if ($date_retour < $date_depart) {
            $error = "❌ La date de retour doit être après la date de départ.";
        } else {

            $sql = "INSERT INTO reservations 
            (nom, email, destination, personnes, date_depart, date_retour, notes)
            VALUES 
            (:nom, :email, :destination, :personnes, :date_depart, :date_retour, :notes)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':destination' => $destination,
                ':personnes' => $personnes,
                ':date_depart' => $date_depart,
                ':date_retour' => $date_retour,
                ':notes' => $notes
            ]);

            $submitted = true;
        }
    } else {
        $error = "❌ Veuillez remplir tous les champs obligatoires.";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="page-content">

  <div class="page-hero">
    <div class="page-hero-inner">
      <span class="section-label">Commencez l'aventure</span>
      <h1>Votre réservation</h1>
      <p>Remplissez le formulaire ci-dessous et notre équipe vous contactera sous 24h.</p>
    </div>
  </div>

  <section class="form-section">

    <?php if ($submitted): ?>
    <div class="alert-success reveal">
      Réservation confirmée pour <strong><?= $nom ?></strong> ! Notre équipe vous contactera très prochainement.
    </div>
    <?php endif; ?>

    <div class="form-card reveal">
      <span class="section-label">Formulaire de réservation</span>
      <h2 style="font-size:2rem;margin-bottom:.5rem;">Planifiez votre voyage</h2>
      <div class="gold-divider"></div>

      <form method="post" id="form" data-validate>
        <div class="form-grid">

          <div class="form-group">
            <label for="nom">Nom complet</label>
            <input type="text" id="nom" name="nom" placeholder="Rabeb Bacha" required>
          </div>

          <div class="form-group">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" placeholder="rabeb@email.com" required>
          </div>

          <div class="form-group">
            <label for="destination">Destination</label>
            <select id="destination" name="destination" required>
              <option value="">Choisir une destination…</option>
              <option>Paris — 999dt</option>
              <option>Dubaï — 1 500dt</option>
              <option>Rome — 800dt</option>
              <option>Tokyo — 2 100dt</option>
              <option>Marrakech — 750dt</option>
              <option>New York — 1 800dt</option>
            </select>
          </div>

          <div class="form-group">
            <label for="personnes">Nombre de personnes</label>
            <input type="number" id="personnes" name="personnes" placeholder="2" min="1" max="20" required>
          </div>

          <div class="form-group">
            <label for="date_depart">Date de départ</label>
            <input type="date" id="date_depart" name="date_depart" required>
          </div>

          <div class="form-group">
            <label for="date_retour">Date de retour</label>
            <input type="date" id="date_retour" name="date_retour" required>
          </div>

          <div class="form-group full">
            <label for="notes">Notes ou demandes spéciales</label>
            <textarea id="notes" name="notes" placeholder="Chambre avec vue, régime alimentaire particulier, anniversaire…"></textarea>
          </div>

        </div>

        <div class="form-submit-row">
          <p class="form-note">🔒 Vos données sont sécurisées et ne seront jamais partagées.</p>
          <button type="submit" class="btn-primary">Confirmer la réservation →</button>
        </div>
      </form>
    </div>
  </section>

</div>

<script src="js/main.js"></script>
<script src="js/validation.js"></script>
<?php include 'includes/footer.php'; ?>
