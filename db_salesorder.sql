-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Jun 2026 pada 06.46
-- Versi server: 10.4.22-MariaDB
-- Versi PHP: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_salesorder`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_so`
--

CREATE TABLE `detail_so` (
  `id` int(11) NOT NULL,
  `so_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `detail_so`
--

INSERT INTO `detail_so` (`id`, `so_id`, `produk_id`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 2, 2, '16500000.00', '33000000.00'),
(2, 1, 6, 3, '4000000.00', '12000000.00'),
(3, 2, 5, 1, '28000000.00', '28000000.00'),
(4, 2, 8, 5, '200000.00', '1000000.00'),
(5, 2, 4, 2, '24000000.00', '48000000.00'),
(6, 3, 9, 2, '2300000.00', '4600000.00'),
(7, 4, 5, 1, '28000000.00', '28000000.00'),
(8, 5, 2, 1, '16500000.00', '16500000.00'),
(9, 6, 7, 10, '150000.00', '1500000.00'),
(10, 7, 8, 5, '200000.00', '1000000.00'),
(11, 8, 4, 2, '24000000.00', '48000000.00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `alamat`, `telepon`, `created_at`) VALUES
(1, 'Toko Elektronik Maju', 'Jl. Sudirman No.10 Jakarta', '08123456789', '2026-06-17 07:46:40'),
(2, 'CV Berkah Jaya', 'Jl. Gatot Subroto No.5 Bandung', '08234567890', '2026-06-17 07:46:40'),
(3, 'Mobile Own', 'Jl. Dandelion No.7 Tangerang', '082188909176', '2026-06-17 12:08:28'),
(4, 'Toko El Ectriks', 'Jl. Kebagusan Utara No.11 Serang', '081213177980', '2026-06-17 12:10:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `kode_produk` varchar(20) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `kode_produk`, `nama_produk`, `harga`, `stok`, `created_at`) VALUES
(1, 'LP001', 'Laptop Asus VivoBook', '8500000.00', 10, '2026-06-17 07:46:40'),
(2, 'LP002', 'Macbook Air ', '16500000.00', 2, '2026-06-17 11:55:02'),
(3, 'LP003', 'Lenovo Thinkpad', '12800000.00', 6, '2026-06-17 11:55:42'),
(4, 'LP004', 'Dell Inspiron', '24000000.00', -2, '2026-06-17 11:56:30'),
(5, 'LP005', 'Asus Rog Strix G16', '28000000.00', 2, '2026-06-17 12:00:22'),
(6, 'KY001', 'Keyboard Mechanical', '400000.00', 17, '2026-06-17 12:03:19'),
(7, 'MS001', 'Mouse Wireless', '150000.00', 20, '2026-06-17 12:04:33'),
(8, 'MS002', 'Mouse Gaming', '200000.00', 5, '2026-06-17 12:05:09'),
(9, 'WM001', 'Mesin Cuci Aqua 1 Tabung', '2300000.00', 8, '2026-06-17 12:06:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sales_order`
--

CREATE TABLE `sales_order` (
  `id` int(11) NOT NULL,
  `no_order` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `total_harga` decimal(15,2) DEFAULT 0.00,
  `status` enum('draft','dikirim','selesai','dibatalkan') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sales_order`
--

INSERT INTO `sales_order` (`id`, `no_order`, `user_id`, `pelanggan_id`, `tanggal`, `total_harga`, `status`, `created_at`) VALUES
(1, 'SO-20260617-001', 2, 1, '2026-06-17', '45000000.00', 'dikirim', '2026-06-17 12:11:53'),
(2, 'SO-20260617-002', 4, 3, '2026-06-17', '77000000.00', 'selesai', '2026-06-17 12:17:05'),
(3, 'SO-20260618-001', 2, 4, '2026-06-18', '4600000.00', 'dikirim', '2026-06-18 04:41:50'),
(4, 'SO-20260618-002', 2, 2, '2026-06-18', '28000000.00', 'selesai', '2026-06-18 04:42:09'),
(5, 'SO-20260618-003', 2, 1, '2026-06-18', '16500000.00', 'selesai', '2026-06-18 04:42:21'),
(6, 'SO-20260618-004', 4, 2, '2026-06-18', '1500000.00', 'dikirim', '2026-06-18 04:43:12'),
(7, 'SO-20260618-005', 4, 3, '2026-06-18', '1000000.00', 'dikirim', '2026-06-18 04:43:28'),
(8, 'SO-20260618-006', 4, 1, '2026-06-18', '48000000.00', 'draft', '2026-06-18 04:43:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','sales','manager') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Administrator', 'admin', '0192023a7bbd73250516f069df18b500', 'admin', '2026-06-17 07:46:40'),
(2, 'Sales Grego', 'Grego sales', '1599fb63af26de13bae35551cedbd285', 'sales', '2026-06-17 07:46:40'),
(3, 'Manager', 'manager', '0795151defba7a4b5dfa89170de46277', 'manager', '2026-06-17 07:46:40'),
(4, 'Sales Frank ', 'Frank Sales', 'a7a192edd9e8fd19a50ea38161786fca', 'sales', '2026-06-17 12:15:07');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_so`
--
ALTER TABLE `detail_so`
  ADD PRIMARY KEY (`id`),
  ADD KEY `so_id` (`so_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_produk` (`kode_produk`);

--
-- Indeks untuk tabel `sales_order`
--
ALTER TABLE `sales_order`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_order` (`no_order`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `pelanggan_id` (`pelanggan_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_so`
--
ALTER TABLE `detail_so`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `sales_order`
--
ALTER TABLE `sales_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_so`
--
ALTER TABLE `detail_so`
  ADD CONSTRAINT `detail_so_ibfk_1` FOREIGN KEY (`so_id`) REFERENCES `sales_order` (`id`),
  ADD CONSTRAINT `detail_so_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`);

--
-- Ketidakleluasaan untuk tabel `sales_order`
--
ALTER TABLE `sales_order`
  ADD CONSTRAINT `sales_order_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `sales_order_ibfk_2` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
