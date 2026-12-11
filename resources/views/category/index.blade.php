@extends('layouts.master')

@section('title', 'Categories | Expense Tracker')
@section('page-title', 'Categories')

@section('content')
    <main class="content">
        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Categories</h4>
                <p class="text-muted mb-0">
                    Manage your income and expense categories.
                </p>
            </div>

            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Add Category
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Categories Table -->
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">All Categories</h6>

                <span class="text-muted small">
                    {{ $categories->total() }} {{ \Illuminate\Support\Str::plural('category', $categories->total()) }}
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                            <th>Type</th>
                            <th>Created At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="text-muted">{{ $categories->firstItem() + $loop->index }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="category-icon">
                                            <i class="bi bi-tag"></i>
                                        </div>

                                        <span class="fw-semibold">{{ $category->name }}</span>
                                    </div>
                                </td>

                                <td>
                                    @if ($category->type === 'income')
                                        <span class="badge bg-success-subtle text-success px-3 py-2">
                                            <i class="bi bi-arrow-down-left me-1"></i>
                                            Income
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2">
                                            <i class="bi bi-arrow-up-right me-1"></i>
                                            Expense
                                        </span>
                                    @endif
                                </td>

                                <td class="text-muted">
                                    {{ $category->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('categories.edit', $category->id) }}"
                                            class="btn btn-sm btn-outline-secondary action-btn"
                                            title="Edit Category">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form method="POST"
                                            action="{{ route('categories.destroy', $category->id) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger action-btn"
                                                title="Delete Category">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No categories found yet.
                                    <a href="{{ route('categories.create') }}" class="text-decoration-none fw-semibold">
                                        Create your first category
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->total() > 0)
                <!-- Pagination -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
                    <span class="text-muted small">
                        Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} results
                    </span>

                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </main>
@endsection
