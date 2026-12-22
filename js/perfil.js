const elemCarrossel = document.querySelector(".carrosselSlides");
const elemSlides = document.querySelectorAll(".slide1, .slide2, .slide3, .slide4");
const elemBolinha = document.querySelectorAll(".bolinha");

let slideAtual = 0;

const atualizarCarrossel = () =>{
    elemCarrossel.style.transform = `translateX(-${slideAtual * 100}%)`
}

atualizarCarrossel();

let intervalo;

function autoCarrossel(){
    intervalo = setInterval(() =>{
    slideAtual = (slideAtual + 1) % elemBolinha.length;
    document.querySelector(".bolinha.ativa").classList.remove("ativa");
    elemBolinha[slideAtual].classList.add("ativa");
    atualizarCarrossel();
},3000);
};

autoCarrossel();

elemBolinha.forEach((elemBolinha, index) => {
    elemBolinha.addEventListener("click", () =>{
        slideAtual = index;
        document.querySelector(".bolinha.ativa").classList.remove("ativa");
        elemBolinha.classList.add("ativa");
        atualizarCarrossel();
        clearInterval(intervalo);
        autoCarrossel();

    }) 
});
