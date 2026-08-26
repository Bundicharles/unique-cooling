// Frontend JavaScript for Unique Cooling Experts
document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  // Mobile menu toggle
  var menuToggle = document.querySelector('.menu-toggle');
  var mainNav = document.querySelector('.main-nav');
  if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', function(e) {
      e.preventDefault();
      var expanded = this.getAttribute('aria-expanded') === 'true';
      this.setAttribute('aria-expanded', !expanded);
      mainNav.classList.toggle('open');
    });
  }

  // Hero slider
  var heroSlider = document.getElementById('heroSlider');
  if (heroSlider) {
    var slides = heroSlider.querySelectorAll('.slide');
    var dots = heroSlider.querySelectorAll('.slider-dot');
    var prevBtn = heroSlider.querySelector('.prev');
    var nextBtn = heroSlider.querySelector('.next');
    var counter = heroSlider.querySelector('.slide-counter .cur');
    var currentIndex = 0;

    function showSlide(index) {
      slides.forEach(function(s, i) {
        s.classList.toggle('active', i === index);
      });
      dots.forEach(function(d, i) {
        d.classList.toggle('active', i === index);
      });
      if (counter) counter.textContent = String(index + 1).padStart(2, '0');
      currentIndex = index;
    }

    function nextSlide() {
      var next = (currentIndex + 1) % slides.length;
      showSlide(next);
    }

    function prevSlide() {
      var prev = (currentIndex - 1 + slides.length) % slides.length;
      showSlide(prev);
    }

    if (nextBtn) nextBtn.addEventListener('click', nextSlide);
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);

    dots.forEach(function(dot, i) {
      dot.addEventListener('click', function() { showSlide(i); });
    });

    // Auto-rotate
    if (slides.length > 1) {
      var autoRotate = setInterval(nextSlide, 7000);
      heroSlider.addEventListener('mouseenter', function() { clearInterval(autoRotate); });
      heroSlider.addEventListener('mouseleave', function() { autoRotate = setInterval(nextSlide, 7000); });
    }
  }

  // FAQ toggle
  var faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(function(item) {
    var question = item.querySelector('.faq-q');
    question.addEventListener('click', function(e) {
      e.preventDefault();
      item.classList.toggle('open');
    });
  });

  // Reveal on scroll
  function revealOnScroll() {
    var reveals = document.querySelectorAll('.reveal');
    reveals.forEach(function(el) {
      var rect = el.getBoundingClientRect();
      var windowHeight = window.innerHeight || document.documentElement.clientHeight;
      if (rect.top < windowHeight * 0.85) {
        el.classList.add('visible');
      }
    });
  }
  window.addEventListener('scroll', revealOnScroll);
  revealOnScroll();

  // Contact form submission
  var contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      var formData = new FormData(this);
      var responseDiv = document.getElementById('formResponse');
      var submitBtn = this.querySelector('button[type="submit"]');
      var originalText = submitBtn.innerHTML;

      submitBtn.innerHTML = 'Sending...';
      submitBtn.disabled = true;

      fetch(this.action, {
        method: 'POST',
        body: formData
      })
      .then(function(response) { return response.json(); })
      .then(function(data) {
        if (data.success) {
          responseDiv.style.display = 'block';
          responseDiv.style.background = '#dcfce7';
          responseDiv.style.border = '1px solid #bbf7d0';
          responseDiv.style.color = '#166534';
          responseDiv.innerHTML = data.message;
          contactForm.reset();
        } else {
          responseDiv.style.display = 'block';
          responseDiv.style.background = '#fee2e2';
          responseDiv.style.border = '1px solid #fecaca';
          responseDiv.style.color = '#991b2b';
          if (data.errors) {
            responseDiv.innerHTML = data.errors.join('<br>');
          } else {
            responseDiv.innerHTML = data.message || 'An error occurred';
          }
        }
      })
      .catch(function(err) {
        responseDiv.style.display = 'block';
        responseDiv.style.background = '#fee2e2';
        responseDiv.style.border = '1px solid #fecaca';
        responseDiv.style.color = '#991b2b';
        responseDiv.innerHTML = 'An error occurred. Please try again.';
      })
      .finally(function() {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
      });
    });
  }

});
