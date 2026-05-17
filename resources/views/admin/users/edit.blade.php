<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #eef7f5; margin: 0; color: #123; }
        .container { max-width: 720px; margin: 32px auto; padding: 24px; background: white; border-radius: 8px; }
        h1 { margin-top: 0; color: #0f766e; }
        label { display: block; margin-top: 14px; font-weight: 600; }
        input, select { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #b7d7d1; border-radius: 6px; }
        .checkbox { display: flex; gap: 10px; align-items: center; }
        .checkbox input { width: auto; }
        .actions { display: flex; gap: 10px; margin-top: 22px; }
        .btn { padding: 10px 14px; border-radius: 6px; text-decoration: none; border: 0; cursor: pointer; }
        .btn-primary { background: #0f766e; color: white; }
        .btn-secondary { background: #e5e7eb; color: #111827; }
        .error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-theme.css') }}">
</head>
<body>
    <div class="container">
        <h1>Edit User</h1>
        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('admin.users.form', ['user' => $user])
            <div class="actions">
                <button class="btn btn-primary" type="submit">Update</button>
                <a class="btn btn-secondary" href="{{ route('dashboard.admin') }}">Kembali</a>
            </div>
        </form>
    </div>
    <script src="{{ asset('js/global-loading.js') }}"></script>
    <script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>


