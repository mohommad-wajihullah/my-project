<h1>Projects</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="{{ route('projects.create') }}">+ Create Project</a>

<ul>
    @foreach($projects as $project)
        <li>
            {{ $project->name }} - {{ $project->roll_number }} - {{ $project->class }}
            <a href="{{ route('projects.show', $project->id) }}">View</a>
            <a href="{{ route('projects.edit', $project->id) }}">Edit</a>

            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </li>
    @endforeach
</ul>
