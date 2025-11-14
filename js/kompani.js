let kompani_visot_content_item = document.querySelectorAll(
  ".kompani_visot_content_item"
);

let age = document.querySelectorAll(".age");

age.forEach((element,i) => {
  element.addEventListener("click", () => {
    age.forEach((element) => {
      element.classList.remove("active");
    });
    element.classList.add("active");


    kompani_visot_content_item.forEach((el) => {
      el.classList.remove("active");

    });
    kompani_visot_content_item[i].classList.add("active");
  });


});
