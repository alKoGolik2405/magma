document.addEventListener('DOMContentLoaded', function() {
    const slideBlock = document.querySelector(".slider_body");
    const slideElement = document.querySelectorAll(".s_slide");
    const slideButton = document.querySelectorAll(".slideButton");
    const backgroundElement = document.querySelector(".background");

    const backgroundImagesDesktop = [
        // "/img/main_slider/090525.webp",
        "/img/main_slider/zheleznodorozhnyy.webp",
        "/img/main_slider/vinovskaya.webp",
        "/img/main_slider/gorkogo.webp",
        "/img/main_slider/polbina.webp",
        // "/img/main_slider/orenburgskaya.webp",
    ];

    const backgroundImagesMobile = [
        // "/img/main_slider/090525_mobile.webp",
        "/img/main_slider/mobile_zheleznodorozhnyy.webp",
        "/img/main_slider/vinovskaya.webp",
        "/img/main_slider/gorkogo.webp",
        "/img/main_slider/polbina.webp",
        // "/img/main_slider/orenburgskaya.webp",
    ];

    let backgroundImages = window.innerWidth <= 500 ? backgroundImagesMobile : backgroundImagesDesktop;
    let currentIndex = 0;
    const timeOutSlide = 5000;
    let slideInterval;
    let isDragging = false;
    let startX;
    let touchStartX;

    // Обновление фоновых изображений при изменении размера окна
    function updateBackgroundImages() {
        backgroundImages = window.innerWidth <= 500 ? backgroundImagesMobile : backgroundImagesDesktop;
        resetSlides();
        showSlide(currentIndex);
    }

    // Сброс активных слайдов и кнопок
    function resetSlides() {
        slideElement.forEach(slide => {
            slide.classList.remove("active");
            slide.style.opacity = 0;
        });
        slideButton.forEach(button => button.classList.remove("active"));
    }

    // Отображение текущего слайда
    function showSlide(index) {
        resetSlides();
        backgroundElement.style.backgroundImage = `url(${backgroundImages[index]})`;
        slideElement[index].classList.add("active");
        slideButton[index].classList.add("active");
        setTimeout(() => {
            slideElement[index].style.opacity = 1;
        }, 50);

        // Сброс и запуск таймера
        clearInterval(slideInterval);
        slideInterval = setInterval(goToNextSlide, timeOutSlide);
    }

    // Переход к следующему слайду
    function goToNextSlide() {
        currentIndex = (currentIndex + 1) % slideElement.length;
        showSlide(currentIndex);
    }

    // Переход к предыдущему слайду
    function goToPrevSlide() {
        currentIndex = (currentIndex - 1 + slideElement.length) % slideElement.length;
        showSlide(currentIndex);
    }

    // Переход к слайду по индексу
    function goToSlide(index) {
        currentIndex = index;
        showSlide(currentIndex);
    }

    // Обработка нажатий клавиш стрелок
    document.addEventListener('keydown', function(event) {
        if (event.key === 'ArrowRight') {
            goToNextSlide();
        } else if (event.key === 'ArrowLeft') {
            goToPrevSlide();
        }
    });

    // Обработка перетаскивания мыши
    slideBlock.addEventListener('mousedown', function(event) {
        isDragging = true;
        startX = event.pageX;
    });

    slideBlock.addEventListener('mousemove', function(event) {
        if (isDragging) {
            const deltaX = event.pageX - startX;
            if (deltaX > 50) {
                goToPrevSlide();
                isDragging = false;
            } else if (deltaX < -50) {
                goToNextSlide();
                isDragging = false;
            }
        }
    });

    slideBlock.addEventListener('mouseup', function() {
        isDragging = false;
    });

    // Обработка свайпа пальцем
    slideBlock.addEventListener('touchstart', function(event) {
        touchStartX = event.touches[0].clientX;
    });

    slideBlock.addEventListener('touchmove', function(event) {
        const touchEndX = event.touches[0].clientX;
        const deltaX = touchEndX - touchStartX;
        if (deltaX > 50) {
            goToPrevSlide();
        } else if (deltaX < -50) {
            goToNextSlide();
        }
    });

    // Инициализация слайдера
    slideInterval = setInterval(goToNextSlide, timeOutSlide);

    // Обработка изменения размера окна
    window.addEventListener('resize', updateBackgroundImages);

    // Обработка кликов по кнопкам
    slideButton.forEach((button, index) => {
        button.addEventListener('click', () => {
            goToSlide(index);
        });
    });

    // Показать первый слайд при загрузке
    showSlide(currentIndex);
});
