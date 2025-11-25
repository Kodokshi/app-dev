@extends('layouts.sk_layout')

@section('title', 'SK My Projects')
@section('page-title', 'My Projects')

@section('additional-styles')
    /* ---------- Desktop Table ---------- */
    .desktop-table { display: block; }

    /* ---------- Mobile Cards ---------- */
    .mobile-project-list { display: none; }

    @media (max-width:768px){
      /* Hide desktop table */
      .desktop-table { display: none !important; }

      /* Show mobile collapsible cards */
      .mobile-project-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
      }

      /* Mobile Card Styles */
      .mobile-project-card {
        background:#fff;
        border-radius:1rem;
        box-shadow:0 2px 8px rgba(0,0,0,.08);
        overflow:hidden;
        transition:all .3s ease;
      }

      .mobile-project-title{
        padding:1rem 1.25rem;
        font-weight:600;
        font-size:1.05rem;
        color:#1f2937;
        cursor:pointer;
        display:flex;
        justify-content:space-between;
        align-items:center;
        user-select:none;
      }

      /* Arrow Icon for toggle */
      .mobile-project-title::after{
        content:"\f282";
        font-family:"bootstrap-icons";
        font-weight:900;
        transition:transform .3s ease;
      }
      .mobile-project-card.active .mobile-project-title::after{
        transform:rotate(180deg);
      }

      /* Collapsible content */
      .mobile-project-details {
        padding: 0 1.25rem;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease, padding 0.4s ease;
        font-size: 0.95rem;
        color: #4b5563;
      }
      .mobile-project-card.active .mobile-project-details {
        max-height: 500px;
        padding: 0.75rem 1.25rem 1.25rem;
      }

      /* Detail rows */
      .detail-row{
        display:flex;
        justify-content:space-between;
        padding:.35rem 0;
        border-bottom:1px dashed #e5e7eb;
      }
      .detail-row:last-child{ border-bottom:none; }
      .detail-label{ font-weight:600; color:#374151; }
      .detail-value{ text-align:right; flex:1; margin-left:1rem; }

      /* Badge size */
      .badge{ font-size:.8rem; }

      /* Mobile action buttons */
      .mobile-actions{
        display:flex;
        gap:.5rem;
        margin-top:.75rem;
        justify-content:flex-end;
      }
      .mobile-actions .btn{ padding:.35rem .6rem; font-size:.85rem; }
    }
@endsection

@section('content')
<!-- Page Header + New Project Button -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
  <h3 class="fw-bold mb-0">My Projects</h3>
  <a href="{{ url('sk_pages/sk_createProject') }}" class="btn btn-primary d-flex align-items-center gap-2">
    <i class="bi bi-plus-circle"></i> New Project
  </a>
</div>

<!-- ======================= DESKTOP TABLE ======================= -->
<div class="card shadow-sm border-0 rounded-4 desktop-table">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Project Title</th>
            <th>Category</th>
            <th>Status</th>
            <th>Progress</th>
            <th>Budget</th>
            <th>Submitted To</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- Project Rows -->
          <tr>
            <td>Barangay Clean-Up Drive</td>
            <td>Environmental</td>
            <td><span class="badge bg-success">Approved</span></td>
            <td>75%</td>
            <td>₱10,000</td>
            <td>LYDO Nabua</td>
            <td>
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-success"><i class="bi bi-pencil-square"></i></button>
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
          <tr>
            <td>Youth Leadership Workshop</td>
            <td>Education</td>
            <td><span class="badge bg-warning text-dark">Pending Review</span></td>
            <td>—</td>
            <td>₱8,000</td>
            <td>LYDO Nabua</td>
            <td>
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-success"><i class="bi bi-pencil-square"></i></button>
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
          <tr>
            <td>Sports Development Training</td>
            <td>Sports</td>
            <td><span class="badge bg-primary">Completed</span></td>
            <td>100%</td>
            <td>₱15,000</td>
            <td>LYDO Nabua</td>
            <td>
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-secondary" disabled><i class="bi bi-pencil-square"></i></button>
              <button class="btn btn-sm btn-outline-secondary" disabled><i class="bi bi-trash"></i></button>
            </td>
          </tr>
          <tr>
            <td>Tree Planting Program</td>
            <td>Environmental</td>
            <td><span class="badge bg-success">Ongoing</span></td>
            <td>60%</td>
            <td>₱12,500</td>
            <td>LYDO Nabua</td>
            <td>
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-success"><i class="bi bi-pencil-square"></i></button>
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ======================= MOBILE COLLAPSIBLE CARDS ======================= -->
<button class="btn btn-primary-custom show-all-btn d-md-none mb-3">Show All</button>

