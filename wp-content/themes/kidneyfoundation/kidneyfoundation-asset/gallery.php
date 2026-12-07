<?php

include 'include/header.php';

?>



<section class="pbkf-contact-hero">

    <div class="pbkf-hero-decor">

        <svg class="pbkf-decor-1" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

            <path

                d="M12 21s-7-4.4-9.5-9C.6 8.1 3 4 7 4c2 0 3.6 1.1 5 3 1.4-1.9 3-3 5-3 4 0 6.4 4.1 4.5 8-2.5 4.6-9.5 9-9.5 9z">

            </path>

        </svg>

        <svg class="pbkf-decor-2" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

            <circle cx="12" cy="12" r="9"></circle>

            <path d="M12 7v5l3 3"></path>

        </svg>

        <svg class="pbkf-decor-3" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

            <path

                d="M12 21s-7-4.4-9.5-9C.6 8.1 3 4 7 4c2 0 3.6 1.1 5 3 1.4-1.9 3-3 5-3 4 0 6.4 4.1 4.5 8-2.5 4.6-9.5 9-9.5 9z">

            </path>

        </svg>

        <svg class="pbkf-decor-4" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

            <path d="M4 13c0-4.4 3.6-8 8-8s8 3.6 8 8-8 8-8 8-8-3.6-8-8z"></path>

        </svg>

    </div>



    <div class="pbkf-inner-container">

        <div class="pbkf-hero-content">

            <div class="pbkf-breadcrumb">

                <span>Home</span>

                <span>/</span>

                <span class="pbkf-crumb-current">Gallery</span>

            </div>

            <div class="pbkf-hero-title-wrap">

                <h1 class="pbkf-hero-title">Gallery</h1>

            </div>

        </div>

    </div>



    <div class="pbkf-hero-curve">

        <svg viewBox="0 0 1440 110" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">

            <path d="M0,64 C240,120 480,10 720,40 C960,70 1200,120 1440,50 L1440,110 L0,110 Z" fill="#FFFFFF"></path>

        </svg>

    </div>

</section>
 
<!-- ============================ GALLERY SECTION — copy this block into your page ============================ -->
<section class="gallery-section" id="gallery">
  <div class="gallery-inner container">
 
    <div class="gallery-filters" role="tablist" aria-label="Filter gallery by category">
      <button class="gallery-filter-btn active" data-filter="all">All Moments</button>
      <button class="gallery-filter-btn" data-filter="camps">Health Camps</button>
      <button class="gallery-filter-btn" data-filter="awareness">Awareness Drives</button>
      <button class="gallery-filter-btn" data-filter="transplant">Transplantation</button>
      <button class="gallery-filter-btn" data-filter="community">Community</button>
    </div>
 
    <div class="gallery-grid" id="galleryGrid">
 
      <a href="https://picsum.photos/id/1027/900/1100" data-fancybox="gallery" data-caption="Free kidney screening camp — early detection saves lives" class="gallery-item tall" data-category="camps">
        <img src="https://picsum.photos/id/1027/600/750" alt="Free kidney health screening camp" loading="lazy">
        <div class="gallery-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="#0e2a5e" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></div>
        <div class="gallery-overlay">
          <span class="gallery-tag">Health Camp</span>
          <span class="gallery-caption">Free Kidney Screening Camp</span>
        </div>
      </a>
 
      <a href="https://picsum.photos/id/1005/900/700" data-fancybox="gallery" data-caption="Awareness talk on kidney health for local communities" class="gallery-item wide" data-category="awareness">
        <img src="https://picsum.photos/id/1005/900/560" alt="Kidney health awareness talk" loading="lazy">
        <div class="gallery-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="#0e2a5e" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></div>
        <div class="gallery-overlay">
          <span class="gallery-tag">Awareness</span>
          <span class="gallery-caption">Community Health Talk</span>
        </div>
      </a>
 
      <a href="https://picsum.photos/id/1011/700/700" data-fancybox="gallery" data-caption="Post-transplant patient recovering with family support" class="gallery-item" data-category="transplant">
        <img src="https://picsum.photos/id/1011/500/500" alt="Kidney transplant recovery" loading="lazy">
        <div class="gallery-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="#0e2a5e" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></div>
        <div class="gallery-overlay">
          <span class="gallery-tag">Transplantation</span>
          <span class="gallery-caption">New Life After Transplant</span>
        </div>
      </a>
 
      <a href="https://picsum.photos/id/1074/700/700" data-fancybox="gallery" data-caption="Dialysis financial support handed to a patient's family" class="gallery-item" data-category="community">
        <img src="https://picsum.photos/id/1074/500/500" alt="Dialysis financial support" loading="lazy">
        <div class="gallery-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="#0e2a5e" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></div>
        <div class="gallery-overlay">
          <span class="gallery-tag">Community</span>
          <span class="gallery-caption">Dialysis Support Handover</span>
        </div>
      </a>
 
      <a href="https://picsum.photos/id/1062/900/1100" data-fancybox="gallery" data-caption="Doctors conducting free health check-ups at a rural camp" class="gallery-item tall" data-category="camps">
        <img src="https://picsum.photos/id/1062/600/750" alt="Doctors conducting free check-up camp" loading="lazy">
        <div class="gallery-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="#0e2a5e" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></div>
        <div class="gallery-overlay">
          <span class="gallery-tag">Health Camp</span>
          <span class="gallery-caption">Rural Check-Up Drive</span>
        </div>
      </a>
 
      <a href="https://picsum.photos/id/1025/700/700" data-fancybox="gallery" data-caption="Volunteers registering patients at a screening camp" class="gallery-item" data-category="camps">
        <img src="https://picsum.photos/id/1025/500/500" alt="Volunteers registering patients" loading="lazy">
        <div class="gallery-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="#0e2a5e" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></div>
        <div class="gallery-overlay">
          <span class="gallery-tag">Health Camp</span>
          <span class="gallery-caption">Patient Registration Drive</span>
        </div>
      </a>
 
      <a href="https://picsum.photos/id/1041/700/700" data-fancybox="gallery" data-caption="Students attending a kidney health education workshop" class="gallery-item" data-category="awareness">
        <img src="https://picsum.photos/id/1041/500/500" alt="Kidney health education workshop" loading="lazy">
        <div class="gallery-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="#0e2a5e" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></div>
        <div class="gallery-overlay">
          <span class="gallery-tag">Awareness</span>
          <span class="gallery-caption">School Education Workshop</span>
        </div>
      </a>
 
      <a href="https://picsum.photos/id/1012/900/700" data-fancybox="gallery" data-caption="Donor and recipient families meet at our annual gathering" class="gallery-item wide" data-category="community">
        <img src="https://picsum.photos/id/1012/900/560" alt="Donor and recipient family gathering" loading="lazy">
        <div class="gallery-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="#0e2a5e" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></div>
        <div class="gallery-overlay">
          <span class="gallery-tag">Community</span>
          <span class="gallery-caption">Annual Donor Family Meet</span>
        </div>
      </a>
 
      <a href="https://picsum.photos/id/1080/700/700" data-fancybox="gallery" data-caption="Surgical team preparing for a life-saving kidney transplant" class="gallery-item" data-category="transplant">
        <img src="https://picsum.photos/id/1080/500/500" alt="Surgical team before transplant" loading="lazy">
        <div class="gallery-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="#0e2a5e" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></div>
        <div class="gallery-overlay">
          <span class="gallery-tag">Transplantation</span>
          <span class="gallery-caption">Ready for Surgery</span>
        </div>
      </a>
 
    </div>
 
 
  </div>
</section>
<?php

include 'include/footer.php';

?>