
<?php
include 'db.php';

$success = false;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $sujet = trim($_POST['sujet']);
    $message = trim($_POST['message']);

    if ($nom && $email && $sujet && $message) {

        try {
            $sql = "INSERT INTO contacts (nom, email, sujet, message)
                    VALUES (:nom, :email, :sujet, :message)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':sujet' => $sujet,
                ':message' => $message
            ]);

            $success = true;

        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }

    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>







<?php include 'includes/header.php'; ?>

<div class="page-content">

  <div class="page-hero">
    <div class="page-hero-inner">
      <span class="section-label">Parlons voyage</span>
      <h1>Contactez-nous</h1>
      <p>Notre équipe est disponible pour répondre à toutes vos questions.</p>
    </div>
  </div>

  <section>
    <div class="contact-layout">

      <div class="contact-info reveal">
        <span class="section-label">Nous joindre</span>
        <h2>Toujours<br>à votre écoute</h2>
        <div class="gold-divider"></div>
        <p>Que vous planifiez votre prochain voyage ou que vous ayez simplement une question, notre équipe est là pour vous accompagner.</p>

        <div class="contact-items">
          <div class="contact-item">
            <div class="contact-item-icon">📍</div>
            <div class="contact-item-text">
              <strong>Adresse</strong>
              <span>Avenue Habib Bourguiba, Tunis 1000</span>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">📞</div>
            <div class="contact-item-text">
              <strong>Téléphone</strong>
              <span>+216 71 000 000</span>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">✉️</div>
            <div class="contact-item-text">
              <strong>Email</strong>
              <span>contact@voyageslumiere.tn</span>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">🕐</div>
            <div class="contact-item-text">
              <strong>Horaires</strong>
              <span>Lun–Ven 8h–18h • Sam 9h–13h</span>
            </div>
          </div>
        </div>

        <iframe
          class="map-embed"
          src="https://maps.google.com/maps?q=Avenue+Habib+Bourguiba+Tunis&t=&z=14&ie=UTF8&iwloc=&output=embed"
          loading="lazy"
          title="Notre localisation"
        ></iframe>
      </div>

     <div class="form-card reveal" style="align-self:start;">

<?php if ($success): ?>
  <div class="alert alert-success">
    ✔ Message envoyé avec succès !
  </div>
<?php elseif ($error): ?>
  <div class="alert alert-error">
    ✖ <?= $error ?>
  </div>
<?php endif; ?>
        <span class="section-label">Formulaire de contact</span>
        <h2 style="font-size:1.8rem;margin-bottom:.5rem;">Envoyez-nous<br>un message</h2>
        <div class="gold-divider"></div>

        <form method="POST" id="contactForm" data-validate style="margin-top:1.5rem;">
          <div class="form-grid">

            <div class="form-group">
              <label for="c-nom">Nom complet</label>
              <input type="text" id="c-nom" name="nom" placeholder="Rabeb Bacha" required>
            </div>

            <div class="form-group">
              <label for="c-email">Adresse e-mail</label>
              <input type="email" id="c-email" name="email" placeholder="rabeb@email.com" required>
            </div>

            <div class="form-group full">
              <label for="c-sujet">Sujet</label>
              <input type="text" id="c-sujet" name="sujet" placeholder="Demande de devis, information…" required>
            </div>

            <div class="form-group full">
              <label for="c-message">Votre message</label>
              <textarea id="c-message" name="message" placeholder="Décrivez votre projet de voyage ou votre question…" required style="min-height:160px;"></textarea>
            </div>

          </div>

          <div class="form-submit-row">
            <p class="form-note">Réponse sous 24h ouvrables</p>
            <button type="submit" class="btn-primary">Envoyer le message →</button>
          </div>
        </form>
      </div>

    </div>
  </section>

</div>

<script src="js/main.js"></script>
<script src="js/validation.js"></script>
<?php include 'includes/footer.php'; ?>
