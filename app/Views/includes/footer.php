<!-- footer section -->
 <div class="top-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="content-box">
                    <div class="content-title">
                        <h3>About Us</h3>
                    </div>
                <div class="logo-side">
                        <a href="<?php base_url()?>">
                            <img src="<?= base_url("public/assets/img/logo.png") ?>" class="logo" alt="">
                            <div class="text-container">
                                <h2>College Of Technology</h2>
                                <p>Papers Download Portal</p>
                            </div>
                        </a>
                    </div>
                    <div class="content-body">
                        <p>Empowering students through accessible academic resources and past examination archives.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="content-box">
                    <div class="content-title">
                        <h3>Quick links</h3>
                    </div>
                    <div class="content-body">
                        <ul>
                            <li><a href="<?php base_url()?>">Home</a></li>
                            <li><a href="<?= base_url('/about-us')?>">About us</a></li>
                            <li><a href="<?php base_url()?>/notes">Notes</a></li>
                            <li><a href="<?php base_url()?>/help">Help</a></li>
                            <li><a href="<?php base_url()?>/faq">FAQ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="content-box">
                    <div class="content-title">
                        <h3>Important Contacts</h3>
                    </div>
                    <div class="content-body">
                        <ul>
                                <li>
                                    College of Technology - Ratnapura
                                </li>
                                <li>
                                    Phone: <a href="tel:+94452222222"></a> +94 45 222 2222
                                </li>
                                <li>
                                    Email : <a href="mailto:info@dte.gov.lk"> info@dte.gov.lk </a>
                                </li>

                        </ul>
                    </div>
            </div>
        </div>
    </div>
 </div>

</div>
 <footer>
     <div class="footer-container">
         <p>&copy; <?= date('Y') ?> RCOT Papers Download Portal. All rights reserved.</p>
     </div>
 </footer>
 <script>
    const BASE_URL = "<?= base_url() ?>";
</script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" ></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
 <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
 <script src="<?= base_url("public/assets/js/main.js") ?>"></script>
 
<script>
    // user selecting course with change subject semesters dropdown will be changed according to course total semesters using ajax
    $('#course_id').on('change', function() {
        var courseId = $(this).val();
        if (courseId) {
            $.ajax({
                url: '<?= site_url('admin/get-course-semesters/') ?>' + courseId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    // remove disabled part
                    $("#semester").prop("disabled", false);
                    $('#semester').empty().append('<option value="">Select Semester</option>');
                    for (var i = 1; i <= response.total_semesters; i++) {
                        $('#semester').append('<option value="' + i + '">Semester ' + i + '</option>');
                    }
                },
                error: function() {
                    alert('Error fetching semesters for the selected course.');
                }
            });
        } else {
            $('#semester').empty().append('<option value="">Select Semester</option>');
        }
    });

    // get course list
$('.addPapersForm #course').on('change', function() {
    $("#subject").prop("disabled", false);
    var courseId = $(this).val();
    
    if (courseId) {
        $.ajax({
            url: '<?= site_url('admin/get-course-subjects/') ?>' + courseId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                $('#subject').html('<option value="0">Select Subject</option>');

                if (response.subjects && response.subjects.length > 0) {
                    $.each(response.subjects, function(index, subject) {
                        $('#subject').append(
                            '<option value="' + subject.id + '">' +
                            subject.subject_name +
                            '</option>'
                        );
                        $("#courseSemester").val(subject.semester);
                    });
                } else {
                    $('#subject').append(
                        '<option selected>No Subjects Found. </option>'
                    );
                    $("#subject").prop("disabled", true);

                }
            },
            error: function() {
                alert('Error fetching subjects for the selected course.');
            }
        });
    } else {
         $("#subject").prop("disabled", true);
        $('#subject').html('<option value="">Please Select Course</option>');
    }
});

$(document).ready(function () {
    $('#driveLinkPast').on('click', function () {
        navigator.clipboard.readText()
            .then(function (text) {
                $('#drive_url').val(text);
            })
            .catch(function (err) {
                alert('Unable to paste from clipboard.');
                console.error(err);
            });
    });
});
</script>
</body>
</html>
