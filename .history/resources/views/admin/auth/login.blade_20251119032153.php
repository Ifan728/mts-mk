@extends('layout')

@section('title', 'Login Admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h2 class="section-title mb-3 text-center">Login Admin</h2>

            @if(session('error'))
                <div class="alert alert-danger small">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control"
                                   value="{{ old('username') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Login
                        </button>

                        <p class="small text-muted mt-3 mb-0">
                            Gunakan akun admin yang telah ditentukan. Untuk demo:
                            <br>Username: <code>admin</code>,
                            Password: <code>admin123</code> (bisa kamu ganti di controller).
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
