<div class="login-form">
    <h2>Login To Protal</h2>
    <form action="<?=site_url("/login") ?>" method="post" autofill="off">
    <button type="button" class="popup-close-btn" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
        <div class="mb-2">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter Your Email">
        </div>
        <div class="mb-2">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Enter Your Password">
        </div>
        <a href="#" class="forget-text">Forget Your Password ?</a>

        <button type="submit" class="btn btn-primary w-100">Sign In</button>

    </form>
</div>