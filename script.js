const pesquisa = document.getElementById("pesquisa");

pesquisa.addEventListener("input", function () {

    const texto = pesquisa.value.toLowerCase();
    const linhas = document.querySelectorAll("tbody tr");

    linhas.forEach(function (linha) {

        const titulo = linha.cells[0].textContent.toLowerCase();

        if (titulo.includes(texto)) {
            linha.style.display = "";
        } else {
            linha.style.display = "none";
        }

    });

});