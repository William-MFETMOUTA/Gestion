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
                                    <h5 class="card-title fw-semibold mb-5">Acte de Naissance</h5>
                                </div>
                                <form class="d-flex flex-column w-100" action="../updateBorn/<?= esc($naissance['idnaissance']) ?>" method="post">
                                    <div class="d-flex flex-row w-100 justify-content-between">
                                        <div style="width: 48%;">
                                            <div class="mb-3">
                                                <label class="form-label" for="namechild">Nom de l'enfant :</label>
                                                <input class="form-control" type="text" name="namechild" value="<?= esc($naissance['namechild']) ?>" placeholder="Entrer le nom" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="surnamechild">Prenom de l'enfant :</label>
                                                <input class="form-control" type="text" name="surnamechild" value="<?= esc($naissance['surnamechild']) ?>" placeholder="Entrer le prenom" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="datechild">Née le :</label>
                                                <input class="form-control" type="date" name="datechild" value="<?= esc($naissance['datechild']) ?>" placeholder="" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="lieuchild">A :</label>
                                                <input class="form-control" type="text" name="lieuchild" value="<?= esc($naissance['lieuchild']) ?>" placeholder="Entrer un lieu" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="mb-2" for="genderchild">Genre :</label>
                                                <select class="form-select" name="genderchild" disabled>
                                                    <option selected disabled>Selectionnner un genre</option>
                                                    <option value="Masculin <?= esc($naissance['genderchild']) == 'Masculin' ? 'selected' : '' ?>">Masculin</option>
                                                    <option value="Feminin <?= esc($naissance['genderchild']) == 'Feminin' ? 'selected' : ''  ?>">Feminin</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="namefather">Nom du père :</label>
                                                <input class="form-control" type="text" name="namefather" value="<?= esc($naissance['namefather']) ?>" placeholder="Entrer le nom" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="lieufather">Née à :</label>
                                                <input class="form-control" type="text" name="lieufather" value="<?= esc($naissance['lieufather']) ?>" placeholder="Entrer un lieu" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="locationfather">Domicilié à :</label>
                                                <input class="form-control" type="text" name="locationfather" value="<?= esc($naissance['locationfather']) ?>" placeholder="Entrer un domicile" disabled>
                                            </div>
                                        </div>
                                        <div style="width: 48%;">
                                            <div class="mb-3">
                                                <label class="form-label" for="workfather">Profession :</label>
                                                <input class="form-control" type="text" name="workfather" value="<?= esc($naissance['workfather']) ?>" placeholder="Entrer un métier" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="namemother">Nom de la mère :</label>
                                                <input class="form-control" type="text" name="namemother" value="<?= esc($naissance['namemother']) ?>" placeholder="Entrer un nom" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="lieumother">Née à :</label>
                                                <input class="form-control" type="text" name="lieumother" value="<?= esc($naissance['lieumother']) ?>" placeholder="Entrer un lieu" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="locationmother">Domicilié à :</label>
                                                <input class="form-control" type="text" name="locationmother" value="<?= esc($naissance['locationmother']) ?>" placeholder="Entrer un domicile" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="workmother">Profession :</label>
                                                <input class="form-control" type="text" name="workmother" value="<?= esc($naissance['workmother']) ?>" placeholder="Entrer un métier" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="dresser">Dréssé le :</label>
                                                <input class="form-control" type="date" name="dresser" value="<?= esc($naissance['dresser']) ?>" placeholder="" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="declaration">Sur la déclaration :</label>
                                                <input class="form-control" type="text" name="declaration" value="<?= esc($naissance['declaration']) ?>" placeholder="Entrer une déclaration" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="parnous">Par nous :</label>
                                                <input class="form-control" type="text" name="parnous" value="<?= esc($naissance['parnous']) ?>" placeholder="Saisissez..." disabled>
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