   <center>
   <div class="login-box py-5">
      <div class="card card-outline ">
        <div class="card-header bg-primary">
          <a href="/account/"class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover">
            <h1 class="mb-0"><img src="/_admin_/templates/default/assets/img/logo.png" alt="Student Management System" class="brand-image"></h1>
          </a>
        </div>
        <div class="card-body login-card-body">
          <p class="login-box-msg">Login</p>
          <form action="/account/" method="POST">
		  <input type="hidden" name="a" value="auth">
            <div class="input-group mb-1">
              <div class="form-floating">
                <input id="loginusername" type="username" name="username" class="form-control" value="" placeholder="" required />
                <label for="loginusername">Username</label>
              </div>
              <div class="input-group-text">
                <span class="bi bi-person"></span>
              </div>
            </div>
            <div class="input-group mb-1">
              <div class="form-floating">
                <input id="loginPassword" type="password" name="password" class="form-control" placeholder="" required />
                <label for="loginPassword">Password</label>
              </div>
              <div class="input-group-text">
                <span class="bi bi-key"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-8 d-inline-flex align-items-center">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="remember" value="90" id="flexCheckDefault" />
                  <label class="form-check-label" for="flexCheckDefault"> Remember Me </label>
                </div>
              </div>
              <div class="col-4">
                <div class="d-grid gap-2">
                  <input  type="submit" name="submit" value="Login" class="btn btn-primary"></input>
                </div>
              </div>
            </div>
          </form>
          <p class="mb-1">
            <a href="/account/?a=reset">I forgot my password</a>
          </p>
          <p class="mb-0">
            <a href="/account/?a=form" class="text-center"> Register a new membership </a>
          </p>
        </div>
        </div>
        </div>
   </center>
