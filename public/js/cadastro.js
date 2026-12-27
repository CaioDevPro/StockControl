const cpf = document.getElementById('cpf');
const senha = document.getElementById('password');
const confirmacao = document.getElementById('confirmacao');
const aviso = document.getElementById('confirmacao-ajuda');

cpf.addEventListener('input', () => {
    const antes = cpf.value.slice(0, cpf.selectionStart).replace(/\D/g, '').length;
    cpf.value = cpf.value.replace(/\D/g, '').slice(0, 11)
        .replace(/^(\d{3})(\d)/, '$1.$2')
        .replace(/^(\d{3}\.\d{3})(\d)/, '$1.$2')
        .replace(/(\d{3})(\d{1,2})$/, (trecho, grupo, fim) =>
            cpf.value.replace(/\D/g, '').length > 9 ? grupo + '-' + fim : trecho);
    const posicao = antes + (antes > 3) + (antes > 6) + (antes > 9);
    cpf.setSelectionRange(posicao, posicao);
});

cpf.form.addEventListener('formdata', evento => {
    evento.formData.set('cpf', cpf.value.replace(/\D/g, ''));
});

function conferirSenhas() {
    const diferentes = confirmacao.value !== '' && senha.value !== confirmacao.value;
    const mensagem = diferentes ? 'As senhas não coincidem. Repita a senha informada.' : '';
    confirmacao.setCustomValidity(mensagem);
    confirmacao.setAttribute('aria-invalid', String(diferentes));
    aviso.textContent = mensagem;
}

senha.addEventListener('input', conferirSenhas);
confirmacao.addEventListener('input', conferirSenhas);

document.querySelectorAll('.senha-campo button').forEach(botao => {
    const campo = document.getElementById(botao.getAttribute('aria-controls'));
    botao.hidden = false;
    botao.addEventListener('click', () => {
        const mostrar = campo.type === 'password';
        campo.type = mostrar ? 'text' : 'password';
        botao.setAttribute('aria-pressed', String(mostrar));
    });
});
