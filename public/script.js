//ACCORDION/////////////////////////////////////////////////////////////////

const accordionHeader = document.querySelectorAll(".accordion-header");
const accordionBody = document.querySelectorAll(".accordion-body");

accordionHeader.forEach((header, i) => {
    header.addEventListener("click", () => {
        accordionBody.forEach((content, j) => {
            if (i == j){
                content.classList.toggle("open");
                accordionHeader[j].style.borderRadius = "5vh 5vh 0 0";
            } else{
                content.classList.remove("open");
                accordionHeader[j].style.borderRadius = "5vh";
            }
        });
    });
});

//FILTRE/////////////////////////////////////////////////////////////

const pays = document.querySelectorAll(".pays");
const hiddenCirculation = document.querySelectorAll(".hiddenCirculation");
const hiddenPlate = document.querySelectorAll(".hiddenPlate");

const radioCirculation = document.querySelectorAll("input[name='circulation']");
const radioPlaques = document.querySelectorAll("input[name='plaque']");

function filterCheck() {
    const circulationActive = document.querySelector("input[name='circulation']:checked");
    const plaqueActive = document.querySelector("input[name='plaque']:checked");

    for (let i=0; i<pays.length; i++){
        let check = true;

        if (circulationActive && hiddenCirculation[i].innerText != circulationActive.value) {
            check = false;
        }

        const plates = hiddenPlate[i].innerText.split(", ").map(p => p.trim());

        if (plaqueActive && !plates.includes(plaqueActive.value)) {
            check = false;
        }

        if (check){
            pays[i].style.display = "";
        } else{
            pays[i].style.display = "none";
        }
    }
}

radioCirculation.forEach(radio => {
    radio.addEventListener("change", filterCheck);
});

radioPlaques.forEach(radio => {
    radio.addEventListener("change", filterCheck);
});

//BOUTON RESET////////////////////////////////////////////////////////////

resetButton.addEventListener("click", () => {
    const allRadios = document.querySelectorAll("input[name='circulation']:checked, input[name='plaque']:checked");
    allRadios.forEach(input => {
        input.checked = false;
    });

    for (let i=0; i<pays.length; i++){
        pays[i].style.display = "";
    }
});