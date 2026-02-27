<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Transaksi</div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('transaction') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="amount" class="form-label">Jumlah Transaksi</label>
                            <input type="number" class="form-control" id="amount" name="amount" required min="1">
                        </div>

                        <div class="mb-3">
                            <label for="recipient" class="form-label">Rekening Tujuan</label>
                            <input type="text" class="form-control" id="recipient" name="recipient" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Kirim Transaksi</button>
                    </form>

                    <p class="mt-3">Kembali ke <a href="{{ route('dashboard') }}">Dashboard</a></p>

                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>