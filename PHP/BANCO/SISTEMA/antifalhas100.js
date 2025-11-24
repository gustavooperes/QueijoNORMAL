function diaMinimo() {
    const dia = new Date();
    const ano = dia.getFullYear();
    const mes = String(dia.getMonth() + 2).padStart(2, '0'); // Mês começa em 0
    const di = String(dia.getDate()).padStart(2, '0'); // getDate() para dia do mês

    const diaMin = `${ano}-${mes}-${di}`;
    return diaMin;
}

function verificaValidade() {
    const validadeHTML = document.getElementById('txtValidade');

    validadeHTML.setAttribute('min', diaMinimo())

    validadeHTML.addEventListener('change', function () {
        let dataEscolhida = new Date(this.value);
        let dataMin = new Date(this.min);

        console.log(`DATA MINIMA: ${dataMin}\nDATA ATUAL: ${dataEscolhida}\nVALOR: ${this.value}`)

        if (this.value) {
            if (dataEscolhida < dataMin) {
                console.log('Data Não permitida.')
                this.value = this.min
            }

            else {
                console.log('Oba')
            }
        }
    })
}

function verificaValues() {
    const qntMinima = document.getElementById('txtQtdMinima');
    const qntEstoque = document.getElementById('txtQtdEstoque');

    qntEstoque.addEventListener('change', function () {

        console.log(`QUANTIDADE MINIMA: ${qntMinima.value}\nQUANTIDADE ESTOQUE: ${this.value}`);

        const estoque = parseInt(this.value);
        const minima = parseInt(qntMinima.value) || 0;

        if (estoque) {
            if (estoque.length < 2) {
                estoque = estoque.padStart(2, '0');
            }

            else if (estoque < minima) {
                console.log('A Quantidade do estoque deve ser maior que a minima.');
                estoque = '';
            }
        }

    })
}

window.onload = (event) => {
    verificaValidade();
    verificaValues();
};


