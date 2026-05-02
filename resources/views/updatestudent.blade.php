<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-5">
                <h2>Update new student</h2>
                <form action="{{ route('update.student', $data->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label">Name</label>
                        <input type="text" value="{{ $data->name }}" class="form-control" name="username">
                    </div>
                     <div class="mb-4">
                        <label class="form-label">Email</label>
                        <input type="text" value="{{ $data->email }}" class="form-control" name="useremail">
                    </div>
                     <div class="mb-4">
                        <label class="form-label">Age</label>
                        <input type="text"  value="{{ $data->age }}" class="form-control" name="userage">
                    </div>
                     <div class="mb-4">
                        <label class="form-label">City</label>
                        <input type="text"  value="{{ $data->city }}" class="form-control" name="usercity">
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>