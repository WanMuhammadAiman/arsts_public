<div>



    @if ($students->isEmpty())
        <p class="text-muted">No students enrolled in this course yet.</p>
    @else
        <ul class="list-group">
            @foreach ($students as $item)
                <li class="list-group-item d-flex justify-content-between align-items-center"
                    wire:key="enrolled-student-{{ $item->student_id }}">
                    <div>
                        <strong>{{ $item->student->name }}</strong><br>
                        <small>{{ $item->student->email }}</small>
                    </div>
                    <button wire:click="remove({{ $item->student_id }})" class="btn btn-sm btn-danger">
                        Remove
                    </button>
                </li>
            @endforeach
        </ul>
    @endif
</div>
