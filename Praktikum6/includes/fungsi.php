<?php

// Fungsi untuk mengamankan output HTML
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

// Pindah halaman
function pindahke(string $alamatHalaman): void
{
    header("Location: $alamatHalaman");
    exit;
}

// Menyimpan pesan sekali tampil (flash message)
function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = [
        "pesan" => $pesan,
        "jenis" => $jenis,
    ];
}

// Ambil nilai flash
function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

// Pengguna halaman agar wajib login
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        aturFlash(
            "Silakan melakukan proses login terlebih dahulu",
            "gagal"
        );
        pindahke("login.php");
    }
}

// Menghitung jumlah seluruh barang yang ada di keranjang
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}

// Menghitung harga setelah diskon
function hargaSetelahDiskon(int $harga, int $diskon): int
{
    return (int) ($harga - ($harga * $diskon / 100));
}

// Mengubah angka menjadi format Rupiah
function formatRupiah(int $angka): string
{
    return "Rp" . number_format($angka, 0, ",", ".");
}

// Menghitung diskon belanja
function diskonBelanja(int $totalBelanja): int
{
    if ($totalBelanja >= 200000) {
        return (int) ($totalBelanja * 5 / 100);
    }

    return 0;
}