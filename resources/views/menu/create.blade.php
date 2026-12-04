
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Menu</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @include('partials.navbar')

    <div class="input-container">
        <div class="title">
            <h1>Add Menu</h1>
            <p>Enter restaurant food and drink information.</p>
        </div>

        <div class="card">
            <form method="POST"
                  action="{{ route('menu.store') }}"
                  enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Menu Name</label>
                    <input type="text"
                           name="nama_menu"
                           value="{{ old('nama_menu') }}"
                           placeholder="Enter menu name"
                           required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="kategori" required>
                        <option value="">Select Category</option>
                        <option value="Food"
                            @selected(old('kategori') == 'Food')>
                            Food
                        </option>
                        <option value="Drink"
                            @selected(old('kategori') == 'Drink')>
                            Drink
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="deskripsi"
                              rows="4"
                              placeholder="Enter menu description">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Price (Rp)</label>
                    <input type="number"
                           name="harga"
                           value="{{ old('harga') }}"
                           placeholder="Example: 25000"
                           min="0"
                           step="0.01"
                           required>
                </div>

                <div class="form-group">
                    <label>Allergen Information</label>
                    <input type="text"
                           name="alergen"
                           value="{{ old('alergen') }}"
                           placeholder="Example: Milk, Eggs, Nuts">
                </div>

                <div class="form-group">
                    <label>Halal Status</label>
                    <select name="status_halal" required>
                        <option value="">Select Halal Status</option>
                        <option value="Halal"
                            @selected(old('status_halal') == 'Halal')>
                            Halal
                        </option>
                        <option value="Non-Halal"
                            @selected(old('status_halal') == 'Non-Halal')>
                            Non-Halal
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Menu Photo</label>
                    <input type="file"
                           name="foto"
                           accept="image/*">
                </div>

                @if ($errors->any())
                    <div class="validation-errors">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="button-area">
                    <button type="submit" class="btn-save">
                        Save Menu
                    </button>

                    <a href="{{ route('menu.index') }}"
                       class="btn-cancel">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

    <div class="footer">
        Restaurant & Cafe Information System
    </div>

</body>
</html>
