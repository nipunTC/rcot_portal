<?= view('includes/header'); ?>
<?= view('includes/navigation'); ?>

<div class="main-container">
    <div class="home-content">
        <div class="container">
            <div class="welcome-box">
                <h1>Find Past Papers</h1>

                <h2>Your central archive for academic excellence.</h2>

                <p>We've organized years of examination data to help you study smarter. Use the filters below to instantly locate papers by course, semester, and exam type.</p>
               
            </div>
        </div>
    </div>
</div>

<div class="search-form">
    <form id="paperSearchForm">
        <div class="container">
            <div class="row">
                <div class="col-sm-3">
                   <div class="form-item-container">
                        <label for="course">
                            Select Your Course *
                        </label>
                    <select class="form-select"  id="course" name="course">
                        <!-- load courses list -->
                        <option value="" disabled selected>Select Course</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?= $course['id'] ?>"><?= $course['course_name'] ?></option>
                            <?php endforeach; ?>
                    </select>
                   </div>
                </div>
                <div class="col-sm-2">
                   <div class="form-item-container">
                        <label for="semester">
                            Select Semester
                        </label>
                    <select class="form-select" name="semester" id="semester" disabled>
                            <option value="" disabled selected>Select Semester</option>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                            <option value="3">Semester 3</option>
                            <option value="4">Semester 4</option>
                    </select>
                   </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-item-container">
                        <label for="exam_type">
                          Select Exam Type
                        </label>
                        <select class="form-select" name="exam_type" id="exam_type" disabled>
                            <option value="" disabled selected>Select Exam Type</option>
                            <option value="practical">Practical</option>
                            <option value="theory">Theory</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-item-container">
                        <label for="subject">
                            Select Subject *
                        </label>
                        <select class="form-select" name="subject" id="subject" disabled>
                                <option value="" disabled selected>Select Subject</option>
                                <!-- LAN -->
                                <option value="lan">Local Area Network</option>
                                <option value="dbms">Database Management System</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-2">
                   <div class="form-item-container">
                        <label for="year">
                            Select Year *
                        </label>
                    <select class="form-select" name="year" id="year" disabled>
                            <option value="" disabled selected>Select Year</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                            <option value="2021">2021</option>
                    </select>
                   </div>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="seach-results-display">
   <div class="container">
        <div class="search-before-header">
            <img src="<?= base_url("public/assets/img/search_papers.svg") ?>" class="search-paper-image" alt="">
            <h3>Select Your Course to View Papers</h3> 
        </div>                       
        <div id="paperResults">
                <!-- AJAX search results will appear here -->
        </div>
        
   </div>
</div>


<?= view('includes/footer'); ?>

