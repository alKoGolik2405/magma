window.addEventListener("load", () => {
    const slides = document.querySelectorAll(".slide");
    const progressSteps = document.querySelectorAll(
        ".progress-step"
    );
    const progressBarLines = document.querySelectorAll(
        ".progress-bar-line"
    );
    const progressCount = document.querySelector(
        ".progress-count"
    );
    const btnMore = document.querySelector(".btn-more");
    const progressBar =
        document.querySelector(".progress-bar");
    const allChoiceDivs =
        document.querySelectorAll(".all_choice");
    const btnNext = document.querySelectorAll(
        ".n_all_button > .btn-next"
    );
    const btnNextMobile = document.querySelectorAll(
        ".n_counter-container > .btn-next"
    );
    const btnPrevs = document.querySelectorAll(".btn-prev");
    let currentSlide = 0;
    const totalSlides = slides.length;
    let passedSlides = [];

    if (btnMore) {
        btnMore.addEventListener("click", () => {
            if (currentSlide === 0) {
                addSlideToPassed(currentSlide);
                goToSlide(currentSlide + 1);
            }
        });
    }

    if (btnNext) {
        btnNext.forEach((buttonNext, index) => {
            btnNext[currentSlide].classList.add("disabled");
            buttonNext.addEventListener("click", () => {
                let hasCheckedCheckboxes =
                    hasCheckedCheckboxesOnCurrentSlide();
                if (hasCheckedCheckboxes > 0) {
                    currentSlide = Math.min(
                        currentSlide + 1,
                        totalSlides - 1
                    );
                    let errorSlide = validateSlides();
                    if (errorSlide) {
                        currentSlide = errorSlide;
                    } else {
                        addSlideToPassed(currentSlide);
                    }
                    goToSlide(currentSlide);
                } else {
                    btnNext[currentSlide].classList.add(
                        "disabled"
                    );
                }
            });
        });
    }

    if (btnNextMobile) {
        btnNextMobile.forEach((buttonNext, index) => {
            btnNextMobile[currentSlide].classList.add(
                "disabled"
            );
            buttonNext.addEventListener("click", () => {
                let hasCheckedCheckboxes =
                    hasCheckedCheckboxesOnCurrentSlide();
                if (hasCheckedCheckboxes > 0) {
                    currentSlide = Math.min(
                        currentSlide + 1,
                        totalSlides - 1
                    );
                    let errorSlide = validateSlides();
                    if (errorSlide) {
                        currentSlide = errorSlide;
                    } else {
                        addSlideToPassed(currentSlide);
                    }
                    goToSlide(currentSlide);
                } else {
                    btnNext[currentSlide]?.classList.add(
                        "disabled"
                    );
                }
            });
        });
    }

    if (btnPrevs) {
        btnPrevs.forEach((buttonPrev, index) => {
            buttonPrev.addEventListener("click", () => {
                currentSlide -= 1;
                goToSlide(currentSlide);
            });
        });
    }

    progressSteps.forEach((step, index) => {
        step.addEventListener("click", () => {
            showSlide(index);
        });
    });

    function showSlide(n) {
        // debugger
        if (n < 0) {
            currentSlide = 0;
        } else if (n >= totalSlides) {
            currentSlide = totalSlides - 1;
        } else {
            currentSlide = n;
        }

        slides.forEach((slide, index) => {
            if (slide) {
                slide.classList.toggle(
                    "active",
                    index === currentSlide
                );
            }
        });

        setActiveProgressStepsAndLines();

        if (progressCount ) {
            progressCount.textContent = `${currentSlide == 0 ? 1 : currentSlide}/11`;
        }

        if (progressBar) {
            progressBar.classList.add("active");
        }

        toggleNextButton();
    }

    function setActiveProgressStepsAndLines() {
        let maxPassedSlide = passedSlides.length;

        progressSteps.forEach((step, index) => {
            if (step) {
                step.classList.toggle(
                    "active",
                    index <= maxPassedSlide
                );
            }
        });

        progressBarLines.forEach((line, index) => {
            if (line) {
                line.classList.toggle(
                    "active",
                    index < maxPassedSlide
                );
            }
        });
    }

    function goToSlide(n) {
        showSlide(n);
        if (slides.length - 1 === n) {
            document.querySelector(
                ".progress-container"
            ).style.display = "none";
        } else {
            document.querySelector(
                ".progress-container"
            ).style.display = "flex";
        }
    }

    function validateSlides() {
        if (currentSlide !== slides.length - 1)
            // берём последний слайд с чекбоксами/радио (перед отправкой формы)
            return null; // если текущий слайд не последний с чекбоксами, то проверку не проводим

        let errorSlideNumber = null;

        for (let i = 0; i < slides.length; i++) {
            let slide = slides[i];
            let checkboxes = slide.querySelectorAll(
                'input[type="checkbox"], input[type="radio"]'
            );
            if (checkboxes.length === 0) continue;
            let checkedCheckboxes = Array.from(
                checkboxes
            ).filter((checkbox) => checkbox.checked); // Должен вернуть массив с прожатыми чекбоксами
            if (
                checkedCheckboxes.length === 0 ||
                checkedCheckboxes.length >= 4
            ) {
                // проверяем, что не входит в диапазон 0 < x < 4
                errorSlideNumber = i;
                break;
            }
        }
        return errorSlideNumber;
    }

    /**
     * Добавляет номер пройденного слайда в массив с пройденными слайдами
     *
     * @param numberNextSlide - номер слайда, к которому переходим
     */
    function addSlideToPassed(numberNextSlide) {
        if (passedSlides.indexOf(numberNextSlide) === -1)
            passedSlides.push(numberNextSlide);
    }

    function hasCheckedCheckboxesOnCurrentSlide() {
        const currentSlideDiv =
            allChoiceDivs[currentSlide - 1];
        if (!currentSlideDiv) return false;

        let currentSlideCheckboxes =
            currentSlideDiv.querySelectorAll(
                'input[type="checkbox"]'
            );
        if (currentSlideCheckboxes.length === 0) {
            currentSlideCheckboxes =
                currentSlideDiv.querySelectorAll(
                    'input[type="radio"]'
                );
        }

        let counterCheckedCheckboxes = 0;

        for (
            let i = 0;
            i < currentSlideCheckboxes.length;
            i++
        ) {
            const currentCheckbox =
                currentSlideCheckboxes[i];

            if (currentCheckbox.checked) {
                counterCheckedCheckboxes += 1;
            }
        }

        return (
            counterCheckedCheckboxes > 0 &&
            counterCheckedCheckboxes < 4
        );

        // return Array.from(currentSlideCheckboxes).some(checkbox => checkbox.checked);
    }

    function toggleNextButton() {
        if (btnNext[currentSlide]) {
            let hasChecked =
                hasCheckedCheckboxesOnCurrentSlide();
            btnNext[currentSlide].classList.toggle(
                "active",
                hasChecked
            );
            if (hasChecked) {
                btnNext[currentSlide - 1].classList.remove(
                    "disabled"
                );
                btnNext[currentSlide].classList.remove(
                    "disabled"
                );
            } else {
                if (btnNext[currentSlide - 1]) {
                    btnNext[currentSlide - 1].classList.add(
                        "disabled"
                    );
                }
                btnNext[currentSlide].classList.add(
                    "disabled"
                );
            }
        }
    }

    function clearAndStart() {
        clearFormQuiz();
        goToSlide(0);
    }

    function clearFormQuiz() {
        for (let i = 0; i < slides.length; i++) {
            let currentSlide = slides[i];
            let selectors = currentSlide.querySelectorAll(
                'input[type="checkbox"], input[type="radio"]'
            );
            for (let j = 0; j < selectors.length; j++) {
                selectors[j].checked = false;
            }
        }
        passedSlides = [];
    }

    allChoiceDivs.forEach((div, index) => {
        const checkboxesInDiv = div.querySelectorAll(
            'input[type="checkbox"], input[type="radio"]'
        );
        checkboxesInDiv.forEach((checkbox) => {
            checkbox.addEventListener("change", () => {
                toggleNextButton();
            });
        });
    });

    showSlide(currentSlide);
});
