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
                <h2>Add new student</h2>
                {{-- @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                       </ul>
                    </div>
                @endif --}}
                <form action="{{ route('addStudent') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-4">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" value="{{ old('username') }}" name="username" required>
                        <span class="text-danger">
                            @error('username')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                     <div class="mb-4">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{ old('useremail') }}" name="useremail" required>
                        <span class="text-danger">
                            @error('useremail')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="email" class="form-control" value="{{ old('userpass') }}" name="userpass" required>
                        <span class="text-danger">
                            @error('userpass')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                     <div class="mb-4">
                        <label class="form-label">Age</label>
                        <input type="number" class="form-control" value="{{ old('userage') }}" name="userage" required min="1"  max="50">
                        <span class="text-danger">
                            @error('userage')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                     {{-- <div class="mb-4">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control" name="usercity">
                    </div> --}}

                    <div class="mb-4">
                        <label class="form-label">City</label>

                            <select class="form-control" name="usercity">
                                <option value="">-- Select City --</option>
                                <option value="Solapur" {{ old('usercity')=='Solapur'?'selected':'' }}>Solapur</option>
                                <option value="Satara" {{ old('usercity')=='Satara'?'selected':'' }}>Satara</option>
                                <option value="Pune" {{ old('usercity')=='Pune'?'selected':'' }}>Pune</option>
                                <option value="Mumbai" {{ old('usercity')=='Mumbai'?'selected':'' }}>Mumbai</option>
                            </select>
                        <span class="text-danger">
                            @error('usercity')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>