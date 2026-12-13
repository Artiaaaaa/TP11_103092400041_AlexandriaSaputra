<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 480px;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="text-center mb-4">Data Mahasiswa (dari Session)</h4>
                <table class="table table-bordered mb-3">
                    <tr>
                        <th style="width: 30%;">Nama</th>
                        <td>{{ $nama }}</td>
                    </tr>
                    <tr>
                        <th>NIM</th>
                        <td>{{ $nim }}</td>
                    </tr>
                </table>
                <a href="{{ route('mahasiswa.form') }}" class="btn btn-secondary w-100">Kembali ke Form</a>
            </div>
        </div>
    </div>
</body>
</html>