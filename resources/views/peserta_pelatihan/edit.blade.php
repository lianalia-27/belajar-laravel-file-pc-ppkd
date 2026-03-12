<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h3>Edit Peserta Pelatihan</h3>
    <form action="{{ route('pesertapelatihan.update', $peserta->id) }}" method="post">
        @csrf
        @method('PUT')
        <label for="jurusan">Jurusan:</label><br>
        <input type="text" name="jurusan" value="{{ $peserta->jurusan }}" required><br>
        <label for="nama_lengkap">Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" value="{{ $peserta->nama_lengkap }}" required><br>
        <label for="nik">NIK:</label><br>
        <input type="number" name="nik" value="{{ $peserta->nik }}" required><br>
        <label for="kartu_keluarga">Kartu Keluarga:</label><br>
        <input type="text" name="kartu_keluarga" value="{{ $peserta->kartu_keluarga }}" required><br>
        <label for="jenis_kelamin">Jenis Kelamin:</label><br>
        <select name="jenis_kelamin" required>
            <option value="">Pilih Jenis Kelamin</option>
            <option value="Laki-laki" {{ $peserta->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ $peserta->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select><br>
        <label for="tempat_lahir">Tempat Lahir:</label><br>
        <input type="text" name="tempat_lahir" value="{{ $peserta->tempat_lahir }}" required><br>
        <label for="tanggal_lahir">Tanggal Lahir:</label><br>
        <input type="date" name="tanggal_lahir" value="{{ $peserta->tanggal_lahir }}" required><br>
        <label for="pendidikan_terakhir">Pendidikan Terakhir:</label><br>
        <input type="text" name="pendidikan_terakhir" value="{{ $peserta->pendidikan_terakhir }}" required><br>
        <label for="nama_sekolah">Nama Sekolah:</label><br>
        <input type="text" name="nama_sekolah" value="{{ $peserta->nama_sekolah }}" required><br>
        <label for="kejuruan">Kejuruan:</label><br>
        <input type="text" name="kejuruan" value="{{ $peserta->kejuruan }}" required><br>
        <label for="no_hp">No. HP:</label><br>
        <input type="number" name="no_hp" value="{{ $peserta->no_hp }}" required><br>
        <label for="email">Email:</label><br>
        <input type="email" name="email" value="{{ $peserta->email }}" required><br>
        <label for="aktivitas_saat_ini">Aktivitas Saat Ini:</label><br>
        <input type="text" name="aktivitas_saat_ini" value="{{ $peserta->aktivitas_saat_ini }}" required><br>
        <button type="submit">Simpan</button>
    </form>

</body>

</html>
