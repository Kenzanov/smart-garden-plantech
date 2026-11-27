
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Garden - Daftar Zona</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px;
            font-family: Arial, sans-serif;
            background: #f4f7f4;
            color: #26352b;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        h1 {
            margin: 0 0 8px;
        }

        .subtitle {
            color: #718075;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            background: #247447;
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e8eee9;
        }

        th {
            color: #66756a;
            font-size: 13px;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e4f5e9;
            color: #237343;
            font-size: 12px;
        }

        .inactive {
            background: #eee;
            color: #666;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .detail {
            background: #e2f5e7;
            color: #287340;
        }

        .edit {
            background: #e9f0ff;
            color: #315aab;
        }

        .delete {
            background: #ffeaea;
            color: #c43b3b;
        }

        .success {
            background: #e2f5e7;
            color: #287340;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            padding: 40px;
            text-align: center;
            color: #777;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Smart Garden</h1>
            <p class="subtitle">Manajemen zona tanaman</p>
        </div>

        <a href="{{ route('zones.create') }}" class="btn">
            + Tambah Zona
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        @if($zones->count() > 0)

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Zona</th>
                    <th>Jenis Tanaman</th>
                    <th>Kelembapan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($zones as $zone)
                <tr>
                    <td>{{ $zone->id }}</td>
                    <td>{{ $zone->name }}</td>
                    <td>{{ $zone->plant_type }}</td>
                    <td>
                        {{ $zone->soil_moisture !== null
                            ? $zone->soil_moisture . '%'
                            : '-' }}
                    </td>
                    <td>
                        @if($zone->status)
                            <span class="badge">Aktif</span>
                        @else
                            <span class="badge inactive">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('zones.show', $zone) }}"
                               class="btn btn-primary">Detail</a>

                            <a href="{{ route('zones.edit', $zone) }}"
                               class="btn btn-secondary">Edit</a>

                            <form action="{{ route('zones.destroy', $zone) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus zona ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @else

        <div class="empty">
            <h3>Belum ada zona tanaman</h3>
            <p>Silakan tambahkan zona pertama kamu.</p>
            <a href="{{ route('zones.create') }}" class="btn">
                Tambah Zona
            </a>
        </div>

        @endif

    </div>
</div>

</body>
</html>
