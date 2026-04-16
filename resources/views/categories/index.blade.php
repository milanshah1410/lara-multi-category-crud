@extends('layouts.app')

@section('title', 'All Categories')

@push('styles')
<style>
    /* Tree */
    .tree-root  { list-style: none; }
    .tree-node  { position: relative; }
    .tree-item  { display: flex; align-items: center; gap: .6rem; padding: .5rem .75rem; border-radius: 8px; transition: background .12s; cursor: default; }
    .tree-item:hover { background: #f1f5f9; }
    .tree-item.depth-0 { font-weight: 600; font-size: 1rem; }
    .tree-item.depth-1 { font-size: .93rem; }
    .tree-item.depth-2 { font-size: .88rem; }
    .tree-item.depth-3 { font-size: .84rem; color: var(--muted); }

    .tree-children { list-style: none; padding-left: 1.6rem; border-left: 2px solid var(--border); margin-left: 1rem; }

    .toggle-btn { background: none; border: 1px solid var(--border); border-radius: 4px; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--muted); font-size: 11px; flex-shrink: 0; transition: all .15s; }
    .toggle-btn:hover { background: var(--bg); border-color: var(--brand); color: var(--brand); }
    .toggle-btn.leaf { visibility: hidden; }

    .badge-depth { font-size: .7rem; padding: .15rem .5rem; border-radius: 20px; font-weight: 500; }
    .badge-0 { background: #eff4ff; color: var(--brand); }
    .badge-1 { background: #f0fdf4; color: #15803d; }
    .badge-2 { background: #fefce8; color: #a16207; }
    .badge-3 { background: #fdf4ff; color: #7e22ce; }
    .badge-4 { background: #fff1f2; color: #be185d; }

    .item-name { flex: 1; }
    .item-actions { opacity: 0; display: flex; gap: .3rem; transition: opacity .12s; }
    .tree-item:hover .item-actions { opacity: 1; }

    /* Depth indicator */
    .depth-pill { font-size: .68rem; background: var(--bg); border: 1px solid var(--border); border-radius: 20px; padding: .1rem .45rem; color: var(--muted); }

    /* Stats bar */
    .stats-bar { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.75rem; }
    .stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1rem 1.25rem; }
    .stat-card .num { font-size: 1.75rem; font-weight: 700; color: var(--brand); }
    .stat-card .lbl { font-size: .8rem; color: var(--muted); }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Category Tree</div>
        <div class="page-sub">Manage multilevel categories (Brand → Type → Fuel → Colour…)</div>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Add Category</a>
</div>

{{-- Stats --}}
@php
    $all   = \App\Models\Category::active()->get();
    $roots = $all->whereNull('parent_id');
    $maxD  = $all->max('depth') ?? 0;
    $leaves= $all->filter(fn($c) => $c->isLeaf())->count();
@endphp

<div class="card">
    <div class="card-header">
        <span style="font-weight:600">Category Hierarchy</span>
        <div style="display:flex;gap:.5rem">
            <button class="btn btn-sm btn-outline" id="expandAll">Expand All</button>
            <button class="btn btn-sm btn-outline" id="collapseAll">Collapse All</button>
        </div>
    </div>
    <div class="card-body">
        @if($roots->isEmpty())
            <p style="color:var(--muted);text-align:center;padding:2rem">No categories yet. <a href="{{ route('categories.create') }}">Create the first one.</a></p>
        @else
            <ul class="tree-root" id="categoryTree">
                @foreach($roots as $root)
                    @include('categories._tree_node', ['node' => $root])
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.toggle-btn:not(.leaf)').forEach(btn => {
    btn.addEventListener('click', () => {
        const li      = btn.closest('.tree-node');
        const sub     = li.querySelector(':scope > ul');
        const hidden  = sub && sub.style.display === 'none';
        if (sub) sub.style.display = hidden ? '' : 'none';
        btn.textContent = hidden ? '−' : '+';
    });
});

document.getElementById('expandAll').addEventListener('click', () => {
    document.querySelectorAll('.tree-children').forEach(u => u.style.display = '');
    document.querySelectorAll('.toggle-btn:not(.leaf)').forEach(b => b.textContent = '−');
});
document.getElementById('collapseAll').addEventListener('click', () => {
    document.querySelectorAll('.tree-children').forEach(u => u.style.display = 'none');
    document.querySelectorAll('.toggle-btn:not(.leaf)').forEach(b => b.textContent = '+');
});
</script>
@endpush
