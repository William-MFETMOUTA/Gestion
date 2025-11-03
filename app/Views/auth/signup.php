<?php include_once(__DIR__.'/../inc/header.php') ?>

    <div class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <h4 class="mb-5 text-center">Enregistrement</h4>
                <form action="signup/newUser" method="post">
                <?= csrf_field() ?>
                  <div class="mb-3">
                      <label for="fullname" class="form-label">Nom et Prenom</label>
                      <input type="text" class="form-control" name="fullname" id="fullname" required>
                  </div>
                  <div class="mb-4">
                      <label for="phone" class="form-label">Téléphone</label>
                      <input type="number" class="form-control" name="phone" id="phone" required>
                  </div>
                  <div class="mb-3">
                      <label for="email" class="form-label">Email</label>
                      <input type="email" class="form-control" name="email" id="email"  required>
                  </div>
                  <div class="mb-4">
                      <label for="password" class="form-label">Mot de passe</label>
                      <input type="password" class="form-control" name="password" id="password" required>
                  </div>
                  <div class="mb-3">
                    <label class="mb-2" for="statut">Statut</label>
                    <select class="form-select" name="statut" required>
                        <option value="" selected disabled>Sélectionnez un statut</option>
                        <option value="Administrateur">Administrateur</option>
                        <option value="Agent de saisie">Agent de saisie</option>
                    </select>
                  </div>
                  <button type="submit" class="btn btn-primary w-100 fs-4 mb-4 rounded-2">M'enregistrer</button>
                  <div class="d-flex align-items-center justify-content-center">
                    <p class="fs-4 mb-0 fw-bold">J'ai déjà un compte !</p>
                    <a class="text-primary fw-bold ms-2" href="../">Connexion</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
<?php include_once(__DIR__.'/../inc/footer.php') ?>