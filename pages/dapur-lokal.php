<?php
// Data dummy produk (Nantinya ini bisa diganti dengan query SELECT dari database)
$produk_umkm = [
    [
        'nama' => 'Keripik Singkong Balado',
        'kategori' => 'Makanan Ringan',
        'harga' => 15000,
        'penjual' => 'Ibu Siti (Dusun Utara)',
        'gambar' => 'https://images.unsplash.com/photo-1621939514649-280e2ee25f60?auto=format&fit=crop&q=60&w=500',
        'no_wa' => '6281234567890'
    ],
    [
        'nama' => 'Kopi Bubuk Asli Bluto',
        'kategori' => 'Minuman',
        'harga' => 25000,
        'penjual' => 'Pak Budi M.',
        'gambar' => 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?auto=format&fit=crop&q=60&w=500',
        'no_wa' => '6281234567890'
    ],
    [
        'nama' => 'Kerajinan Anyaman Bambu',
        'kategori' => 'Kriya & Kerajinan',
        'harga' => 45000,
        'penjual' => 'Kelompok Tani Mekar',
        'gambar' => 'https://images.unsplash.com/photo-1606760227091-3dd870d97f1d?auto=format&fit=crop&q=60&w=500',
        'no_wa' => '6281234567890'
    ],
    [
        'nama' => 'Sambal Teri Pedas Nampol',
        'kategori' => 'Bahan Pokok',
        'harga' => 20000,
        'penjual' => 'Dapur Bu Rina',
        'gambar' => 'https://images.unsplash.com/photo-1596649299486-4cdea56fd59d?auto=format&fit=crop&q=60&w=500',
        'no_wa' => '6281234567890'
    ]
];
?>

<!-- Banner Dapur Lokal -->
<div class="bg-warning text-dark py-5 text-center shadow-sm" style="background-image: url('https://www.transparenttextures.com/patterns/food.png');">
    <div class="container my-3">
        <h1 class="display-5 fw-bold"><i class="bi bi-shop"></i> Dapur Lokal Bluto</h1>
        <p class="lead">Dukung UMKM desa dengan membeli produk lokal berkualitas langsung dari pembuatnya.</p>
    </div>
</div>

<div class="container mt-5 mb-5" style="min-height: 50vh;">
    
    <!-- Filter Kategori & Pencarian (Mockup visual) -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6 mb-3 mb-md-0">
            <span class="fw-bold me-2">Kategori:</span>
            <span class="badge bg-success rounded-pill px-3 py-2 me-1 cursor-pointer">Semua</span>
            <span class="badge bg-outline-secondary text-dark border rounded-pill px-3 py-2 me-1">Makanan</span>
            <span class="badge bg-outline-secondary text-dark border rounded-pill px-3 py-2">Kerajinan</span>
        </div>
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Cari produk desa...">
                <button class="btn btn-success" type="button"><i class="bi bi-search"></i> Cari</button>
            </div>
        </div>
    </div>

    <!-- Grid Katalog Produk -->
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
        
        <?php foreach ($produk_umkm as $item): ?>
        <div class="col">
            <div class="card h-100 shadow-sm border-0 position-relative">
                <!-- Label Kategori Melayang di atas gambar -->
                <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2 shadow-sm">
                    <?= $item['kategori'] ?>
                </span>
                
                <!-- Gambar Produk -->
                <img src="<?= $item['gambar'] ?>" class="card-img-top object-fit-cover" alt="<?= $item['nama'] ?>" style="height: 180px;">
                
                <div class="card-body d-flex flex-column p-3">
                    <h6 class="card-title fw-bold mb-1 lh-sm" style="font-size: 14px; min-height: 34px;">
                        <?= $item['nama'] ?>
                    </h6>
                    <p class="text-success fw-bold mb-2">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                    
                    <p class="card-text text-muted small mb-3 mt-auto">
                        <i class="bi bi-person-fill"></i> <?= $item['penjual'] ?>
                    </p>
                    
                    <!-- Tombol Pesan via WA dengan teks dinamis -->
                    <?php 
                        $pesan_wa = urlencode("Halo {$item['penjual']}, saya ingin memesan produk: {$item['nama']} yang ada di Website Desa.");
                    ?>
                    <a href="https://wa.me/<?= $item['no_wa'] ?>?text=<?= $pesan_wa ?>" target="_blank" class="btn btn-success btn-sm w-100 rounded-pill">
                        <i class="bi bi-whatsapp"></i> Pesan
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
</div>