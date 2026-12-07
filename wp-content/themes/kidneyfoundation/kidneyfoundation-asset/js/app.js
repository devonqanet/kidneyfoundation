// Staggered left-to-right reveal of nav items when the mobile menu opens

const toggler = document.getElementById("pbfToggler");

const navCollapseEl = document.getElementById("pbfNav");

const navItems = navCollapseEl.querySelectorAll(".nav-item, .pbf-donate-wrap");



function playStagger() {

  navItems.forEach((item, i) => {

    item.classList.remove("item-in");

    setTimeout(() => item.classList.add("item-in"), 70 * i);

  });

}


function resetStagger() {

  navItems.forEach((item) => item.classList.remove("item-in"));

}



toggler.addEventListener("click", () => {

  toggler.classList.toggle("active");

});



navCollapseEl.addEventListener("shown.bs.collapse", playStagger);

navCollapseEl.addEventListener("hidden.bs.collapse", () => {

  resetStagger();

  toggler.classList.remove("active");

});



//   ----------------work-benifide---------------------
 // ---- scroll-reveal: fade/slide each card in as it enters the viewport ----
  const revealEls = document.querySelectorAll('.reveal');
 
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('in-view'), i * 90);
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });
 
  revealEls.forEach(el => revealObserver.observe(el));
 
  // ---- count-up animation for the stat number ----
  const statEl = document.querySelector('.stat-number');
 
  function animateCount(el) {
    const target = parseInt(el.dataset.count, 10);
    const suffix = el.dataset.suffix || '';
    const duration = 1400;
    const start = performance.now();
 
    function tick(now) {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
      el.textContent = Math.floor(eased * target).toLocaleString() + suffix;
      if (progress < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }
 
  const statObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCount(entry.target);
        statObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
 
  if (statEl) statObserver.observe(statEl);


  // ------------------


$(function () {

  $(".op-our-programs__slider").slick({

    slidesToShow: 3,

    slidesToScroll: 1,

    dots: true,

    arrows: false,

    infinite: true,

    autoplay: true,

    autoplaySpeed: 3500,

    responsive: [

      {

        breakpoint: 992,

        settings: { slidesToShow: 2 },

      },

      {

        breakpoint: 640,

        settings: { slidesToShow: 1 },

      },

    ],

  });

});

// ----------------------gallery-js



