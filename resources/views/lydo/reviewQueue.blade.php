@extends('layouts.lydo_layout')
@section('title', 'Review Queue')
@section('page-title', 'Review Queue')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Projects Pending Approval</h5>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="bg-light text-secondary small text-uppercase">
                    <tr>
                        <th>Project Title</th>
                        <th>Barangay</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-medium text-dark">Youth Leadership Seminar</td>
                        <td>Brgy. Sto. Domingo</td>
                        <td>Oct 20, 2025</td>
                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                        <td class="text-end">
                            <button class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i> View</button>
                            <button class="btn btn-success btn-sm"><i class="bi bi-check-lg"></i> Approve</button>
                            <button class="btn btn-danger btn-sm"><i class="bi bi-x-lg"></i> Reject</button>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-medium text-dark">Barangay Sports League</td>
                        <td>Brgy. San Isidro</td>
                        <td>Oct 18, 2025</td>
                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                        <td class="text-end">
                            <button class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i> View</button>
                            <button class="btn btn-success btn-sm"><i class="bi bi-check-lg"></i> Approve</button>
                            <button class="btn btn-danger btn-sm"><i class="bi bi-x-lg"></i> Reject</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection