
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Supplier Data - Restaurant & Cafe</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @include('partials.navbar')

    <div class="display-container">

        <div class="display-header">
            <div>
                <h1>Raw Material Supplier</h1>
                <p>Manage restaurant supplier information.</p>
            </div>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('suppliers.create') }}"
                   class="btn-add">
                    + Add Supplier
                </a>
            @endif
        </div>

        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46;
                        padding: 12px 16px; border-radius: 6px;
                        margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-card" style="overflow-x: auto;">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Supplier Name</th>
                        <th>Supply Type</th>
                        <th>Contact</th>
                        <th>Vendor Address</th>

                        @if(auth()->user()->role === 'admin')
                            <th>Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse($suppliers as $supplier)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $supplier->supplier_name }}</td>

                            <td>
                                <span class="badge active">
                                    {{ $supplier->supply_type }}
                                </span>
                            </td>

                            <td>{{ $supplier->contact_person }}</td>

                            <td>{{ $supplier->vendor_address }}</td>

                            @if(auth()->user()->role === 'admin')
                                <td style="white-space: nowrap;">

                                    <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                          method="POST"
                                          style="display: inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this supplier?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Delete
                                        </button>

                                    </form>

                                </td>
                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}"
                                class="empty"
                                style="text-align: center; padding: 30px;">
                                No supplier data available.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

    <div class="footer">
        Restaurant & Cafe Information System
    </div>

</body>
</html>
