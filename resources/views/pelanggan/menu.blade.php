<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Menu Coffee Shop</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- BOOTSTRAP ICONS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- GOOGLE FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- CSS UTAMA --}}
    <link rel="stylesheet" href="{{ asset('css/ui-coffee.css?v=2') }}">

    {{-- CSS MENU PELANGGAN --}}
    <link rel="stylesheet" href="{{ asset('css/menu-pelanggan.css?v=6') }}">

    <style>
        .category-image {
            width: 75px;
            height: 75px;
            object-fit: contain;
            display: block;
            margin: 0 auto 12px;
        }

        .menu-product-image,
        .menu-product-placeholder {
            width: 190px;
            height: 190px;
            min-width: 190px;
            flex-shrink: 0;

            border-radius: 22px;
            background: #f8ecd9;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-product-image {
            width: 180px;
            height: 180px;
            min-width: 180px;

            object-fit: contain;
            object-position: center;

            padding: 8px;
            border-radius: 22px;
            background: #f8ecd9;

            display: block;
            flex-shrink: 0;
        }

        .menu-product-placeholder i {
            font-size: 55px;
            color: #a36236;
        }

        @media (max-width: 576px) {

            .menu-product-image,
            .menu-product-placeholder {
                width: 120px;
                height: 120px;
                min-width: 120px;
            }

        }

        .menu-product[hidden],
        .subcategory[hidden] {
            display: none !important;
        }

        @media (max-width: 576px) {
            .menu-product-image {
                width: 120px;
                height: 120px;
            }

            .category-image {
                width: 55px;
                height: 55px;
            }
        }

        .customer-header-logo {
            width: 65px;
            height: 65px;
            object-fit: contain;
            border-radius: 50%;
            background: #fffaf3;
            padding: 5px;
            display: block;
        }
    </style>
</head>

<body class="menu-page">

