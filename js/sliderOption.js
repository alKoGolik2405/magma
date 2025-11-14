var slideIndex = 0;
var slides = document.getElementsByClassName("sliderOption__item");
var sliderContainer = document.querySelector(".slider");
var prevArrow = document.querySelector(".slider-arrow.prev");
var nextArrow = document.querySelector(".slider-arrow.next");
let box = document.querySelector(".sliderOption__items");
let chast = box.clientWidth/5;
let position =[ 
  0,
  chast,
  chast*2,
  chast*3,
  chast*4,
]



function showSlides() {
  for (var i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }

  var startIndex = slideIndex;
  var endIndex = (slideIndex + 4) % slides.length;

  for (var j = 0; j < 5; j++) {
    var index = (startIndex + j) % slides.length;
    slides[index].style.display = "flex";
    slides[index].style.transform  =`translatex(${position[j]+70*j}px)`; 
  }
}




function goToNextSlide() {
  slideIndex++;
  if (slideIndex >= slides.length) {
    slideIndex = 0;
  }
  showSlides();
}

function goToPrevSlide() {
  slideIndex--;
  if (slideIndex < 0) {
    slideIndex = slides.length - 1;
  }
  showSlides();
}

function goToSlide(index) {
  slideIndex = index;
  showSlides();
}

prevArrow.addEventListener("click", goToPrevSlide);
nextArrow.addEventListener("click", goToNextSlide);

showSlides();


let qr = document.querySelectorAll(".sliderOption__item");
let action = document.querySelector("#action");
let bodyAction = document.querySelector("body");
let title = document.querySelector("#action .fosKontact_body_title");
let imgActio = document.querySelector("#action .kvartir_bron_img");
let fossss=document.querySelector("#more");
let text = document.querySelector(".action_text");

let hiTh=document.querySelector("#hiTh");
let ct_exitborn = document.querySelector(".fosKontact_exitborn");
qr.forEach(element => {
    element.addEventListener("click", () => {
        action.classList.add("active");
        bodyAction.classList.add("fixed");
        title.innerHTML = element.dataset.title;
        text.innerHTML = element.dataset.text;
        imgActio.src = element.dataset.img;
        hiTh.value= "Узнать больше - " + element.dataset.title;
    })
});
    ct_exitborn.addEventListener("click", (e) => {

        action.classList.remove("active");
        body2.classList.remove("fixed");
});

action.addEventListener("click", (e) => {
    if (e.target.classList.contains("fosKontact")) {

        action.classList.remove("active");
        body2.classList.remove("fixed");
    }
});

// const scrollContainer = document.querySelector(".sliderOption__items");

// scrollContainer.addEventListener("wheel", (evt) => {
//     evt.preventDefault();
//     if (evt.deltaY<0) {
//       goToPrevSlide();
//     }else{
//       goToNextSlide();
//     }
// });
const ScrollSl = document.querySelector(".sliderOption .container");

let x1 = 0;

let x2=0;
// нажатие on
ScrollSl.addEventListener("mousedown", (event) => {
  x1 = event.clientX;
  let y = event.clientY;
  // console.log(" x="+x1+"y="+y);
});

// нажатие off

 ScrollSl.addEventListener("mouseup", (event) => {
  x2 = event.clientX;
  let y = event.clientY;
  if (x1>x2) {
    goToNextSlide();
  }
  if (x1<x2) {
    goToPrevSlide();
  }
  // console.log(" x="+x2+"y="+y);
});


// function processOb(e) {
//   if (e.preventDefault) e.preventDefault();
//     let url2 = '/connect/mail.php';
//  // принцип	тот же самый что и у обычного POST	запроса 
// const request = new XMLHttpRequest();
// const params = "name=" + e.target[1].value+ "&phone=" + e.target[0].value+"&theme="+e.target[2].value;
 
// //	Здесь нужно указать в каком формате мы будем принимать данные вот и все	отличие 
// request.responseType =	"json";
// request.open("POST", url2, true);
// request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
 
// request.addEventListener("readystatechange", () => {
// 	console.log(request);       
 
//     if (request.readyState === 4 && request.status === 200) {
//         fossss.innerHTML = "<h3 class='tr'> Заявка отправленна успешно <br> </h3>";
//         setTimeout(()=>{
//             window.location="/";
//         },2000)

// 	}
// });
 
// request.send(params);
// }

// if (fossss.attachEvent) {
//     fossss.attachEvent("submit", processOb);
// } else {
//     fossss.addEventListener("submit", processOb);
// }




// function showSlides() {
//   for (var i = 0; i < slides.length; i++) {
//     slides[i].style.display = "none";
//   }

//   var startIndex = slideIndex;
//   var endIndex = (slideIndex + 4) % slides.length;

//   for (var j = 0; j < 5; j++) {
//     var index = (startIndex + j) % slides.length;
//     slides[index].style.display = "flex";
//     slides[index].style.order = j + 1;
//   }
// }




// function goToNextSlide() {
//   slideIndex++;
//   if (slideIndex >= slides.length) {
//     slideIndex = 0;
//   }
//   showSlides();
// }

// function goToPrevSlide() {
//   slideIndex--;
//   if (slideIndex < 0) {
//     slideIndex = slides.length - 1;
//   }
//   showSlides();
// }

// function goToSlide(index) {
//   slideIndex = index;
//   showSlides();
// }

// prevArrow.addEventListener("click", goToPrevSlide);
// nextArrow.addEventListener("click", goToNextSlide);

// showSlides();



