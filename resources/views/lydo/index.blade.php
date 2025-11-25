@extends('layouts.lydo_layout')
@section('title', 'LYDO Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-bold mb-2">Total Projects</h6>
                    <h2 class="mb-0 display-6 fw-bold text-dark">45</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-bold mb-2">Pending Review</h6>
                    <h2 class="mb-0 display-6 fw-bold text-dark">8</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-bold mb-2">Approved</h6>
                    <h2 class="mb-0 display-6 fw-bold text-dark">32</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-danger">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-bold mb-2">Revision Needed</h6>
                    <h2 class="mb-0 display-6 fw-bold text-dark">5</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">Recent Activity</h5>
        </div>
        <div class="card-body">
            <div class="vstack gap-3">
                <div class="border-start border-3 border-primary ps-3">
                    <p class="mb-1 fw-medium">Brgy. San Jose submitted project “Youth Clean-Up Drive”.</p>
                    <small class="text-muted">2 hours ago</small>
                </div>
                <div class="border-start border-3 border-success ps-3">
                    <p class="mb-1 fw-medium">LYDO approved “Sports Festival” by Brgy. Poblacion.</p>
                    <small class="text-muted">5 hours ago</small>
                </div>
                <div class="border-start border-3 border-warning ps-3">
                    <p class="mb-1 fw-medium">Brgy. Nueva’s “Leadership Training” project is under review.</p>
                    <small class="text-muted">Yesterday</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection