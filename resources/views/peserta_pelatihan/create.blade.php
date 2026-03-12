<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <h3>Create Peserta Pelatihan</h3>
    <form action="{{ route('pesertapelatihan.store') }}" method="post">
        @csrf
        <label for="jurusan">Jurusan:</label><br>
        <input type="text" name="jurusan" required><br>
        <label for="nama_lengkap">Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" required><br>
        <label for="nik">NIK:</label><br>
        <input type="number" name="nik" required><br>
        <label for="kartu_keluarga">Kartu Keluarga:</label><br>
        <input type="text" name="kartu_keluarga" required><br>
        <label for="jenis_kelamin">Jenis Kelamin:</label><br>
        <select name="jenis_kelamin" required>
            <option value="">Pilih Jenis Kelamin</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select><br>
        <label for="tempat_lahir">Tempat Lahir:</label><br>
        <input type="text" name="tempat_lahir" required><br>
        <label for="tanggal_lahir">Tanggal Lahir:</label><br>
        <input type="date" name="tanggal_lahir" required><br>
        <label for="pendidikan_terakhir">Pendidikan Terakhir:</label><br>
        <input type="text" name="pendidikan_terakhir" required><br>
        <label for="nama_sekolah">Nama Sekolah:</label><br>
        <input type="text" name="nama_sekolah" required><br>
        <label for="kejuruan">Kejuruan:</label><br>
        <input type="text" name="kejuruan" required><br>
        <label for="no_hp">No. HP:</label><br>
        <input type="number" name="no_hp" required><br>
        <label for="email">Email:</label><br>
        <input type="email" name="email" required><br>
        <label for="aktivitas_saat_ini">Aktivitas Saat Ini:</label><br>
        <input type="text" name="aktivitas_saat_ini" required><br>
        <button type="submit">Simpan</button>
    </form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
