@extends('layouts.lydc_layout') 

@section('title', 'LYDC Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid p-0">
  <div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 border-b-primary h-100">
        <div class="card-body">
          <div class="d-flex align-items-center text-primary mb-2">
            <i class="bi bi-folder2-open fs-4 me-2"></i>
            <h6 class="card-title mb-0 fw-bold">Total Projects</h6>
          </div>
          <h2 class="display-6 fw-bold text-dark mb-0">24</h2>
          <p class="small text-secondary mt-1 mb-0">Submitted this year</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 border-b-warning h-100">
        <div class="card-body">
          <div class="d-flex align-items-center text-warning mb-2">
            <i class="bi bi-hourglass-split fs-4 me-2"></i>
            <h6 class="card-title mb-0 fw-bold">Pending Reviews</h6>
          </div>
          <h2 class="display-6 fw-bold text-dark mb-0">8</h2>
          <p class="small text-secondary mt-1 mb-0">Awaiting evaluation</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 border-b-success h-100">
        <div class="card-body">
          <div class="d-flex align-items-center text-success mb-2">
            <i class="bi bi-check-circle fs-4 me-2"></i>
            <h6 class="card-title mb-0 fw-bold">Evaluated</h6>
          </div>
          <h2 class="display-6 fw-bold text-dark mb-0">16</h2>
          <p class="small text-secondary mt-1 mb-0">Completed reviews</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 border-b-purple h-100">
        <div class="card-body">
          <div class="d-flex align-items-center text-purple mb-2" style="color: var(--bs-purple);">
            <i class="bi bi-star-fill fs-4 me-2"></i>
            <h6 class="card-title mb-0 fw-bold">Avg Rating</h6>
          </div>
          <h2 class="display-6 fw-bold text-dark mb-0">4.2</h2>
          <p class="small text-secondary mt-1 mb-0">Across all projects</p>
        </div>
      </div>
    </div>
  </div>

  <section class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
      <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>Recent Activity</h5>
      <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="bg-light text-secondary small text-uppercase">
            <tr>
              <th scope="col" class="ps-4">Project Name</th>
              <th scope="col">Barangay</th>
              <th scope="col">Status/Rating</th>
              <th scope="col">Evaluator</th>
              <th scope="col">Date</th>
            </tr>
          </thead>
          <tbody class="border-top-0">
            <tr>
              <td class="ps-4 fw-medium text-dark">Youth Leadership Seminar</td>
              <td>Sto. Domingo</td>
              <td><span class="badge bg-success">4.8</span></td>
              <td>Chairman Dela Cruz</td>
              <td>Oct 10, 2025</td>
            </tr>
            <tr>
              <td class="ps-4 fw-medium text-dark">Leadership Summit 2025</td>
              <td>Mabini</td>
              <td><span class="badge bg-warning text-dark">4.2</span></td>
              <td>Member Santos</td>
              <td>Oct 15, 2025</td>
            </tr>
            <tr>
              <td class="ps-4 fw-medium text-dark">Barangay Sports Festival</td>
              <td>San Isidro</td>
              <td><span class="badge bg-success">4.6</span></td>
              <td>Chairman Dela Cruz</td>
              <td>Oct 22, 2025</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
@endsection