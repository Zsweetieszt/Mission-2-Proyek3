<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            background: #f5f5f5; 
        }
        .container { 
            max-width: 900px; 
            margin: 20px auto; 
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
        .actions { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 20px; 
            align-items: center; 
        }
        .btn { 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
            border: none; 
            cursor: pointer; 
        }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn:hover { opacity: 0.9; }
        
        .search-box { display: flex; gap: 10px; }
        .search-box input { 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            width: 250px; 
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #ddd; 
        }
        th { 
            background: #f8f9fa; 
            font-weight: 600; 
            color: #495057; 
        }
        tr:hover { background: #f8f9fa; }
        
        .action-links { display: flex; gap: 10px; }
        .action-links a { 
            padding: 5px 10px; 
            text-decoration: none; 
            border-radius: 3px; 
            font-size: 12px; 
        }
        .detail { background: #17a2b8; color: white; }
        .edit { background: #ffc107; color: #212529; }
        .delete { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sistem Informasi Mahasiswa</h1>
            <p>Kelola data mahasiswa dengan mudah</p>
        </div>

        <div class="actions">
            <a href="/mahasiswa/create" class="btn btn-primary">+ Tambah Mahasiswa</a>
            
            <form action="/mahasiswa/search" method="get" class="search-box">
                <input type="text" name="keyword" value="<?= $keyword ?? '' ?>" 
                       placeholder="Cari NIM, Nama, atau Jurusan">
                <button type="submit" class="btn btn-success">Cari</button>
                <a href="/mahasiswa/list" class="btn btn-warning">Reset</a>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mahasiswa as $mhs): ?>
                <tr>
                    <td><strong><?= $mhs['nim']; ?></strong></td>
                    <td><?= $mhs['nama']; ?></td>
                    <td><?= $mhs['jurusan']; ?></td>
                    <td>
                        <div class="action-links">
                            <a href="/mahasiswa/detail/<?= $mhs['nim']; ?>" class="detail">Detail</a>
                            <a href="/mahasiswa/edit/<?= $mhs['nim']; ?>" class="edit">Edit</a>
                            <a href="/mahasiswa/delete/<?= $mhs['nim']; ?>" class="delete"
                               onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>