document.addEventListener('DOMContentLoaded', () => {
  const slides = Array.from(document.querySelectorAll('.Slides'));
  const dots = Array.from(document.querySelectorAll('.Dot'));
  if (!slides.length) {
    return;
  }

  let slideIndex = 1;
  const autoDelay = 7000;
  let autoTimer = null;

  const showSlide = (newIndex) => {
    if (newIndex > slides.length) {
      newIndex = 1;
    }
    if (newIndex < 1) {
      newIndex = slides.length;
    }

    slides.forEach((slide) => {
      slide.classList.remove('Fading');
      slide.style.display = 'none';
    });

    dots.forEach((dot) => dot.classList.remove('active'));

    const current = slides[newIndex - 1];
    current.style.display = 'block';
    current.classList.add('Fading');

    if (dots[newIndex - 1]) {
      dots[newIndex - 1].classList.add('active');
    }

    slideIndex = newIndex;

    if (autoTimer) {
      clearInterval(autoTimer);
    }
    autoTimer = setInterval(() => {
      showSlide(slideIndex + 1);
    }, autoDelay);
  };

  window.MoveSlides = (step) => {
    showSlide(slideIndex + step);
  };

  window.CurrentSlideImage = (index) => {
    showSlide(index);
  };

  showSlide(slideIndex);
});
