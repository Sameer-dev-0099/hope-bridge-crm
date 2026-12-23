<p>Hi {{ $owner->name }},</p>

<p>Here are your follow-up tasks due today or overdue:</p>

<ul>
    @foreach ($tasks as $task)
        <li>
            <strong>{{ $task->title }}</strong>
            @if ($task->contact)
                — Contact: {{ $task->contact->full_name }}
            @endif
            (Due: {{ $task->due_date?->format('M d, Y') }}
            @if ($task->is_overdue)
                — <strong>OVERDUE</strong>
            @endif
            )
        </li>
    @endforeach
</ul>

<p>— Hope Bridge Foundation CRM</p>