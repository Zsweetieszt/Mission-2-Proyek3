<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background: #f9f9f9; 
        }
        .wrapper { 
            max-width: 800px; 
            margin: 0 auto; 
            background: white; 
            padding: 25px; 
            border-radius: 6px; 
            box-shadow: 0 1px 5px rgba(0,0,0,0.1); 
        }
        h2 { 
            text-align: center; 
            color: #444; 
            margin-bottom: 25px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 10px; 
            text-align: center; 
        }
        th { 
            background: #e9ecef; 
            font-weight: 600; 
            color: #495057; 
        }
        tbody tr:nth-child(even) { 
            background: #f8f9fa; 
        }
        tbody tr:hover { 
            background: #e3f2fd; 
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Daftar Mahasiswa</h2>
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mahasiswa as $mhs): ?>
                <tr>
                    <td><?= $mhs['nim']; ?></td>
                    <td><?= $mhs['nama']; ?></td>
                    <td><?= $mhs['jurusan']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>