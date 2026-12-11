@extends('layouts.master')

@section('title', 'Edit Category | Expense Tracker')
@section('page-title', 'Edit Category')

@section('content')
    <main class="content">
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Edit Category</h4>
            <p class="text-muted mb-0">
                Update your income or expense category details.
            </p>
        </div>

        <div class="row">
            <div class="col-lg-7">
                <div class="custom-card">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('category._form', [
                            'category' => $category,
                            'submitLabel' => 'Update Category',
                            'submitIcon' => 'bi-check-lg',
                        ])
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
