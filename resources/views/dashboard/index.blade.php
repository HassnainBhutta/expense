@extends('layouts.master')

@section('title', 'Dashboard | Expense Tracker')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Page Content -->
    <main class="content">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Overview</h4>
                <p class="text-muted mb-0">Welcome back, {{ Auth::user()->name }}! Here's your account summary.</p>
            </div>

            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Category
            </a>
        </div>

        <!-- Statistics -->
        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-tags"></i>
                    </div>
                    <div class="text-muted mt-3">Total Categories</div>
                    <div class="stat-value">{{ $totalCategories }}</div>
                    <small class="text-muted">Configured by you</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-arrow-down-left"></i>
                    </div>
                    <div class="text-muted mt-3">Income Categories</div>
                    <div class="stat-value">{{ $incomeCategories }}</div>
                    <small class="text-success">Active income sources</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                    <div class="text-muted mt-3">Expense Categories</div>
                    <div class="stat-value">{{ $expenseCategories }}</div>
                    <small class="text-danger">Tracked spending types</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="text-muted mt-3">Transactions</div>
                    <div class="stat-value">Coming Soon</div>
                    <small class="text-muted">Track income &amp; expenses</small>
                </div>
            </div>
        </div>

        <!-- Recent Categories -->
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Recent Categories</h6>
                <a href="{{ route('categories.index') }}" class="text-success text-decoration-none">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Category Name</th>
                            <th>Type</th>
                            <th>Created At</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentCategories as $category)
                            <tr>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td>
                                    @if ($category->type === 'income')
                                        <span class="badge bg-success-subtle text-success">Income</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Expense</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $category->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    No categories created yet.
                                    <a href="{{ route('categories.create') }}" class="text-decoration-none fw-semibold">
                                        Add your first category
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
