-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 01 Ağu 2025, 16:46:11
-- Sunucu sürümü: 10.4.28-MariaDB
-- PHP Sürümü: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `hareket_kayit`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `surec_kayit`
--

CREATE TABLE `surec_kayit` (
  `id` int(11) NOT NULL,
  `tckimlik` varchar(11) DEFAULT NULL,
  `adsoyad` varchar(100) DEFAULT NULL,
  `firma_adi` varchar(100) DEFAULT NULL,
  `telefon` varchar(20) DEFAULT NULL,
  `notlar` text DEFAULT NULL,
  `ziyaretci_tipi` varchar(50) DEFAULT NULL,
  `aktif` varchar(20) DEFAULT NULL,
  `pasif` varchar(1000) DEFAULT NULL,
  `ban_sebebi` text DEFAULT NULL,
  `sorumluluk` varchar(50) DEFAULT NULL,
  `sorumluluk_tarih` date DEFAULT NULL,
  `sgk_ok` varchar(50) DEFAULT NULL,
  `sgk_tarih` date DEFAULT NULL,
  `isg_ok` varchar(50) DEFAULT NULL,
  `isg_tarih` date DEFAULT NULL,
  `saglik_rapor` varchar(50) DEFAULT NULL,
  `saglik_rapor_tarih` date DEFAULT NULL,
  `gorev_belgesi` varchar(50) DEFAULT NULL,
  `gorev_belgesi_tarih` date DEFAULT NULL,
  `mes_yet_belgesi` varchar(50) DEFAULT NULL,
  `mes_yet_belgesi_tarih` date DEFAULT NULL,
  `yuksek_belgesi` varchar(50) DEFAULT NULL,
  `yuksek_belgesi_tarih` date DEFAULT NULL,
  `sicil_kaydi` varchar(50) DEFAULT NULL,
  `sicil_kaydi_tarih` date DEFAULT NULL,
  `kdd_zimmet` varchar(50) DEFAULT NULL,
  `kdd_zimmet_tarih` date DEFAULT NULL,
  `iskele_okey` varchar(50) DEFAULT NULL,
  `iskele_okey_tarih` date DEFAULT NULL,
  `akit_tarihi` datetime DEFAULT current_timestamp(),
  `kayit_tarihi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `surec_kayit`
--
ALTER TABLE `surec_kayit`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `surec_kayit`
--
ALTER TABLE `surec_kayit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
