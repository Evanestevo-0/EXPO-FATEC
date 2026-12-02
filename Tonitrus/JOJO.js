const botaoEscuro = document.querySelector("#escuro");

function aplicarTemaSalvo() {
    const temaSalvo = localStorage.getItem("tema");
    
    if (temaSalvo === "dark") {
        document.body.classList.add("dark");
    } else {
        document.body.classList.remove("dark");
    }
}

// Aplica o tema assim que a página carrega
window.addEventListener("DOMContentLoaded", aplicarTemaSalvo);

// SÓ adiciona o evento de clique se o botão REALMENTE existir na página atual
if (botaoEscuro) {
    botaoEscuro.addEventListener("click", () => {
        document.body.classList.toggle("dark");
        
        if (document.body.classList.contains("dark")) {
            localStorage.setItem("tema", "dark");
        } else {
            localStorage.setItem("tema", "light");
        }
    });
}
