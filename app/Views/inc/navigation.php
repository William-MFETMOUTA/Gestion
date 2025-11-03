<?php $statut = $_SESSION['statut'] ?? null ?>

<?php if($statut === 'Administrateur'): ?>
<!-- Administrateur -->
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
        <!-- Sidebar scroll-->
        <div class="scroll-sidebar" data-simplebar>
            <div class="d-flex mb-4 align-items-center justify-content-between">
                <a href="index.html" class="text-nowrap logo-img ms-0 ms-md-1">
                    <img src="<?= base_url('src/assets/images/logos/dark-logo.svg') ?>" width="180" alt="">
                </a>
                <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                    <i class="ti ti-x fs-8"></i>
                </div>
            </div>
            <!-- Sidebar navigation-->
            <nav class="sidebar-nav">
                <ul id="sidebarnav" class="mb-4 pb-2">
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-5"></i>
                        <span class="hide-menu">Accueil</span>
                    </li>
                    <li class="sidebar-item">
                        <a
                            class="sidebar-link sidebar-link primary-hover-bg"
                            href="<?= base_url('admin') ?>"
                            aria-expanded="false"
                        >
                            <span class="aside-icon p-2 bg-light-primary rounded-3">
                                <i class="ti ti-device-cctv fs-7 text-primary"></i>
                            </span>
                            <span class="hide-menu ms-2 ps-1">Dashboard Admin</span>
                        </a>
                    </li>
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-5"></i>
                        <span class="hide-menu">Sections</span>
                    </li>
                    <li class="sidebar-item">
                        <a
                            class="sidebar-link sidebar-link danger-hover-bg"
                            href="<?= base_url('admin/listUser') ?>"
                            aria-expanded="false"
                        >
                            <span class="aside-icon p-2 bg-light-danger rounded-3">
                                <i class="ti ti-user-cog fs-7 text-danger"></i>
                            </span>
                            <span class="hide-menu ms-2 ps-1">Utilisateurs</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a
                            class="sidebar-link sidebar-link warning-hover-bg"
                            href="<?= base_url('admin/listDeclaration') ?>"
                            aria-expanded="false"
                        >
                            <span class="aside-icon p-2 bg-light-warning rounded-3">
                                <i class="ti ti-file-certificate fs-7 text-warning"></i>
                            </span>
                            <span class="hide-menu ms-2 ps-1">Déclarations</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a
                            class="sidebar-link sidebar-link success-hover-bg"
                            href="<?= base_url('admin/listBorn') ?>"
                            aria-expanded="false"
                        >
                            <span class="aside-icon p-2 bg-light-success rounded-3">
                                <i class="ti ti-baby-carriage fs-7 text-success"></i>
                            </span>
                            <span class="hide-menu ms-2 ps-1">Naissances</span>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- End Sidebar navigation -->
        </div>
        <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
<!-- Administrateur -->
 
<?php elseif($statut === 'Agent de saisie'): ?>

<!-- Agent de saisie -->
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
        <!-- Sidebar scroll-->
        <div class="scroll-sidebar" data-simplebar>
            <div class="d-flex mb-4 align-items-center justify-content-between">
                <a href="index.html" class="text-nowrap logo-img ms-0 ms-md-1">
                    <img src="<?= base_url('src/assets/images/logos/dark-logo.svg') ?>" width="180" alt="">
                </a>
                <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                    <i class="ti ti-x fs-8"></i>
                </div>
            </div>
            <!-- Sidebar navigation-->
            <nav class="sidebar-nav">
                <ul id="sidebarnav" class="mb-4 pb-2">
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-5"></i>
                        <span class="hide-menu">Accueil</span>
                    </li>
                    <li class="sidebar-item">
                        <a
                            class="sidebar-link sidebar-link primary-hover-bg"
                            href="<?= base_url('agent') ?>"
                            aria-expanded="false"
                        >
                            <span class="aside-icon p-2 bg-light-primary rounded-3">
                                <i class="ti ti-fingerprint fs-7 text-primary"></i>
                            </span>
                            <span class="hide-menu ms-2 ps-1">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-5"></i>
                        <span class="hide-menu">Sections</span>
                    </li>
                    <li class="sidebar-item">
                        <a
                            class="sidebar-link sidebar-link warning-hover-bg"
                            href="<?= base_url('agent/listDeclaration') ?>"
                            aria-expanded="false"
                        >
                            <span class="aside-icon p-2 bg-light-warning rounded-3">
                                <i class="ti ti-file-certificate fs-7 text-warning"></i>
                            </span>
                            <span class="hide-menu ms-2 ps-1">Déclarations</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a
                            class="sidebar-link sidebar-link success-hover-bg"
                            href="<?= base_url('agent/listBorn') ?>"
                            aria-expanded="false"
                        >
                            <span class="aside-icon p-2 bg-light-success rounded-3">
                                <i class="ti ti-baby-carriage fs-7 text-success"></i>
                            </span>
                            <span class="hide-menu ms-2 ps-1">Naissances</span>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- End Sidebar navigation -->
        </div>
        <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
<!-- Agent de saisie -->

<?php endif; ?>