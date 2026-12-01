<?php
// ============================================
// DATA PENGGUNA: PASSWORD DISIMPAN DALAM HASH
// ============================================

$pengguna = [
    "admin" => [
        "nama"     => "Admin Toko",
        "password" => '$2y$10$ICyPqTvQjDB1C/gLld62GuzeGUbPApk9PR8SiAloxqg9BwhjvJj9e',
    ],
    "arin" => [
        "nama"     => "Arin Dolo",
        "password" => '$2y$10$pVZfyBxLvPWn17jgXdnbzOE8Zusmk1610S4uY31sMCApoQW0m6jQm',
    ],
];

// ============================================
// NAMA TOKO
// ============================================

$namaToko = "Mini Toko";

// ============================================
// DATA PRODUK
// ============================================

$produk = [
    "P001" => [
        "nama"   => "Mouse",
        "harga"  => 50000,
        "diskon" => 10,
        "ikon"   => "🖱️",
        "stok"   => 5,
    ],

    "P002" => [
        "nama"   => "Keyboard",
        "harga"  => 100000,
        "diskon" => 5,
        "ikon"   => "⌨️",
        "stok"   => 3,
    ],

    "P003" => [
        "nama"   => "Headset",
        "harga"  => 150000,
        "diskon" => 0,
        "ikon"   => "🎧",
        "stok"   => 2,
    ],
];