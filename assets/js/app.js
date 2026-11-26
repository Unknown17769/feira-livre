// ---------- Confirmação antes de excluir ----------
const modalExcluir = document.getElementById('modalExcluir');
modalExcluir.addEventListener('show.bs.modal', (evento) => {
    const botao = evento.relatedTarget;
    document.getElementById('formExcluir').action = botao.dataset.acao;
    document.getElementById('idExcluir').value = botao.dataset.id;
    document.getElementById('textoExcluir').textContent = botao.dataset.texto;
});

// ---------- Galeria (carrossel) ----------
const modalGaleria = document.getElementById('modalGaleria');
if (modalGaleria) {
    modalGaleria.addEventListener('show.bs.modal', (evento) => {
        const botao = evento.relatedTarget;
        const fotos = JSON.parse(botao.dataset.fotos);
        const elemento = document.getElementById('carrossel');
        const interior = elemento.querySelector('.carousel-inner');

        document.getElementById('tituloGaleria').textContent = botao.dataset.nome;
        bootstrap.Carousel.getInstance(elemento)?.dispose();
        interior.replaceChildren();

        fotos.forEach((foto, indice) => {
            const item = document.createElement('div');
            item.className = 'carousel-item' + (indice === 0 ? ' active' : '');

            const imagem = document.createElement('img');
            imagem.src = foto.caminho;
            imagem.alt = foto.descricao || botao.dataset.nome;
            imagem.className = 'd-block w-100 foto-carrossel';

            const legenda = document.createElement('p');
            legenda.className = 'text-white text-center py-2 mb-0';
            legenda.textContent = `${indice + 1}/${fotos.length}` + (foto.descricao ? ` - ${foto.descricao}` : '');

            item.append(imagem, legenda);
            interior.append(item);
        });

        elemento.querySelectorAll('[data-bs-slide]').forEach((b) => b.classList.toggle('d-none', fotos.length < 2));
    });
}

// ---------- Validação simples (tipos de produto) ----------
document.querySelectorAll('.formulario-validado').forEach((formulario) => {
    formulario.addEventListener('submit', (evento) => {
        const campo = formulario.querySelector('[required]');
        campo.value = campo.value.trim();
        if (!formulario.checkValidity()) {
            evento.preventDefault();
        }
        formulario.classList.add('was-validated');
    });
});

// ---------- Formulário de produto ----------
const formProduto = document.getElementById('formProduto');
if (formProduto) {
    const TAMANHO_MAXIMO = 2 * 1024 * 1024;
    const TIPOS_ACEITOS = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    const nome = document.getElementById('nomeproduto');
    const quantidade = document.getElementById('quantidade');
    const valor = document.getElementById('valor');
    const data = document.getElementById('datavencimento');
    const lista = document.getElementById('listaFotos');

    // Máscara de moeda: os dígitos digitados são tratados como centavos
    valor.addEventListener('input', () => {
        const digitos = valor.value.replace(/\D/g, '').slice(0, 10);
        valor.value = digitos
            ? (Number(digitos) / 100).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
            : '';
    });

    // Máscara da quantidade: só números e uma vírgula com 2 casas
    quantidade.addEventListener('input', () => {
        const [inteiro, ...resto] = quantidade.value.replace('.', ',').replace(/[^\d,]/g, '').split(',');
        quantidade.value = inteiro.slice(0, 8) + (resto.length ? ',' + resto.join('').slice(0, 2) : '');
    });

    const avisarVencimento = () => {
        const agora = new Date();
        const hoje = new Date(agora - agora.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
        document.getElementById('avisoVencido').classList.toggle('d-none', !data.value || data.value >= hoje);
    };
    data.addEventListener('change', avisarVencimento);
    avisarVencimento();

    // Regras que o HTML sozinho não cobre
    const validarCampos = () => {
        nome.setCustomValidity(nome.value.trim() ? '' : 'Obrigatório');
        quantidade.setCustomValidity(/^\d{1,8}(,\d{0,2})?$/.test(quantidade.value) ? '' : 'Inválido');
        valor.setCustomValidity(Number(valor.value.replace(/\D/g, '')) > 0 ? '' : 'Inválido');
    };

    // Anexação dinâmica de várias fotos
    const adicionarFoto = () => {
        const linha = document.getElementById('modeloFoto').content.firstElementChild.cloneNode(true);
        const arquivo = linha.querySelector('.arquivo-foto');
        const previa = linha.querySelector('.previa');

        arquivo.addEventListener('change', () => {
            const foto = arquivo.files[0];
            const valida = !foto || (TIPOS_ACEITOS.includes(foto.type) && foto.size <= TAMANHO_MAXIMO);
            arquivo.setCustomValidity(valida ? '' : 'Arquivo inválido');
            arquivo.classList.toggle('is-invalid', !valida);

            URL.revokeObjectURL(previa.src);
            previa.classList.toggle('d-none', !foto || !valida);
            if (foto && valida) {
                previa.src = URL.createObjectURL(foto);
            }
        });
        linha.querySelector('.remover-foto').addEventListener('click', () => linha.remove());
        lista.append(linha);
    };
    document.getElementById('adicionarFoto').addEventListener('click', adicionarFoto);
    adicionarFoto();

    formProduto.addEventListener('input', () => {
        if (formProduto.classList.contains('was-validated')) {
            validarCampos();
        }
    });

    formProduto.addEventListener('submit', (evento) => {
        validarCampos();
        if (!formProduto.checkValidity()) {
            evento.preventDefault();
            formProduto.querySelector(':invalid:not(fieldset)')?.focus();
        }
        formProduto.classList.add('was-validated');
    });
}
