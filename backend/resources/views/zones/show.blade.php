<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Zona - Smart Garden</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f4;
            padding: 40px;
            margin: 0;
            color: #26352b;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        h1 {
            margin-top: 0;
        }

        .detail {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 12px 16px;
            margin-top: 20px;
        }

        .detail dt {
            font-weight: bold;
        }

        .detail dd {
            margin: 0;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 13px;
            color: white;
            background: #247447;
        }

        .badge.inactive {
            background: #a32c2c;
        }

        .btn {
            padding: 12px 16px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .secondary {
            background: #e9eee9;
            color: #26352b;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        @media(max-width:600px) {
            body {
                padding: 20px;
            }

            .detail {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card">

        <h1>Detail Zona</h1>
        <p>Informasi lengkap zona tanaman.</p>

        <dl class="detail">
            <dt>Nama Zona</dt>
            <dd>{{ $zone->name }}</dd>

            <dt>Jenis Tanaman</dt>
            <dd>{{ $zone->plant_type }}</dd>

            <dt>Kelembapan Tanah</dt>
            <dd>{{ $zone->soil_moisture === null ? '-' : $zone->soil_moisture . '%' }}</dd>

            <dt>Status</dt>
            <dd>
                <span class="badge {{ $zone->status ? '' : 'inactive' }}">
                    {{ $zone->status ? 'Aktif' : 'Nonaktif' }}
                </span>
            </dd>

            <dt>Tanggal Dibuat</dt>
            <dd>{{ $zone->created_at }}</dd>

            <dt>Terakhir Diperbarui</dt>
            <dd>{{ $zone->updated_at }}</dd>
        </dl>

        <div class="actions">
            <a href="{{ route('zones.index') }}" class="btn secondary">
                Kembali ke Daftar Zona
            </a>
        </div>

    </div>
</div>

</body>
</html>
