{{-- resources/views/categories/_tree_node.blade.php --}}
<li class="tree-node">
    <div class="tree-item depth-{{ $node->depth }}">
        <button class="toggle-btn {{ $node->children->isEmpty() ? 'leaf' : '' }}">−</button>

        <span class="badge-depth badge-{{ min($node->depth, 4) }}">
            {{ ['Brand','Type','Fuel','Colour','Variant'][$node->depth] ?? 'L'.($node->depth+1) }}
        </span>

        <span class="item-name">{{ $node->name }}</span>

        <span class="depth-pill">depth {{ $node->depth }}</span>

        <div class="item-actions">
            <a href="{{ route('categories.create', ['parent_id' => $node->id]) }}"
               class="btn btn-sm btn-outline" title="Add child">+ Child</a>
            <a href="{{ route('categories.edit', $node) }}"
               class="btn btn-sm btn-outline">Edit</a>
            <form method="POST" action="{{ route('categories.destroy', $node) }}"
                  onsubmit="return confirm('Delete {{ $node->name }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Del</button>
            </form>
        </div>
    </div>

    @if($node->children->isNotEmpty())
        <ul class="tree-children">
            @foreach($node->children as $child)
                @include('categories._tree_node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
