const busca = document.getElementById('busca');
if (busca) {
    const filtro = document.getElementById('filtro');
    const tabela = document.querySelector('.lista-card table');
    const resultado = document.getElementById('resultado');
    const normalizar = valor => valor.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    const linhas = Array.from(tabela.tBodies[0].rows, linha => ({
        linha,
        campos: Array.from(linha.querySelectorAll('[data-label]'), celula => normalizar(celula.textContent))
    }));
    function atualizar() {
        const termo = normalizar(busca.value);
        const numeros = /^[\d\s./()-]+$/.test(termo) ? termo.replace(/\D/g, '') : '';
        let total = 0;
        for (const { linha, campos } of linhas) {
            const encontrou = campos.some(texto => texto.includes(termo) ||
                (numeros && texto.replace(/\D/g, '').includes(numeros)));
            linha.hidden = !encontrou || Boolean(filtro?.value && linha.dataset.filtro !== filtro.value);
            if (!linha.hidden) total++;
        }
        tabela.hidden = total === 0;
        resultado.hidden = !termo && !filtro?.value;
        resultado.textContent = total === 0 ? 'Nenhum resultado. Revise a busca ou limpe os filtros.'
            : total === 1 ? '1 resultado' : total + ' resultados';
    }
    busca.closest('.filtros').hidden = false;
    busca.addEventListener('input', atualizar);
    filtro?.addEventListener('change', atualizar);
    document.getElementById('limpar').addEventListener('click', () => {
        busca.value = '';
        if (filtro) filtro.value = '';
        atualizar();
        busca.focus();
    });
    window.addEventListener('pageshow', atualizar);
}

const form = document.querySelector('.gestao-form form');
if (form) {
    const campos = [...form.querySelectorAll('.campo input, .campo select')];
    const { cnpj, id_produto: produto, tipo, qtd } = form.elements;
    const saldo = document.getElementById('saldo');
    if (cnpj) {
        cnpj.maxLength = 18;
        cnpj.removeAttribute('pattern');
        cnpj.placeholder = '00.000.000/0000-00';
        function formatar() {
            const numeros = cnpj.value.replace(/\D/g, '').slice(0, 14);
            const antes = cnpj.value.slice(0, cnpj.selectionStart).replace(/\D/g, '').length;
            cnpj.value = numeros.replace(/^(\d{2})(\d)/, '$1.$2')
                .replace(/^(\d{2}\.\d{3})(\d)/, '$1.$2')
                .replace(/^(\d{2}\.\d{3}\.\d{3})(\d)/, '$1/$2')
                .replace(/(\/\d{4})(\d)/, '$1-$2');
            const pos = antes + [2, 5, 8, 12].filter(n => antes > n).length;
            cnpj.setSelectionRange(pos, pos);
        }
        formatar();
        cnpj.addEventListener('input', formatar);
        form.addEventListener('formdata', e => e.formData.set('cnpj', cnpj.value.replace(/\D/g, '')));
    }

    function estoque() {
        return Number(produto.selectedOptions[0]?.dataset.estoque);
    }
    function mensagem(campo) {
        if (campo === qtd) {
            if (!qtd.value || !qtd.validity.valid || !/^\d+$/.test(qtd.value)) return 'Informe uma quantidade inteira maior que zero.';
            if (tipo.value === 'saida' && +qtd.value > estoque()) return 'Estoque insuficiente. Disponível: ' + estoque() + '.';
            if (tipo.value === 'entrada' && estoque() + Number(qtd.value) > 2147483647) return 'A entrada excede o limite de estoque.';
        }
        if (campo.required && !campo.value.trim()) return campo.tagName === 'SELECT' ? 'Selecione uma opção.' : 'Preencha este campo.';
        if (campo === cnpj && cnpj.value.replace(/\D/g, '').length !== 14) return 'Informe os 14 números do CNPJ.';
        if (campo.validity.typeMismatch) return 'Confira o e-mail. Ex.: contato@empresa.com';
        return '';
    }
    function validar(campo) {
        const texto = mensagem(campo);
        const erro = document.getElementById(campo.id + '-erro');
        erro.hidden = !texto;
        erro.textContent = texto;
        campo.setAttribute('aria-invalid', String(Boolean(texto)));
        return Boolean(texto);
    }
    function prever() {
        const atual = estoque();
        const pronto = produto.value && tipo.value && !mensagem(qtd);
        const restante = atual + (tipo.value === 'entrada' ? +qtd.value : -qtd.value);
        saldo.textContent = produto.value ? 'Estoque atual: ' + atual + (pronto ? ' → Saldo previsto: ' + restante : '') : '';
        if (qtd.value || qtd.getAttribute('aria-invalid') === 'true') validar(qtd);
    }

    for (const campo of campos) {
        const erro = document.createElement('small');
        erro.id = campo.id + '-erro';
        erro.className = 'erro';
        erro.hidden = true;
        erro.setAttribute('role', 'alert');
        campo.after(erro);
        campo.setAttribute('aria-describedby', erro.id);
        campo.addEventListener('blur', () => validar(campo));
        campo.addEventListener('input', () => {
            if (!erro.hidden) validar(campo);
            if (saldo) prever();
        });
    }
    if (saldo) window.addEventListener('pageshow', prever);
    form.addEventListener('submit', evento => {
        const invalidos = campos.filter(validar);
        if (invalidos.length) {
            evento.preventDefault();
            invalidos[0].focus();
        }
    });
    form.noValidate = true;
}
