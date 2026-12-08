<?php 
$pageTitle = "Best Dental Doctors in Secunderabad, Jubilee Hills, Hyderabad | Esthetix Dental";
$metaDescription = "Esthetix Dental has the best dental doctors in West Marredpally, Secunderabad, Jubilee Hills, and Hyderabad, Dr Sreedhar Reddy, and Dr Harini Reddy, offering expert care across implants, Invisalign, root canals, cosmetic dentistry, and smile makeovers. Our experienced team uses advanced technology to deliver safe, precise, and personalized treatments. Book an Appointment Today.";
include 'header.php'; 
?>
<style>
  /* ---------- NEW Premium 3D Doctors Grid ---------- */
  .doctors-premium-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    padding: 20px 0;
  }

  .doctor-card-premium {
    position: relative;
    background: #fffdec;
    border-radius: 24px;
    padding: 0;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    /* Allow nameplate to overflow nicely */
    margin-bottom: 20px;
    display: flex;
    flex-direction: column;
    overflow: visible; /* CRITICAL for 3D overlap */
  }

  .doctor-image-wrapper {
    position: relative;
    width: 100%;
    border-radius: 24px;
    overflow: hidden;
    /* Soft top background for portraits */
    background: linear-gradient(to bottom, transparent 0%, rgba(253, 219, 83, 0.1) 100%);
  }

  .doctor-image-wrapper img {
    width: 100%;
    height: 380px;
    object-fit: cover;
    object-position: top;
    display: block;
    transition: transform 0.5s ease;
  }

  .doctor-nameplate {
    position: absolute;
    bottom: 5px; /* Floats over the bottom */
    left: 15px;
    right: 15px;
    background: #ffffff;
    padding: 10px 10px;
    border-radius: 18px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    z-index: 5;
    transition: all 0.4s ease;
  }

  .doctor-nameplate h3 {
    font-size: 18px;
    font-weight: 700;
    color: #111;
    margin: 0 0 5px;
  }

  .doctor-nameplate p {
    font-size: 13px;
    color: #757575;
    margin: 0;
    font-weight: 500;
  }

  /* Interaction: 3D Lift */
  .doctor-card-premium:hover {
    transform: translateY(-10px);
  }

  .doctor-card-premium:hover .doctor-image-wrapper img {
    transform: scale(1.05);
  }

  .doctor-card-premium:hover .doctor-nameplate {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.18);
    border-color: #fddb53;
  }

  /* Responsive Adjustments */
  @media screen and (max-width: 1200px) {
    .doctors-premium-grid { grid-template-columns: repeat(3, 1fr); }
  }
  @media screen and (max-width: 900px) {
    .doctors-premium-grid { grid-template-columns: repeat(2, 1fr); gap: 40px 20px; }
    .doctor-image-wrapper img { height: 320px; }
  }
  @media screen and (max-width: 550px) {
    .doctors-premium-grid { grid-template-columns: 1fr; gap: 40px; }
    .doctor-image-wrapper img { height: 360px; }
  }



  /* ---------- Premium 3D Modal ---------- */
  .doctor-modal {
    position: fixed;
    inset: 0;
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 2000;
    perspective: 1500px;
  }
  .doctor-modal.open { display: flex; }
  .doctor-modal .overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.4);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    transition: opacity 0.5s ease;
  }
  .doctor-modal .modal-card {
    position: relative;
    max-width: 900px;
    width: 95%;
    max-height: 90vh;
    background: #fffdec; /* Light Yellow Background */
    border-radius: 24px;
    box-shadow: 
      0 30px 60px rgba(0, 0, 0, 0.3),
      0 10px 20px rgba(0, 0, 0, 0.1),
      inset 0 0 0 1px rgba(253, 219, 83, 0.3);
    z-index: 2;
    transform-style: preserve-3d;
    transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    transform: scale(0.8) translateY(50px) rotateX(-20deg);
    opacity: 0;
    border: 1px solid rgba(255, 255, 255, 0.5);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }
  .doctor-modal.open .modal-card {
    transform: scale(1) translateY(0) rotateX(0);
    opacity: 1;
  }
  .doctor-modal .modal-header {
    display: flex;
    gap: 30px;
    align-items: center;
    padding: 35px 35px 25px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    flex-shrink: 0;
  }
  .doctor-modal .modal-header img {
    width: 140px; height:140px; object-fit:cover; border-radius:18px;
    flex-shrink:0; border:4px solid #fff;
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    background: #fff;
  }
  .doctor-modal .modal-header .meta { flex:1; }
  .doctor-modal .modal-header h3 { 
    margin:0 0 10px; 
    font-size:26px; 
    font-weight: 800;
    color:#3a3737; 
  }
  .doctor-modal .modal-header p.role { 
    margin:0; 
    color:#7a7a7a; 
    font-weight: 600;
    font-size: 16px;
  }
  .doctor-modal .modal-body { 
    color: #444; 
    line-height: 1.7; 
    font-size: 16px; 
    padding: 10px 35px 35px;
    overflow-y: auto;
    flex: 1;
  }

  /* Custom Scrollbar for Modal Body */
  .doctor-modal .modal-body::-webkit-scrollbar {
    width: 8px;
  }
  .doctor-modal .modal-body::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.02);
    border-radius: 10px;
  }
  .doctor-modal .modal-body::-webkit-scrollbar-thumb {
    background: rgba(253, 219, 83, 0.5);
    border-radius: 10px;
  }
  .doctor-modal .modal-body::-webkit-scrollbar-thumb:hover {
    background: rgba(253, 219, 83, 0.8);
  }
  .doctor-modal .modal-body h4 { 
    margin-top: 20px; 
    margin-bottom: 12px; 
    font-size: 18px; 
    font-weight: 700;
    color: #3a3737;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .doctor-modal .modal-body h4::before {
    content: '';
    width: 12px;
    height: 12px;
    background: #fddb53;
    border-radius: 3px;
    display: inline-block;
  }
  .doctor-modal .modal-body ul { 
    margin: 10px 0 20px 25px; 
    list-style-type: none;
  }
  .doctor-modal .modal-body ul li {
    position: relative;
    margin-bottom: 8px;
  }
  .doctor-modal .modal-body ul li::before {
    content: '\f058';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    left: -25px;
    color: #fddb53;
  }

  /* 3D Circular Close Button */
  .doctor-modal .close-btn {
    position: absolute; 
    top: 20px; 
    right: 20px; 
    border: none; 
    background: #ffffff;
    width: 45px; 
    height: 45px; 
    border-radius: 50%; 
    cursor: pointer; 
    font-size: 20px; 
    display: flex;
    align-items: center;
    justify-content: center;
    color: #3a3737;
    box-shadow: 
      0 4px 0 #d9c56b,
      0 10px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.2s ease;
    z-index: 10;
  }
  .doctor-modal .close-btn:hover {
    transform: translateY(2px);
    box-shadow: 
      0 2px 0 #d9c56b,
      0 5px 10px rgba(0, 0, 0, 0.1);
  }
  .doctor-modal .close-btn:active {
    transform: translateY(4px);
    box-shadow: 
      0 0 0 #d9c56b,
      0 2px 5px rgba(0, 0, 0, 0.1);
  }

  @media (max-width: 767px) {
    .doctor-modal .modal-header { 
      flex-direction: column; 
      text-align: center; 
      gap: 15px; 
      padding: 45px 20px 20px; /* More top padding for close button */
    }
    .doctor-modal .modal-header img { width:110px; height:110px; }
    .doctor-modal .modal-header h3 { font-size: 22px; }
    .doctor-modal .modal-card { width: 92%; }
    .doctor-modal .modal-body { padding: 15px 20px 25px; }
  }
