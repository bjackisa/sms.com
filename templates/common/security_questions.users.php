<center>
   <div class="login-box py-5">
      <div class="card card-outline ">
        <div class="card-header bg-primary">
          <a href="/account/" class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover">
            <h1 class="mb-0"><img src="/_admin_/templates/default/assets/img/logo.png" alt="Student Management System" class="brand-image"></h1>
          </a>
        </div>
        <div class="card-body login-card-body">
          <p class="login-box-msg">Security Questions</p>
          <p class="mb-3">Answer the following security questions to verify your identity and reset your password.</p>
          
          <form action="/account/?a=reset" method="POST">
            <div class="mb-3">
              <label for="question1" class="form-label">1. What was your childhood pet's name?</label>
              <input type="text" id="question1" name="security_answers[question1]" class="form-control" required />
            </div>
            
            <div class="mb-3">
              <label for="question2" class="form-label">2. What elementary school did you attend?</label>
              <input type="text" id="question2" name="security_answers[question2]" class="form-control" required />
            </div>
            
            <div class="mb-3">
              <label for="question3" class="form-label">3. What is your mother's maiden name?</label>
              <input type="text" id="question3" name="security_answers[question3]" class="form-control" required />
            </div>
            
            <div class="row">
              <div class="col-6">
                <div class="d-grid gap-2">
                  <a href="/account/?a=reset" class="btn btn-secondary">Back</a>
                </div>
              </div>
              <div class="col-6">
                <div class="d-grid gap-2">
                  <input type="submit" name="submit" value="Verify Answers" class="btn btn-primary">
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
   </div>
   </center>
