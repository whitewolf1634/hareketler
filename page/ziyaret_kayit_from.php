
<form action="gonder.php" method="POST" enctype="multipart/form-data">
    

    <div class="mb-3">
        <label for="salonAdi" class="form-label">Tc Kimlik </label>
        <input type="text" name="tckimlik" class="form-control" id="tc"  placeholder="Tc kimlik numarası giriniz">
    </div>

    <div class="mb-3">
        <label for="siraBilgisi" class="form-label">Ad Soyad Bilgisi</label>
        <input type="text" name="adsoyad" class="form-control" id="adsoyad"  placeholder="Ad Soyad Bilgisini giriniz">
    </div>



    <div class="mb-3">
        <label for="siraBilgisi" class="form-label">Frima Adı</label>
        <input type="text" name="firma_adi" class="form-control" id="firma"  placeholder="Firma bilgisi giriniz">
    </div>
 <div class="mb-3">
        <label for="siraBilgisi" class="form-label">Telefon Numarası</label>
        <input type="number" name="telefon" class="form-control" id="tel"  placeholder="Telefon bilgisi giriniz">
    </div>
    <select class="form-select" name="ziyaretci_tipi" aria-label="Ziyaretçi tipi">
      <option selected>Ziyaretçi Tipi</option>
      <option value="Usta"  name= >Usta</option>
      <option value="Tekne Personeli">Tekne Personeli</option>
      <option value="Tekne Sahibi">Tekne Sahibi</option>
      <option value="Kaptan">Kaptan</option>
    </select> <br>



<div class="belge_alan">


      <div class="card_akitif_pasif">
        <div class="card-title">
          <h5>Aktif/Pasif Durumu</h5>
        </div>
        <div class="card-body p-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox"  name="aktif" value="1" id="aktif_pasif">
            <label class="form-check-label" for="aktif_pasif">Aktif</label>
          </div>



          
          <div class="form-floating p-2">
            <textarea class="form-control" placeholder="Leave a comment here" id="ban_sebebi" name="ban_sebebi" style="height: 20dvh; width:100%"></textarea>
            <label for="ban_sebebi">Ban sebebini giriniz...</label>
          </div>
        </div>
      </div>

<div class="belge_alan_icerik">
    <div class="card">
<div class="card-title">
    <h5>Sorumluluk Yazısı</h5>
</div>
<div class="card-body">
   <div class="form-check ">
  <input class="form-check-input" type="checkbox" name="sorumluluk" value="" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Belge Alındı
  </label>
</div>



<div class="mb-3 mt-3" style="display: flex;  flex-direction:column ">
           <label for="tarih">Belge Geçerlilik Tarihi</label> <br>
  <input type="date" id="tarih" name="sorumluluk_tarih" class="form-control">
    </div>










</div>
</div>

<!--card bitiş-->
 

<!--card bitiş-->
    <div class="card">
<div class="card-title">
    <h5>SGK Hizmet Dökümü</h5>
</div>
<div class="card-body">
   <div class="form-check ">
  <input class="form-check-input" type="checkbox" name="sgk_ok" value="" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Belge Alındı
  </label>
</div>



<div class="mb-3 mt-3" style="display: flex;  flex-direction:column ">
           <label for="tarih">Belge Geçerlilik Tarihi</label> <br>
  <input type="date" id="tarih" name="sgk_tarih" class="form-control">
    </div>





</div>
</div>

<!--card bitiş-->
    <div class="card">
<div class="card-title">
    <h5>İSG Eğitim Belgesi</h5>
</div>
<div class="card-body">
   <div class="form-check ">
  <input class="form-check-input" type="checkbox" name="isg_ok" value="" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Belge Alındı
  </label>
</div>



<div class="mb-3 mt-3" style="display: flex;  flex-direction:column ">
           <label for="tarih">Belge Geçerlilik Tarihi</label> <br>
  <input type="date" id="tarih" name="isg_tarih" class="form-control">
    </div>



</div>
</div>

<!--card bitiş-->
    <div class="card">
<div class="card-title">
    <h5>Sağlık Raporu</h5>
</div>
<div class="card-body">
   <div class="form-check ">
  <input class="form-check-input" type="checkbox" name="saglik_rapor"  value="" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Belge Alındı
  </label>
