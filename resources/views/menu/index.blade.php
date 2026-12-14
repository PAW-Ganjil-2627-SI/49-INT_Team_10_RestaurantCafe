
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Book - Restaurant & Cafe</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
</head>

<body>

    @include('partials.navbar')

    <main class="menu-container">

        <!-- PAGE HEADER -->
        <div class="menu-page-header">
            <div>
                <h1>Our Menu</h1>
                <p>Explore our delicious food and drinks.</p>
            </div>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('menu.create') }}"
                   class="btn-add">
                    + Add Menu
                </a>
            @endif
        </div>

        <!-- CATEGORY FILTER -->
        <div class="menu-filters">

            <button type="button"
                    class="filter-btn active"
                    onclick="filterMenu('all', this)">
                All Menu
            </button>

            <button type="button"
                    class="filter-btn"
                    onclick="filterMenu('Food', this)">
                Food
            </button>

            <button type="button"
                    class="filter-btn"
                    onclick="filterMenu('Drink', this)">
                Drink
            </button>

        </div>

        <!-- MENU CARDS -->
        <div class="menu-grid">

            @forelse($menus as $menu)

                <div class="menu-card"
                     data-category="{{ $menu->kategori }}">

                    <!-- MENU PHOTO -->
                    @if($menu->foto)
                        <img
                            src="{{ asset('storage/' . $menu->foto) }}"
                            alt="{{ $menu->nama_menu }}"
                            class="menu-image">
                    @else
                        <div class="menu-image-placeholder">
                            No Photo
                        </div>
                    @endif

                    <div class="menu-card-content">

                        <!-- CATEGORY & HALAL STATUS -->
                        <div class="menu-badges">

                            <span class="category-badge">
                                {{ $menu->kategori }}
                            </span>

                            <span class="halal-badge">
                                {{ $menu->status_halal }}
                            </span>

                        </div>

                        <!-- MENU NAME -->
                        <h3>{{ $menu->nama_menu }}</h3>

                        <!-- DESCRIPTION -->
                        <p class="menu-description">
                            {{ $menu->deskripsi ?: 'No description available.' }}
                        </p>

                        <!-- ALLERGEN -->
                        <p class="menu-allergen">
                            Allergen: {{ $menu->alergen ?: '-' }}
                        </p>

                        <!-- PRICE -->
                        <div class="menu-price">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </div>

                        <!-- ADMIN ACTIONS -->
                        
                        @if(auth()->user()->role === 'admin')
                            <div class="menu-actions">

                                <a href="{{ route('menu.edit', $menu->id) }}"
                                class="btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('menu.destroy', $menu->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this menu?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        @endif


                    </div>
                </div>

            @empty

                <p class="empty-menu">
                    Belum ada menu yang tersedia.
                </p>

            @endforelse

        </div>

    </main>

    <!-- FOOTER -->
    <div class="footer">
        Restaurant & Cafe Information System
    </div>

    <!-- CATEGORY FILTER SCRIPT -->
    <script>
        function filterMenu(category, button) {

            const cards = document.querySelectorAll('.menu-card');
            const buttons = document.querySelectorAll('.filter-btn');

            buttons.forEach(btn => {
                btn.classList.remove('active');
            });

            button.classList.add('active');

            cards.forEach(card => {
                if (
                    category === 'all' ||
                    card.dataset.category === category
                ) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>

</body>
</html>