@php

    /*
    ==========================================
    KATEGORI UTAMA DAN SUBKATEGORI
    ==========================================
    */

    $kategoriUtama = [
        'beverages' => [
            'Coffee',
            'Matcha',
            'Non Coffee'
        ],

        'pastry' => [
            'Cookies',
            'Croissant',
            'Cheesecake'
        ],

        'food' => [
            'Rice Bowl',
            'Pasta',
            'Snack'
        ]
    ];


    /*
    ==========================================
    IKON KATEGORI
    ==========================================
    */

    $ikonKategori = [
        'Coffee' => 'bi-cup-hot-fill',
        'Matcha' => 'bi-cup-straw',
        'Non Coffee' => 'bi-cup-fill',
        'Cookies' => 'bi-circle-fill',
        'Croissant' => 'bi-basket2',
        'Cheesecake' => 'bi-cake2',
        'Rice Bowl' => 'bi-egg-fried',
        'Pasta' => 'bi-fork-knife',
        'Snack' => 'bi-basket-fill'
    ];


    /*
    ==========================================
    GAMBAR 9 KATEGORI
    ==========================================
    */

    $gambarKategori = [
        'coffee' => 'coffee.png',
        'matcha' => 'matcha.png',
        'non coffee' => 'noncoffee.png',
        'cookies' => 'cookies.png',
        'croissant' => 'croissant.png',
        'cheesecake' => 'cheesecake.png',
        'rice bowl' => 'ricebowl.png',
        'pasta' => 'pasta.png',
        'snack' => 'snack.png'
    ];


    /*
    ==========================================
    GAMBAR DAN DESKRIPSI PRODUK
    SESUAI NAMA FILE DI FOLDER PRODUK
    ==========================================
    */

    $detailMenu = [

        // COFFEE
        'caramel macchiato' => [
            'foto' => 'caramel.jpg',
            'deskripsi' => 'Perpaduan espresso, susu, dan karamel.'
        ],

        'americano' => [
            'foto' => 'americano.jpg',
            'deskripsi' => 'Kopi hitam dengan cita rasa espresso.'
        ],

        'dirty latte' => [
            'foto' => 'dirty.jpg',
            'deskripsi' => 'Espresso yang dituangkan di atas susu dingin.'
        ],


        // MATCHA
        'matcha latte' => [
            'foto' => 'matchalatte.jpg',
            'deskripsi' => 'Matcha dengan susu yang lembut dan creamy.'
        ],

        'ube matcha latte' => [
            'foto' => 'ubematcha.jpg',
            'deskripsi' => 'Perpaduan matcha, susu, dan ubi ungu.'
        ],

        'cornmilk matcha' => [
            'foto' => 'cornmilk.jpg',
            'deskripsi' => 'Matcha dengan susu jagung yang creamy.'
        ],

        'corn milk matcha' => [
            'foto' => 'cornmilk.jpg',
            'deskripsi' => 'Matcha dengan susu jagung yang creamy.'
        ],


        // NON COFFEE
        'taro latte' => [
            'foto' => 'tarolatte.jpg',
            'deskripsi' => 'Minuman taro dengan susu yang lembut.'
        ],

        'dark chocolate' => [
            'foto' => 'darkchoco.jpg',
            'deskripsi' => 'Minuman cokelat dengan cita rasa yang kaya.'
        ],

        'es batu' => [
            'foto' => 'icecube.jpg',
            'deskripsi' => 'Tambahan es batu untuk minuman Anda.'
        ],

        'extra es batu' => [
            'foto' => 'icecube.jpg',
            'deskripsi' => 'Tambahan es batu untuk minuman Anda.'
        ],


        // COOKIES
        'cookies matcha' => [
            'foto' => 'matchacookies.jpg',
            'deskripsi' => 'Cookies dengan cita rasa matcha.'
        ],

        'cookies chocolate' => [
            'foto' => 'chococookies.jpg',
            'deskripsi' => 'Cookies dengan cita rasa cokelat.'
        ],

        'cookies redvelvet' => [
            'foto' => 'redvelvetcookies.jpg',
            'deskripsi' => 'Cookies dengan cita rasa red velvet.'
        ],

        'cookies red velvet' => [
            'foto' => 'redvelvetcookies.jpg',
            'deskripsi' => 'Cookies dengan cita rasa red velvet.'
        ],


        // CROISSANT
        'strawberry croissant' => [
            'foto' => 'strawberrycroissant.jpg',
            'deskripsi' => 'Croissant renyah dengan isian stroberi.'
        ],

        'butter croissant' => [
            'foto' => 'buttercroissant.jpg',
            'deskripsi' => 'Croissant klasik dengan aroma butter.'
        ],

        'hazelnut choco croissant' => [
            'foto' => 'chocohazelnutcroissant.jpg',
            'deskripsi' => 'Croissant dengan isian cokelat hazelnut.'
        ],


        // CHEESECAKE
        'matcha cheesecake' => [
            'foto' => 'matchacheesecake.jpg',
            'deskripsi' => 'Cheesecake lembut dengan cita rasa matcha.'
        ],

        'brulee cheesecake' => [
            'foto' => 'bruleecheesecake.jpg',
            'deskripsi' => 'Cheesecake dengan lapisan gula karamel.'
        ],

        'original cheesecake' => [
            'foto' => 'originalcheesecake.jpg',
            'deskripsi' => 'Cheesecake klasik dengan tekstur creamy.'
        ],


        // RICE BOWL
        'ayam sambal matah' => [
            'foto' => 'chickenbowl.jpg',
            'deskripsi' => 'Nasi dengan ayam dan sambal matah.'
        ],

        'beef sambal matah' => [
            'foto' => 'beefbowl.jpg',
            'deskripsi' => 'Nasi dengan daging sapi dan sambal matah.'
        ],

        'cakalang sambal bawang' => [
            'foto' => 'cakalangbowl.jpg',
            'deskripsi' => 'Nasi dengan ikan cakalang dan sambal bawang.'
        ],


        // PASTA
        'aglio olio' => [
            'foto' => 'aglioolio.jpg',
            'deskripsi' => 'Pasta dengan bawang putih dan minyak zaitun.'
        ],

        'bolognese' => [
            'foto' => 'bolognese.jpg',
            'deskripsi' => 'Pasta dengan saus tomat dan daging.'
        ],

        'alfredo' => [
            'foto' => 'alfredo.jpg',
            'deskripsi' => 'Pasta dengan saus krim yang lembut.'
        ],


        // SNACK
        'french fries' => [
            'foto' => 'frenchfries.jpg',
            'deskripsi' => 'Kentang goreng renyah dan gurih.'
        ],

        'chips' => [
            'foto' => 'chips.jpg',
            'deskripsi' => 'Keripik renyah sebagai teman bersantai.'
        ],

        'cireng sambal rujak' => [
            'foto' => 'cirengrujak.jpg',
            'deskripsi' => 'Cireng renyah dengan sambal rujak.'
        ]

    ];


    /*
    ==========================================
    PENYESUAIAN NAMA PRODUK
    ==========================================
    */

  $aliasProduk = [

    // COFFEE
    'caramel machiatto' => 'caramel macchiato',
    'caramel machiato' => 'caramel macchiato',
    // CHEESECAKE
    'cheesecake brulee' => 'brulee cheesecake',
    'cheesecake matcha' => 'matcha cheesecake',
    'cheesecake original' => 'original cheesecake',
    // RICE BOWL
    'ayam sambel matah' => 'ayam sambal matah',
    'beef sambel matah' => 'beef sambal matah',
    'cakalah sambel bawang' => 'cakalang sambal bawang',
    'cakalang sambel bawang' => 'cakalang sambal bawang',
    // SNACK
    'cireng sambel rujak' => 'cireng sambal rujak',
    // PASTA
    'spaghetti bolognese' => 'bolognese',
    'spaghetti aglio olio' => 'aglio olio',
    'fettuccine alfredo' => 'alfredo',
    // CROISSANT
    'croissant strawberry' => 'strawberry croissant',
    'croissant butter' => 'butter croissant',
    'croissant hazelnut choco' => 'hazelnut choco croissant'
];


    /*
    ==========================================
    ALIAS KATEGORI
    ==========================================
    */

    $aliasKategori = [
        'non-coffee' => 'non coffee',
        'noncoffee' => 'non coffee',
        'cheseecake' => 'cheesecake',
        'cheese cake' => 'cheesecake'
    ];


    /*
    ==========================================
    SINKRONISASI KATEGORI DARI DATABASE
    ==========================================
    */

    $kategoriTersedia = collect($produks)
        ->map(function ($produk) use ($aliasKategori) {

            $nama = strtolower(
                trim($produk->kategori->nama ?? '')
            );

            return $aliasKategori[$nama] ?? $nama;

        })
        ->filter()
        ->unique()
        ->values();


    $kategoriAktif = [];

    foreach ($kategoriUtama as $group => $subkategori) {

        $kategoriAktif[$group] = array_values(
            array_filter(
                $subkategori,
                function ($namaKategori) use ($kategoriTersedia) {

                    return $kategoriTersedia->contains(
                        strtolower($namaKategori)
                    );

                }
            )
        );

    }

