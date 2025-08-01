<?php 





include "db.php";




if (isset($_POST['gonder'])) {

    $tckimlik = trim($_POST['tckimlik']);

    // 1. Daha önce kayıtlı mı kontrol et
    $kontrol = $baglanti->prepare("SELECT COUNT(*) FROM surec_kayit WHERE tckimlik = ?");
    $kontrol->execute([$tckimlik]);
    $mevcutKayit = $kontrol->fetchColumn();

 if ($mevcutKayit > 0) {
    // Kayıt varsa yönlendirme (uyarı eklendi)
    header("Location: index.php?sayfa=form&durum=mevcut");
    exit;
}


    // 2. Yeni kayıt işlemi
    $kaydet = $baglanti->prepare("INSERT INTO surec_kayit SET
        tckimlik = :tckimlik,
        adsoyad = :adsoyad,
        firma_adi = :firma_adi,
        telefon = :telefon,
        ziyaretci_tipi = :ziyaretci_tipi,
        notlar = :notlar,
        aktif = :aktif,
        ban_sebebi = :ban_sebebi,
        sorumluluk = :sorumluluk,
        sorumluluk_tarih = :sorumluluk_tarih,
        sgk_ok = :sgk_ok,
        sgk_tarih = :sgk_tarih,
        isg_ok = :isg_ok,
        isg_tarih = :isg_tarih,
        saglik_rapor = :saglik_rapor,
        saglik_rapor_tarih = :saglik_rapor_tarih,
        gorev_belgesi = :gorev_belgesi,
        gorev_belgesi_tarih = :gorev_belgesi_tarih,
        mes_yet_belgesi = :mes_yet_belgesi,
        mes_yet_belgesi_tarih = :mes_yet_belgesi_tarih,
        yuksek_belgesi = :yuksek_belgesi,
        yuksek_belgesi_tarih = :yuksek_belgesi_tarih,
        sicil_kaydi = :sicil_kaydi,
        sicil_kaydi_tarih = :sicil_kaydi_tarih,
        kdd_zimmet = :kdd_zimmet,
        kdd_zimmet_tarih = :kdd_zimmet_tarih,
        iskele_okey = :iskele_okey,
        iskele_okey_tarih = :iskele_okey_tarih
    ");

    $insert = $kaydet->execute([
        'tckimlik' => $_POST['tckimlik'],
        'adsoyad' => $_POST['adsoyad'],
        'firma_adi' => $_POST['firma_adi'],
        'telefon' => $_POST['telefon'],
        'ziyaretci_tipi' => $_POST['ziyaretci_tipi'],
        'notlar' => $_POST['not'] ?? '',
        'aktif' => isset($_POST['aktif']) ? "Aktif" : "",
        'ban_sebebi' => $_POST['ban_sebebi'] ?? '',
        'sorumluluk' => isset($_POST['sorumluluk']) ? "Belge Alındı" : "",
        'sorumluluk_tarih' => $_POST['sorumluluk_tarih'] ?? '',
        'sgk_ok' => isset($_POST['sgk_ok']) ? "Belge Alındı" : "",
        'sgk_tarih' => $_POST['sgk_tarih'] ?? '',
        'isg_ok' => isset($_POST['isg_ok']) ? "Belge Alındı" : "",
        'isg_tarih' => $_POST['isg_tarih'] ?? '',
        'saglik_rapor' => isset($_POST['saglik_rapor']) ? "Belge Alındı" : "",
        'saglik_rapor_tarih' => $_POST['saglik_rapor_tarih'] ?? '',
        'gorev_belgesi' => isset($_POST['gorev_belgesi']) ? "Belge Alındı" : "",
        'gorev_belgesi_tarih' => $_POST['gorev_belgesi_tarih'] ?? '',
        'mes_yet_belgesi' => isset($_POST['mes_yet_belgesi']) ? "Belge Alındı" : "",
        'mes_yet_belgesi_tarih' => $_POST['mes_yet_belgesi_tarih'] ?? '',
        'yuksek_belgesi' => isset($_POST['yuksek_belgesi']) ? "Belge Alındı" : "",
        'yuksek_belgesi_tarih' => $_POST['yuksek_belgesi_tarih'] ?? '',
        'sicil_kaydi' => isset($_POST['sicil_kaydi']) ? "Belge Alındı" : "",
        'sicil_kaydi_tarih' => $_POST['sicil_kaydi_tarih'] ?? '',
        'kdd_zimmet' => isset($_POST['kdd_zimmet']) ? "Belge Alındı" : "",
        'kdd_zimmet_tarih' => $_POST['kdd_zimmet_tarih'] ?? '',
        'iskele_okey' => isset($_POST['iskele_okey']) ? "Belge Alındı" : "",
        'iskele_okey_tarih' => $_POST['iskele_okey_tarih'] ?? ''
    ]);

    if ($insert) {
        header("Location: index.php?sayfa=liste&durum=ok");
    } else {
        header("Location: index.php?sayfa=liste&durum=no");
    }
    exit;
}



if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Geçersiz ID");
}

$id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ziyaret_kayit_guncelle.php?id=$id");
    exit;
}

$adsoyad = $_POST['adsoyad'] ?? '';
$tckimlik = $_POST['tckimlik'] ?? '';
$firma_adi = $_POST['firma_adi'] ?? '';
$telefon = $_POST['telefon'] ?? '';
$ziyaretci_tipi = $_POST['ziyaretci_tipi'] ?? '';
$aktif = isset($_POST['aktif']) ? 1 : 0;
$ban_sebebi = $_POST['ban_sebebi'] ?? '';

// Basit validasyonlar eklenebilir

$guncelle = $baglanti->prepare("UPDATE surec_kayit SET
    adsoyad = ?,
    tckimlik = ?,
    firma_adi = ?,
    telefon = ?,
    ziyaretci_tipi = ?,
    aktif = ?,
    ban_sebebi = ?
    WHERE id = ?");

$guncelle->execute([
    $adsoyad,
    $tckimlik,
    $firma_adi,
    $telefon,
    $ziyaretci_tipi,
    $aktif,
    $ban_sebebi,
    $id
]);





    if ($guncelle) {
        header("Location: ziyaret_kayit.php?sayfa=liste&durum=ok");
    } else {
        header("Location: index.ziyaret_kayit?sayfa=liste&durum=no");
    }
    exit;






?>