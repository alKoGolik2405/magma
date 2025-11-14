let bronFos = document.querySelector(".bronFos");
let fosKontactKvartir = document.querySelector("#bron");
let fosKontact_exitborn = document.querySelector(".fosKontact_exitborn");
let body = document.querySelector("body");

if (bronFos!=null) {
  bronFos.addEventListener("click", () => {
    fosKontactKvartir.classList.add("active");
    body.classList.add("fixed");
  });
}

fosKontact_exitborn.addEventListener("click", () => {
  fosKontactKvartir.classList.remove("active");
  body.classList.remove("fixed");
});

fosKontactKvartir.addEventListener("click", (e) => {
  if (e.target.classList.contains("fosKontact")) {
    console.log(e);

    fosKontactKvartir.classList.remove("active");
    body.classList.remove("fixed");
  }
});

fosKontactKvartir.addEventListener("submit",(e)=>{
  e.preventDefault();
})

// таб
const kvartirImgCheked = document.querySelectorAll(".kvartir_gallari_cheked_item");
const kvartirImgItem = document.querySelectorAll(".kvartir_planirov_box-item");
const bloc = document.querySelector(".pnlm-dragfix");


if (kvartirImgCheked.length > 1) {
  
let isDragging = false;
let startX = 0;
let touchStartX = 0;
let currentIndex = 0;

// Инициализация активного элемента
kvartirImgItem[0].classList.add("active");

// Функция для обновления активного элемента
function updateActiveItem(index) {
    kvartirImgCheked.forEach(e => e.classList.remove("active"));
    kvartirImgItem.forEach(e => e.classList.remove("active"));
    kvartirImgItem[index].classList.add("active");
    kvartirImgCheked[index].classList.add("active");
}

// Обработка кликов по вкладкам
kvartirImgCheked.forEach((element, i) => {
    element.addEventListener("click", () => {
        currentIndex = i;
        updateActiveItem(currentIndex);
    });
});

// Обработка перетаскивания мыши
document.addEventListener("mousedown", (e) => {
    if (bloc.contains(e.target)) return; // Игнорировать события внутри блока .pnlm-dragfix
    isDragging = true;
    startX = e.pageX;
});

document.addEventListener("mousemove", (e) => {
    if (!isDragging) return;
    let deltaX = e.pageX - startX;
    if (deltaX > 50) {
        currentIndex = (currentIndex - 1 + kvartirImgItem.length) % kvartirImgItem.length;
        updateActiveItem(currentIndex);
        isDragging = false; // Сброс перетаскивания
    } else if (deltaX < -50) {
        currentIndex = (currentIndex + 1) % kvartirImgItem.length;
        updateActiveItem(currentIndex);
        isDragging = false; // Сброс перетаскивания
    }
});

document.addEventListener("mouseup", () => {
    isDragging = false;
});

// Обработка свайпа пальцем
document.addEventListener("touchstart", (e) => {
    if (bloc.contains(e.target)) return; // Игнорировать события внутри блока .pnlm-dragfix
    touchStartX = e.touches[0].clientX;
});

document.addEventListener("touchmove", (e) => {
    if (!touchStartX) return;
    let touchEndX = e.touches[0].clientX;
    let deltaX = touchEndX - touchStartX;
    if (deltaX > 50) {
        currentIndex = (currentIndex - 1 + kvartirImgItem.length) % kvartirImgItem.length;
        updateActiveItem(currentIndex);
        touchStartX = 0; // Сброс свайпа
    } else if (deltaX < -50) {
        currentIndex = (currentIndex + 1) % kvartirImgItem.length;
        updateActiveItem(currentIndex);
        touchStartX = 0; // Сброс свайпа
    }
});
}
// таб


let exitborn = document.querySelector(
  ".fosKontact_exitborn"
);

exitborn.addEventListener(
  "click",
  () => {
      document
          .querySelector(
              ".fosKontact"
          )
          .classList.remove("active");
      document
          .querySelector("body")
          .classList.remove("fixed");
  }
);


