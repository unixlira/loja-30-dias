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


// Carrossel dos destaques da home (Aula 11)
function startCarousel() {
    const carousel = document.querySelector('.carrossel');

    // Página sem carrossel? Não faz nada
    if (!carousel) {
        return;
    }

    const track = carousel.querySelector('.carrossel-trilho');

    // Anda um card para o lado pedido: 1 = próximo, -1 = anterior
    function move(direction) {
        const card = track.querySelector('.card-destaque');
        const step = card.offsetWidth + 16;
        const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;

        // Chegou no último e clicou em próximo? Volta para o começo
        if (direction === 1 && atEnd) {
            track.scrollTo({ left: 0, behavior: 'smooth' });
            return;
        }

        track.scrollBy({ left: step * direction, behavior: 'smooth' });
    }

    carousel.querySelector('.carrossel-proximo').addEventListener('click', () => move(1));
    carousel.querySelector('.carrossel-anterior').addEventListener('click', () => move(-1));
}

startCarousel();

// Galeria da página do produto: clicar na miniatura troca a foto grande (Aula 13)
function startGallery() {
    const gallery = document.querySelector('.galeria');

    // Página sem galeria? Não faz nada
    if (!gallery) {
        return;
    }

    const photo = gallery.querySelector('.galeria-foto');
    const thumbs = gallery.querySelectorAll('.galeria-miniaturas button');

    thumbs.forEach((thumb) => thumb.addEventListener('click', () => {
        // O endereço da foto está guardado no data-foto do botão
        photo.src = thumb.dataset.foto;

        // Só a miniatura clicada fica marcada
        thumbs.forEach((other) => other.classList.toggle('ativa', other === thumb));
    }));
}

startGallery();

// CEP: ao sair do campo, busca o endereço no ViaCEP e preenche o formulário (Aula 19)
function startZipcode() {
    const input = document.querySelector('[data-cep]');

    // Página sem campo de CEP? Não faz nada
    if (!input) {
        return;
    }

    const form = input.closest('form');

    input.addEventListener('blur', async () => {
        // Só os números: 01310-100 vira 01310100
        const zipcode = input.value.replace(/\D/g, '');

        if (zipcode.length !== 8) {
            return;
        }

        try {
            const response = await fetch(`https://viacep.com.br/ws/${zipcode}/json/`);
            const address = await response.json();

            // CEP que não existe volta { erro: true }
            if (address.erro) {
                return;
            }

            form.street.value = address.logradouro;
            form.district.value = address.bairro;
            form.city.value = address.localidade;
            form.state.value = address.uf;

            // O cursor já vai para o número
            form.number.focus();
        } catch (error) {
            // Sem internet ou ViaCEP fora do ar: o cliente preenche na mão
        }
    });
}

startZipcode();
