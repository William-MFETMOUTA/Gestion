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
                                    <h5 class="card-title fw-semibold mb-5">Déclaration de Naissance</h5>
                                </div>
                                <form class="d-flex flex-column w-100" action="../updateDeclaration/<?= esc($declaration['iddeclaration']) ?>" method="post">
                                    <div class="d-flex flex-row w-100 justify-content-between">
                                        <div style="width: 48%;">
                                            <div class="mb-3">
                                                <label class="form-label" for="numero">Numéro :</label>
                                                <input class="form-control" type="number" name="numero" value="<?= esc($declaration['numero']) ?>" placeholder="Entrer le numero" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="fullnamechild">Nom et Prenom de l'enfant :</label>
                                                <input class="form-control" type="text" name="fullnamechild" value="<?= esc($declaration['fullnamechild']) ?>" placeholder="Entrer nom et prenom" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="datechild">Née le :</label>
                                                <input class="form-control" type="date" name="datechild" value="<?= esc($declaration['datechild']) ?>" placeholder="" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="lieuchild">A :</label>
                                                <input class="form-control" type="text" name="lieuchild" value="<?= esc($declaration['lieuchild']) ?>" placeholder="Entrer un lieu" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="hourchild">Heure :</label>
                                                <input class="form-control" type="text" name="hourchild" value="<?= esc($declaration['hourchild']) ?>" placeholder="Entrer l'heure" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="mb-2" for="sexechild">Sexe :</label>
                                                <select class="form-select" name="sexechild" disabled>
                                                    <option selected disabled>Selectionnner un genre</option>
                                                    <option value="Masculin <?= esc($declaration['sexechild']) == 'Masculin' ? 'selected' : '' ?>">Masculin</option>
                                                    <option value="Feminin <?= esc($declaration['sexechild']) == 'Feminin' ? 'selected' : '' ?>">Feminin</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="namefather">Nom du père :</label>
                                                <input class="form-control" type="text" name="namefather" value="<?= esc($declaration['namefather']) ?>" placeholder="Entrer le nom" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="locationfather">Domicilié à :</label>
                                                <input class="form-control" type="text" name="locationfather" value="<?= esc($declaration['locationfather']) ?>" placeholder="Entrer un domicile" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="workfather">Profession :</label>
                                                <input class="form-control" type="text" name="workfather" value="<?= esc($declaration['workfather']) ?>" placeholder="Entrer un métier" disabled>
                                            </div>
                                        </div>
                                        <div style="width: 48%;">
                                            <div class="mb-3">
                                                <label class="form-label" for="countryfather">Nationalité :</label>
                                                <input class="form-control" type="text" name="countryfather" value="<?= esc($declaration['countryfather']) ?>" placeholder="Entrer une nationalite" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="coutumefather">Coutume :</label>
                                                <input class="form-control" type="text" name="coutumefather" value="<?= esc($declaration['coutumefather']) ?>" placeholder="Entrer coutume" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="namemother">Nom de la mère :</label>
                                                <input class="form-control" type="text" name="namemother" value="<?= esc($declaration['namemother']) ?>" placeholder="Entrer un nom" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="locationmother">Domicilié à :</label>
                                                <input class="form-control" type="text" name="locationmother" value="<?= esc($declaration['locationmother']) ?>" placeholder="Entrer un domicile" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="workmother">Profession :</label>
                                                <input class="form-control" type="text" name="workmother" value="<?= esc($declaration['workmother']) ?>" placeholder="Entrer un métier" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="countrymother">Nationalité :</label>
                                                <input class="form-control" type="text" name="countrymother" value="<?= esc($declaration['countrymother']) ?>" placeholder="Entrer une nationalite" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="coutumemother">Coutume :</label>
                                                <input class="form-control" type="text" name="coutumemother" value="<?= esc($declaration['coutumemother']) ?>" placeholder="Entrer coutume" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="lieufait">Fait à :</label>
                                                <input class="form-control" type="text" name="lieufait" value="<?= esc($declaration['lieufait']) ?>" placeholder="Entrer un lieu" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="datefait">Le :</label>
                                                <input class="form-control" type="date" name="datefait" value="<?= esc($declaration['datefait']) ?>" placeholder="" disabled>
                                            </div>
                                        </div>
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