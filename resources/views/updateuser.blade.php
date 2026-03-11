@extends('layout')

@section('content')
    <div class="card mt-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h3>Edit User</h3>
            <a href="{{ route('user.index') }}" class="btn btn-light btn-sm">← Back to Users</a>
        </div>

        <div class="card-body">

            <form action="{{ route('user.update',['user' => $user->id]) }}" method="POST">
                @csrf
                @method('PUT')  

                <div class="mb-3">
                    <label for="username" class="form-label">Name</label>
                    <input type="text" name="username" id="username" class="form-control @error('username') is-invalid
                        @enderror" value="{{ old('username',$user->name) }}" required>
                    @error('username')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="useremail" class="form-label">Email</label>
                    <input type="email" name="useremail" id="useremail" class="form-control @error('useremail') is-invalid
                    @enderror" value="{{ old('useremail',$user->email) }}" required>
                    @error('useremail')
                        <span class="text-danger">
                        {{ $message }}
                        </span>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="userage" class="form-label">Age</label>
                    <input type="number" name="userage" id="userage" class="form-control @error('userage') is-invalid
                    @enderror" value="{{ old('userage',$user->age) }}" required>
                    @error('userage')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="usercity" class="form-label">City</label>
                    <input type="text" name="usercity" id="usercity" class="form-control @error('usercity') is-invalid
                    @enderror" value="{{ old('usercity',$user->city) }}" required>
                    @error('usercity')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                    @enderror
                </div>


                <button type="submit" class="btn btn-primary">Update User</button>
            </form>
        </div>
    </div>
@endsection