-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Des 2026 pada 07.58
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bank_sampah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `telepon` varchar(255) DEFAULT NULL,
  `saldo` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `kode`, `nama`, `alamat`, `telepon`, `saldo`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 3, 'NSB-001', 'Budi Santoso', 'Jl. Melati No. 5', '0812-3456-7890', 0, 1, '2026-11-12 00:15:45', '2026-12-10 00:41:49'),
(2, NULL, 'NSB-002', 'Siti Aminah', 'Jl. Mawar No. 2', '0813-1111-2222', 0, 1, '2026-11-12 00:15:45', '2026-11-12 00:15:45'),
(4, NULL, 'NSB-004', 'Dewi Lestari', 'Jl. Anggrek No. 7', '0821-5555-6666', 0, 1, '2026-11-12 00:15:45', '2026-11-12 00:15:45'),
(5, 4, 'NSB-005', 'dicky', 'ngawi', '08999737483', 65000, 1, '2026-11-26 00:04:53', '2026-12-10 02:33:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_transaksi` varchar(255) NOT NULL,
  `tanggal` datetime NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_berat` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_nominal` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('Selesai','Diproses') NOT NULL DEFAULT 'Selesai',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `transactions`
--

INSERT INTO `transactions` (`id`, `no_transaksi`, `tanggal`, `customer_id`, `user_id`, `total_berat`, `total_nominal`, `status`, `created_at`, `updated_at`) VALUES
(1, 'TRX-20261111-001', '2026-11-11 07:15:46', 1, 1, 5.50, 13500, 'Selesai', '2026-11-12 00:15:46', '2026-11-12 00:15:46'),
(2, 'TRX-20261104-002', '2026-11-04 07:15:46', 1, 1, 1.50, 12000, 'Selesai', '2026-11-12 00:15:46', '2026-11-12 00:15:46'),
(3, 'TRX-20261012-003', '2026-10-12 07:15:46', 1, 1, 4.00, 12000, 'Selesai', '2026-11-12 00:15:46', '2026-11-12 00:15:46'),
(4, 'TRX-20261126-001', '2026-11-26 07:05:59', 5, 1, 12.50, 87500, 'Selesai', '2026-11-26 00:05:59', '2026-11-26 00:05:59'),
(5, 'TRX-20261210-001', '2026-12-10 08:23:53', 5, 1, 8.50, 50500, 'Selesai', '2026-12-10 01:23:53', '2026-12-10 01:23:53'),
(6, 'TRX-20261210-002', '2026-12-10 09:27:07', 5, 1, 7.50, 45000, 'Selesai', '2026-12-10 02:27:07', '2026-12-10 02:27:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `waste_type_id` bigint(20) UNSIGNED NOT NULL,
  `harga` int(10) UNSIGNED NOT NULL,
  `berat` decimal(10,2) NOT NULL,
  `subtotal` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `transaction_items`
--

INSERT INTO `transaction_items` (`id`, `transaction_id`, `waste_type_id`, `harga`, `berat`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 3000, 2.50, 7500, '2026-11-12 00:15:46', '2026-11-12 00:15:46'),
(2, 1, 2, 2000, 3.00, 6000, '2026-11-12 00:15:46', '2026-11-12 00:15:46'),
(3, 2, 3, 8000, 1.50, 12000, '2026-11-12 00:15:46', '2026-11-12 00:15:46'),
(4, 3, 1, 3000, 4.00, 12000, '2026-11-12 00:15:46', '2026-11-12 00:15:46'),
(5, 4, 3, 8000, 10.00, 80000, '2026-11-26 00:05:59', '2026-11-26 00:05:59'),
(6, 4, 1, 3000, 2.50, 7500, '2026-11-26 00:05:59', '2026-11-26 00:05:59'),
(7, 5, 3, 8000, 5.00, 40000, '2026-12-10 01:23:53', '2026-12-10 01:23:53'),
(8, 5, 1, 3000, 3.50, 10500, '2026-12-10 01:23:53', '2026-12-10 01:23:53'),
(9, 6, 3, 8000, 5.00, 40000, '2026-12-10 02:27:07', '2026-12-10 02:27:07'),
(10, 6, 2, 2000, 2.50, 5000, '2026-12-10 02:27:07', '2026-12-10 02:27:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'petugas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `kode`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `phone`, `role`) VALUES
(1, 'PETUGAS-2026-001', 'Petugas 01', 'petugas01@banksampah.id', NULL, '$2y$12$/7jtvpUAbxprY/zZYsbPPuDaLra7jbo7Fj3mgvon6Y9T4ib.L9jHe', 'FlwY9MYaxLNNvZpYbvWSrhZvEeWxoskdDh7JeXNoPdJScGoYYi6ycMkx7PRj', '2026-11-12 00:15:45', '2026-11-12 00:15:45', '0812-3456-7890', 'admin'),
(2, 'PETUGAS-2026-002', 'Petugas 02', 'petugas02@banksampah.id', NULL, '$2y$12$gmLAH3PawDse4XYSImWHjOe6uzuhDDpGL.m2ARM0qTdoza6UrSJ1G', NULL, '2026-11-12 00:15:45', '2026-11-12 00:15:45', '0812-0000-0002', 'petugas'),
(3, 'NSB-001', 'Budi Santoso', 'budi@banksampah.id', NULL, '$2y$12$oVVyM8b3OMuvObbzTsSPE.DEmTUjR2UGYXG191/bjSscrpEvTGuP2', NULL, '2026-11-12 00:15:46', '2026-11-12 00:15:46', '0812-3456-7890', 'nasabah'),
(4, 'NSB-005', 'dicky', 'dicky@banksampah.id', NULL, '$2y$12$FMf8IA8avVoO/1bSNxIFR.WHK6ry1jBByj1/GEZwuMVxVl6xfI5Ru', NULL, '2026-12-10 01:02:59', '2026-12-10 01:02:59', '08999737483', 'nasabah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `waste_types`
--

CREATE TABLE `waste_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `kategori` enum('Plastik','Kertas','Logam','Lainnya') NOT NULL,
  `nama` varchar(255) NOT NULL,
  `harga` int(10) UNSIGNED NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `waste_types`
--

INSERT INTO `waste_types` (`id`, `kode`, `kategori`, `nama`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'SMP-001', 'Plastik', 'Botol PET Bening', 3000, 1, '2026-11-12 00:15:45', '2026-11-12 00:15:45'),
(2, 'SMP-002', 'Kertas', 'Kertas Kardus / Box', 2000, 1, '2026-11-12 00:15:45', '2026-11-12 00:15:45'),
(3, 'SMP-003', 'Logam', 'Besi Siku / Plat', 8000, 1, '2026-11-12 00:15:45', '2026-11-12 00:15:45'),
(4, 'SMP-004', 'Logam', 'Kaleng Aluminium', 8000, 1, '2026-11-12 00:15:45', '2026-11-12 00:15:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_penarikan` varchar(255) NOT NULL,
  `tanggal` datetime NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nominal` bigint(20) UNSIGNED NOT NULL,
  `metode` varchar(255) NOT NULL DEFAULT 'Tunai',
  `status` varchar(255) NOT NULL DEFAULT 'Disetujui',
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `withdrawals`
--

INSERT INTO `withdrawals` (`id`, `no_penarikan`, `tanggal`, `customer_id`, `user_id`, `nominal`, `metode`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'TRK-20261210-001', '2026-12-10 07:41:49', 1, 1, 37500, 'Tunai', 'Disetujui', NULL, '2026-12-10 00:41:49', '2026-12-10 00:41:49'),
(2, 'TRK-20261210-002', '2026-12-10 07:45:55', 5, 1, 37500, 'Tunai', 'Disetujui', NULL, '2026-12-10 00:45:55', '2026-12-10 00:45:55'),
(3, 'TRK-20261210-003', '2026-12-10 08:20:57', 5, 1, 20000, 'Tunai', 'Disetujui', 'Pengajuan mandiri oleh nasabah', '2026-12-10 01:20:57', '2026-12-10 01:22:34'),
(4, 'TRK-20261210-004', '2026-12-10 08:32:55', 5, 1, 20500, 'Tunai', 'Disetujui', NULL, '2026-12-10 01:32:55', '2026-12-10 01:32:55'),
(5, 'TRK-20261210-005', '2026-12-10 09:28:30', 5, 1, 20000, 'Tunai', 'Disetujui', NULL, '2026-12-10 02:28:30', '2026-12-10 02:28:30'),
(6, 'TRK-20261210-006', '2026-12-10 09:33:05', 5, 1, 20000, 'Tunai', 'Disetujui', 'Pengajuan mandiri oleh nasabah', '2026-12-10 02:33:05', '2026-12-10 02:33:54');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_kode_unique` (`kode`),
  ADD KEY `customers_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_no_transaksi_unique` (`no_transaksi`),
  ADD KEY `transactions_customer_id_foreign` (`customer_id`),
  ADD KEY `transactions_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_items_transaction_id_foreign` (`transaction_id`),
  ADD KEY `transaction_items_waste_type_id_foreign` (`waste_type_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_kode_unique` (`kode`);

--
-- Indeks untuk tabel `waste_types`
--
ALTER TABLE `waste_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `waste_types_kode_unique` (`kode`);

--
-- Indeks untuk tabel `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `withdrawals_no_penarikan_unique` (`no_penarikan`),
  ADD KEY `withdrawals_customer_id_foreign` (`customer_id`),
  ADD KEY `withdrawals_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `waste_types`
--
ALTER TABLE `waste_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `withdrawals`
--
ALTER TABLE `withdrawals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `transaction_items_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_items_waste_type_id_foreign` FOREIGN KEY (`waste_type_id`) REFERENCES `waste_types` (`id`);

--
-- Ketidakleluasaan untuk tabel `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD CONSTRAINT `withdrawals_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `withdrawals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
