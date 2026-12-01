<div class="login-form">
    <h2>Register To Protal</h2>
    <form action="<?=site_url("/login") ?>" method="post" autofill="off">
    <button type="button" class="popup-close-btn" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
        <div class="row">
           <div class="col-sm mb-2">
                <div class="form-group">
                    <label for="first_name" class="form-label">First Name <span class="reaured">*</span></label>
                    <input type="text" class="form-control" id="first_name"placeholder="Enter Your First Name">
                </div>
           </div>
            <div class="col-sm">
                <div class="form-group">
                    <label for="last_name" class="form-label">Last Name <span class="reaured">*</span></label>
                    <input type="text" class="form-control" id="last_name"placeholder="Enter Your Last Name">
                </div>
            </div>
        </div>
         <div class="row">
           <div class="col-sm mb-2">
                <div class="form-group">
                    <label for="emial" class="form-label">Email Address <span class="reaured">*</span></label>
                    <input type="text" class="form-control" id="email"placeholder="Enter Your Email Address">
                </div>
           </div>
            <div class="col-sm">
                <div class="form-group">
                    <label for="cot_reg_number" class="form-label">Registration Number <span class="reaured">*</span></label>
                    <input type="text" class="form-control" id="cot_reg_number" placeholder="RP/24/ETB11.1/1/****">
                </div>
            </div>
        </div>
        <div class="row">
           <div class="col-sm mb-2">
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="text" class="form-control" id="password" placeholder="Enter Your Password">
                </div>
           </div>
            <div class="col-sm">
                <div class="form-group">
                    <label for="re_password" class="form-label">Re-Enter Password</label>
                    <input type="text" class="form-control" id="re_password" placeholder="Type Your Password Again">
                </div>
            </div>
        </div>
       
         <div class="row">
           <div class="col-sm mb-2">
                <div class="form-group">
                    <label for="user_type" class="form-label">Who are you ? <span class="reaured">*</span></label>
                    <select class="form-select" id="user_type">
                        <option value="" disabled selected>Select User Type</option>
                        <option value="student">Student</option>
                        <option value="lecturer">Lecturer</option>
                    </select>
                </div>
           </div>
            <div class="col-sm">
                <div class="form-group">
                   <label for="user_type" class="form-label">Select Your Course <span class="reaured">*</span></label>
                    <select class="form-select" id="user_type">
                        <option value="" disabled selected>Select Course</option>
                        <option value="it">Information Technology</option>
                        <option value="cs">Computer Science</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="forget-text mt-3 mb-3">Do you have account already in here ? <a href="#"  data-bs-toggle="modal" data-bs-target="#loginModal">Login Now</a></div>

        <button type="submit" class="btn btn-primary w-100">Create Account</button>

    </form>
</div>