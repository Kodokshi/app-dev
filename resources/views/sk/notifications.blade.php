@extends('layouts.sk_layout')

@section('title', 'SK Notifications')
@section('page-title', 'Notifications')

@section('additional-styles')
    /* ---------- Cards & Notifications ---------- */
    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 8px 16px rgba(0,0,0,0.08);
    }

    .notif-item {
      border-left: 5px solid var(--bs-primary);
      background: #fff;
      border-radius: 0.75rem;
      padding: 1rem 1.25rem;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      transition: all 0.2s;
    }

    .notif-item:hover {
      transform: translateY(-2px);
      background-color: #f9fafb;
    }

    .notif-item small { color: #6b7280; }

    /* ---------- Border colors for different notifications ---------- */
    .border-primary { border-left-color: var(--bs-primary) !important; }
    .border-success { border-left-color: #10b981 !important; }
    .border-warning { border-left-color: #f97316 !important; }
    .border-danger { border-left-color: #ef4444 !important; }
@endsection

@section('content')
<div class="card p-4">

  <!-- Card Header -->
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="fw-bold text-dark mb-0">Recent Notifications</h5>
    <button class="btn btn-sm btn-outline-primary"><i class="bi bi-check2-all"></i> Mark All as Read</button>
  </div>

  <!-- Notifications List -->
  <div class="d-flex flex-column gap-3">
    <!-- Notification 1 -->
    <div class="notif-item border-start border-4 border-primary">
      <p class="mb-1"><strong>New Evaluation:</strong> Project "Clean-up Drive" was successfully rated 4.2 / 5.</p>
      <small>2 hours ago</small>
    </div>

    <!-- Notification 2 -->
    <div class="notif-item border-start border-4 border-success">
      <p class="mb-1"><strong>Report Exported:</strong> The PDF report for Brgy. Sta Maria has been generated.</p>
      <small>5 hours ago</small>
    </div>

    <!-- Notification 3 -->
    <div class="notif-item border-start border-4 border-warning">
      <p class="mb-1"><strong>New Message:</strong> Admin added remarks to "Sports Festival".</p>
      <small>Yesterday</small>
    </div>

    <!-- Notification 4 -->
    <div class="notif-item border-start border-4 border-danger">
      <p class="mb-1"><strong>Reminder:</strong> Evaluation deadline for "Barangay Tree Planting" is tomorrow.</p>
      <small>2 days ago</small>
    </div>

    <!-- Notification 5 -->
    <div class="notif-item border-start border-4 border-primary">
      <p class="mb-1"><strong>Project Approved:</strong> "Youth Leadership Workshop" has been approved by LYDO.</p>
      <small>3 days ago</small>
    </div>

    <!-- Notification 6 -->
    <div class="notif-item border-start border-4 border-success">
      <p class="mb-1"><strong>Document Uploaded:</strong> Supporting documents for "Environmental Cleanup" received.</p>
      <small>1 week ago</small>
    </div>
  </div>

</div>
@endsection