</style>

    <style>
    .doctors-page-header {
        background: linear-gradient(135deg, rgba(17, 17, 17, 0.92) 0%, rgba(17, 17, 17, 0.55) 100%), 
                    url('./images/gallery-imgs/team/team-01.webp') no-repeat center center / cover !important;
        height: 80vh !important;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        /* Curved Shape Bottom */
        clip-path: ellipse(150% 100% at 50% 0%);
    }
    .doctors-page-header .page-header-box {
        text-align: center !important;
        padding-left: 0;
    }

    .page-header-box h1 {
        color: var(--accent-color);
    }

    .page-header-box ol li a:hover {
        color: var(--accent-color)!important;
        text-decoration: underline !important;
    }

    .header-description {
        color: var(--white-color);
        font-size: 18px;
        line-height: 1.6;
        max-width: 680px;
        margin: 15px auto 30px;
    }
    .doctors-page-header .page-header-box ol {
        justify-content: center !important;
    }

    .doctors-page-header::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.3) 100%);
        pointer-events: none;
    }

    /* Mobile Responsiveness for Header */
    @media (max-width: 1024px) {
        .doctors-page-header {
            height: 60vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }
        .doctors-page-header .page-header-box h1 {
            font-size: 40px !important;
        }
        .doctors-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }
    
    @media (max-width: 991px) {
        .doctors-page-header {
            height: 40vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }
        .doctors-page-header .page-header-box h1 {
            font-size: 40px !important;
        }
        .doctors-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 767px) {
        .doctors-page-header {
            height: 40vh !important;
            clip-path: ellipse(250% 100% at 50% 0%);
            padding: 0 !important;
        }
        .doctors-page-header .page-header-box h1 {
            font-size: 26px !important;
        }
        .doctors-page-header .header-description {
            font-size: 14px;
        }
        .doctors-page-header .page-header-box ol .breadcrumb-item {
            font-size: 12px !important;
        }
    }

    @media (max-width: 767px) {
        .our-doctors .section-title h3{
           font-size: 16px !important;
        }

        .our-doctors .section-title h2{
            font-size: 24px !important;
        }

        .our-doctors .section-title p{
            font-size: 14px;
        }
    }
    </style>
    <!-- Page Header Start -->
	<div class="page-header doctors-page-header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-12">
					<!-- Page Header Box Start -->
					<div class="page-header-box">
						<h1 class="text-anime-style-3" data-cursor="-opaque">Our Doctors</h1>
						<nav class="wow fadeInUp" style="display: flex; justify-content: center;">
                            <ol class="breadcrumb" style="justify-content: center !important;">
								<li class="breadcrumb-item"><a href="index">home</a></li>
								<li class="breadcrumb-item active" aria-current="page">our doctors</li>
							</ol>
						</nav>
                        <p class="header-description wow fadeInUp" data-wow-delay="0.2s">
                            At Esthetix Dental, our team of highly qualified specialists is dedicated to providing advanced and compassionate dental care. Led by experienced leaders, we bring together decades of expertise to deliver personalized treatments that prioritize your comfort and lasting oral health.
                        </p>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

    <!-- Our Doctors Section Start -->
    <div class="our-doctors">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Our Doctors</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Meet Our Experienced Team</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            Well experienced and most caring team of doctors to ensure the best treatments for all your dental problems.
                        </p>
                    </div>
                </div>
            </div>

            <?php
            // Keep your DB fetch as-is (optional)
            try {
                $team_sql = "SELECT * FROM team WHERE status = 'active' ORDER BY team_id ASC";
                $team_members = fetchAll($team_sql);
            } catch (Exception $e) {
                $team_members = [];
            }
            ?>

      <!-- All Doctors Grid -->
      <div class="doctors-premium-grid">
        <?php foreach ($team_members as $index => $member): 
          $doctorImg = !empty($member['image']) ? $member['image'] : 'images/doctors-imgs/dr-sreedhar-reddy.png';
        ?>
        <div class="doctor-card-premium wow fadeInUp" data-wow-delay="<?php echo 0.1 + ($index * 0.1); ?>s" data-doctor="doc-<?php echo $member['team_id']; ?>">
          <div class="doctor-image-wrapper">
            <img src="<?php echo htmlspecialchars($doctorImg); ?>" alt="<?php echo htmlspecialchars($member['team_name']); ?>" onerror="this.onerror=null; this.src='images/doctors-imgs/dr-sreedhar-reddy.png';">
            <div class="doctor-nameplate">
              <h3><?php echo htmlspecialchars($member['team_name']); ?></h3>
              <p><?php echo htmlspecialchars($member['specialization']); ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($team_members)): ?>
            <div class="col-lg-12 text-center" style="grid-column: 1 / -1; padding: 40px;">
                <p>No doctors currently found in the database. Please add them from the admin panel.</p>
            </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <!-- Our Doctors Section End -->

