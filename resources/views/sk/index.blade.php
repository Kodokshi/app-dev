@extends('layouts.sk_layout')

@section('title', 'SK Dashboard')
@section('page-title', 'Dashboard')

@section('additional-styles')
    /* ---------------- STAT CARDS ---------------- */
    .stat-card {
      transition: transform 0.2s ease;
      border-radius: 1rem;
      overflow: hidden;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    .stat-card:hover { transform: translateY(-4px); }

    /* ---------------- TIMELINE / NOTIFICATIONS ---------------- */
    .timeline-card {
      background: white;
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .timeline-placeholder {
      background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
      background-size: 200% 100%;
      animation: loading 1.5s infinite;
      height: 180px;
      border-radius: 0.75rem;
    }

    @keyframes loading {
      0% { background-position: 200% 0; }
      100% { background-position: -200% 0; }
    }

    /* ---------------- RESPONSIVE TABLE ---------------- */
    @media (max-width: 768px) {
      table thead { display: none; }
      table, table tbody, table tr, table td { display: block; width: 100%; }
      table tr {
        margin-bottom: 1rem;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        padding: 0.5rem;
      }
      table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
        border: none;
        border-bottom: 1px solid #dee2e6;
      }
      table td:last-child { border-bottom: 0; }
      table td::before {
        content: attr(data-label);
        position: absolute;
        left: 0.75rem;
        width: 45%;
        padding-left: 0.5rem;
        font-weight: 600;
        text-align: left;
      }
    }
@endsection

@section('content')
<!-- STAT CARDS -->
<div class="row g-4 mb-5">
  <div class="col-6 col-md-6 col-lg-3">
    <div class="card stat-card border-b-primary text-center p-4">
      <p class="stat-label">TOTAL PROJECTS</p>
      <h2 class="stat-number text-primary mb-0">18</h2>
      <p class="small text-muted mt-1">All projects created by the SK Chairman</p>
    </div>
  </div>
  <div class="col-6 col-md-6 col-lg-3">
    <div class="card stat-card border-b-warning text-center p-4">
      <p class="stat-label">PENDING FOR REVIEW</p>
      <h2 class="stat-number text-warning mb-0">4</h2>
      <p class="small text-muted mt-1">Awaiting LYDO approval</p>
    </div>
  </div>
  <div class="col-6 col-md-6 col-lg-3">
    <div class="card stat-card border-b-success text-center p-4">
      <p class="stat-label">ONGOING PROJECTS</p>
      <h2 class="stat-number text-success mb-0">9</h2>
      <p class="small text-muted mt-1">Currently being implemented</p>
    </div>
  </div>
  <div class="col-6 col-md-6 col-lg-3">
    <div class="card stat-card border-b-purple text-center p-4">
      <p class="stat-label">COMPLETED PROJECTS</p>
      <h2 class="stat-number text-purple mb-0">5</h2>
      <p class="small text-muted mt-1">Approved and finalized by LYDO</p>
    </div>
  </div>
</div>

<!-- PROJECT TABLE -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
  <div class="card-body">
    <h3 class="h5 fw-bold mb-3">Ongoing Projects Summary</h3>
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
          <tr>
            <td data-label="Project Title">Barangay Clean-Up Drive</td>
            <td data-label="Category">Environmental</td>
            <td data-label="Status"><span class="badge bg-success">Approved</span></td>
            <td data-label="Progress">75%</td>
            <td data-label="Budget">₱10,000</td>
            <td data-label="Submitted To">LYDO Nabua</td>
            <td data-label="Actions">
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-success"><i class="bi bi-pencil-square"></i></button>
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
          <tr>
            <td data-label="Project Title">Youth Leadership Workshop</td>
            <td data-label="Category">Education</td>
            <td data-label="Status"><span class="badge bg-warning text-dark">Pending Review</span></td>
            <td data-label="Progress">—</td>
            <td data-label="Budget">₱8,000</td>
            <td data-label="Submitted To">LYDO Nabua</td>
            <td data-label="Actions">
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-success"><i class="bi bi-pencil-square"></i></button>
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
          <tr>
            <td data-label="Project Title">Sports Development Training</td>
            <td data-label="Category">Sports</td>
            <td data-label="Status"><span class="badge bg-primary">Completed</span></td>
            <td data-label="Progress">100%</td>
            <td data-label="Budget">₱15,000</td>
            <td data-label="Submitted To">LYDO Nabua</td>
            <td data-label="Actions">
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-secondary" disabled><i class="bi bi-pencil-square"></i></button>
              <button class="btn btn-sm btn-outline-secondary" disabled><i class="bi bi-trash"></i></button>
            </td>
          </tr>
          <tr>
            <td data-label="Project Title">Tree Planting Program</td>
            <td data-label="Category">Environmental</td>
            <td data-label="Status"><span class="badge bg-success">Ongoing</span></td>
            <td data-label="Progress">60%</td>
            <td data-label="Budget">₱12,500</td>
            <td data-label="Submitted To">LYDO Nabua</td>
            <td data-label="Actions">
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

<!-- NOTIFICATIONS / TIMELINE -->
<div class="timeline-card">
  <h3 class="h5 fw-bold mb-3">Recent Notifications</h3>
  <ul class="list-group list-group-flush">
    <li class="list-group-item d-flex align-items-center">
      <i class="bi bi-check-circle text-success me-3"></i>
      <div>
        <strong>Project Approved:</strong> Tree Planting Program has been approved by LYDO.
        <div class="small text-muted">2 hours ago</div>
      </div>
    </li>
    <li class="list-group-item d-flex align-items-center">
      <i class="bi bi-exclamation-triangle text-warning me-3"></i>
      <div>
        <strong>Revision Required:</strong> Youth Leadership Workshop needs budget adjustment.
        <div class="small text-muted">Yesterday</div>
      </div>
    </li>
    <li class="list-group-item d-flex align-items-center">
      <i class="bi bi-bar-chart-line text-primary me-3"></i>
      <div>
        <strong>Monthly Report:</strong> New consolidated report is available for download.
        <div class="small text-muted">3 days ago</div>
      </div>
    </li>
  </ul>
</div>
@endsection