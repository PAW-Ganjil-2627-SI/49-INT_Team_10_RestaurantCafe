
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Supplier - Restaurant & Cafe</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @include('partials.navbar')

    <div class="input-container">

        <div class="title">
            <h1>Add Supplier</h1>
            <p>Enter restaurant supplier information.</p>
        </div>

        <div class="card">

            <form method="POST" action="{{ route('suppliers.store') }}">
                @csrf

                <!-- SUPPLIER NAME -->
                <div class="form-group">
                    <label>Supplier Name</label>

                    <input
                        type="text"
                        name="supplier_name"
                        value="{{ old('supplier_name') }}"
                        placeholder="Example: PT Segar Bersama"
                        required>
                </div>

                <!-- SUPPLY TYPE -->
                <div class="form-group">
                    <label>Supply Type</label>

                    <select name="supply_type" required>
                        <option value="">Select Supply Type</option>

                        <option value="Fresh Ingredients"
                            @selected(old('supply_type') == 'Fresh Ingredients')>
                            Fresh Ingredients
                        </option>

                        <option value="Dry Ingredients"
                            @selected(old('supply_type') == 'Dry Ingredients')>
                            Dry Ingredients
                        </option>

                        <option value="Beverages & Dairy"
                            @selected(old('supply_type') == 'Beverages & Dairy')>
                            Beverages & Dairy
                        </option>

                        <option value="Packaging & Consumables"
                            @selected(old('supply_type') == 'Packaging & Consumables')>
                            Packaging & Consumables
                        </option>
                    </select>
                </div>

                <!-- CONTACT PERSON -->
                <div class="form-group">
                    <label>Contact Person / Phone Number</label>

                    <input
                        type="text"
                        name="contact_person"
                        value="{{ old('contact_person') }}"
                        placeholder="Example: 081234567890"
                        required>
                </div>

                <!-- VENDOR ADDRESS -->
                <div class="form-group">
                    <label>Vendor Store Address</label>

                    <textarea
                        name="vendor_address"
                        rows="4"
                        placeholder="Enter vendor store address..."
                        required>{{ old('vendor_address') }}</textarea>
                </div>

                <!-- VALIDATION ERRORS -->
                @if ($errors->any())
                    <div class="validation-errors">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- BUTTONS -->
                <div class="button-area">

                    <button type="submit" class="btn-save">
                        Save Supplier
                    </button>

                    <a href="{{ route('suppliers.index') }}"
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
