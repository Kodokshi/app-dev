<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Authentication Pages (Bootstrap)</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f3f4f6;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }
    .gradient-panel {
      background: linear-gradient(to top right, #2d4cc8, #1a3a9e);
      color: #fff;
    }
    .btn-gradient {
      background: linear-gradient(to top right, #2d4cc8, #1a3a9e);
      border: none;
      transition: transform 0.2s ease;
    }
    .btn-gradient:hover {
      transform: translateY(-2px);
    }
    .panel-logo img {
      max-width: 100%;
      height: auto;
    }
    .form-icon {
      position: absolute;
      top: 50%;
      left: 0.75rem;
      transform: translateY(-50%);
      opacity: 0.6;
    }
    .position-relative input,
    .position-relative select {
      padding-left: 2.5rem;
    }
  </style>
</head>
<body>
  <div class="container">

    <!-- ====================== SIGN IN ====================== -->
    <div id="signInCard"
         class="d-flex flex-column flex-md-row bg-white rounded-4 shadow-lg overflow-hidden mb-4">
      
      <!-- Welcome Panel -->
      <div class="flex-fill gradient-panel d-flex flex-column align-items-center justify-content-center p-5 order-first order-md-last">
        <h1 class="fw-bold fs-2 mb-4 text-center">WELCOME</h1>
        <div class="rounded-circle overflow-hidden mb-4" style="width:110px;height:110px;">
          <img src="{{ asset('images/skLogo.png') }}" alt="Logo" class="img-fluid h-100 w-100 object-fit-cover" />
        </div>
        <p class="small text-center">
          Don't have an account?
          <a href="#" id="signUpLink" class="text-info text-decoration-none fw-semibold">Sign Up</a>
        </p>
      </div>

      <!-- Form Panel -->
      <div class="flex-fill p-4 p-md-5 order-last order-md-first">
        <h2 class="fw-semibold mb-3 fs-3">Sign In</h2>
        <p class="text-muted mb-4 small">Enter Details Below</p>
        <form action="lydc_pages/lydc_dashboard.html" method="get" class="d-flex flex-column gap-3">
          <div class="position-relative">
            <span class="form-icon">✉</span>
            <input type="email" class="form-control bg-light border-0 rounded-3" placeholder="Email" required />
          </div>
          <div class="position-relative">
            <span class="form-icon">🔒</span>
            <input type="password" class="form-control bg-light border-0 rounded-3" placeholder="Password" required />
          </div>
          <div class="d-flex justify-content-between align-items-center small">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="rememberMe" />
              <label class="form-check-label text-muted" for="rememberMe">Remember me</label>
            </div>
            <a href="sk_pages/sk_dashboard.html" class="text-danger fw-semibold text-decoration-none">Forgot Password?</a>

            
            <!---TANGALON NALANG ADI-->
             <a href="lydo_pages/lydo_dashboard.html" class="text-danger fw-semibold text-decoration-none">Forgot TUBOL?</a>



          </div>
          <button type="submit" class="btn btn-gradient text-white rounded-3 fw-semibold py-2">Sign In</button>
        </form>
      </div>
    </div>

    <!-- ====================== SIGN UP ====================== -->
    <div id="signUpCard"
         class="d-none d-flex flex-column flex-md-row bg-white rounded-4 shadow-lg overflow-hidden">

      <!-- Welcome Panel -->
      <div class="flex-fill gradient-panel d-flex flex-column align-items-center justify-content-center p-5 order-first order-md-first">
        <h1 class="fw-bold fs-2 mb-4 text-center">WELCOME</h1>
        <div class="rounded-circle overflow-hidden mb-4" style="width:110px;height:110px;">
          <img src="{{ asset('images/skLogo.png') }}" alt="Logo" class="img-fluid h-100 w-100 object-fit-cover" />
        </div>
        <p class="small text-center">
          Already have an account?
          <a href="#" id="loginLink" class="text-info text-decoration-none fw-semibold">Login</a>
        </p>
      </div>

      <!-- Form Panel -->
      <div class="flex-fill p-4 p-md-5 order-last order-md-last">
        <h2 class="fw-semibold mb-3 fs-3">Create Account</h2>
        <p class="text-muted mb-4 small">Enter Details Below</p>
        <form class="d-flex flex-column gap-3">
          <div class="position-relative">
            <span class="form-icon">👤</span>
            <select class="form-select bg-light border-0 rounded-3" required>
              <option value="">Select User Type</option>
              <option value="Sk">SK</option>
              <option value="LYDO">LYDO</option>
              <option value="LYDC">LYDC</option>
            </select>
          </div>
          <div class="position-relative">
            <span class="form-icon">🏛</span>
            <select class="form-select bg-light border-0 rounded-3" required>
              <option value="">Province/Municipality</option>
              <option value="metro-manila">Nabua</option>
              <option value="cebu">Bato</option>
              <option value="davao">Iriga</option>
            </select>
          </div>

          <div class="row g-2">
            <div class="col-sm-5 position-relative">
              <span class="form-icon">📝</span>
              <input type="text" class="form-control bg-light border-0 rounded-3 ps-5" placeholder="First Name" required />
            </div>
            <div class="col-sm-2 position-relative">
              <span class="form-icon">🔤</span>
              <input type="text" class="form-control bg-light border-0 rounded-3 text-center text-uppercase ps-4" maxlength="1" placeholder="M.I." />
            </div>
            <div class="col-sm-5 position-relative">
              <span class="form-icon">📝</span>
              <input type="text" class="form-control bg-light border-0 rounded-3 ps-5" placeholder="Surname" required />
            </div>
          </div>

          <div class="position-relative">
            <span class="form-icon">🏠</span>
            <input type="text" class="form-control bg-light border-0 rounded-3" placeholder="Barangay" required />
          </div>
          <div class="position-relative">
            <span class="form-icon">🔒</span>
            <input type="password" class="form-control bg-light border-0 rounded-3" placeholder="Password" required />
          </div>
          <div class="position-relative">
            <span class="form-icon">🔒</span>
            <input type="password" class="form-control bg-light border-0 rounded-3" placeholder="Confirm Password" required />
          </div>

          <button type="submit" class="btn btn-gradient text-white rounded-3 fw-semibold py-2">Create Account</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.getElementById("signUpLink").addEventListener("click", e => {
      e.preventDefault();
      document.getElementById("signInCard").classList.add("d-none");
      document.getElementById("signUpCard").classList.remove("d-none");
    });
    document.getElementById("loginLink").addEventListener("click", e => {
      e.preventDefault();
      document.getElementById("signUpCard").classList.add("d-none");
      document.getElementById("signInCard").classList.remove("d-none");
    });
  </script>
</body>
</html>