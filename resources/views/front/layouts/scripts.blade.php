<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

<!-- AOS (Animate On Scroll) JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  // Initialize AOS (Animate On Scroll)
  AOS.init({
    duration: 1000, // Set animation duration (optional)
    once: true, // Animation occurs once per element
    easing: 'ease-in-out', // Optional easing
  });

  // Initialize Swiper (for example, a basic swiper)
  const swiper = new Swiper('.swiper-container', {
    loop: true, // Enables infinite loop
    autoplay: {
      delay: 3000, // Autoplay delay (in ms)
      disableOnInteraction: false, // Allows autoplay to continue after user interaction
    },
    pagination: {
      el: '.swiper-pagination', // Pagination container
      clickable: true, // Allow clicking to navigate
    },
    navigation: {
      nextEl: '.swiper-button-next', // Next button
      prevEl: '.swiper-button-prev', // Previous button
    },
    slidesPerView: 1, // Number of slides visible at once (responsive)
    spaceBetween: 10, // Space between slides (in px)
  });
</script>
