@props([
    'editUrl' => null,
    'deleteUrl' => null,
    'editAttributes' => null,
])

<div class="d-flex gap-1">
    @if ($editUrl)
        <a href="{{ $editUrl ?? '#' }}"
            @if (is_array($editAttributes)) @foreach ($editAttributes as $attr => $val)
            {{ $attr }}="{{ $val }}"
        @endforeach @endif
            class="btn btn-icon btn-warning" title="Edit">
            <i class="fas fa-edit"></i>
        </a>
    @endif

    @if ($deleteUrl)
        <form action="{{ $deleteUrl }}" method="POST" onsubmit="return confirmDelete(event)">
            @csrf
            @method('DELETE')
            <button type="submit" id="delete-btn" class="btn btn-icon btn-danger" title="Hapus">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    @endif
    {{ $slot }}
</div>
