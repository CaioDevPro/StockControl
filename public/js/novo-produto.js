const form = document.querySelector('.form-cadastro');
const { descricao, qtd, estoque_minimo: minimo, preco } = form.elements;
const aviso = document.getElementById('aviso-estoque');

// Aceita vírgula ou ponto e envia o valor decimal no formato esperado pelo PHP.
preco.type = 'text';
preco.value = preco.value.replace('.', ',');
form.addEventListener('formdata', evento => {
    evento.formData.set('preco', preco.value.trim().replace(',', '.') || '0');
});

function validar(campo) {
    const valor = campo.value.trim();
    if (campo === descricao) return valor ? '' : 'Informe a descrição do produto.';
    if (campo === preco) {
        return !valor || /^\d{1,10}([.,]\d{1,2})?$/.test(valor)
            ? '' : 'Use até 10 dígitos e duas casas decimais, sem separador de milhar. Ex.: 1250,90.';
    }
    return campo.validity.valid && /^\d*$/.test(valor)
        ? '' : 'Informe um número inteiro entre 0 e 2147483647.';
}

function exibirErro(campo) {
    const mensagem = validar(campo);
    const erro = document.getElementById(campo.id + '-erro');
    erro.textContent = mensagem;
    erro.hidden = !mensagem;
    campo.setAttribute('aria-invalid', String(Boolean(mensagem)));
    return Boolean(mensagem);
}

function atualizarAviso() {
    const unidades = Number(qtd.value);
    const limite = Number(minimo.value);
    aviso.textContent = !validar(qtd) && !validar(minimo) && limite > 0 && unidades <= limite
        ? 'O produto aparecerá nos alertas do painel porque a quantidade em estoque é igual ou inferior ao mínimo.'
        : '';
}

const campos = [descricao, qtd, minimo, preco];
for (const campo of campos) {
    const erro = document.createElement('small');
    erro.id = campo.id + '-erro';
    erro.className = 'erro';
    erro.hidden = true;
    erro.setAttribute('role', 'alert');
    campo.parentElement.append(erro);
    campo.setAttribute('aria-describedby', [campo.getAttribute('aria-describedby'), erro.id].filter(Boolean).join(' '));
    campo.addEventListener('blur', () => exibirErro(campo));
    campo.addEventListener('input', () => {
        if (!erro.hidden) exibirErro(campo);
        if (campo === qtd || campo === minimo) atualizarAviso();
    });
}
form.addEventListener('submit', evento => {
    const invalidos = campos.filter(exibirErro);
    if (invalidos.length) {
        evento.preventDefault();
        invalidos[0].focus();
    }
});
form.noValidate = true;
atualizarAviso();

