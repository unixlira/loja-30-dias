/* =========================================================
   loja.js · o JavaScript da FerraKora (sem biblioteca)
   ========================================================= */

// Menu hambúrguer do celular (Aula 10)
function startMenu() {

    const header = document.querySelector('.topo');
    const button = document.querySelector('.menu-botao');

    // Página sem o botão? Não faz nada
    if (!header || !button) {
        return;
    }

    // Abre (open = true) ou fecha (open = false) o menu
    function setOpen(open) {
        header.classList.toggle('menu-aberto', open);
        button.setAttribute('aria-expanded', open);
        button.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
    }

    // Clique no botão: se está aberto fecha, se está fechado abre
    button.addEventListener('click', () => {
        setOpen(!header.classList.contains('menu-aberto'));
    });

    // Tecla Esc fecha
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });

    // Clique fora do topo fecha
    document.addEventListener('click', (event) => {
        if (!header.contains(event.target)) {
            setOpen(false);
        }
    });
}

startMenu();
