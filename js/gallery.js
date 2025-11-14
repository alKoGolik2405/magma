

let parent = document.querySelectorAll('.gallery');
let gallery_bloc = document.querySelectorAll('.gallery_bloc');
let textBloc = document.querySelectorAll('.gallari_text');
parent.forEach((element,i) => {
  element.onmouseover = element.onmouseout = element.onmousemove = handler1;
  function handler1(event) {

    function str(el) {
      if (el.dataset.img) {
        document.querySelectorAll(`#${element.id } .gallery_fon_img_bloc`).forEach(element => {element.classList.remove("active");});
        document.querySelector(`#${element.id } .${el.dataset.img}`).classList.add("active");
      }else{
        // document.querySelectorAll(`#${element.id } .gallery_fon_img_bloc`).forEach(element => {element.classList.remove("active");});
        // document.querySelectorAll(`#${element.id } .gallery_fon_img_bloc`)[0].classList.add("active")
      } ;
      // return el.dataset.img ;
    }
    function text(el) {
      if (!el.dataset.text) return gallery_bloc[i].dataset.text;
      return el.dataset.text ;
    }
    str(event.target)
    textBloc[i].innerHTML=String(text(event.target));
    if (event.type == 'mouseout') {
      document.querySelectorAll(`#${element.id } .gallery_fon_img_bloc`).forEach(element => {element.classList.remove("active");});
      document.querySelectorAll(`#${element.id } .gallery_fon_img_bloc`)[0].classList.add("active");

      textBloc[i].innerHTML=gallery_bloc[i].dataset.text;
    }
  }
});

