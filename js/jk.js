let jk_gallari = document.querySelectorAll(".jk_gallari");
let month =document.querySelectorAll(".month");
// преключатель месяцев
month.forEach((element,i) => {
    element.addEventListener("click",()=>{
        month.forEach(e => {
            e.classList.remove("active");
        }); 
        element.classList.add("active");
        jk_gallari.forEach(e => {
            e.classList.remove("active");
        });
        jk_gallari[i].classList.add("active");

    })
});

let age = document.querySelectorAll(".age");
let jk_age_box =document.querySelectorAll(".jk_age_box");
// преключатель лет
age.forEach((element,i) => {
    element.addEventListener("click",()=>{
        age.forEach(e => {
            e.classList.remove("active");
        }); 
        element.classList.add("active");
        jk_age_box.forEach(e => {
            e.classList.remove("active");
        });
        jk_age_box[i].classList.add("active");
        jk_age_box[i].querySelectorAll(".month")[0].click();
    })
});



let counts =0;
let imgs =document.querySelectorAll(".jk_gallari.active img");
let max =imgs.length;
// функция для вызова popup и передачи ему изображения
function Im({img,count}) {

    counts=count;
    document.querySelector(".newsPre_popup").classList.add("active");
    document.querySelector(".newsPre_popup_img img").src=img;
}
document.querySelector(".newsPre_popup").addEventListener("click",(e)=>{
  if (e.target.classList.contains("active")) {
    document.querySelector(".newsPre_popup").classList.remove("active");
  }
})
document.querySelector(".newsPre_popup_swiper.left").addEventListener("click",()=>{
    let imgs =document.querySelectorAll(".jk_gallari.active img");
    
    if (counts-1<0) {
        counts=max-1;
    }else{
        counts--;
    }
    imgs[counts].click();
})
document.querySelector(".newsPre_popup_swiper.right").addEventListener("click",()=>{
    let imgs =document.querySelectorAll(".jk_gallari.active img");

    if (counts+1==max) {
        counts=0;
    }else{
        counts++;
    }
    imgs[counts].click();
})

document.querySelector(".close-container.slideExit").addEventListener("click",()=>{
    document.querySelector(".newsPre_popup").classList.remove("active");
  
    
  })