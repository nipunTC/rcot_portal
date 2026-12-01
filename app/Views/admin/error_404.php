<?= view('includes/header'); ?>
<?= view('includes/navigation'); ?>

<div class="main-content">
    <div class="container-fluid">
        <div class="row">
            <div class="content-side-404 col-sm-12 text-center">
                <img src="<?= base_url('public/assets/img/404_error.svg') ?>" alt="404 Error" class="error-image">
                <div class="error-message pt-4 pb-4 text-center">
                    <h1>Oops! Page Not Found</h1>
                    <p>The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
                    <a href="<?= base_url('/') ?>" class="btn btn-primary">Go to Homepage</a>
                </div>
            </div>
        </div>
    </div>
</div>



















<?= view('includes/footer'); ?>