@endphp


{{-- ==========================================
     HEADER MENU
========================================== --}}

<header class="menu-header">

    <div class="menu-header-inner">

        <div class="menu-brand">

            <div>
                <small>
                    <i class="bi bi-shop me-1"></i>
                    Dine-in
                </small>

                <h4>Coffee Shop</h4>

                <small>
                    <i class="bi bi-geo-alt-fill me-1"></i>
                    Nomor Meja: {{ $meja->nomor_meja }}
                </small>
            </div>

            <img src="{{ asset('image/brand/logo-coffee.png') }}"
            alt="Logo Coffee Shop"
            class="customer-header-logo">

        </div>


        {{-- SEARCH BAR --}}

        <div class="menu-search">

            <input type="search"
                   id="searchMenu"
                   placeholder="Cari menu favoritmu..."
                   aria-label="Cari menu">

            <i class="bi bi-search"></i>

        </div>


        {{-- KATEGORI UTAMA --}}

        <nav class="main-categories"
             aria-label="Kategori utama">

            <button type="button"
                    class="main-category active"
                    data-group="beverages">
                BEVERAGES
            </button>

            <button type="button"
                    class="main-category"
                    data-group="pastry">
                PASTRY
            </button>

            <button type="button"
                    class="main-category"
                    data-group="food">
                FOOD
            </button>

        </nav>

    </div>

