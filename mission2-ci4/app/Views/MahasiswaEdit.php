<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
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
        .form-group { 
            margin-bottom: 20px; 
        }
        .form-group label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: 600; 
            color: #555; 
        }
        .form-group input { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            font-size: 14px; 
        }
        .form-group input:focus { 
            border-color: #28a745; 
            outline: none; 
        }
        .form-group input[readonly] { 
            background: #f8f9fa; 
            color: #6c757d; 
        }
        .btn-update { 
            width: 100%; 
            padding: 12px; 
            background: #28a745; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            font-size: 16px; 
            cursor: pointer; 
        }
        .btn-update:hover { background: #218838; }
        .back-link { 
            display: block; 
            text-align: center; 
            margin-top: 15px; 
            color: #6c757d; 
            text-decoration: none; 
        }
        .back-link:hover { color: #495057; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Edit Data Mahasiswa</h2>
        </div>

        <form action="/mahasiswa/update/<?= $mhs['nim']; ?>" method="post">
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" name="nim" value="<?= $mhs['nim']; ?>" readonly>
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" value="<?= $mhs['nama']; ?>" required>
            </div>

            <div class="form-group">
                <label for="jurusan">Program Studi</label>
                <input type="text" name="jurusan" value="<?= $mhs['jurusan']; ?>" required>
            </div>

            <button type="submit" class="btn-update">Update Data</button>
        </form>

        <a href="/mahasiswa/list" class="back-link">← Kembali ke Daftar</a>
    </div>
</body>
</html>