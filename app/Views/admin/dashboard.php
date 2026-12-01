<?= view('includes/header'); ?>
<?= view('includes/navigation'); ?>

<div class="main-content">
    <div class="container-fluid">
       <div class="row">
            <?= view('admin/inc/sidebar'); ?>
            <div class="content-side col-sm-10">
                <div class="dashboard-overview">
                    <div class="row">
                        <div class="col-sm-4">
                              <div class="overview-card">
                                <div class="card-icon">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>
                                <div class="card-details">
                                    <h2><?= $totalStudentUsers ?></h2>
                                    <h4>Total Student Users</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="overview-card">
                                <div class="card-icon">
                                    <i class="bi bi-person-badge-fill"></i>
                                </div>
                                <div class="card-details">
                                    <h2><?= $totalLecturerUsers ?></h2>
                                    <h4>Total Approved Papers</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="overview-card">
                                <div class="card-icon">
                                    <i class="bi bi-person-workspace"></i>
                                </div>
                                <div class="card-details">
                                    <h2><?= $totalLecturerUsers ?></h2>
                                    <h4>Total Lecturer Users</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       </div>
    </div>
</div>
<?= view('includes/footer'); ?>