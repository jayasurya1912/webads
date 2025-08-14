    AOS.init({ duration: 1000 });
  window.addEventListener("load", () => {
    setTimeout(() => {
      document.body.classList.add("loaded");
      document.getElementById("preloader").classList.add("fade-out");
    }, 1000); // 2 seconds = 2000 ms
  });


 const track = document.querySelector('.team-track');
  const cards = document.querySelectorAll('.team-card');
  const prevBtn = document.querySelector('.team-btn.prev');
  const nextBtn = document.querySelector('.team-btn.next');
  const indicatorContainer = document.querySelector('.team-indicators');

  let currentIndex = 0;

  function visibleCount() {
    if (window.innerWidth < 576) return 1;
    if (window.innerWidth < 992) return 2;
    return 4;
  }

  function slideTo(index) {
    const cardWidth = cards[0].getBoundingClientRect().width;
    const maxIndex = cards.length - visibleCount();
    currentIndex = Math.max(0, Math.min(index, maxIndex));
    track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
    updateIndicators();
  }

  function updateIndicators() {
    const dots = indicatorContainer.querySelectorAll('span');
    dots.forEach(dot => dot.classList.remove('active'));
    if (dots[currentIndex]) {
      dots[currentIndex].classList.add('active');
    }
  }

  function createIndicators() {
    indicatorContainer.innerHTML = '';
    const totalDots = cards.length - visibleCount() + 1;
    for (let i = 0; i < totalDots; i++) {
      const dot = document.createElement('span');
      if (i === 0) dot.classList.add('active');
      dot.addEventListener('click', () => slideTo(i));
      indicatorContainer.appendChild(dot);
    }
  }

  prevBtn.addEventListener('click', () => slideTo(currentIndex - 1));
  nextBtn.addEventListener('click', () => slideTo(currentIndex + 1));
  window.addEventListener('resize', () => {
    slideTo(0);
    createIndicators();
  });

  // Init
  createIndicators();
  slideTo(0);


  
