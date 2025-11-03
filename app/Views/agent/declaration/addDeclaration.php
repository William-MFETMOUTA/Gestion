<?php include_once(__DIR__.'/../../inc/header.php') ?>

<!-- Sidebar Start -->
<?php include_once(__DIR__.'/../../inc/navigation.php') ?>
    <!--  Sidebar End -->

    <!--  Main wrapper -->
    <div class="body-wrapper">

        <!--  Header Start -->
        <?php include_once(__DIR__.'/../../inc/head.php') ?>
        <!--  Header End -->

        <div class="container-fluid">

            <!--  Row -->
            <div class="row">
                <div class="col-lg-16 d-flex align-items-strech">
                    <div class="card w-100">
                        <div class="card-body">
                            <div class="d-flex flex-column align-items-center justify-content-between mb-10">
                                <div class="w-100 d-flex flex-row justify-content-between align-items-center">
                                    <h5 class="card-title fw-semibold mb-5">Ajouter une Déclaration</h5>
                                </div>
                                <form class="d-flex flex-column w-100" action="newDeclaration" method="post">
                                    <div class="d-flex flex-row w-100 justify-content-between">
                                        <div style="width: 48%;">
                                            <div class="mb-3">
                                                <label class="form-label" for="numero">Numéro :</label>
                                                <input class="form-control" type="number" name="numero" placeholder="Entrer le numero" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="fullnamechild">Nom et Prenom de l'enfant :</label>
                                                <input class="form-control" type="text" name="fullnamechild" placeholder="Entrer nom et prenom" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="datechild">Née le :</label>
                                                <input class="form-control" type="date" name="datechild" placeholder="" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="lieuchild">A :</label>
                                                <input class="form-control" type="text" name="lieuchild" placeholder="Entrer un lieu" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="hourchild">Heure :</label>
                                                <input class="form-control" type="text" name="hourchild" placeholder="Entrer l'heure" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="mb-2" for="sexechild">Sexe :</label>
                                                <select class="form-select" name="sexechild" required>
                                                    <option selected disabled>Selectionnner un genre</option>
                                                    <option value="Masculin">Masculin</option>
                                                    <option value="Feminin">Feminin</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="namefather">Nom du père :</label>
                                                <input class="form-control" type="text" name="namefather" placeholder="Entrer le nom" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="locationfather">Domicilié à :</label>
                                                <input class="form-control" type="text" name="locationfather" placeholder="Entrer un domicile" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="workfather">Profession :</label>
                                                <input class="form-control" type="text" name="workfather" placeholder="Entrer un métier" required>
                                            </div>
                                        </div>
                                        <div style="width: 48%;">
                                            <div class="mb-3">
                                                <label class="form-label" for="countryfather">Nationalité :</label>
                                                <input class="form-control" type="text" name="countryfather" placeholder="Entrer une nationalite" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="coutumefather">Coutume :</label>
                                                <input class="form-control" type="text" name="coutumefather" placeholder="Entrer coutume" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="namemother">Nom de la mère :</label>
                                                <input class="form-control" type="text" name="namemother" placeholder="Entrer un nom" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="locationmother">Domicilié à :</label>
                                                <input class="form-control" type="text" name="locationmother" placeholder="Entrer un domicile" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="workmother">Profession :</label>
                                                <input class="form-control" type="text" name="workmother" placeholder="Entrer un métier" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="countrymother">Nationalité :</label>
                                                <input class="form-control" type="text" name="countrymother" placeholder="Entrer une nationalite" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="coutumemother">Coutume :</label>
                                                <input class="form-control" type="text" name="coutumemother" placeholder="Entrer coutume" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="lieufait">Fait à :</label>
                                                <input class="form-control" type="text" name="lieufait" placeholder="Entrer un lieu" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="datefait">Le :</label>
                                                <input class="form-control" type="date" name="datefait" placeholder="" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-row w-100 justify-content-between">
                                        <a class="btn btn-outline-danger m-1" href="listDeclaration">Annuler</a>
                                        <button class="btn btn-outline-primary m-1" type="submit">Enregistrer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                
                </div>
            </div>


        </div>
    </div>
<?php include_once(__DIR__.'/../../inc/footer.php') ?>