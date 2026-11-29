
<div class="navbar">
    <h2>Restaurant & Cafe System</h2>

    <div class="nav-links">

        <a href="{{ route('employee.index') }}">
            Employee Data
        </a>

        <a href="{{ Route::has('menu.index') ? route('menu.index') : '#' }}">
            Menu Book
        </a>

        <a href="{{ Route::has('tables.index') ? route('tables.index') : '#' }}">
            Table & Area
        </a>

        <a href="{{ Route::has('suppliers.index') ? route('suppliers.index') : '#' }}">
            Supplier
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                Logout
            </button>
        </form>

    </div>
</div>
