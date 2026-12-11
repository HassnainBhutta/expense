@php
    $selectedType = old('type', $category->type ?? 'expense');
@endphp

<!-- Category Name -->
<div class="mb-3">
    <label for="name" class="form-label">
        Category Name <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="name"
        id="name"
        value="{{ old('name', $category->name ?? '') }}"
        class="form-control @error('name') is-invalid @enderror"
        placeholder="e.g. Food, Salary, Transport"
        minlength="3"
        maxlength="60"
        required
    >

    @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- Category Type -->
<div class="mb-3">
    <label class="form-label d-block">
        Category Type <span class="text-danger">*</span>
    </label>

    <div class="d-flex gap-4">
        <div class="form-check">
            <input
                type="radio"
                name="type"
                id="income"
                value="income"
                class="form-check-input @error('type') is-invalid @enderror"
                {{ $selectedType === 'income' ? 'checked' : '' }}
            >

            <label for="income" class="form-check-label">
                <i class="bi bi-arrow-down-left text-success me-1"></i>
                Income
            </label>
        </div>

        <div class="form-check">
            <input
                type="radio"
                name="type"
                id="expense"
                value="expense"
                class="form-check-input @error('type') is-invalid @enderror"
                {{ $selectedType === 'expense' ? 'checked' : '' }}
            >

            <label for="expense" class="form-check-label">
                <i class="bi bi-arrow-up-right text-danger me-1"></i>
                Expense
            </label>
        </div>
    </div>

    @error('type')
        <div class="text-danger small mt-1">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- Buttons -->
<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('categories.index') }}" class="btn btn-light">
        Cancel
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi {{ $submitIcon ?? 'bi-plus-lg' }} me-1"></i>
        {{ $submitLabel ?? 'Save Category' }}
    </button>
</div>