<style>
    /* Legacy Doctor Styles Localized from Header */
    .our-doctors {
      padding: 80px 0;
      background: #fff;
      text-align: center;
      font-family: "Onest", sans-serif;
    }

    .hero-content .section-title p {
      color: #FFF !important;
    }

    /* Section Title Styles for this page */
    .our-doctors .section-title h3 {
      font-size: 18px;
      color: #fddb53;
      text-transform: uppercase;
      margin-bottom: 8px;
      letter-spacing: 0.5px;
    }

    .our-doctors .section-title h2 {
      font-size: 28px;
      font-weight: 700;
      color: #000;
      margin-bottom: 12px;
    }

    .our-doctors .section-title p {
      max-width: 650px;
      margin: 0 auto 40px;
      color: #555;
      line-height: 1.6;
    }

    /* ===== MAIN DOCTORS ===== */
    .top-doctors {
      margin-bottom: 30px;
    }

    .doctor-item.large {
      background: #f9f9f9;
      border-radius: 14px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      text-align: center;
      transition: all 0.4s ease;
      position: relative;
    }

    .doctor-item.large .doctor-img img {
      width: 100%;
      height: 350px;
      object-fit: cover;
    }

    .doctor-item.large:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 25px rgba(249, 216, 91, 0.25);
      border: 2px solid #f9d85b;
    }

    .doctor-item.large .doctor-content {
      padding: 18px 10px;
      background: #fff;
    }

    .doctor-item.large h3 {
      font-size: 18px;
      font-weight: 600;
      color: #000;
      margin-bottom: 4px;
    }

    .doctor-item.large p {
      font-size: 15px;
      color: #555;
    }

    /* ===== MINI DOCTORS (SCROLLABLE) ===== */
    .team-scroll-wrapper {
      position: relative;
      overflow: hidden;
      margin-top: 0px;
      padding: 10px 0;
    }

    .our-doctors .section-row {
      margin-bottom: 0px;
    }

    .team-scroll {
      display: flex;
      gap: 30px;
      white-space: nowrap;
      animation: scrollDoctors 40s linear infinite;
      transition: transform 0.3s ease;
    }

    .team-member-item {
      flex: 0 0 260px;
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      text-align: center;
      transition: all 0.4s ease;
      border: 2px solid transparent;
    }

    .team-member-item:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 25px rgba(0, 150, 214, 0.2);
      border-color: #fddb53;
    }

    .team-image img {
      width: 100%;
      height: 280px;
      object-fit: contain;
      background: #fff;
      padding: 8px;
      transition: transform 0.4s ease;
    }

    .team-member-item:hover .team-image img {
      transform: scale(1.03);
    }

    .team-content {
      padding: 15px 10px 20px;
    }

    .team-content h3 {
      font-size: 16px;
      font-weight: 600;
      color: #000;
      margin-bottom: 6px;
    }

    .team-content p {
      font-size: 14px;
      color: #555;
      line-height: 1.4;
    }

    /* ====== Infinite Scroll Animation (No Gap) ====== */
    @keyframes scrollDoctors {
      from { transform: translateX(0); }
      to { transform: translateX(-50%); }
    }

    .team-scroll:hover {
      animation-play-state: paused;
    }

    /* ====== Responsive ====== */
    @media (max-width: 992px) {
      .team-member-item { flex: 0 0 220px; }
      .team-image img { height: 240px; }
    }

    @media (max-width: 768px) {
      .team-member-item { flex: 0 0 180px; }
      .team-image img { height: 200px; }
    }

    /* ===== ARROWS ===== */
    .scroll-arrow {
      position: absolute;
      top: 45%;
      transform: translateY(-50%);
      background: rgba(249, 216, 91, 0.9);
      border: none;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      color: #000;
      cursor: pointer;
      z-index: 2;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      opacity: 0;
      pointer-events: none;
    }

    .team-scroll-wrapper:hover .scroll-arrow {
      opacity: 1;
      pointer-events: auto;
    }

    .scroll-arrow:hover {
      background: #fddb53;
      color: #fff;
    }

    .scroll-arrow.left { left: 10px; }
    .scroll-arrow.right { right: 10px; }

    .scroll-note {
      font-size: 14px;
      font-weight: 600;
      background: #f9d85b;
      color: #000;
      display: inline-block;
      padding: 5px 12px;
      border-radius: 5px;
      margin-top: 20px;
    }
