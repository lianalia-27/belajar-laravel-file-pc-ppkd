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
    <h2>Peserta Pelatihan</h2>
    <a href="{{ route('pesertapelatihan.create') }}" class="btn btn-primary mb-2 ms-2">Masukkan Peserta</a>

    <div class="card shadow">
    <div class="card-header bg-primary text-white">
        Data Peserta
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle text-center">
                <thead class="table-dark"></thead>
                    <tr>
                        <th>No</th>
                        <th>Jurusan</th>
                        <th>Nama Lengkap</th>
                        <th>NIK</th>
                        <th>Kartu Keluarga</th>
                        <th>Jenis Kelamin</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Pendidikan Terakhir</th>
                        <th>Nama Sekolah</th>
                        <th>Kejuruan</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Aktivitas Saat Ini</th>
                        <th>Actions</th>
                    </tr>

                    @foreach ($pesertaPelatihan as $index => $v)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $v->jurusan }}</td>
                            <td>{{ $v->nama_lengkap }}</td>
                            <td>{{ $v->nik }}</td>
                            <td>{{ $v->kartu_keluarga }}</td>
                            <td>{{ $v->jenis_kelamin }}</td>
                            <td>{{ $v->tempat_lahir }}</td>
                            <td>{{ $v->tanggal_lahir }}</td>
                            <td>{{ $v->pendidikan_terakhir }}</td>
                            <td>{{ $v->nama_sekolah }}</td>
                            <td>{{ $v->kejuruan }}</td>
                            <td>{{ $v->no_hp }}</td>
                            <td>{{ $v->email }}</td>
                            <td>{{ $v->aktivitas_saat_ini }}</td>
                            <td>
                                <a href="{{ route('pesertapelatihan.edit', $v->id) }}"
                                    class="btn btn-warning btn-sm">Edit</a>
                                    
                                <form action="{{ route('pesertapelatihan.destroy', $v->id) }}" method="post"
                                    onclick="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </table>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
