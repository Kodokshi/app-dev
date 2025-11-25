@extends('layouts.sk_layout')

@section('title', 'SK Profile')
@section('page-title', 'Profile')

@section('additional-styles')
    /* ---------- Profile Card ---------- */
    .profile-card {
      width: 100%;
      max-width: 800px;
      border-radius: 1rem;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .profile-avatar {
      width: 8rem;
      height: 8rem;
      object-fit: cover;
      border: 4px solid #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .camera-label {
      cursor: pointer;
      background-color: var(--bs-primary);
      color: white;
      padding: 0.5rem;
      border-radius: 50%;
      bottom: 0;
      right: 0;
      transform: translate(30%, 30%);
      position: absolute;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s;
    }
    .camera-label:hover { background-color: var(--bs-primary-dark); }

    /* ---------- Desktop Profile Fields ---------- */
    .desktop-field { display: flex; flex-direction: column; gap: 0.25rem; }
    .desktop-field label { font-weight: 700; color: #6b7280; font-size: 0.9rem; }
    .desktop-field p, .desktop-field input { margin: 0; font-size: 0.95rem; }

    /* ---------- Mobile Profile Fields ---------- */
    .mobile-field {
      display: flex; justify-content: space-between; align-items: center;
      padding: 0.75rem 0; border-bottom: 1px solid #e5e7eb; font-size: 0.95rem;
    }
    .mobile-field:last-child { border-bottom: none; }
    .mobile-label { font-weight: 700; color: #1f2937; min-width: 130px; }
    .mobile-value { color: #374151; text-align: right; flex: 1; }
    .mobile-input { width: 100%; font-size: 0.95rem; }
@endsection

@section('content')
<!-- ======================= PROFILE CARD ======================= -->
<div class="d-flex justify-content-center align-items-start">
  <div class="card profile-card">
    <div class="card-body p-4 p-md-5">

      <!-- Avatar & Name -->
      <div class="d-flex flex-column flex-md-row align-items-center gap-4 mb-4 text-center text-md-start">
        <div class="position-relative">
          <img id="avatarPreview" src="{{ asset('images/default-avatar.png') }}" alt="Avatar" class="rounded-circle profile-avatar" />
          <label for="avatarUpload" class="camera-label"><i class="bi bi-camera fs-5"></i></label>
          <input type="file" id="avatarUpload" accept="image/*" class="d-none" />
        </div>
        <div class="flex-grow-1">
          <h3 class="fw-bold mb-1" id="headerName">Jheter Parpan</h3>
          <p class="text-muted mb-2">SK Chairperson</p>
          <button id="editProfileBtn" class="btn btn-primary-custom btn-sm">Edit Profile</button>
        </div>
      </div>

      <!-- Desktop Profile Fields -->
      <div id="desktopFields" class="row g-4 d-none d-md-flex flex-wrap">
        <div class="col-md-6">
          <div class="desktop-field">
            <label>Full Name</label>
            <p id="nameDisplay" class="fw-semibold mb-0">Jheter T. Parpan</p>
            <input type="text" id="nameInput" value="Jheter T. Parpan" class="form-control d-none" />
          </div>
        </div>
        <div class="col-md-6">
          <div class="desktop-field">
            <label>Email Address</label>
            <p id="emailDisplay" class="fw-semibold mb-0">jheter.parpan@sk.gov.ph</p>
            <input type="email" id="emailInput" value="jheter.parpan@sk.gov.ph" class="form-control d-none" />
          </div>
        </div>
        <div class="col-md-6">
          <div class="desktop-field">
            <label>Barangay</label>
            <p id="barangayDisplay" class="fw-semibold mb-0">Brgy. Sta Elena</p>
            <input type="text" id="barangayInput" value="Brgy. Sta Elena" class="form-control d-none" />
          </div>
        </div>
        <div class="col-md-6">
          <div class="desktop-field">
            <label>Municipality</label>
            <p id="municipalityDisplay" class="fw-semibold mb-0">Nabua</p>
            <input type="text" id="municipalityInput" value="Nabua" class="form-control d-none" />
          </div>
        </div>
        <div class="col-md-6">
          <div class="desktop-field">
            <label>Role</label>
            <p class="fw-semibold mb-0">Chairperson</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="desktop-field">
            <label>Account Created</label>
            <p class="fw-semibold mb-0">March 15, 2025</p>
          </div>
        </div>
      </div>

      <!-- Mobile Profile Fields -->
      <div id="mobileFields" class="d-md-none">
        <div class="mobile-field">
          <span class="mobile-label">Full Name</span>
          <span class="mobile-value" id="nameDisplayMobile">Jheter T. Parpan</span>
          <input type="text" id="nameInputMobile" value="Jheter T. Parpan" class="form-control d-none mobile-input" />
        </div>
        <div class="mobile-field">
          <span class="mobile-label">Email</span>
          <span class="mobile-value" id="emailDisplayMobile">jheter.parpan@sk.gov.ph</span>
          <input type="email" id="emailInputMobile" value="jheter.parpan@sk.gov.ph" class="form-control d-none mobile-input" />
        </div>
        <div class="mobile-field">
          <span class="mobile-label">Barangay</span>
          <span class="mobile-value" id="barangayDisplayMobile">Brgy. Sta Elena</span>
          <input type="text" id="barangayInputMobile" value="Brgy. Sta Elena" class="form-control d-none mobile-input" />
        </div>
        <div class="mobile-field">
          <span class="mobile-label">Municipality</span>
          <span class="mobile-value" id="municipalityDisplayMobile">Nabua</span>
          <input type="text" id="municipalityInputMobile" value="Nabua" class="form-control d-none mobile-input" />
        </div>
        <div class="mobile-field">
          <span class="mobile-label">Role</span>
          <span class="mobile-value">Chairperson</span>
        </div>
        <div class="mobile-field">
          <span class="mobile-label">Account Created</span>
          <span class="mobile-value">March 15, 2025</span>
        </div>
      </div>

      <!-- Action Buttons (Edit Mode) -->
      <div id="editActions" class="d-flex gap-2 mt-3 d-none">
        <button id="saveProfile" class="btn btn-primary-custom btn-sm">Save Changes</button>
        <button id="cancelEdit" class="btn btn-outline-primary btn-sm">Cancel</button>
      </div>

      <!-- Change Password -->
      <div class="mt-4 border-top pt-3">
        <button id="changePasswordBtn" class="btn btn-primary-custom btn-sm w-100">Change Password</button>
      </div>

      <!-- Password Modal -->
      <div class="modal fade" id="passwordModal" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Change Password</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password" id="currentPass" class="form-control" />
              </div>
              <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" id="newPass" class="form-control" />
              </div>
              <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" id="confirmPass" class="form-control" />
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" id="savePassword" class="btn btn-primary">Update Password</button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // ---------- Profile Edit Functionality ----------
  const fields = ["name", "email", "barangay", "municipality"];
  const editBtn = document.getElementById("editProfileBtn");
  const saveBtn = document.getElementById("saveProfile");
  const cancelBtn = document.getElementById("cancelEdit");
  const editActions = document.getElementById("editActions");

  function toggleEditMode(show) {
    fields.forEach(f => {
      document.getElementById(f+"Display").classList.toggle("d-none", show);
      document.getElementById(f+"Input").classList.toggle("d-none", !show);
      // Mobile
      document.getElementById(f+"DisplayMobile").classList.toggle("d-none", show);
      document.getElementById(f+"InputMobile").classList.toggle("d-none", !show);
    });
    editActions.classList.toggle("d-none", !show);
    editBtn.classList.toggle("d-none", show);
  }

  editBtn.addEventListener("click", () => toggleEditMode(true));
  cancelBtn.addEventListener("click", () => toggleEditMode(false));
  saveBtn.addEventListener("click", () => {
    fields.forEach(f => {
      const input = document.getElementById(f+"Input");
      const display = document.getElementById(f+"Display");
      display.textContent = input.value;
      const inputMobile = document.getElementById(f+"InputMobile");
      const displayMobile = document.getElementById(f+"DisplayMobile");
      displayMobile.textContent = inputMobile.value;
    });
    toggleEditMode(false);
    document.getElementById("headerName").textContent = document.getElementById("nameInput").value;
    alert("Profile updated successfully!");
  });

  // ---------- Avatar Preview ----------
  document.getElementById("avatarUpload").addEventListener("change", (e) => {
    const file = e.target.files[0];
    if(file) {
      const reader = new FileReader();
      reader.onload = ev => document.getElementById("avatarPreview").src = ev.target.result;
      reader.readAsDataURL(file);
    }
  });

  // ---------- Change Password ----------
  const passModal = new bootstrap.Modal(document.getElementById("passwordModal"));
  document.getElementById("changePasswordBtn").addEventListener("click", () => passModal.show());
  document.getElementById("savePassword").addEventListener("click", () => {
    const current = document.getElementById("currentPass").value;
    const newP = document.getElementById("newPass").value;
    const confirm = document.getElementById("confirmPass").value;
    if(!current || !newP || !confirm){ alert("Please fill all fields."); return; }
    if(newP !== confirm){ alert("Passwords do not match."); return; }
    if(newP.length < 6){ alert("Password must be at least 6 characters."); return; }
    alert("Password changed successfully!");
    passModal.hide();
    document.getElementById("currentPass").value = "";
    document.getElementById("newPass").value = "";
    document.getElementById("confirmPass").value = "";
  });
</script>
@endpush