
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Restaurant & Cafe</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @include('partials.navbar')

    <div class="input-container">

        <div class="title">
            <h1>Edit Menu</h1>
            <p>Update restaurant food and drink information.</p>
        </div>

        <div class="card">

            <form method="POST"
                  action="{{ route('menu.update', $menu->id) }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Menu Name</label>
                    <input type="text"
                           name="nama_menu"
                           value="{{ old('nama_menu', $menu->nama_menu) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="kategori" required>
                        <option value="Food"
                            @selected(old('kategori', $menu->kategori) == 'Food')>
                            Food
                        </option>

                        <option value="Drink"
                            @selected(old('kategori', $menu->kategori) == 'Drink')>
                            Drink
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="deskripsi"
                              rows="4"
                              style="width:100%;padding:12px;border:1px solid #ccc;border-radius:6px;">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Price (Rp)</label>
                    <input type="number"
                           name="harga"
                           min="0"
                           step="0.01"
                           value="{{ old('harga', $menu->harga) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Allergen</label>
                    <input type="text"
                           name="alergen"
                           value="{{ old('alergen', $menu->alergen) }}"
                           placeholder="Example: Egg, Milk, Soy">
                </div>

                <div class="form-group">
                    <label>Halal Status</label>
                    <select name="status_halal" required>
                        <option value="Halal"
                            @selected(old('status_halal', $menu->status_halal) == 'Halal')>
                            Halal
                        </option>

                        <option value="Non-Halal"
                            @selected(old('status_halal', $menu->status_halal) == 'Non-Halal')>
                            Non-Halal
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Current Photo</label>

                    @if($menu->foto)
                        <img src="{{ asset('storage/' . $menu->foto) }}"
                             alt="{{ $menu->nama_menu }}"
                             style="width:150px;height:120px;object-fit:cover;border-radius:8px;display:block;margin-bottom:12px;">
                    @else
                        <p>No photo available.</p>
                    @endif

                    <label>Change Photo (Optional)</label>
                    <input type="file"
                           name="foto"
                           accept="image/jpeg,image/png,image/webp">

                    <small>Leave empty to keep the current photo.</small>
                </div>

                @if($errors->any())
                    <div class="validation-errors"
                         style="color:#dc2626;margin-bottom:20px;">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="button-area">

                    <button type="submit" class="btn-save">
                        Update Menu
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
