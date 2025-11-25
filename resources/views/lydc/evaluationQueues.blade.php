@extends('layouts.lydc_layout')

@section('title', 'LYDC Evaluation Queue')
@section('page-title', 'Evaluation Queue')

@section('additional-styles')
    /* ---------- Project Items ---------- */
    .project-item {
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .project-item:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
@endsection

@section('content')
<!-- ---------- Filter & Sort Controls ---------- -->
<div class="d-flex flex-wrap gap-3 mb-4">
  <button class="btn btn-primary-custom fw-medium flex-grow-1 flex-md-grow-0"><i class="bi bi-funnel"></i> Filter by Barangay</button>
  <button class="btn btn-primary-custom fw-medium flex-grow-1 flex-md-grow-0"><i class="bi bi-calendar3"></i> Sort by Date</button>
</div>

<!-- ---------- Evaluation Queue List ---------- -->
<section class="bg-white rounded-4 shadow p-4">
  <h2 class="h5 fw-bold text-dark mb-4">Completed Projects Awaiting LYDC Evaluation</h2>
  <p class="text-muted small mb-4">These projects were marked as completed by SK officials and are pending review by the LYDC.</p>

  <div class="d-flex flex-column gap-3">
    <!-- Project Item 1 -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center p-3 rounded-3 bg-light project-item">
      <div class="flex-grow-1 me-3 mb-2 mb-md-0">
        <p class="mb-1 fw-semibold text-dark">Tree Planting Activity</p>
        <p class="mb-0 text-secondary small">Barangay San Vicente • Submitted by: SK Chairman Dela Cruz</p>
      </div>
      <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 mb-2 mb-md-0">Completed</span>
      <a href="{{ url('lydc_pages/lydc_evaluationQueueReview?title=Tree+Planting+Activity&barangay=San+Vicente') }}" class="fw-medium text-decoration-none text-primary">Evaluate</a>
    </div>

    <!-- Project Item 2 -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center p-3 rounded-3 bg-light project-item">
      <div class="flex-grow-1 me-3 mb-2 mb-md-0">
        <p class="mb-1 fw-semibold text-dark">Youth Leadership Seminar</p>
        <p class="mb-0 text-secondary small">Barangay Poblacion • Submitted by: SK Chairwoman Reyes</p>
      </div>
      <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 mb-2 mb-md-0">Completed</span>
      <a href="{{ url('lydc_pages/lydc_evaluationQueueReview?title=Youth+Leadership+Seminar&barangay=Poblacion') }}" class="fw-medium text-decoration-none text-primary">Evaluate</a>
    </div>

    <!-- Project Item 3 -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center p-3 rounded-3 bg-light project-item">
      <div class="flex-grow-1 me-3 mb-2 mb-md-0">
        <p class="mb-1 fw-semibold text-dark">Barangay Sports Tournament</p>
        <p class="mb-0 text-secondary small">Barangay Sta. Cruz • Submitted by: SK Chairman Gomez</p>
      </div>
      <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 mb-2 mb-md-0">Completed</span>
      <a href="{{ url('lydc_pages/lydc_evaluationQueueReview?title=Barangay+Sports+Tournament&barangay=Sta+Cruz') }}" class="fw-medium text-decoration-none text-primary">Evaluate</a>
    </div>

    <!-- Project Item 4 -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center p-3 rounded-3 bg-light project-item">
      <div class="flex-grow-1 me-3 mb-2 mb-md-0">
        <p class="mb-1 fw-semibold text-dark">Community Clean-Up Drive</p>
        <p class="mb-0 text-secondary small">Barangay San Jose • Submitted by: SK Chairman Santos</p>
      </div>
      <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 mb-2 mb-md-0">Completed</span>
      <a href="{{ url('lydc_pages/lydc_evaluationQueueReview?title=Community+Clean-Up+Drive&barangay=San+Jose') }}" class="fw-medium text-decoration-none text-primary">Evaluate</a>
    </div>
  </div>
</section>
@endsection