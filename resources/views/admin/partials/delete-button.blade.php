{{-- Кнопка удаления: HTML-форма умеет только GET/POST, поэтому метод DELETE передаём через @method --}}
<form action="{{ $action }}" method="POST" class="d-inline"
      onsubmit="return confirm(@js($confirm ?? 'Удалить запись?'))">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm" title="Удалить">
        <i class="fas fa-trash"></i>{{ isset($label) ? ' '.$label : '' }}
    </button>
</form>