</style>


<div id="doctorModal" class="doctor-modal" role="dialog" aria-hidden="true" aria-modal="true" aria-labelledby="doctorModalTitle">
  <div class="overlay" data-close="true"></div>
  <div class="modal-card" role="document">
    <button class="close-btn" aria-label="Close" id="doctorModalClose"><i class="fa-solid fa-xmark"></i></button>
    <div class="modal-header">
      <img id="doctorModalImg" src="" alt="">
      <div class="meta">
        <h3 id="doctorModalTitle"></h3>
        <p class="role" id="doctorModalRole"></p>
      </div>
    </div>
    <div class="modal-body" id="doctorModalBody"></div>
  </div>
</div>



<script>
/* Doctor data */
<?php
$doctors_js_data = [];
foreach ($team_members as $member) {
    $doctors_js_data["doc-{$member['team_id']}"] = [
        'name' => $member['team_name'],
        'role' => $member['specialization'],
        'img'  => $member['image'],
        'html' => $member['description']
    ];
}
?>
const doctors = <?php echo json_encode($doctors_js_data, JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS); ?>;

/* Modal handling */
(function(){
  const modal = document.getElementById('doctorModal');
  const imgEl = document.getElementById('doctorModalImg');
  const titleEl = document.getElementById('doctorModalTitle');
  const roleEl = document.getElementById('doctorModalRole');
  const bodyEl = document.getElementById('doctorModalBody');
  const closeBtn = document.getElementById('doctorModalClose');

  function openDoctor(key){
    const d = doctors[key];
    if(!d) return;
    titleEl.textContent = d.name || '';
    roleEl.textContent = d.role || '';
    imgEl.src = d.img || '';
    imgEl.alt = d.name || 'Doctor image';
    bodyEl.innerHTML = d.html || '';
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    closeBtn.focus();
  }

  function closeDoctor(){
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  document.addEventListener('click', function(e){
    const el = e.target.closest('[data-doctor]');
    if(el){
      const key = el.getAttribute('data-doctor');
      if(key) { e.preventDefault(); openDoctor(key); }
    }
    if(e.target.matches('[data-close]')) closeDoctor();
  });
  
  document.addEventListener('keydown', function(e){
    if(e.key === 'Enter' || e.key === ' '){
      const el = document.activeElement;
      if(el && el.matches('[data-doctor]')){
        e.preventDefault();
        const key = el.getAttribute('data-doctor');
        if(key) openDoctor(key);
      }
    }
  });

  closeBtn.addEventListener('click', closeDoctor);

  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape' && modal.classList.contains('open')){
      closeDoctor();
    }
  });

  modal.addEventListener('keydown', function(e){
    if(e.key === 'Tab'){
      const focusable = modal.querySelectorAll('button, [href], input, textarea, select, [tabindex]:not([tabindex="-1"])');
      if(focusable.length === 0) return;
      const first = focusable[0];
      const last = focusable[focusable.length -1];
      if(e.shiftKey && document.activeElement === first){
        last.focus(); e.preventDefault();
      } else if(!e.shiftKey && document.activeElement === last){
        first.focus(); e.preventDefault();
      }
    }
  });
})();
</script>

