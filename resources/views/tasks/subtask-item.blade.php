<li class="rounded-2xl border border-gray-200 bg-slate-50 p-4">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h3 class="font-semibold text-gray-900">{{ $subtask->title }}</h3>
            @if($subtask->description)
                <p class="mt-2 text-sm text-gray-600">{{ Str::limit($subtask->description, 120) }}</p>
            @endif
        </div>
        <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">{{ ucfirst(str_replace('_', ' ', $subtask->status)) }}</span>
    </div>

    @if($subtask->subtasksRecursive->count())
        <ul class="mt-4 space-y-3 pl-5">
            @foreach($subtask->subtasksRecursive as $child)
                @include('tasks.subtask-item', ['subtask' => $child])
            @endforeach
        </ul>
    @endif
</li>