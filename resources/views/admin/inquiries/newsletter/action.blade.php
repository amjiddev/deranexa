<div class="btn-group btn-group-sm" role="group" style="gap: 0.25rem;">
    <a href="{{ route('admin.inquiries.newsletter.show', $model->id) }}" class="btn btn-sm btn-gold" title="View" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;">
        <i class="fas fa-eye"></i>
    </a>
    <button type="button" class="btn btn-sm toggle-status-btn" 
            data-id="{{ $model->id }}" 
            title="{{ $model->isActive() ? 'Disable' : 'Enable' }}"
            style="padding: 0.35rem 0.6rem; font-size: 0.75rem; background-color: {{ $model->isActive() ? '#fbbf24' : '#22c55e' }}; color: #000; border: none;">
        <i class="fas fa-{{ $model->isActive() ? 'ban' : 'check' }}"></i>
    </button>
    <form action="{{ route('admin.inquiries.newsletter.destroy', $model->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</div>
