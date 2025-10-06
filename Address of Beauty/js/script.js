

 const btns= document.querySelectorAll(".nav-btn");
const slides= document.querySelectorAll(".video-slide");
const contents= document.querySelectorAll(".content");


 var sliderMen=function(manual){

    btns.forEach((btn) => {
    btn.classList.remove("active");
    });

     slides.forEach((slide) => {
    slide.classList.remove("active");
    });

     contents.forEach((content) => {
    content.classList.remove("active");
    });

    btns[manual].classList.add("active");
     slides[manual].classList.add("active");
     contents[manual].classList.add("active");
 }

 btns.forEach((btn, i) => {
    btn.addEventListener("click" , () => {
        sliderMen(i);
  });
 });

 const toggleSearch = () => {
  const searchForm = document.querySelector('.search-form');
  const searchButton = document.querySelector('.search-button');
  const searchInput = document.querySelector('.search-input');

  searchButton.addEventListener('click', () => {
    searchForm.classList.toggle('active-search');
  });

  searchInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      searchInput.value = '';
      searchForm.classList.remove('active-search');
    }
  });
};

toggleSearch();


  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function(e) {
      e.preventDefault();

      const targetId = this.getAttribute("href");
      const targetElement = document.querySelector(targetId);

      if (targetElement) {
        window.scrollTo({
          top: targetElement.offsetTop,
          behavior: "smooth"  
        });
      }
    });
  });

var TrandingSlider = new Swiper('.tranding-slider', {
  effect: 'coverflow',
  grabCursor: true,
  centeredSlides: true,
  loop: true,
  slidesPerView: '3',
  spaceBetween :20,
  
  coverflowEffect: {
    rotate: 0,
    stretch: 0,
    depth: 100,
    modifier: 2.5,
  },
  pagination: {
    el: '.swiper-pagination',
    clickable: true,
  },
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  }
});


  
 