<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register SmartBovine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .register-card { max-width: 400px; margin-top: 100px; border-radius: 15px; }
        .btn-success { background-color: #2E7D32; border: none; }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="card register-card shadow-sm p-4">
            <h3 class="text-center mb-4 text-success">Daftar SmartBovine</h3>
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('web.register.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Daftar Sekarang</button>
            </form>
        </div>
    </div>
</body>
</html>