<div class="mobile-project-list">
  <!-- Project 1 -->
  <div class="mobile-project-card">
    <div class="mobile-project-title">Barangay Clean-Up Drive</div>
    <div class="mobile-project-details">
      <div class="detail-row"><span class="detail-label">Category:</span><span class="detail-value">Environmental</span></div>
      <div class="detail-row"><span class="detail-label">Status:</span><span class="detail-value"><span class="badge bg-success">Approved</span></span></div>
      <div class="detail-row"><span class="detail-label">Progress:</span><span class="detail-value">75%</span></div>
      <div class="detail-row"><span class="detail-label">Budget:</span><span class="detail-value">₱10,000</span></div>
      <div class="detail-row"><span class="detail-label">Submitted to:</span><span class="detail-value">LYDO Nabua</span></div>
      <div class="mobile-actions">
        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
        <button class="btn btn-sm btn-outline-success"><i class="bi bi-pencil-square"></i></button>
        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
      </div>
    </div>
  </div>

  <!-- Project 2 -->
  <div class="mobile-project-card">
    <div class="mobile-project-title">Youth Leadership Workshop</div>
    <div class="mobile-project-details">
      <div class="detail-row"><span class="detail-label">Category:</span><span class="detail-value">Education</span></div>
      <div class="detail-row"><span class="detail-label">Status:</span><span class="detail-value"><span class="badge bg-warning text-dark">Pending Review</span></span></div>
      <div class="detail-row"><span class="detail-label">Progress:</span><span class="detail-value">—</span></div>
      <div class="detail-row"><span class="detail-label">Budget:</span><span class="detail-value">₱8,000</span></div>
      <div class="detail-row"><span class="detail-label">Submitted to:</span><span class="detail-value">LYDO Nabua</span></div>
      <div class="mobile-actions">
        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
        <button class="btn btn-sm btn-outline-success"><i class="bi bi-pencil-square"></i></button>
        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
      </div>
    </div>
  </div>

  <!-- Project 3 -->
  <div class="mobile-project-card">
    <div class="mobile-project-title">Sports Development Training</div>
    <div class="mobile-project-details">
      <div class="detail-row"><span class="detail-label">Category:</span><span class="detail-value">Sports</span></div>
      <div class="detail-row"><span class="detail-label">Status:</span><span class="detail-value"><span class="badge bg-primary">Completed</span></span></div>
      <div class="detail-row"><span class="detail-label">Progress:</span><span class="detail-value">100%</span></div>
      <div class="detail-row"><span class="detail-label">Budget:</span><span class="detail-value">₱15,000</span></div>
      <div class="detail-row"><span class="detail-label">Submitted to:</span><span class="detail-value">LYDO Nabua</span></div>
      <div class="mobile-actions">
        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
        <button class="btn btn-sm btn-outline-secondary" disabled><i class="bi bi-pencil-square"></i></button>
        <button class="btn btn-sm btn-outline-secondary" disabled><i class="bi bi-trash"></i></button>
      </div>
    </div>
  </div>

  <!-- Project 4 -->
  <div class="mobile-project-card">
    <div class="mobile-project-title">Tree Planting Program</div>
    <div class="mobile-project-details">
      <div class="detail-row"><span class="detail-label">Category:</span><span class="detail-value">Environmental</span></div>
      <div class="detail-row"><span class="detail-label">Status:</span><span class="detail-value"><span class="badge bg-success">Ongoing</span></span></div>
      <div class="detail-row"><span class="detail-label">Progress:</span><span class="detail-value">60%</span></div>
      <div class="detail-row"><span class="detail-label">Budget:</span><span class="detail-value">₱12,500</span></div>
      <div class="detail-row"><span class="detail-label">Submitted to:</span><span class="detail-value">LYDO Nabua</span></div>
      <div class="mobile-actions">
        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
        <button class="btn btn-sm btn-outline-success"><i class="bi bi-pencil-square"></i></button>
        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
      </div>
    </div>
  </div>
</div>

<!-- ======================= INFO NOTE ======================= -->
<div class="alert alert-info mt-4 mb-0 rounded-4">
  <i class="bi bi-info-circle me-2"></i>
  <strong>Note:</strong> You can only edit or delete projects that are not yet approved by the LYDO.
</div>
@endsection

@push('scripts')
<script>
  // Mobile: Expand/collapse individual cards
  document.querySelectorAll('.mobile-project-title').forEach(title => {
    title.addEventListener('click', () => {
      title.parentElement.classList.toggle('active');
    });
  });

  // Show All / Hide All button for mobile
  const showAllBtn = document.querySelector('.show-all-btn');
  showAllBtn?.addEventListener('click', () => {
    const allCards = document.querySelectorAll('.mobile-project-card');
    const anyClosed = [...allCards].some(c => !c.classList.contains('active'));
    allCards.forEach(c => c.classList.toggle('active', anyClosed));
    showAllBtn.textContent = anyClosed ? "Hide All" : "Show All";
  });
</script>
@endpush