<script>
   $(document).ready(function () {
    // Search form submission ajax with onchange form
    $('#paperSearchForm').on('change', function (e) {

        e.preventDefault();

        var formData = $(this).serialize();

        $('#paperResults').html('<p>Searching papers...</p>');

        $.ajax({
            url: '<?= site_url("search-papers") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',

            success: function (response) {

                console.log(response);

                $('#paperResults').empty();

                if (response.papers && response.papers.length > 0) {
                    $(".search-before-header").fadeOut();

                    $.each(response.papers, function (index, paper) {

                    // Convert Google Drive shared URL to direct download URL
                    function getGoogleDriveDirectLink(url) {

                        if (!url) {
                            return '#';
                        }

                        const match = url.match(/\/file\/d\/([a-zA-Z0-9_-]+)/) ||
                                    url.match(/[?&]id=([a-zA-Z0-9_-]+)/);

                        if (match && match[1]) {
                            return `https://drive.google.com/uc?export=download&id=${match[1]}`;
                        }

                        return url;
                    }


                    // Generate custom PDF filename
                    function getPaperFileName(paper) {

                        return [
                            paper.subject_name,
                            paper.exam_type,
                            paper.year
                        ]
                        .filter(Boolean)
                        .join('_')
                        .replace(/[^a-zA-Z0-9_-]/g, '_') + '.pdf';
                    }


                    // Generate download information
                    let downloadLink = getGoogleDriveDirectLink(paper.drive_link);
                    let fileName = getPaperFileName(paper);
                    let paperHTML = `
                        <div class="paper-item">
                            <div class="document-icon">
                                <img src="<?= base_url("public/assets/img/pdf_icon.svg") ?>"
                                    class="logo" alt="pdf_icon">
                            </div>
                            <div class="paper-title">
                                <h4>${$('<div>').text(paper.subject_name || '').html()} ${$('<div>').text(paper.exam_type || '').html()}  - ${$('<div>').text(paper.year || '').html()}</h4>  
                               
                            </div>
                            
                            <div class="paper-details">
                                <p><b>Course: </b> ${$('<div>').text(paper.course_name || 'N/A').html()}</p> |
                                <p><b>Semester: </b> ${$('<div>').text(paper.semester_name || 'N/A').html()}</p> | 
                                <p><b>Exam Type: </b> ${$('<div>').text(paper.exam_type || 'N/A').html()}</p> 
                            </div>

                            <div class="download-section">

                            <a paper-id="${paper.id}" href="${$('<div>').text(downloadLink).html()}" id="downloadBtn" target="_blank" rel="noopener noreferrer" class="download-paper btn btn-primary">
                               <i class="bi bi-cloud-arrow-down"></i> Download
                            </a>
                            </div>
                        </div>
                    `;

                        $('#paperResults').append(paperHTML).fadeIn();

                    });

                } else {
                    $(".search-before-header").hide();
                    $('#paperResults').html(`
                        <div class="no-results">
                            <div class="before-search">
                                <img src="<?= base_url("public/assets/img/not_found.svg") ?>" class="not-found-img" alt="">
                                <h3>No Past Papers Found !</h3>
                            </div>
                        </div>
                    `);

                }
            },

            error: function (xhr, status, error) {

                console.error('AJAX Error:', xhr.status, error);
                console.error(xhr.responseText);

                $('#paperResults').html(
                    '<p>Something went wrong. Please try again.</p>'
                );

            }
        });

    });
    
    // jear selection will be enabled only after selecting course, semester and subject
    $('#course, #semester, #subject').change(function () {
        var courseId = $("#course").val();
        var semester = $("#semester").val();
        var subjectId = $("#subject").val();
        if (courseId && semester && subjectId) {
            $.ajax({
                url: '<?= site_url('/get-years') ?>/' + courseId + '/' + subjectId,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    if(data.length > 0){
                        $('#year').empty().append('<option value="" disabled selected>Select Year</option>');
                        $.each(data, function (index, value) {
                            $('#year').append('<option value="' + value.year + '">' + value.year + '</option>');
                        });
                        $('#year').prop('disabled', false);
                    } else {
                        $('#year').empty().append('<option value="" disabled selected>Not Available</option>');
                        $('#year').prop('disabled', true).val('');
                    }
                }
            });
        } else {
            $('#year').prop('disabled', true).val('');
        }
    });
    // download hit count ajax update
    $(document).on('click', '#downloadBtn', function (e) {
        var paperId = $(this).attr('paper-id');

        $.ajax({
            url: '<?= site_url('/increment-download-count') ?>/' + paperId,
            type: 'POST',
            success: function (response) {
                console.log('Download count incremented for paper ID:', paperId);
            },
            error: function (xhr, status, error) {
                console.error('Error incrementing download count:', xhr.responseText);
            }
        });
    });

    // Subjects will be loaded based on selected course and semester
    $("#course, #semester").change(function () {
        var courseId = $("#course").val();
        var semester = $("#semester").val();
        if (courseId && semester) {
            $.ajax({
                url: '<?= site_url('/get-subjects') ?>/' + courseId + '/' + semester,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#subject').empty().append('<option value=""  selected>Select Subject</option>');
                    $.each(data, function (index, value) {
                        $('#subject').append('<option value="' + value.id + '">' + value.subject_name + '</option>');
                    });
                    $('#subject').prop('disabled', false);
                    if(data.length === 0){
                        $('#subject').empty().append('<option value="" disabled selected>Not Available</option>');
                        $('#subject').prop('disabled', true);
                    }
                }
            });
        } else {
            $('#subject').empty().append('<option value="" disabled selected>Select Subject</option>').prop('disabled', true);
        }
    });
    //load exam types based on selected course
      $("#semester,#course").change(function () {
        var courseId = $("#course").val();
            if (courseId) {
                $.ajax({
                    url: '<?= site_url('/get-course-exam-types') ?>/' + courseId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#exam_type').empty().append('<option value="" disabled selected>Select Exam Type</option>');
                        $.each(data, function (index, value) {
                            $('#exam_type').append('<option value="' + value.id + '">' + value.type_name + '</option>');
                        });
                        $('#exam_type').prop('disabled', false);
                        if(data.length === 0){
                            $('#exam_type').empty().append('<option value="" disabled selected>Not Available</option>');
                            $('#exam_type').prop('disabled', true);
                        }
                    }
                });
            } else {
                $('#exam_type').empty().append('<option value="" disabled selected>Select Exam Type</option>').prop('disabled', true);
            }
        });                  
    //Select Semester based on selected course
    $('#course').change(function () {
        $("#exam_type").prop('disabled', true).empty().append('<option value="" disabled selected>Select Exam Type</option>');
        var courseId = $(this).val();
        if (courseId) {
            $.ajax({
                url: '<?= site_url('/get-course-semesters') ?>/' + courseId,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#semester').empty().append('<option value="" disabled selected>Select Semester</option>');
                    $.each(data, function (index, value) {
                        // create option elements using total semesters
                        for (var i = 1; i <= value; i++) {
                            $('#semester').append('<option value="' + i + '">Semester ' + i + '</option>');
                        }
                    });
                    $('#semester').prop('disabled', false);
                }
            });
        } else {
            $('#semester').empty().append('<option value="" disabled selected>Select Semester</option>').prop('disabled', true);
        }
    });
                                
   
    });
</script>