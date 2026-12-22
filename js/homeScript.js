const coracao = document.getElementById('coracao');
const buscar = document.getElementById('buscar');
const casa = document.getElementById('casa');



const tituloHome = document.getElementById('tituloHome');
const textoHome = document.getElementById('textoHome')

coracao.addEventListener('click', function() 
{
    tituloHome.textContent = 'Uma escolha para a vida toda';
    textoHome.textContent = 'Acreditamos que toda adoção deve ser feita com responsabilidade, garantindo que cada cão encontre uma família preparada para oferecer amor, cuidado e segurança.';

});

buscar.addEventListener('click', function() 
{
    tituloHome.textContent = 'Encontre seu novo companheiro';
    textoHome.textContent = 'Explore os cães disponíveis para adoção e encontre aquele que mais combina com você. Uma busca simples para aproximar pessoas e animais.';
});

casa.addEventListener('click', function() 
{
    tituloHome.textContent = 'Uma nova chance de ser feliz';
    textoHome.textContent = 'Cada adoção representa uma nova oportunidade. Nosso objetivo é conectar cães que precisam de um lar com pessoas dispostas a transformar suas vidas.';
});


let iconHome = document.querySelector(".icon");
let icones = document.querySelectorAll(".texto");

iconHome.addEventListener("mouseover", function(event) {

    let icon = event.target.closest(".texto");

    if (!icon || !iconHome.contains(icon)) return;

    icones.forEach(function(icone) {
        icone.classList.remove("iconNormal", "iconSize");
        icone.classList.add("iconSmall");
    });

    icon.classList.remove("iconSmall");
    icon.classList.add("iconSize");
});

iconHome.addEventListener("mouseleave", function() {

    icones.forEach(function(icone) {
        icone.classList.remove("iconSmall", "iconSize");
        icone.classList.add("iconNormal");
    });

});