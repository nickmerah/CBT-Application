<a class="btn btn-warning btn-sm" href="{{ route('support.examsresult', $result->rid) }}" target="blank">
    <i class="fas fa-eye"></i>
</a>

<form action="{{ route('support.deletexamsresult', $result->rid) }}"
    method="POST"
    class="ajax-delete-form"
    style="display:inline;">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger btn-sm" type="submit">
        <i class="fas fa-trash"></i>
    </button>
</form>