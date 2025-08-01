<?php
require_once "db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sil = $baglanti->prepare("DELETE FROM surec_kayit WHERE id = ?");
    $sonuc = $sil->execute([$id]);

    if ($sonuc) {
      header("Location: ziyaret_kayit.php?sayfa=liste&durum=ok");
    } else {
        header("Location: ziyaret_kayit.php?sayfa=liste&durum=sil_no");
    }
    exit;
}
