
    const imagemhtml = document.getElementById('htmlIcon');
    const imagemcss = document.getElementById('cssIcon');
    const imagemjs = document.getElementById('jsIcon');



    const textoTitulo = document.getElementById('tituloAbout');
    const textoInfo = document.getElementById('infoAbout')

    imagemhtml.addEventListener('click', function() 
    {
        textoTitulo.textContent = 'HTML - Estrutura';
        textoInfo.textContent = 'Utilizado para construir a estrutura do AuMigo, organizando textos, imagens, títulos, formulários e elementos de navegação.';

    });

    imagemcss.addEventListener('click', function() 
    {
        textoTitulo.textContent = 'CSS - Estilização';
        textoInfo.textContent = 'Responsável pela identidade visual do AuMigo, definindo cores, fontes, espaçamentos, tamanhos e posicionamento dos elementos.';
    });

    imagemjs.addEventListener('click', function() 
    {
        textoTitulo.textContent = 'JavaScript - Interatividade';
        textoInfo.textContent = 'Utilizado para adicionar funcionalidades dinâmicas ao site, como validação de formulários, recuperação de dados e interações com os elementos da página.';
    });


    let icones = document.querySelectorAll(".icons");

    icones.forEach(function(imagem) {
        imagem.addEventListener("click", function() {

        icones.forEach(function(icone) {
            icone.classList.remove("iconeBrilho");
        });

        imagem.classList.add("iconeBrilho");
        });
    });