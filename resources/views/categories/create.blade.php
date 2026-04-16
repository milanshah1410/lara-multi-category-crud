@extends('layouts.app')

@section('title', isset($category) ? 'Edit Category' : 'New Category')

@push('styles')
<style>
    .form-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
    }

    .cascade-selects {
        display: flex;
        flex-direction: column;
        gap: .75rem;
    }

    .cascade-level {
        display: none;
    }

    .cascade-level.visible {
        display: block;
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
@php $editing = isset($category); @endphp

<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('categories.index') }}">Categories</a>
            <span class="sep">/</span>
            <span>{{ $editing ? 'Edit' : 'New Category' }}</span>
        </div>
        <div class="page-title">{{ $editing ? 'Edit: '.$category->name : 'Add New Category' }}</div>
    </div>
</div>

<form method="POST" action="{{ $editing ? route('categories.update', $category) : route('categories.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="form-grid">
        {{-- Main fields --}}
        <div class="card">
            <div class="card-header"><span style="font-weight:600">Category Details</span></div>
            <div class="card-body">

                <div class="form-group">
                    <label class="form-label">Parent Category</label>
                    <select name="parent_id" id="parentSelect" class="form-control">
                        <option value="">— Root (top-level brand) —</option>
                        @foreach($dropdown as $item)
                        <option value="{{ $item['id'] }}"
                            {{ old('parent_id', $editing ? $category->parent_id : $parentId ?? null) == $item['id'] ? 'selected' : '' }}>
                            {{ $item['label'] }}
                        </option>
                        @endforeach
                    </select>
                    @error('parent_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Name <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $editing ? $category->name : '') }}"
                        placeholder="e.g. Petrol, Blue, Hatchback…" required>
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div style="display:flex;flex-direction:column;gap:.5rem">
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
                        {{ $editing ? 'Save Changes' : 'Create Category' }}
                    </button>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline" style="width:100%;justify-content:center">Cancel</a>
                </div>

            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const dropdown = @json($dropdown);
    const selectedParent = {
        {
            old('parent_id', isset($category) ? ($category - > parent_id ?? 'null') : ($parentId ?? 'null'))
        }
    };
    const previewEl = document.getElementById('pathPreview');
    const parentSel = document.getElementById('parentSelect');

    function updatePreview() {
        const id = parseInt(parentSel.value);
        const item = dropdown.find(d => d.id === id);
        if (!item) {
            previewEl.innerHTML = '<span style="color:var(--muted)">Will be a root category</span>';
            return;
        }

        // Build breadcrumb from the label dashes
        const label = item.label.replace(/^[— ]+/, '');
        const depth = item.depth;
        const levels = ['Brand', 'Type', 'Fuel', 'Colour', 'Variant'];
        let html = '';
        const parts = dropdown
            .filter(d => d.id === id || parentSel.value)
            .slice(0, 1)
            .map(d => d.label.replace(/^[— ]+/, ''));

        // Show path as: Brand → Type → ... → [this item]
        const pathParts = [];
        let currentDepth = depth;
        // Walk up by reading the flat dropdown (approximate via label indentation)
        // A simpler approach: just show the selected item's label breadcrumb
        const rawLabel = item.label;
        const strippedParts = rawLabel.split('');
        pathParts.push(label);

        previewEl.innerHTML = `<span class="crumb">${label}</span><span class="arr">→</span><span style="color:var(--muted);font-style:italic">New category here</span>`;
    }

    parentSel.addEventListener('change', updatePreview);
    updatePreview();
</script>
@endpush