<div class="btn-group btn-group-sm" role="group" style="gap: 0.25rem;">
    <a href="{{ route('admin.inquiries.questions.show', $model->id) }}" class="btn btn-sm btn-gold" title="View" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;">
        <i class="fas fa-eye"></i>
    </a>
    <form action="{{ route('admin.inquiries.questions.destroy', $model->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</div>
