@extends('layout')

@section('content')
    <div class="card mt-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h3>Add New User</h3>
            <a href="{{ route('user.index') }}" class="btn btn-light btn-sm">← Back to Users</a>
        </div>

        <div class="card-body">

            <form action="{{ route('user.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label">Name</label>
                    <input type="text" name="username" id="username" class="form-control @error('username') is-invalid
                    @enderror" value="{{ old('username') }}" required>
                    <span class="text-danger">
                        @error('username')
                            {{ $message }}
                        @enderror
                    </span>
                </div>

                <div class="mb-3">
                    <label for="useremail" class="form-label">Email</label>
                    <input type="email" name="useremail" id="useremail" class="form-control @error('useremail') is-invalid
                    @enderror" value="{{ old('useremail') }}" required>
                    <span class="text-danger">
                        @error('useremail')
                            {{ $message }}
                        @enderror
                    </span>
                </div>


                <div class="mb-3">
                    <label for="userage" class="form-label">Age</label>
                    <input type="number" name="userage" id="userage" class="form-control @error('userage') is-invalid
                    @enderror" value="{{ old('userage') }}" required>
                    <span class="text-danger">
                        @error('userage')
                            {{ $message }}
                        @enderror
                    </span>
                </div>


                <div class="mb-3">
                    <label for="usercity" class="form-label">City</label>
                    <input type="text" name="usercity" id="usercity" class="form-control @error('usercity') is-invalid
                    @enderror" value="{{ old('usercity') }}" required>
                    <span class="text-danger">
                        @error('usercity')
                            {{ $message }}
                        @enderror
                    </span>
                </div>


                <button type="submit" class="btn btn-primary">Add User</button>
            </form>
        </div>
    </div>
@endsection