</header>


{{-- ==========================================
     NOTIFIKASI
========================================== --}}

@if(session('success') || session('error') || $errors->any())

    <div class="container pt-3">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

    </div>

@endif


{{-- ==========================================
     MENU LAYOUT
========================================== --}}

<div class="menu-layout">


    {{-- SIDEBAR KATEGORI --}}

    <aside class="menu-sidebar">

        @foreach($kategoriAktif as $group => $subkategori)

            @foreach($subkategori as $namaKategori)

                @php
                    $kategoriGambarKey = strtolower(trim($namaKategori));

                    $kategoriGambarKey =
                        $aliasKategori[$kategoriGambarKey]
                        ?? $kategoriGambarKey;

                    $gambar =
                        $gambarKategori[$kategoriGambarKey]
                        ?? null;
                @endphp

                <button type="button"
                        class="subcategory"
                        data-group="{{ $group }}"
                        data-category="{{ strtolower($namaKategori) }}"
                        @if($group !== 'beverages') hidden @endif>

                    @if($gambar && is_file(public_path('image/kategori/' . $gambar)))

                        <img src="{{ asset('image/kategori/' . $gambar) }}"
                             alt="{{ $namaKategori }}"
                             class="category-image"
                             loading="lazy">

                    @else

                        <i class="bi {{ $ikonKategori[$namaKategori] ?? 'bi-grid' }}"></i>

                    @endif

                    <span>{{ $namaKategori }}</span>

                </button>

            @endforeach

        @endforeach

    </aside>


    {{-- ======================================
         DAFTAR PRODUK
    ====================================== --}}

    <main class="menu-content">

        <h2 class="menu-section-title" id="menuTitle">
            Coffee
        </h2>


        <div id="productList">

            @forelse($produks as $produk)

                @php

                    // KATEGORI PRODUK

                    $namaKategori =
                        $produk->kategori->nama ?? 'Lainnya';

                    $kategoriNormal =
                        strtolower(trim($namaKategori));

                    $kategoriNormal =
                        $aliasKategori[$kategoriNormal]
                        ?? $kategoriNormal;

                    $groupProduk = 'lainnya';

                    foreach ($kategoriUtama as $group => $list) {
                        foreach ($list as $kategori) {
                            if (strtolower($kategori) === $kategoriNormal) {

                                $groupProduk = $group;

                                break 2;

                            }

                        }

                    }


                    // NAMA PRODUK

                    $namaProduk = strtolower(trim($produk->nama));

                    $namaProduk =
                        $aliasProduk[$namaProduk]
                        ?? $namaProduk;


                    // FOTO PRODUK

                    $foto =
                        $detailMenu[$namaProduk]['foto']
                        ?? null;

                    if (!$foto || !is_file(
                        public_path('image/produk/' . $foto)
                    )) {
                        $foto = null;
                    }


                    // DESKRIPSI PRODUK

                    $deskripsi =
                        $detailMenu[$namaProduk]['deskripsi']
                        ?? 'Pilihan menu Coffee Shop.';

                @endphp


                <article class="menu-product"
                         data-group="{{ $groupProduk }}"
                         data-category="{{ $kategoriNormal }}"
                         data-name="{{ strtolower($produk->nama) }} {{ $namaProduk }}"
                         @if($kategoriNormal !== 'coffee') hidden @endif>


                    {{-- FOTO PRODUK --}}

                    @if($foto)

                        <img src="{{ asset('image/produk/' . $foto) }}"
                             alt="{{ $produk->nama }}"
                             class="menu-product-image"
                             loading="lazy">

                    @else

                        <div class="menu-product-placeholder">

                            @if($groupProduk === 'pastry')
                                <i class="bi bi-cake2"></i>

                            @elseif($groupProduk === 'food')
                                <i class="bi bi-egg-fried"></i>

                            @else
                                <i class="bi bi-cup-hot-fill"></i>
                            @endif

                        </div>

                    @endif


                    {{-- INFORMASI PRODUK --}}

                    <div class="menu-product-info">

                        <h5 class="menu-product-name">
                            {{ $produk->nama }}
                        </h5>

                        <div class="menu-product-category">
                            {{ $namaKategori }}
                        </div>

                        <p class="menu-product-description">
                            {{ $deskripsi }}
                        </p>


                        {{-- STOK PRODUK --}}

                        <div class="menu-product-stock">

                            @if($produk->stok > 0)

                                Stok tersedia: {{ $produk->stok }}

                            @else

                                <span class="text-danger">
                                    Stok habis
                                </span>

                            @endif

                        </div>


                        {{-- HARGA DAN PEMESANAN --}}

                        <div class="menu-product-action">

                            <div class="menu-product-price">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </div>


                            {{-- FORM KERANJANG --}}

                            <form action="{{ route('pelanggan.cart.add', $meja->kode_qr) }}"
                                  method="POST"
                                  class="menu-add-form">

                                @csrf

                                <input type="hidden"
                                       name="produk_id"
                                       value="{{ $produk->id }}">

                                @if($produk->stok > 0)

                                    <input type="number"
                                           name="jumlah"
                                           class="menu-quantity"
                                           value="1"
                                           min="1"
                                           max="{{ $produk->stok }}"
                                           aria-label="Jumlah {{ $produk->nama }}"
                                           required>

                                    <button type="submit"
                                            class="menu-add-btn"
                                            title="Tambahkan ke Keranjang"
                                            aria-label="Tambahkan {{ $produk->nama }} ke keranjang">

                                        <i class="bi bi-plus-lg"></i>

                                    </button>

                                @else

                                    <button type="button"
                                            class="btn btn-secondary btn-sm"
                                            disabled>
                                        Habis
                                    </button>

                                @endif

                            </form>

                        </div>

                    </div>

                </article>

            @empty

                <div class="alert alert-info">
                    Belum ada produk yang tersedia.
                </div>

            @endforelse

        </div>


        {{-- EMPTY STATE --}}

        <div class="menu-empty"
             id="emptyMenu"
             hidden>

            <i class="bi bi-cup-hot"></i>

            <h6>Menu belum tersedia</h6>

            <p>
                Silakan pilih kategori lain
                atau ubah kata pencarian.
            </p>

        </div>

    </main>

