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
                                    <h5 class="card-title fw-semibold mb-5">liste des Déclarations</h5>
                                    <a class="btn btn-primary m-1" href="addDeclaration">Ajouter une Déclaration</a>
                                </div>
                                <table class="table table-striped" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="text-center" scope="col">#</th>
                                            <th class="text-center" scope="col">Nom et Prenom</th>
                                            <th class="text-center" scope="col">Sexe</th>
                                            <th class="text-center" scope="col">Date de naissance</th>
                                            <th class="text-center" scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php $count = 1;
                                    foreach ($declaration as $dec): ?>
                                        <tr>
                                            <th class="text-center" scope="row"><?= $count ?></th>
                                            <td class="text-center"><?= esc($dec['fullnamechild']) ?></td>
                                            <td class="text-center"><?= esc($dec['sexechild']) ?></td>
                                            <td class="text-center"><?= esc($dec['datechild']) ?></td>
                                            <td class="text-center">
                                                <a class="btn btn-outline-primary m-1" href="showDeclaration/<?= $dec['iddeclaration'] ?>">Consulter</a>
                                                <a class="btn btn-outline-warning m-1" href="getDeclaration/<?= $dec['iddeclaration'] ?>">Modifier</a>
                                                <a class="btn btn-outline-danger m-1" href="deleteDeclaration/<?= $dec['iddeclaration'] ?>">Supprimer</a>
                                            </td>
                                        </tr>
                                    <?php
                                    $count++;
                                    endforeach; ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                
                </div>
            </div>


        </div>
    </div>
<?php include_once(__DIR__.'/../../inc/footer.php') ?>