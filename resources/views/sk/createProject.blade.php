@extends('layouts.sk_layout')

@section('title', 'SK Create Project')
@section('page-title', 'Create Project')

@section('additional-styles')
    /* ---------------- FORM CARD ---------------- */
    .form-card {
      background: #fff;
      border-radius: 1rem;
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
      padding: 2rem;
      max-width: 900px;
      margin: 0 auto;
    }

    .form-label {
      font-weight: 500;
      font-size: 0.9rem;
    }

    /* Header inside main content */
    .header {
      background: var(--bs-primary-dark);
      color: white;
      padding: 1rem 1.5rem;
      border-radius: 0.75rem;
      font-weight: 600;
      margin-bottom: 2rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
@endsection

@section('content')
<div class="header">Create New Project Proposal</div>

<div class="form-card">
  <form>
    <!-- Project Title -->
    <div class="mb-3">
      <label class="form-label">Project Title</label>
      <input type="text" class="form-control" placeholder="Enter project title" required />
    </div>

    <!-- Project Category -->
    <div class="mb-3">
      <label class="form-label">Project Category</label>
      <select class="form-select">
        <option selected disabled>Select category</option>
        <option>Environmental</option>
        <option>Educational</option>
        <option>Sports and Development</option>
        <option>Health and Wellness</option>
        <option>Community Engagement</option>
      </select>
    </div>

    <!-- Project Description -->
    <div class="mb-3">
      <label class="form-label">Project Description</label>
      <textarea class="form-control" rows="3" placeholder="Briefly describe your project" required></textarea>
    </div>

    <!-- Project Objectives -->
    <div class="mb-3">
      <label class="form-label">Objectives</label>
      <textarea class="form-control" rows="3" placeholder="List the objectives of the project" required></textarea>
    </div>

    <!-- Budget and Beneficiaries -->
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Estimated Budget (₱)</label>
        <input type="number" class="form-control" placeholder="Enter amount" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Target Beneficiaries</label>
        <input type="text" class="form-control" placeholder="e.g. SK youth, community residents" />
      </div>
    </div>

    <!-- Start and End Dates -->
    <div class="row g-3 mt-3">
      <div class="col-md-6">
        <label class="form-label">Start Date</label>
        <input type="date" class="form-control" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">End Date</label>
        <input type="date" class="form-control" required />
      </div>
    </div>

    <!-- Upload Supporting Documents -->
    <div class="mb-3 mt-3">
      <label class="form-label">Upload Supporting Documents</label>
      <input type="file" class="form-control" />
    </div>

    <!-- Form Buttons -->
    <div class="d-flex flex-wrap gap-2 mt-4">
      <button type="button" class="btn btn-outline-custom">Save Draft</button>
      <button type="submit" class="btn btn-primary-custom">Submit to LYDO</button>
      <button type="reset" class="btn btn-outline-custom">Cancel</button>
    </div>
  </form>
</div>
@endsection