@extends('layouts.app')

@section('content')
<h2>Edit Student</h2>

<form method="POST" action="{{ route('students.update',$student->id) }}">
  @csrf
  @method('PUT')
  <p>
    <label>Name:</label><br>
    <input type="text" name="name" value="{{ $student->name }}" required>
  </p>
  <p>
    <label>Email:</label><br>
    <input type="email" name="email" value="{{ $student->email }}" required>
  </p>
  <p>
    <label>Age:</label><br>
    <input type="number" name="age" value="{{ $student->age }}" required>
  </p>
  <p>
    <button type="submit">Update</button>
    <a href="{{ route('students.index') }}">Cancel</a>
  </p>
</form>
@endsection
