@extends('layouts.app')

@section('title', 'Edit: '.$category->name)

@push('styles')
<style>
    .form-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
    }

    .depth-path {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .4rem;
        font-size: .85rem;
        background: var(--bg);
        border-radius: var(--radius);
        padding: .6rem .9rem;
        min-height: 2.4rem;
    }

    .depth-path .crumb {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: .15rem .65rem;
    }

    .depth-path .arr {
        color: var(--muted);
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('categories.index') }}">Categories</a>
            <span class="sep">/</span>
            <span>Edit</span>
        </div>
        <div class="page-title">Edit: {{ $category->name }}</div>
        <div class="page-sub">
            Current path:
            @foreach($category->breadcrumb as $i => $crumb)
            @if($i > 0) → @endif {{ $crumb }}
            @endforeach
        </div>
    </div>
</div>

<form method="POST" action="{{ route('categories.update', $category) }}">
    @csrf @method('PUT')

    <div class="form-grid">
        <div class="card">
            <div class="card-header"><span style="font-weight:600">Category Details</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Parent Category</label>
                    <select name="parent_id" id="parentSelect" class="form-control">
                        <option value="">— Root —</option>
                        @foreach($dropdown as $item)
                        <option value="{{ $item['id'] }}"
                            {{ old('parent_id', $category->parent_id) == $item['id'] ? 'selected' : '' }}>
                            {{ $item['label'] }}
                        </option>
                        @endforeach
                    </select>
                    @error('parent_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $category->name) }}" required>
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div style="display:flex;flex-direction:column;gap:.5rem">
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Save Changes</button>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline" style="width:100%;justify-content:center">Cancel</a>
                </div>
            </div>
        </div>

    </div>
</form>
@endsection