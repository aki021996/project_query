<h1>Student details</h1>
@foreach ($data as $id => $student)
    <h3>Name: {{ $student->name }}</h3>
    <h3>Email: {{ $student->email }}</h3>
    <h3>Age: {{ $student->age }}</h3>
    <h3>City: {{ $student->city }}</h3>
@endforeach