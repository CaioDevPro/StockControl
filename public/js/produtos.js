const filtros = document.querySelector('.filtros');
if (filtros) {
    const busca = document.getElementById('busca');
    const situacao = document.getElementById('situacao');
    const resultado = document.getElementById('resultado');
    const tabela = document.querySelector('.lista-card table');
    const linhas = Array.from(tabela.tBodies[0].rows);
    const normalizar = texto => texto.trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

    function filtrar() {
        const termo = normalizar(busca.value);
        let total = 0;
        for (const linha of linhas) {
            const corresponde = linha.cells[0].textContent === termo ||
                normalizar(linha.cells[1].textContent).includes(termo);
            linha.hidden = !corresponde || Boolean(situacao.value && linha.dataset.estado !== situacao.value);
            if (!linha.hidden) total++;
        }
        tabela.hidden = total === 0;
        resultado.hidden = !termo && !situacao.value;
        resultado.textContent = total ? total + (total === 1 ? ' produto encontrado' : ' produtos encontrados')
            : 'Nenhum produto encontrado. Tente outro nome ou limpe os filtros.';
    }

    filtros.hidden = false;
    busca.addEventListener('input', filtrar);
    situacao.addEventListener('change', filtrar);
    document.getElementById('limpar').addEventListener('click', () => {
        busca.value = situacao.value = '';
        filtrar();
        busca.focus();
    });
    window.addEventListener('pageshow', filtrar);
}
