@extends('layouts.lydc_layout')

@section('title', 'Review Project')
@section('page-title', 'Evaluate Project')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px; margin: 0 auto;">
  <a href="{{ url('lydc_pages/lydc_evaluationQueue') }}" class="text-decoration-none text-secondary mb-3 d-inline-block">
    <i class="bi bi-arrow-left"></i> Back to Queue
  </a>

  <div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
      <h3 class="fw-bold text-primary mb-1">Youth Empowerment Seminar</h3>
      <p class="text-secondary mb-3">Barangay Sto. Domingo</p>
      <div class="p-3 bg-light rounded border">
        <h6 class="fw-bold">Project Description</h6>
        <p class="mb-0 text-muted small">
          A seminar focused on developing leadership skills among the youth, covering topics such as
          civic engagement, project management, and mental health awareness.
        </p>
      </div>
    </div>
  </div>

  <div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
      <h5 class="mb-0 fw-bold">Evaluation Form</h5>
      <span class="badge bg-primary fs-6" id="overallRating">0.0 / 5.0</span>
    </div>
    <div class="card-body p-4">
      <div id="questionsContainer"></div>

      <div class="mt-4">
        <label class="form-label fw-bold">Additional Comments / Recommendations</label>
        <textarea class="form-control" rows="4" id="comments" placeholder="Enter specific feedback for the SK officials..."></textarea>
      </div>

      <div class="d-flex justify-content-end gap-3 mt-4">
        <button class="btn btn-outline-danger" id="flagBtn"><i class="bi bi-flag"></i> Flag for Revision</button>
        <button class="btn btn-success text-white px-4" id="submitBtn"><i class="bi bi-check-lg"></i> Submit Evaluation</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Questions Data
  const questions = [
    { id: 'q1', label: 'Relevance', text: 'The project addresses a specific youth need and aligns with the SK mandate.' },
    { id: 'q2', label: 'Effectiveness', text: 'Objectives were achieved and the desired impact on beneficiaries was observed.' },
    { id: 'q3', label: 'Efficiency', text: 'Resources (funds, time, manpower) were utilized optimally.' },
    { id: 'q4', label: 'Sustainability', text: 'The project has long-term benefits or can be sustained over time.' },
    { id: 'q5', label: 'Participation', text: 'Active involvement of the youth in planning and implementation.' }
  ];

  const container = document.getElementById('questionsContainer');

  // Render Questions
  questions.forEach((q, index) => {
    const div = document.createElement('div');
    div.className = 'mb-4 pb-3 border-bottom';
    div.innerHTML = `
      <p class="fw-bold mb-1">${index + 1}. ${q.label}</p>
      <p class="small text-secondary mb-2">${q.text}</p>
      <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded">
        <span class="small text-muted">Poor</span>
        <div class="d-flex gap-3">
          ${[1, 2, 3, 4, 5].map(val => `
            <div class="form-check form-check-inline m-0">
              <input class="form-check-input" type="radio" name="${q.id}" id="${q.id}_${val}" value="${val}">
              <label class="form-check-label small" for="${q.id}_${val}">${val}</label>
            </div>
          `).join('')}
        </div>
        <span class="small text-muted">Excellent</span>
      </div>
    `;
    container.appendChild(div);
  });

  // Auto Average Calculation
  const ratingDisplay = document.getElementById('overallRating');
  function updateRating() {
    let total = 0, count = 0;
    questions.forEach(q => {
      const selected = document.querySelector(`input[name="${q.id}"]:checked`);
      if (selected) { total += parseInt(selected.value); count++; }
    });
    ratingDisplay.textContent = count > 0 ? (total / count).toFixed(1) + ' / 5.0' : '0.0 / 5.0';
  }
  questions.forEach(q => {
    document.querySelectorAll(`input[name="${q.id}"]`).forEach(r => r.addEventListener('change', updateRating));
  });

  // Submit Action
  document.getElementById('submitBtn').addEventListener('click', () => {
    const comments = document.getElementById('comments').value.trim();
    if (!comments) {
      alert('Please provide comments before submitting your evaluation.');
      return;
    }
    alert('Evaluation has been submitted successfully.');
    window.location.href = "{{ url('lydc_pages/lydc_evaluatedProject') }}";
  });
</script>
@endpush