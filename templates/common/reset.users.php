<center>
   <div class="login-box py-5">
      <div class="card card-outline ">
        <div class="card-header bg-primary">
          <a href="/account/" class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover">
            <h1 class="mb-0"><img src="/_admin_/templates/default/assets/img/logo.png" alt="Student Management System" class="brand-image"></h1>
          </a>
        </div>
        <div class="card-body login-card-body">
          <p class="login-box-msg">Reset Password</p>
          <p class="mb-3">Enter your username to reset your password. A new password will be generated for you.</p>
          
          <form action="/account/?a=reset" method="POST">
            <div class="input-group mb-3">
              <div class="form-floating">
                <input id="resetUsername" type="text" name="username" class="form-control" value="" placeholder="" required />
                <label for="resetUsername">Username</label>
              </div>
              <div class="input-group-text">
                <span class="bi bi-person"></span>
              </div>
            </div>
            
            <div class="row">
              <div class="col-6">
                <div class="d-grid gap-2">
                  <a href="/account/" class="btn btn-secondary">Back to Login</a>
                </div>
              </div>
              <div class="col-6">
                <div class="d-grid gap-2">
                  <input type="submit" name="submit" value="Reset Password" class="btn btn-primary">
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
   </div>
   </center>
