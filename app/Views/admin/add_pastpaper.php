<?= view('includes/header'); ?>
<?= view('includes/navigation'); ?>

<div class="main-content">
    <div class="container-fluid">
       <div class="row">
            <?= view('admin/inc/sidebar'); ?>
            <div class="content-side col-sm-10">
                <h3 class="mb-2"><?= isset($title) ? $title: ''  ?></h3>
                <p>This is the page to manage past papers. You can add, edit, or delete past papers from this page.</p>

                <div class="paper-form-box-container ">
                    <div class="description-area">
                        <h5 class="mb-3">Instructions</h5>
                        <p>Before you enter the past question papers into this system, <b>you must upload </b> it to Google Drive and make its URL <b> Everyone Can View. </b></p>
                        <p>මෙහිදී ඔබ පසුගිය ප්‍රශ්ණපත්‍ර මෙම පද්ධතියට ඇතුලත් කිරීමට පෙර ගූගල් ඩ්‍රයිව් උඩුගත කර එහි URL එක <b> Everyone Can View </b> ආකාරයෙන් තිබිය යුතුමය. </p>
                        <p>இந்த அமைப்பில் கடந்த கால வினாத்தாளை உள்ளிடுவதற்கு முன், அதை Google Drive-இல் பதிவேற்றி, அதன் URL-ஐ அனைவரும் பார்க்கக்கூடியதாக மாற்ற வேண்டும்.</p>
                        <div class="guide-video">
                            <a href="https://www.youtube.com/watch?v=Q9n8sXo2l5I" target="_blank" class="site-btn site-btn-sm"><i class="bi bi-youtube"></i> Watch Guide Video</a>
                        </div>
                        <hr class="mb-3">
                        <div class="form-container">
                            <form action="<?= base_url('admin/pastpapers/add') ?>" method="POST" class="addPapersForm">
                                <input type="hidden" name="course_semester" id="courseSemester">
                                <input type="hidden" name="uploader_id" value="<?= session('user_id')?>" >
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label for="course" class="form-label">Select Course  <span class="required">*</span></label>
                                        <select id="course" class="form-select" name="course" aria-label="Default select example">
                                             <option value="" selected>Select Course</option>
                                             <?php foreach($courses as $course): ?>
                                                <option value="<?= $course['id'] ?>"><?= $course['course_name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <label for="subject" class="form-label">Select Subject  <span class="required">*</span></label>
                                        <select class="form-select" id="subject" name="subject"  aria-label="Default select example" disabled> 

                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <label for="exam_type" class="form-label">Select Exam Type  <span class="required">*</span></label>
                                        <select class="form-select" id="exam_type" name="exam_type" > 
                                            <option value="">Select Exam Type</option>
                                            <option value="theory">Theory Paper</option>
                                            <option value="practcal">Practcal Paper</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-sm-4">
                                        <label for="exam_year" class="form-label">Exam Year  <span class="required">*</span></label>
                                        <select class="form-select" id="exam_year" name="exam_year" > 
                                           <?php   $year = date('Y'); ?>
                                           <?php for($i = 2010; $i <= $year; $i++ ) : ?>
                                                <option value=" <?=$i?>" ><?=$i?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                     <div class="col-sm-4">
                                        <label for="exam_type" class="form-label">Exam Month </label>
                                        <select name="exam_month" class="form-select" id="month-select">
                                            <option value="">Select Exam Month</option>
                                            <option value="01">January</option>
                                            <option value="02">February</option>
                                            <option value="03">March</option>
                                            <option value="04">April</option>
                                            <option value="05">May</option>
                                            <option value="06">June</option>
                                            <option value="07">July</option>
                                            <option value="08">August</option>
                                            <option value="09">September</option>
                                            <option value="10">October</option>
                                            <option value="11">November</option>
                                            <option value="12">December</option>
                                        </select>

                                    </div>
                                     <div class="col-sm-4">
                                        <label for="courseTitle" class="form-label">Title </label>
                                        <input type="text" name="courseTitle" class="form-control"  placeholder="Type Title" id="courseTitle">
                                    </div>  
                                </div>                  
                                <div class="row mt-4">
                                    <div class="col-sm-12">
                                        <div class="input-group mb-3">
                                            <label for="drive_url"></label>
                                            <input type="url" name="drive_url" id="drive_url" class="form-control" placeholder="Google Drive URL" aria-label="" aria-describedby="button-addon2">
                                            <button class="btn btn-outline-secondary" type="button" id="driveLinkPast"><i class="bi bi-clipboard"></i> Past</button>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Add Past Paper</button>
                            </form>
                        </dv>
                    </div>
                </div>
            </div>
       </div>
    </div>
</div>
<?php 


// function googleDriveDirectLink($url)
// {
//     preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $url, $matches);

//     if (!empty($matches[1])) {
//         return 'https://drive.google.com/uc?export=download&id=' . $matches[1];
//     }

//     return false;
// }

// $driveUrl = 'https://drive.google.com/file/d/1ovSgJm9U2IO6zGQ9XCUNBxsAGWnEva3_/view?usp=sharing';

// $downloadUrl = googleDriveDirectLink($driveUrl);

// if ($downloadUrl) {
//     echo '<a href="' . $downloadUrl . '">Download File</a>';
// }

?>
<?= view('includes/footer'); ?>