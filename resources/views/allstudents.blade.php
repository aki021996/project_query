<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>All students</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>All Students Data</h1>
                <a href="newstudent" class="btn btn-success btn-sm mb-3">Add New</a>
                <table class="table table-bordered  table-striped">
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>email</th>
                        <th>age</th>
                        <th>city</th>
                        <th>view</th>
                        <th>Delete</th>
                        <th>Update</th>
                    </tr>
                    @foreach ($data as $id => $user )
                    <tr>
                        <td> {{ $user->id }}</td>
                        <td> {{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->age }}</td>
                        <td>{{ $user->city }}</td>
                        <td><a href="{{ route('view.student',$user->id) }}" class="btn btn-info btn-sm">view</a></td>
                        <td><a href="{{ route('delete.student',$user->id) }}" class="btn btn-danger btn-sm">Delete</a></td>
                        <td><a href="{{ route('update.page',$user->id) }}" class="btn btn-warning btn-sm">Update</a></td>
                    </tr>
                    @endforeach
                </table>
                <div class="mt-2">
                {{ $data->links() }}
                </div>
            </div>

        </div>

    </div>

    

</body>
</html>

{{-- <h1>All Students Data</h1>

@foreach ($data as $id => $user )
    <h3>
        {{ $user->name }} | 
        {{ $user->email }} |
        {{ $user->age }} |
        {{ $user->city }}
    </h3>
@endforeach --}}