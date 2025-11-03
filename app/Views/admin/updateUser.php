<?php include_once(__DIR__.'/../inc/header.php') ?>

    <!-- Sidebar Start -->
    <?php include_once(__DIR__.'/../inc/navigation.php') ?>
    <!--  Sidebar End -->

    <!--  Main wrapper -->
    <div class="body-wrapper">

        <!--  Header Start -->
        <?php include_once(__DIR__.'/../inc/head.php') ?>
        <!--  Header End -->

        <div class="container-fluid">

            <!--  Row -->
            <div class="row d-flex flex-column justify-content-center align-items-center">
                <div class="col-lg-5 d-flex align-items-stretch">

                    <div class="card mb-0 w-100">
                        <div class="card-body">
                            <h4 class="mb-5 text-center">Modification</h4>
                            <form action="signup/newUser" method="post">
                                <?= csrf_field() ?>
                                <div class="mb-3">
                                    <label for="fullname" class="form-label">Nom et Prenom</label>
                                    <input type="text" class="form-control" value="<?= esc($auth['fullname']) ?>" name="fullname" id="fullname" required>
                                </div>
                                <div class="mb-4">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="number" class="form-control" value="<?= esc($auth['phone']) ?>" name="phone" id="phone" required>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?= esc($auth['email']) ?>" id="exampleInputEmail1" aria-describedby="emailHelp" required>
                                </div>
                                <div class="mb-4">
                                    <label for="exampleInputPassword1" class="form-label">Mot de passe</label>
                                    <input type="password" class="form-control" value="<?= esc($auth['password']) ?>" id="exampleInputPassword1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="mb-2" for="statut">Statut</label>
                                    <select class="form-select" name="statut" required>
                                        <option value="" selected disabled>Sélectionnez un statut</option>
                                        <option value="Administrateur <?= esc($auth['statut']) == 'Administrateur' ? 'selected' : '' ?>">Administrateur</option>
                                        <option value="Agent de saisie <?= esc($auth['statut']) == 'Agent de saisie' ? 'selected' : '' ?>">Agent de saisie</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 fs-4 mb-3 mt-3 rounded-2">Enregistrer</button>
                                <a class="btn btn-danger w-100 fs-4 mb-4 rounded-2" href="../listUser">Annuler</a>
                            </form>
                        </div>
                    </div>
            
                </div>
            </div>


        </div>
    </div>
<?php include_once(__DIR__.'/../inc/footer.php') ?>
