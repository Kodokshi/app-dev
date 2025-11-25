@extends('layouts.lydc_layout')

@section('title', 'LYDC Evaluated Projects')
@section('page-title', 'Evaluated Projects')

@section('additional-styles')
<style>
  .status-badge {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
    border-radius: 50rem;
    font-weight: 600;
  }
</style>
@endsection

@section('content')
<section class="container-fluid p-0">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
    <div class="input-group shadow-sm" style="max-width: 400px;">
      <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
      <input type="text" class="form-control border-start-0 ps-0" placeholder="Search evaluated projects..." />
    </div>
    <div class="d-flex gap-2">
      <select class="form-select shadow-sm" style="width: auto;">
        <option selected>All Barangays</option>
        <option value="1">Sto. Domingo</option>
        <option value="2">San Isidro</option>
        <option value="3">Mabini</option>
      </select>
      <select class="form-select shadow-sm" style="width: auto;">
        <option selected>Sort by Rating</option>
        <option value="high">Highest First</option>
        <option value="low">Lowest First</option>
      </select>
    </div>
  </div>

  <div class="d-flex flex-column gap-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center bg-white p-3 rounded-3 shadow-sm border-start border-5 border-success">
      <div class="flex-grow-1 me-0 me-md-3 mb-2 mb-md-0">
        <p class="mb-1 fw-semibold text-dark text-truncate">Youth Leadership Seminar</p>
        <small class="text-muted">Brgy. Sto. Domingo • Evaluated by: <strong>Chairman Dela Cruz</strong></small>
      </div>
      <div class="d-flex align-items-center gap-3 small">
        <span class="fw-medium text-secondary">Final Rating: <strong class="text-primary fs-6">4.8 / 5</strong></span>
        <span class="status-badge bg-success-subtle text-success">Excellent</span>
        <a href="#" class="text-primary fw-medium text-decoration-none">View Details</a>
      </div>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center bg-white p-3 rounded-3 shadow-sm border-start border-5 border-warning">
      <div class="flex-grow-1 me-0 me-md-3 mb-2 mb-md-0">
        <p class="mb-1 fw-semibold text-dark text-truncate">Basketball League 2025</p>
        <small class="text-muted">Brgy. San Isidro • Evaluated by: <strong>Kagawad Reyes</strong></small>
      </div>
      <div class="d-flex align-items-center gap-3 small">
        <span class="fw-medium text-secondary">Final Rating: <strong class="text-primary fs-6">4.2 / 5</strong></span>
        <span class="status-badge bg-warning-subtle text-warning-emphasis">Good</span>
        <a href="#" class="text-primary fw-medium text-decoration-none">View Details</a>
      </div>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center bg-white p-3 rounded-3 shadow-sm border-start border-5 border-danger">
      <div class="flex-grow-1 me-0 me-md-3 mb-2 mb-md-0">
        <p class="mb-1 fw-semibold text-dark text-truncate">Computer Literacy Program</p>
        <small class="text-muted">Brgy. Nueva • Evaluated by: <strong>Chairman Rodel Bautista</strong></small>
      </div>
      <div class="d-flex align-items-center gap-3 small">
        <span class="fw-medium text-secondary">Final Rating: <strong class="text-primary fs-6">3.8 / 5</strong></span>
        <span class="status-badge bg-danger-subtle text-danger">Needs Improvement</span>
        <a href="#" class="text-primary fw-medium text-decoration-none">View Details</a>
      </div>
    </div>
  </div>
</section>
@endsection