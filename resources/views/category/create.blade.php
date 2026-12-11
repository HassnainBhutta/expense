@extends('layouts.master')

@section('title', 'Create Category | Expense Tracker')
@section('page-title', 'Create Category')

@section('content')
    <main class="content">
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Create Category</h4>
            <p class="text-muted mb-0">
                Organize your income and expenses.
            </p>
        </div>

        <div class="row">
            <div class="col-lg-7">
                <div class="custom-card">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        @include('category._form', [
                            'submitLabel' => 'Create Category',
                            'submitIcon' => 'bi-plus-lg',
                        ])
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
