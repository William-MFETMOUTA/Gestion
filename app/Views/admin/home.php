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
            <div class="row">
                <div class="col-lg-16 d-flex align-items-strech">
                    <div class="card w-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-10">
                                <div class="">
                                    <h5 class="card-title fw-semibold" style="display: flex; flex-direction: row;"><p><?= esc($statut) ?></p>:<p style="color: cornflowerblue; margin-left: 10px;"><?= esc($fullname) ?></p></h5>
                                </div>
                                </div>
                                <div id="profit"></div>
                            </div>
                        </div>
                    </div>
                
                </div>
            </div>


        </div>
    </div>
<?php include_once(__DIR__.'/../inc/footer.php') ?>
