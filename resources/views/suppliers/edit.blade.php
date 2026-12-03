
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier - Restaurant & Cafe</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @include('partials.navbar')

    <div class="input-container">

        <div class="title">
            <h1>Edit Supplier</h1>
            <p>Update restaurant supplier information.</p>
        </div>

        <div class="card">

            <form method="POST"
                  action="{{ route('suppliers.update', $supplier->id) }}">

                @csrf
                @method('PUT')

                <!-- SUPPLIER NAME -->
                <div class="form-group">
                    <label>Supplier Name</label>

                    <input
                        type="text"
                        name="supplier_name"
                        value="{{ old('supplier_name', $supplier->supplier_name) }}"
                        required>
                </div>

                <!-- SUPPLY TYPE -->
                <div class="form-group">
                    <label>Supply Type</label>

                    <select name="supply_type" required>
                        <option value="">Select Supply Type</option>

                        @foreach ([
                            'Fresh Ingredients',
                            'Dry Ingredients',
                            'Beverages & Dairy',
                            'Packaging & Consumables'
                        ] as $type)

                            <option value="{{ $type }}"
                                @selected(old('supply_type', $supplier->supply_type) == $type)>
                                {{ $type }}
                            </option>

                        @endforeach
                    </select>
                </div>

                <!-- CONTACT PERSON -->
                <div class="form-group">
                    <label>Contact Person / Phone Number</label>

                    <input
                        type="text"
                        name="contact_person"
                        value="{{ old('contact_person', $supplier->contact_person) }}"
                        required>
                </div>

                <!-- VENDOR ADDRESS -->
                <div class="form-group">
                    <label>Vendor Store Address</label>

                    <textarea
                        name="vendor_address"
                        rows="4"
                        required>{{ old('vendor_address', $supplier->vendor_address) }}</textarea>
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
                        Update Supplier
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
