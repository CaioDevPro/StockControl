const busca = document.getElementById('busca');
if (busca) {
    const tabela = document.querySelector('.lista-categorias table');
    const resultado = document.getElementById('resultado');
    const normalizar = texto => texto.trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    function filtrar() {
        const termo = normalizar(busca.value);
        let total = 0;
        for (const linha of tabela.tBodies[0].rows) {
            linha.hidden = linha.cells[0].textContent !== termo &&
                !normalizar(linha.cells[1].textContent).includes(termo);
            if (!linha.hidden) total++;
        }
        tabela.hidden = total === 0;
        resultado.hidden = !termo;
        resultado.textContent = !total ? 'Nenhuma categoria encontrada. Tente outro nome ou ID.'
            : total === 1 ? '1 categoria encontrada' : total + ' categorias encontradas';
    }
    busca.closest('.filtros').hidden = false;
    busca.addEventListener('input', filtrar);
    document.getElementById('limpar').addEventListener('click', () => {
        busca.value = '';
        filtrar();
        busca.focus();
    });
    window.addEventListener('pageshow', filtrar);
}

const nome = document.getElementById('nome');
if (nome) {
    const erro = document.getElementById('nome-erro');
    const limite = document.getElementById('limite');
    function validar() {
        const valido = nome.value.trim().length > 0;
        erro.hidden = valido;
        erro.textContent = valido ? '' : 'Informe o nome da categoria.';
        nome.setAttribute('aria-invalid', String(!valido));
        return valido;
    }
    function atualizar() {
        limite.textContent = nome.value.length + ' de 30 caracteres';
        if (!erro.hidden) validar();
    }
    nome.addEventListener('input', atualizar);
    nome.addEventListener('blur', validar);
    nome.form.addEventListener('submit', evento => {
        nome.value = nome.value.trim();
        if (!validar()) {
            evento.preventDefault();
            nome.focus();
        }
    });
    nome.form.noValidate = true;
    atualizar();
}
