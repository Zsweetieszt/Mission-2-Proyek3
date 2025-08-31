<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            background: #f5f5f5; 
        }
        .container { 
            max-width: 500px; 
            margin: 50px auto; 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            color: #333; 
        }
        .detail-card { 
            border: 1px solid #e0e0e0; 
            border-radius: 8px; 
            overflow: hidden; 
        }
        .detail-row { 
            display: flex; 
            border-bottom: 1px solid #f0f0f0; 
        }
        .detail-row:last-child { border-bottom: none; }
        .label { 
            background: #f8f9fa; 
            padding: 15px 20px; 
            width: 140px; 
            font-weight: 600; 
            color: #495057; 
        }
        .value { 
            padding: 15px 20px; 
            flex: 1; 
        }
        .back-btn { 
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            padding: 10px; 
            background: #6c757d; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
        }
        .back-btn:hover { background: #5a6268; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Detail Mahasiswa</h2>
        </div>

        <div class="detail-card">
            <div class="detail-row">
                <div class="label">NIM</div>
                <div class="value"><?= $mhs['nim']; ?></div>
            </div>
            <div class="detail-row">
                <div class="label">Nama</div>
                <div class="value"><?= $mhs['nama']; ?></div>
            </div>
            <div class="detail-row">
                <div class="label">Jurusan</div>
                <div class="value"><?= $mhs['jurusan']; ?></div>
            </div>
        </div>

        <a href="/mahasiswa/list" class="back-btn">← Kembali ke Daftar</a>
    </div>
</body>
</html>