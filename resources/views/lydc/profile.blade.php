@extends('layouts.lydc_layout')

{{-- 1. Browser Tab Title --}}
@section('title', 'LYDC Reports')

{{-- 2. Page Header Title (Replaces 'Dashboard' with 'Reports') --}}
@section('page-title', 'Reports')

{{-- 3. Specific Styles for this page --}}
@section('additional-styles')
<style>
    /* Table Header Styling */
    table thead th {
        background-color: var(--bs-primary-dark) !important;
        color: #fff !important;
        font-weight: 600;
        font-size: 1rem;
        vertical-align: middle;
    }
    
    /* Table Cell Styling */
    table tbody td {
        font-size: 0.88rem;
        padding: 0.6rem;
        color: #333;
    }

    /* Container Styling */
    .bg-white {
        background-color: #fff !important;
    }
    .rounded-4 {
        border-radius: 1rem !important;
    }
    
    /* Hide scrollbar for the filter section but allow scrolling */
    .overflow-x-auto::-webkit-scrollbar {
        display: none;
    }
    .overflow-x-auto {
        -ms-overflow-style: none; /* IE and Edge */
        scrollbar-width: none;     /* Firefox */
    }
</style>
@endsection

{{-- 4. Main Content --}}
@section('content')
<div class="container-fluid px-0">
    <div class="row g-0">

        <div class="col-12 mb-4">
            <div class="bg-white rounded-4 shadow-sm p-4">
                <h2 class="h5 fw-bold mb-4">Filter Options</h2>

                <div class="d-flex flex-nowrap overflow-x-auto gap-3 pb-2">
                    <div class="flex-fill" style="min-width: 140px;">
                        <label class="form-label fw-medium small mb-1">From Date</label>
                        <input type="date" class="form-control form-control-sm" />
                    </div>
                    
                    <div class="flex-fill" style="min-width: 140px;">
                        <label class="form-label fw-medium small mb-1">To Date</label>
                        <input type="date" class="form-control form-control-sm" />
                    </div>
                    
                    <div class="flex-fill" style="min-width: 160px;">
                        <label class="form-label fw-medium small mb-1">Barangay</label>
                        <select class="form-select form-select-sm">
                            <option>All</option>
                            <option>Brgy. San Jose</option>
                            <option>Brgy. Sta Maria</option>
                            <option>Brgy. Poblacion</option>
                            <option>Brgy. Nueva</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-primary-custom btn-sm px-4 flex-fill flex-md-grow-0">Show Results</button>
                    <button class="btn btn-outline-primary btn-sm px-4 flex-fill flex-md-grow-0">Reset</button>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="bg-white rounded-4 shadow-sm p-4">
                
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h3 class="h5 fw-bold mb-0">Filtered Projects</h3>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-primary-custom btn-sm fw-medium">PDF Export</button>
                        <button class="btn btn-primary-custom btn-sm fw-medium">Excel Export</button>
                        <button class="btn btn-primary-custom btn-sm fw-medium">CSV Export</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center">
                                    <input type="checkbox" id="selectAll" class="form-check-input" style="cursor: pointer;" />
                                </th>
                                <th scope="col">Project Name</th>
                                <th scope="col">Barangay</th>
                                <th scope="col">Date Evaluated</th>
                                <th scope="col">Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center"><input type="checkbox" class="rowCheckbox form-check-input" /></td>
                                <td class="fw-medium text-dark">Clean-up drive</td>
                                <td>Brgy. San Jose</td>
                                <td>2025-09-12</td>
                                <td class="text-primary fw-semibold">4.2 / 5</td>
                            </tr>
                            <tr>
                                <td class="text-center"><input type="checkbox" class="rowCheckbox form-check-input" /></td>
                                <td class="fw-medium text-dark">Youth Leadership Training</td>
                                <td>Brgy. Sta Maria</td>
                                <td>2025-09-10</td>
                                <td class="text-primary fw-semibold">4.8 / 5</td>
                            </tr>
                            <tr>
                                <td class="text-center"><input type="checkbox" class="rowCheckbox form-check-input" /></td>
                                <td class="fw-medium text-dark">Sports Festival</td>
                                <td>Brgy. Poblacion</td>
                                <td>2025-09-05</td>
                                <td class="text-primary fw-semibold">3.9 / 5</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

{{-- 5. Javascript for Checkboxes --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Select All Logic
        const selectAll = document.getElementById('selectAll');
        if(selectAll) {
            selectAll.addEventListener('change', function () {
                const checkboxes = document.querySelectorAll('.rowCheckbox');
                checkboxes.forEach(cb => cb.checked = this.checked);
            });
        }
    });
</script>
@endpush