</div>



<div class="mb-3 mt-3" style="display: flex;  flex-direction:column ">
           <label for="tarih">Belge Geçerlilik Tarihi</label> <br>
  <input type="date" id="tarih" name="saglik_rapor_tarih" class="form-control">
    </div>




</div>
</div>

<!--card bitiş-->
    <div class="card">
<div class="card-title">
    <h5>Görevlendirme Yazısı</h5>
</div>
<div class="card-body">
   <div class="form-check ">
  <input class="form-check-input" type="checkbox"  name="gorev_belgesi" value="" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Belge Alındı
  </label>
</div>


<div class="mb-3 mt-3" style="display: flex;  flex-direction:column ">
           <label for="tarih">Belge Geçerlilik Tarihi</label> <br>
  <input type="date" id="tarih" name="gorev_belgesi_tarih" class="form-control">
    </div>




</div>
</div>

<!--card bitiş-->


  <div class="card">
<div class="card-title">
    <h5>Mesleki Yet. Sertifikası</h5>
</div>
<div class="card-body">
   <div class="form-check ">
  <input class="form-check-input" type="checkbox" name="mes_yet_belgesi" value="" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Belge Alındı
  </label>
</div>


<div class="mb-3 mt-3" style="display: flex;  flex-direction:column ">
           <label for="tarih">Belge Geçerlilik Tarihi</label> <br>
  <input type="date" id="mes_yet_belgesi_tarih" name="tarih" class="form-control">
    </div>




</div>
</div>

<!--card bitiş-->
  <div class="card">
<div class="card-title">
    <h5>Yüksekte Çalışma Blegesi</h5>
</div>
<div class="card-body">
   <div class="form-check ">
  <input class="form-check-input" type="checkbox" name="yuksek_belgesi" value="" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Belge Alındı
  </label>
</div>


<div class="mb-3 mt-3" style="display: flex;  flex-direction:column ">
           <label for="tarih">Belge Geçerlilik Tarihi</label> <br>
  <input type="date" id="tarih" name="yuksek_belgesi_tarih" class="form-control">
    </div>




</div>
</div>

<!--card bitiş-->
  <div class="card">
<div class="card-title">
    <h5>Adli Sicil Kaydı</h5>
</div>
<div class="card-body">
   <div class="form-check ">
  <input class="form-check-input" type="checkbox" name="sicil_kaydi" value="" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Belge Alındı
  </label>
</div>


<div class="mb-3 mt-3" style="display: flex;  flex-direction:column ">
           <label for="tarih">Belge Geçerlilik Tarihi</label> <br>
  <input type="date" id="tarih" name="sicil_kaydi_tarih" class="form-control">
    </div>




</div>
</div>

<!--card bitiş-->
  <div class="card">
<div class="card-title">
    <h5>KKD Zimmet Formu</h5>
</div>
<div class="card-body">
   <div class="form-check ">
  <input class="form-check-input" type="checkbox"  name="kdd_zimmet" value="" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Belge Alındı
  </label>
</div>


<div class="mb-3 mt-3" style="display: flex;  flex-direction:column ">
           <label for="tarih">Belge Geçerlilik Tarihi</label> <br>
  <input type="date" id="tarih" name="kdd_zimmet_tarih" class="form-control">
    </div>




</div>
</div>

<!--card bitiş-->
  <div class="card">
<div class="card-title">
    <h5>İskele Kurma Belgesi</h5>
</div>
<div class="card-body">
   <div class="form-check ">
  <input class="form-check-input" type="checkbox" name="iskele_okey" value="" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Belge Alındı
  </label>
</div>


<div class="mb-3 mt-3" style="display: flex;  flex-direction:column ">
           <label for="tarih">Belge Geçerlilik Tarihi</label> <br>
  <input type="date" id="tarih" name="tarih" class="form-control">
    </div>




</div>
</div>

<!--card bitiş-->


</div>



</div> <br>


<div class="mb-3">
  <label for="not" class="form-label" style="width: 100%;">Not</label>
  <textarea name="not" id="not" class="form-control" rows="4" placeholder="Varsa not giriniz..."></textarea>
</div>




    <button class="btn" name="gonder" id="gonder" style="background-color: #D4C9BE;">KAYDET</button>
</form>
</div>