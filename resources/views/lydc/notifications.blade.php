@extends('layouts.lydc_layout')

@section('title', 'LYDC Notifications')
@section('page-title', 'Notifications')

@section('additional-styles')
<style>
  /* Container for the cards */
  .notif-container {
    max-width: 800px;
    margin: 0 auto;
  }

  /* Base Card Style */
  .notif-card {
    background: #ffffff; /* Always white for better contrast */
    border: none;
    border-left: 5px solid #ccc; /* Default color */
    padding: 1.25rem;
    border-radius: 0.5rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    margin-bottom: 1rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    animation: slideIn 0.3s ease-out;
  }

  /* Hover Effect */
  .notif-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
  }

  /* Color Variants */
  .notif-info { border-left-color: #3b82f6; }
  .notif-success { border-left-color: #10b981; }
  .notif-warning { border-left-color: #f59e0b; }
  .notif-danger { border-left-color: #ef4444; }

  /* Icon Colors */
  .icon-info { color: #3b82f6; }
  .icon-success { color: #10b981; }
  .icon-warning { color: #f59e0b; }
  .icon-danger { color: #ef4444; }

  /* Animation */
  @keyframes slideIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
@endsection

@section('content')
<div class="container-fluid p-0 notif-container">
  
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h5 class="fw-bold text-dark mb-0">Recent Updates</h5>
      <p class="text-secondary small mb-0">Stay updated with the latest LYDC activities.</p>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-white border shadow-sm btn-sm text-secondary" id="markAllRead">
        <i class="bi bi-check2-all"></i> Mark all read
      </button>
      <button class="btn btn-primary-custom btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#notifModal">
        <i class="bi bi-send-fill me-1"></i> Send
      </button>
    </div>
  </div>

  <div id="notifList">
    
    <div class="notif-card notif-info">
      <div class="d-flex align-items-start">
        <div class="fs-4 me-3 icon-info"><i class="bi bi-info-circle-fill"></i></div>
        <div class="flex-grow-1">
          <div class="d-flex justify-content-between align-items-start mb-1">
            <h6 class="fw-bold mb-0 text-dark">System Update</h6>
            <small class="text-muted" style="font-size: 0.75rem;">10 mins ago</small>
          </div>
          <p class="text-secondary mb-0 small">The evaluation criteria has been updated for the year 2025.</p>
        </div>
      </div>
    </div>

    <div class="notif-card notif-success">
      <div class="d-flex align-items-start">
        <div class="fs-4 me-3 icon-success"><i class="bi bi-check-circle-fill"></i></div>
        <div class="flex-grow-1">
          <div class="d-flex justify-content-between align-items-start mb-1">
            <h6 class="fw-bold mb-0 text-dark">Evaluation Completed</h6>
            <small class="text-muted" style="font-size: 0.75rem;">2 hours ago</small>
          </div>
          <p class="text-secondary mb-0 small">Project <strong>“Clean-up Drive”</strong> was successfully rated <span class="fw-bold text-success">4.2 / 5</span>.</p>
        </div>
      </div>
    </div>

    <div class="notif-card notif-warning">
      <div class="d-flex align-items-start">
        <div class="fs-4 me-3 icon-warning"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div class="flex-grow-1">
          <div class="d-flex justify-content-between align-items-start mb-1">
            <h6 class="fw-bold mb-0 text-dark">Pending Action</h6>
            <small class="text-muted" style="font-size: 0.75rem;">1 day ago</small>
          </div>
          <p class="text-secondary mb-0 small">3 new project proposals from Brgy. San Isidro require your immediate attention.</p>
        </div>
      </div>
    </div>

  </div>
</div>

<div class="modal fade" id="notifModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-bell-fill me-2"></i>Send Notification</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label fw-medium small text-secondary">Title</label>
          <input type="text" id="notifTitle" class="form-control" placeholder="e.g., Meeting Reminder">
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium small text-secondary">Notification Type</label>
          <select id="notifType" class="form-select">
            <option value="info">Info (Blue)</option>
            <option value="success">Success (Green)</option>
            <option value="warning">Warning (Yellow)</option>
            <option value="danger">Urgent (Red)</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium small text-secondary">Message</label>
          <textarea id="notifMessage" class="form-control" rows="3" placeholder="Enter message here..."></textarea>
        </div>
      </div>
      <div class="modal-footer bg-light border-0">
        <button type="button" class="btn btn-light text-secondary fw-medium" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="submitNotif" class="btn btn-primary-custom px-4">Send</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Elements
  const notifList = document.getElementById("notifList");
  const notifTitle = document.getElementById("notifTitle");
  const notifType = document.getElementById("notifType");
  const notifMessage = document.getElementById("notifMessage");
  const submitNotif = document.getElementById("submitNotif");

  // Icon Mapping
  const icons = {
    info: 'bi-info-circle-fill',
    success: 'bi-check-circle-fill',
    warning: 'bi-exclamation-triangle-fill',
    danger: 'bi-x-octagon-fill'
  };

  submitNotif.addEventListener("click", () => {
    const title = notifTitle.value.trim();
    const message = notifMessage.value.trim();
    const type = notifType.value; // info, success, warning, danger

    if (!title || !message) {
      alert("Please fill out both title and message.");
      return;
    }

    // Create the new notification card using the same design
    const div = document.createElement("div");
    div.className = `notif-card notif-${type}`;
    div.innerHTML = `
      <div class="d-flex align-items-start">
        <div class="fs-4 me-3 icon-${type}"><i class="bi ${icons[type]}"></i></div>
        <div class="flex-grow-1">
          <div class="d-flex justify-content-between align-items-start mb-1">
            <h6 class="fw-bold mb-0 text-dark">${title}</h6>
            <small class="text-muted" style="font-size: 0.75rem;">Just now</small>
          </div>
          <p class="text-secondary mb-0 small">${message}</p>
        </div>
      </div>
    `;
    
    // Add to top of list
    notifList.prepend(div);

    // Reset Form
    notifTitle.value = "";
    notifMessage.value = "";
    notifType.value = "info";

    // Close Modal
    const modal = bootstrap.Modal.getInstance(document.getElementById("notifModal"));
    modal.hide();
  });
</script>
@endpush