</div>


{{-- ==========================================
     ORDER BAR BAGIAN BAWAH
========================================== --}}

<footer class="order-bar">

    <div class="order-bar-inner">

        <div class="d-flex align-items-center gap-2">

            <div class="order-icon">
                <i class="bi bi-bag-check-fill"></i>
            </div>

            <div>

                <div class="order-label">
                    Pesanan Anda
                </div>

                <div class="order-title">
                    Keranjang Belanja
                </div>

            </div>

        </div>


        <a href="{{ route('pelanggan.cart', $meja->kode_qr) }}"
           class="order-button">

            ORDER

            <i class="bi bi-arrow-right ms-1"></i>

        </a>

    </div>

</footer>


{{-- ==========================================
     JAVASCRIPT FILTER MENU
========================================== --}}

<script>

    const mainButtons =
        document.querySelectorAll('.main-category');

    const subButtons =
        document.querySelectorAll('.subcategory');

    const products =
        document.querySelectorAll('.menu-product');

    const searchInput =
        document.getElementById('searchMenu');

    const menuTitle =
        document.getElementById('menuTitle');

    const emptyMenu =
        document.getElementById('emptyMenu');


    /*
    ==========================================
    NAMA KATEGORI UTAMA
    ==========================================
    */

    const groupTitles = {
        beverages: 'Beverages',
        pastry: 'Pastry',
        food: 'Food'
    };


    /*
    ==========================================
    SUBKATEGORI PERTAMA
    ==========================================
    */

    function getFirstCategory(group) {

        const firstButton =
            Array.from(subButtons).find(button =>
                button.dataset.group === group
            );

        return firstButton
            ? firstButton.dataset.category
            : '';

    }


    let activeGroup = 'beverages';

    let activeCategory =
        getFirstCategory(activeGroup);


    /*
    ==========================================
    FILTER PRODUK
    ==========================================
    */

    function filterProducts() {

        const keyword =
            searchInput.value.toLowerCase().trim();

        const searching = keyword !== '';

        let visibleCount = 0;


        products.forEach(product => {

            const group =
                product.dataset.group;

            const category =
                product.dataset.category;

            const name =
                product.dataset.name;


            const groupMatch =
                group === activeGroup;

            const categoryMatch =
                category === activeCategory;


            const searchMatch =
                name.includes(keyword) ||
                category.includes(keyword) ||
                group.includes(keyword);


            const show = searching
                ? searchMatch
                : groupMatch && categoryMatch;


            product.hidden = !show;


            if (show) {
                visibleCount++;
            }

        });


        emptyMenu.hidden =
            visibleCount !== 0;


        if (searching) {

            menuTitle.textContent =
                'Hasil Pencarian';

        } else {

            const activeButton =
                Array.from(subButtons).find(button =>
                    button.dataset.group === activeGroup &&
                    button.dataset.category === activeCategory
                );


            menuTitle.textContent = activeButton
                ? activeButton.textContent.trim()
                : groupTitles[activeGroup];

        }

    }


    /*
    ==========================================
    UPDATE SIDEBAR
    ==========================================
    */

    function updateSidebar() {

        subButtons.forEach(button => {

            const group =
                button.dataset.group;

            const category =
                button.dataset.category;


            button.hidden =
                group !== activeGroup;


            const isActive =
                group === activeGroup &&
                category === activeCategory;


            button.classList.toggle(
                'active',
                isActive
            );


            button.setAttribute(
                'aria-pressed',
                String(isActive)
            );

        });

    }


    /*
    ==========================================
    KLIK KATEGORI UTAMA
    ==========================================
    */

    mainButtons.forEach(button => {

        button.addEventListener('click', () => {

            activeGroup =
                button.dataset.group;


            activeCategory =
                getFirstCategory(activeGroup);


            searchInput.value = '';


            mainButtons.forEach(item => {

                item.classList.toggle(
                    'active',
                    item === button
                );


                item.setAttribute(
                    'aria-pressed',
                    String(item === button)
                );

            });


            updateSidebar();

            filterProducts();

        });

    });


    /*
    ==========================================
    KLIK SUBKATEGORI
    ==========================================
    */

    subButtons.forEach(button => {

        button.addEventListener('click', () => {

            activeCategory =
                button.dataset.category;


            searchInput.value = '';


            updateSidebar();

            filterProducts();

        });

    });


    /*
    ==========================================
    PENCARIAN PRODUK
    ==========================================
    */

    searchInput.addEventListener(
        'input',
        filterProducts
    );


    /*
    ==========================================
    TAMPILAN AWAL
    ==========================================
    */

    mainButtons.forEach(button => {

        button.setAttribute(
            'aria-pressed',
            String(button.dataset.group === activeGroup)
        );

    });


    updateSidebar();

    filterProducts();

</script>

</body>
</html>