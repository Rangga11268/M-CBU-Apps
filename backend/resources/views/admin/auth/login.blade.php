<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Login Admin — M-CBU Apps</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta21/dist/css/tabler.min.css">
</head>
<body class="d-flex flex-column" style="background: #F8FAFC;">
<div class="page page-center">
    <div class="container container-tight py-4">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center gap-3 mb-2">
                <img src="{{ asset('images/mgi-logo.svg') }}" alt="MGI" height="40">
                <img src="{{ asset('images/cbu-logo.png') }}" alt="CBU" height="40">
            </div>
            <h1 style="color:#0D3B8E; font-weight:800;">M-CBU Apps <span class="badge bg-warning text-dark">Admin</span></h1>
        </div>
        <div class="card card-md">
            <div class="card-body">
                <h2 class="h2 text-center mb-4">Masuk Panel Admin</h2>
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('admin.login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', 'admin@cbu.test') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="btn w-100" style="background:#F6B922; color:#0F172A; font-weight:700;">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
