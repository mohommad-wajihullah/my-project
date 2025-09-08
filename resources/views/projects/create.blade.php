<h1>Create Project</h1>

<form action="{{ route('projects.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Name" required>
    <input type="text" name="roll_number" placeholder="Roll Number" required>
    <input type="text" name="class" placeholder="Class" required>
    <button type="submit">Save</button>
</form>
<a href="{{ route('projects.index') }}">Back</a>
