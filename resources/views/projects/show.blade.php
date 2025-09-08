<h1>Project Details</h1>
<p><strong>Name:</strong> {{ $project->name }}</p>
<p><strong>Roll Number:</strong> {{ $project->roll_number }}</p>
<p><strong>Class:</strong> {{ $project->class }}</p>

<a href="{{ route('projects.index') }}">Back</a>
