@extends('layouts.app')

@section('content')
<h2>Add Student</h2>

<form method="POST" action="{{ route('students.store') }}">
  @csrf
  <p>
    <label>Name:</label><br>
    <input type="text" name="name" required>
  </p>
  <p>
    <label>Email:</label><br>
    <input type="email" name="email" required>
  </p>
  <p>
    <label>Age:</label><br>
    <input type="number" name="age" required>
  </p>
  <p>
    <button type="submit">Add</button>
    <a href="{{ route('students.index') }}">Cancel</a>
  </p>
</form>
@endsection
