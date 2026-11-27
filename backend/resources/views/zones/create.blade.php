
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Zona - Smart Garden</title>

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

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d6ded7;
            border-radius: 8px;
            font-size: 15px;
        }

        .btn {
            padding: 12px 16px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .primary {
            background: #247447;
            color: white;
        }

        .secondary {
            background: #e9eee9;
            color: #26352b;
        }

        .error {
            background: #ffeded;
            color: #a32c2c;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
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
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card">

        <h1>Tambah Zona</h1>
        <p>Masukkan informasi zona tanaman baru.</p>

        @if($errors->any())
            <div class="error">
                <strong>Periksa input berikut:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('zones.store') }}" method="POST">
            @csrf

            <label>Nama Zona</label>
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Contoh: Zona A"
                   required>

            <label>Jenis Tanaman</label>
            <input type="text"
                   name="plant_type"
                   value="{{ old('plant_type') }}"
                   placeholder="Contoh: Selada"
                   required>

            <label>Kelembapan Tanah (%)</label>
            <input type="number"
                   name="soil_moisture"
                   value="{{ old('soil_moisture') }}"
                   min="0"
                   max="100"
                   placeholder="0 - 100">

            <label>Status Zona</label>
            <select name="status">
                <option value="1" selected>Aktif</option>
                <option value="0">Nonaktif</option>
            </select>

            <div class="actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Zona
                </button>

                <a href="{{ route('zones.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>
