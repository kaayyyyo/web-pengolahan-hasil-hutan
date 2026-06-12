<!-- ====== TOPBAR POLITANI STYLE ====== -->
<div class="d-none d-lg-block py-2 px-0" style="background-color: #0d1520 !important; border-bottom: 1px solid rgba(45,134,255,0.3);">
  <div class="container">
    <div class="row align-items-center">
      <!-- Kiri: Kontak & Waktu -->
      <div class="col-lg-8">
        <div class="d-flex align-items-center gap-4" style="color: #9ab0cc; font-size: 0.85rem;">
          <span>
            <i class="bi bi-telephone-fill me-1" style="color:#2D86FF;"></i>
            +62 541 260 421
          </span>
          <span>
            <i class="bi bi-envelope-fill me-1" style="color:#2D86FF;"></i>
            phh@politanisamarinda.ac.id
          </span>
          <span>
            <i class="bi bi-clock-fill me-1" style="color:#2D86FF;"></i>
            <span id="topbarTime"></span>
          </span>
        </div>
      </div>
      <!-- Kanan: Sosial Media -->
      <div class="col-lg-4 text-end">
        <div class="d-flex align-items-center justify-content-end gap-3" style="color: #9ab0cc; font-size: 0.85rem;">
          <span>Ikuti Kami:</span>
          <a href="#" style="color:#9ab0cc;" class="topbar-social"><i class="fab fa-facebook-f"></i></a>
          <a href="#" style="color:#9ab0cc;" class="topbar-social"><i class="fab fa-instagram"></i></a>
          <a href="#" style="color:#9ab0cc;" class="topbar-social"><i class="fab fa-youtube"></i></a>
          <a href="#" style="color:#9ab0cc;" class="topbar-social"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function updateTopbarTime() {
    const days = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
    const months = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];
    const date = new Date();
    const timeString = `${days[date.getDay()]}, ${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()} | ${date.getHours().toString().padStart(2,'0')}:${date.getMinutes().toString().padStart(2,'0')} WITA`;
    const el = document.getElementById('topbarTime');
    if (el) el.innerText = timeString;
  }
  updateTopbarTime();
  setInterval(updateTopbarTime, 60000);
</script>

<style>
  .topbar-social:hover { color: #2D86FF !important; }
</style>