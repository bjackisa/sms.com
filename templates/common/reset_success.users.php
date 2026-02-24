<center>
   <div class="login-box py-5">
      <div class="card card-outline ">
        <div class="card-header bg-success">
          <a href="/account/" class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover">
            <h1 class="mb-0"><img src="/_admin_/templates/default/assets/img/logo.png" alt="Student Management System" class="brand-image"></h1>
          </a>
        </div>
        <div class="card-body login-card-body">
          <p class="login-box-msg text-success">Password Reset Successful!</p>
          
          <div class="alert alert-success" role="alert">
            <h5 class="alert-heading">Your Password Has Been Reset</h5>
            <p class="mb-2"><?php echo htmlspecialchars($_REQUEST['success_message'] ?? 'Your password has been successfully reset.'); ?></p>
            <hr>
            <p class="mb-0">Please save this password in a secure location. You can change it after logging in.</p>
          </div>
          
          <div class="row">
            <div class="col-12">
              <div class="d-grid gap-2">
                <a href="/account/" class="btn btn-primary btn-lg">Login with New Password</a>
              </div>
            </div>
          </div>
          
          <div class="mt-3 text-center">
            <small class="text-muted">
              For security reasons, please change your password after logging in.
            </small>
          </div>
        </div>
      </div>
   </div>
   </center>
