<div class="action-btns">
    @isset($show)
    <a href="{{ $show }}" class="btn-action btn-view" title="View">
        <i class="fas fa-eye"></i>
    </a>
    @endisset

    @isset($edit)
    <a href="{{ $edit }}" class="btn-action btn-edit" title="Edit">
        <i class="fas fa-pen"></i>
    </a>
    @endisset

    @isset($delete)
    <button type="button" class="btn-action btn-delete delete-btn" title="Delete" 
            data-delete-url="{{ $delete }}" data-delete-id="{{ $row->id ?? '' }}">
        <i class="fas fa-trash"></i>
    </button>
    @endisset
</div>
