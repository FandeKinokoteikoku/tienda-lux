// assets/js/pedidos.js - validación del carrito antes de enviar el pedido
(() => {
    const form = document.querySelector('#form-pedido');
    if (!form) return;

    form.addEventListener('submit', (ev) => {
        const items = [...form.querySelectorAll('.item-pedido')].map((fila) => ({
            id_producto: Number(fila.dataset.producto),
            cantidad: Number(fila.querySelector('input[type="number"]').value),
        }));

        const invalido = items.some((i) => !i.id_producto || !Number.isInteger(i.cantidad) || i.cantidad <= 0);
        if (invalido || items.length === 0) {
            ev.preventDefault();
            alert('Cada producto debe tener una cantidad entera mayor que cero.');
            return;
        }

        // El servidor vuelve a validar: esto solo evita un viaje innecesario.
        form.querySelector('input[name="items"]').value = JSON.stringify(items);
    });
})();
