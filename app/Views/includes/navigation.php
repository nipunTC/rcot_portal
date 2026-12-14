<header>
    <nav class="navigation-bar">
        <div class="navi-conatainer">
           <div class="container container-items">
                <div class="logo-side">
                    <a href="<?php base_url()?>">
                        <img src="<?= base_url("public/assets/img/logo.png") ?>" class="logo" alt="">
                        <div class="text-container">
                            <h2>College Of Technology</h2>
                            <p>Papers Download Portal</p>
                        </div>
                    </a>
                </div>
            <div class="menu-side">
                <ul>
                    <li><a href="<?= base_url('/') ?>">Home</a></li>
                    <li><a href="<?= base_url('/about-us')?>">About us</a></li>
                    <li><a href="<?= base_url('/notes')?>">Notes</a></li>
                    <li><a href="<?= base_url('/help')?>">Help</a></li>
                    <li><a href="<?= base_url('/faq')?>">FAQ</a></li>
                </ul>
            </div>
            <div class="mobile-menu-toggle menu-icon">
                <button class="btn btn-primary" id="mobmenuToggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            
            <?php if (session('isLoggedIn') == 1): ?>
                <div class="user-profile-dropdown">
                    <div class="welcome-text">
                        Welcome, <b><?= session('first_name').' '.session('last_name') ?></b>
                    </div>

                     <button class="dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                       <div class="user-profile-icon">
                            <?= strtoupper(substr(session('first_name'), 0, 1) . substr(session('last_name'), 0, 1)) ?>
                        </div>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                        <li><a class="dropdown-item" href="<?php base_url()?>/user/profile">Profile</a></li>
                        <li><a class="dropdown-item" href="<?php base_url()?>/user/settings">Settings</a></li>
                            <?php if (session('role') == 'admin'): ?>
                                <li><a class="dropdown-item" href="<?php site_url()?>dashboard">Admin Dashboard</a></li>
                            <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= base_url("user/logout")?>">Logout</a></li>
                    </ul>
                </div>
               
            <?php else: ?>
              <div class="buttons-action">
                    <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <i class="bi bi-door-open"></i> Sign In
                    </button>
                    
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#regusterModal">
                    <i class="bi bi-person-add"></i> Sign Up
                    </button>
                </div>
                <!--Login Modal -->
                <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModal" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content modal-content-container">
                            <?= view('includes/login_form'); ?>
                        </div> 
                    </div>
                </div>
                <!--Register Modal -->
                <div class="modal fade" id="regusterModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content modal-content-container">
                              <?= view('includes/signup_form'); ?>
                        </div>
                    </div>  
                </div>

            <?php endif; ?>
           </div>
        </div>
    </nav>
        <div class="mob-menu-cover">
            <div class="mobile-menu" id="mobileMenu">
                <!-- side menu logo-->
                <div class="logo-side">
                    <a href="<?php base_url()?>">
                        <img src="<?= base_url("public/assets/img/logo.png") ?>" class="logo" alt="">
                        <div class="text-container">
                            <h2>College Of Technology</h2>
                            <p>Papers Download Portal</p>
                        </div>
                    </a>
                </div>
                <ul>
                    <li><a href="<?= base_url('/') ?>">Home</a></li>
                    <li><a href="<?= base_url('/about-us')?>">About us</a></li>
                    <li><a href="<?= base_url('/notes')?>">Notes</a></li>
                    <li><a href="<?= base_url('/help')?>">Help</a></li>
                    <li><a href="<?= base_url('/faq')?>">FAQ</a></li>
                </ul>
                <!-- loin and sign up buttons -->
                <div class="buttons-action">
                    <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <i class="bi bi-door-open"></i> Sign In
                    </button>
                    
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#regusterModal">
                    <i class="bi bi-person-add"></i> Sign Up
                    </button>
                </div>
            
            </div>
        </div>
</header>