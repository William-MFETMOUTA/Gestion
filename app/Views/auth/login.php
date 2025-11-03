<?php include_once(__DIR__.'/../inc/header.php') ?>

    <div class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <h4 class="mb-5 text-center">Connexion</h4>
                <form method="post" action="login/connexion">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" aria-describedby="emailHelp" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" name="password" id="password" required>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check">
                            <input class="form-check-input primary" type="checkbox" value="" id="flexCheckChecked" checked>
                            <label class="form-check-label text-dark" for="flexCheckChecked">
                                Se souvenir de moi
                            </label>
                        </div>
                        <a class="text-primary fw-bold" href="#">Mot de passe oublié ?</a>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fs-4 mb-4 rounded-2">Connexion</button>
                    <div class="d-flex align-items-center justify-content-center">
                        <p class="fs-4 mb-0 fw-bold">Je ne suis pas enregistré !</p>
                        <a class="text-primary fw-bold ms-2" href="signup">Créer mon compte</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php include_once(__DIR__.'/../inc/footer.php') ?>