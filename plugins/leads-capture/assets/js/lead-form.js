
document.addEventListener('DOMContentLoaded', function () {

    const telefone = document.getElementById('telefone');

    // Verifica se o campo existe na página.
    if (!telefone) {
        return;
    }

    telefone.addEventListener('input', function () {

        let numeros = this.value.replace(/\D/g, '').slice(0, 11);

        if (numeros.length > 2) {

            const ddd = numeros.slice(0, 2);
            const numero = numeros.slice(2);

            if (numero.length > 8) {
                numeros = `(${ddd}) ${numero.slice(0, 5)}-${numero.slice(5)}`;

            } else if (numero.length > 4) {
                numeros = `(${ddd}) ${numero.slice(0, 4)}-${numero.slice(4)}`;

            } else {
                numeros = `(${ddd}) ${numero}`;
            }

        } else if (numeros.length > 0) {
            numeros = `(${numeros}`;
        }

        this.value = numeros;

    });

});