<!-- ===================== FINAL CTA SECTION START ===================== -->
<style>
  /* Final CTA Section Styles from Appointment */
  .final-cta-section {
    padding: 100px 0 60px;
    background: linear-gradient(160deg, #fddb53 0%, #3a3737 100%);
    position: relative;
    overflow: hidden;
  }

  .final-cta-section::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 200px;
    height: 200px;
    background: rgba(253, 219, 83, 0.1);
    border-radius: 50%;
  }

  .final-cta-section::after {
    content: '';
    position: absolute;
    bottom: -80px;
    left: -50px;
    width: 250px;
    height: 250px;
    border: 30px solid rgba(253, 219, 83, 0.05);
    border-radius: 50%;
  }

  .final-cta-content {
    position: relative;
    z-index: 2;
    background: rgba(255, 255, 255, 0.05);
    /* Simpler glass */
    border-radius: 20px;
    padding: 35px 25px;
    border: 1px solid rgba(255, 255, 255, 0.15);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    text-align: center;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    transition: all 0.3s ease;
  }

  .final-cta-content:hover {
    transform: translateY(-10px);
    box-shadow: 0 40px 80px rgba(0, 0, 0, 0.4), inset 0 2px 0 rgba(255, 255, 255, 0.3);
  }

  .final-cta-title {
    font-size: 34px;
    font-weight: 700;
    color: #fff !important;
    margin-bottom: 12px;
  }

  .final-cta-title span {
    color: #fddb53 !important;
  }

  .final-cta-text {
    font-size: 15px;
    color: rgba(255, 255, 255, 0.8) !important;
    max-width: 500px;
    margin: 0 auto 30px;
    line-height: 1.5;
  }

  .final-cta-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
  }

  .btn-yellow-solid {
    background: #fddb53;
    color: #3a3737;
    font-weight: 700;
    padding: 15px 35px;
    border-radius: 50px;
    font-size: 16px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    border: 2px solid #fddb53;
    text-decoration: none !important;
  }

  .btn-yellow-solid:hover {
    background: transparent;
    color: #fddb53;
  }

  .btn-glass-outline {
    background: transparent;
    color: #ffffff;
    font-weight: 700;
    padding: 15px 35px;
    border-radius: 50px;
    font-size: 16px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    text-decoration: none !important;
  }

  .btn-glass-outline:hover {
    background: #ffffff;
    color: #3a3737;
    border-color: #ffffff;
  }

  .final-cta-trust {
    font-size: 13px;
    color: rgba(253, 219, 83, 0.8);
    font-weight: 600;
    margin-bottom: 10px;
    padd
  }

  .final-cta-phone {
    font-size: 16px;
    color: rgba(255, 255, 255, 0.7);
    font-weight: 600;
    letter-spacing: 0.5px;
  }

  .final-cta-phone i {
    color: #fddb53;
    margin-right: 8px;
  }

  .final-cta-wave {
    position: absolute;
    top: -1px;
    left: 0;
    width: 100%;
    overflow: hidden;
    line-height: 0;
    z-index: 1;
  }

  .final-cta-wave svg {
    display: block;
    width: calc(100% + 1.3px);
    height: 80px;
    border: none !important;
  }

  @media (max-width: 767px) {
    .final-cta-section {
      padding: 60px 0 30px;
    }

    .final-cta-title {
      font-size: 22px !important;
      font-weight: 700;
      color: #fff !important;
      margin-bottom: 12px;
    }

    .final-cta-content {
      padding: 34px 8px;
    }

    .final-cta-text {
      font-size: 14px !important;
    }

    .btn-yellow-solid{
      padding: 8px 18px!important;
      font-size: 12px!important;
    }

    .btn-glass-outline {
      padding: 8px 18px!important;
      font-size: 12px!important;
    }
  }
</style>

<section class="final-cta-section">
  <!-- Top Wave -->
  <div class="final-cta-wave">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none">
      <path d="M0,40 C360,80 1080,0 1440,40 L1440,0 L0,0 Z" fill="#fff" />
    </svg>
  </div>
  
  <div class="container">
    <div class="row">
      <div class="col-lg-8 offset-lg-2">
        <div class="final-cta-content wow fadeInUp">
          <h2 class="final-cta-title">Start Your <span>Smile Transformation</span> Today</h2>
          <p class="final-cta-text">Book your appointment with our expert dentists in Hyderabad and get the best dental care at our Secunderabad and Jubilee Hills clinics.</p>
          
          <div class="final-cta-buttons">
            <a href="contact.php" class="btn-yellow-solid"><i class="fa-regular fa-calendar-check"></i> Book Appointment</a>
            <a href="tel:+919581006663" class="btn-glass-outline"><i class="fa-solid fa-phone"></i> Call Now</a>
          </div>

          <div class="final-cta-trust">
            <i class="fa-solid fa-users"></i> Join 25,000+ happy patients who trust us for their dental care
          </div>
          
          <div class="final-cta-phone">
            <i class="fa-solid fa-phone-volume"></i> 9581006663 | 8341497999
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
