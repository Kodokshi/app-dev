@extends('layouts.sk_layout')

@section('title', 'SK Documents')
@section('page-title', 'Documents')

@section('additional-styles')
    /* ---------------- DESKTOP TABLE ---------------- */
    .desktop-table {
      display: block;
    }

    /* ---------------- MOBILE CARDS ---------------- */
    .mobile-doc-list {
      display: none;
      flex-direction: column;
      gap: 1rem;
    }

    @media (max-width: 768px) {
      .desktop-table {
        display: none !important;
      }

      .mobile-doc-list {
        display: flex;
      }

      .mobile-doc-card {
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
      }

      .mobile-doc-title {
        padding: 1rem 1.25rem;
        font-weight: 600;
        font-size: 1.05rem;
        color: #1f2937;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        user-select: none;
      }

      .mobile-doc-title::after {
        content: "\f282";
        font-family: "bootstrap-icons";
        font-weight: 900;
        transition: transform 0.3s ease;
      }

      .mobile-doc-details {
        display: none;
      }

      .mobile-doc-card.active .mobile-doc-details {
        display: block;
        padding: 0 1.25rem 1.25rem;
        font-size: 0.95rem;
        color: #4b5563;
      }

      .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 0.35rem 0;
        border-bottom: 1px dashed #e5e7eb;
      }

      .detail-row:last-child {
        border-bottom: none;
      }

      .detail-label {
        font-weight: 600;
        color: #374151;
      }

      .detail-value {
        text-align: right;
        flex: 1;
        margin-left: 1rem;
      }

      .mobile-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.75rem;
        justify-content: flex-end;
      }

      .mobile-actions .btn {
        padding: 0.35rem 0.6rem;
        font-size: 0.85rem;
      }

      .mobile-doc-card.active .mobile-doc-title::after {
        transform: rotate(180deg);
      }

      .show-all-btn {
        margin-bottom: 1rem;
        width: 100%;
      }
    }
@endsection

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="h5 fw-bold mb-0">Project Documents Overview</h2>
</div>

<!-- ---------------- DESKTOP TABLE ---------------- -->
<div class="card shadow-sm border-0 rounded-4 desktop-table">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Project Title</th>
            <th>Category</th>
            <th>Status</th>
            <th>Attached Document</th>
            <th>Date Updated</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- Document Rows -->
          <tr>
            <td>Barangay Clean-up Drive</td>
            <td>Environmental</td>
            <td><span class="badge bg-success">Completed</span></td>
            <td>Proposal.pdf</td>
            <td>2025-09-15</td>
            <td>
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-success"><i class="bi bi-download"></i></button>
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i></button>
              <button class="btn btn-sm btn-outline-warning"><i class="bi bi-file-earmark-excel"></i></button>
            </td>
          </tr>
          <tr>
            <td>Youth Leadership Seminar</td>
            <td>Educational</td>
            <td><span class="badge bg-warning text-dark">Ongoing</span></td>
            <td>ActivityPlan.docx</td>
            <td>2025-09-12</td>
            <td>
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-success"><i class="bi bi-download"></i></button>
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i></button>
              <button class="btn btn-sm btn-outline-warning"><i class="bi bi-file-earmark-excel"></i></button>
            </td>
          </tr>
          <tr>
            <td>Tree Planting Program</td>
            <td>Environmental</td>
            <td><span class="badge bg-success">Completed</span></td>
            <td>TreePlan.pdf</td>
            <td>2025-09-10</td>
            <td>
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-success"><i class="bi bi-download"></i></button>
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i></button>
              <button class="btn btn-sm btn-outline-warning"><i class="bi bi-file-earmark-excel"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ---------------- MOBILE "SHOW ALL" BUTTON ---------------- -->
<button class="btn btn-primary-custom show-all-btn d-md-none mb-3">Show All</button>

<!-- ---------------- MOBILE DOC CARDS ---------------- -->
<div class="mobile-doc-list">
  <!-- Card 1 -->
  <div class="mobile-doc-card">
    <div class="mobile-doc-title">Barangay Clean-up Drive</div>
    <div class="mobile-doc-details">
      <div class="detail-row"><span class="detail-label">Category:</span><span class="detail-value">Environmental</span></div>
      <div class="detail-row"><span class="detail-label">Status:</span><span class="detail-value"><span class="badge bg-success">Completed</span></span></div>
      <div class="detail-row"><span class="detail-label">Document:</span><span class="detail-value">Proposal.pdf</span></div>
      <div class="detail-row"><span class="detail-label">Date Updated:</span><span class="detail-value">2025-09-15</span></div>
      <div class="mobile-actions">
        <button class="btn btn-outline-primary"><i class="bi bi-eye"></i></button>
        <button class="btn btn-outline-success"><i class="bi bi-download"></i></button>
        <button class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i></button>
        <button class="btn btn-outline-warning"><i class="bi bi-file-earmark-excel"></i></button>
      </div>
    </div>
  </div>

  <!-- Card 2 -->
  <div class="mobile-doc-card">
    <div class="mobile-doc-title">Youth Leadership Seminar</div>
    <div class="mobile-doc-details">
      <div class="detail-row"><span class="detail-label">Category:</span><span class="detail-value">Educational</span></div>
      <div class="detail-row"><span class="detail-label">Status:</span><span class="detail-value"><span class="badge bg-warning text-dark">Ongoing</span></span></div>
      <div class="detail-row"><span class="detail-label">Document:</span><span class="detail-value">ActivityPlan.docx</span></div>
      <div class="detail-row"><span class="detail-label">Date Updated:</span><span class="detail-value">2025-09-12</span></div>
      <div class="mobile-actions">
        <button class="btn btn-outline-primary"><i class="bi bi-eye"></i></button>
        <button class="btn btn-outline-success"><i class="bi bi-download"></i></button>
        <button class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i></button>
        <button class="btn btn-outline-warning"><i class="bi bi-file-earmark-excel"></i></button>
      </div>
    </div>
  </div>

  <!-- Card 3 -->
  <div class="mobile-doc-card">
    <div class="mobile-doc-title">Tree Planting Program</div>
    <div class="mobile-doc-details">
      <div class="detail-row"><span class="detail-label">Category:</span><span class="detail-value">Environmental</span></div>
      <div class="detail-row"><span class="detail-label">Status:</span><span class="detail-value"><span class="badge bg-success">Completed</span></span></div>
      <div class="detail-row"><span class="detail-label">Document:</span><span class="detail-value">TreePlan.pdf</span></div>
      <div class="detail-row"><span class="detail-label">Date Updated:</span><span class="detail-value">2025-09-10</span></div>
      <div class="mobile-actions">
        <button class="btn btn-outline-primary"><i class="bi bi-eye"></i></button>
        <button class="btn btn-outline-success"><i class="bi bi-download"></i></button>
        <button class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i></button>
        <button class="btn btn-outline-warning"><i class="bi bi-file-earmark-excel"></i></button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Mobile card toggle
  document.querySelectorAll('.mobile-doc-card').forEach(card => {
    card.querySelector('.mobile-doc-title').addEventListener('click', () => {
      card.classList.toggle('active');
    });
  });

  // Show All / Hide All mobile button
  const showAllBtn = document.querySelector('.show-all-btn');
  showAllBtn?.addEventListener('click', () => {
    const allCards = document.querySelectorAll('.mobile-doc-card');
    const isAnyClosed = [...allCards].some(c => !c.classList.contains('active'));
    allCards.forEach(c => c.classList.toggle('active', isAnyClosed));
    showAllBtn.textContent = isAnyClosed ? "Hide All" : "Show All";
  });
</script>
@endpush