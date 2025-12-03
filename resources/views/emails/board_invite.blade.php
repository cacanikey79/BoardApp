<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Undangan Board</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="font-family: 'Poppins', sans-serif; background-color: #f8f9fa; padding: 30px;">
    <div class="container" style="max-width: 600px;">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white text-center">
                <h3>📋 Undangan Bergabung ke Board</h3>
            </div>
            <div class="card-body">
                <p>Halo,</p>
                <p><strong>{{ $inviter->name }}</strong> mengundangmu untuk bergabung ke board berikut:</p>

                <div class="border rounded p-3 mb-3 bg-light">
                    <h5 class="mb-0">{{ $board->title }}</h5>
                </div>

                <p>Untuk melihat dan mengelola tugas di board ini, klik tombol di bawah:</p>
                <div class="text-center">
                    <a href="{{ url('/boards/'.$board->id) }}" class="btn btn-primary" style="padding: 10px 20px; font-size: 16px;">
                        Lihat Board
                    </a>
                </div>

                <hr>
                <p style="font-size: 14px; color: #6c757d;">
                    Jika kamu tidak merasa menerima undangan ini, abaikan saja email ini.
                </p>
            </div>
            <div class="card-footer text-center text-muted">
                Terima kasih telah menggunakan <strong>BoardApp</strong> 💙
            </div>
        </div>
    </div>
</body>
</html>
