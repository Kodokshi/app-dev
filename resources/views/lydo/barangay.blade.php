@extends('layouts.lydo_layout')
@section('title', 'All Projects')
@section('page-title', 'All Projects Repository')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-bold">Project List</h5>
        <div class="d-flex gap-2">
            <input type="text" class="form-control form-control-sm" placeholder="Search projects...">
            <button class="btn btn-primary-custom btn-sm">Search</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Project Name</th>
                        <th>Barangay</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Budget</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-medium">Clean-Up Drive 2025</td>
                        <td>San Jose</td>
                        <td>Environment</td>
                        <td><span class="badge bg-success">Approved</span></td>
                        <td>₱5,000</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border"><i class="bi bi-download"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-medium">Basketball Tournament</td>
                        <td>Poblacion</td>
                        <td>Sports</td>
                        <td><span class="badge bg-success">Approved</span></td>
                        <td>₱15,000</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border"><i class="bi bi-download"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection