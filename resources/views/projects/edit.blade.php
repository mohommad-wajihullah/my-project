<h1>Edit Project</h1>

<form action="{{ route('projects.update', $project->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $project->name }}" required>
    <input type="text" name="roll_number" value="{{ $project->roll_number }}" required>
    <input type="text" name="class" value="{{ $project->class }}" required>
    <button type="submit">Update</button>
</form>
<a href="{{ route('projects.index') }}">Back</a>