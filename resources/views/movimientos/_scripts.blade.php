<script>
    (function () {
        var tipo = document.getElementById('tipo');
        var medicina = document.getElementById('medicina_id');
        var lote = document.getElementById('lote_id');
        var provBox = document.getElementById('proveedor_box');
        var prov = document.getElementById('proveedor_id');
        var precioLabel = document.getElementById('precio_label');

        function filtrarLotes() {
            Array.prototype.forEach.call(lote.options, function (o) {
                if (!o.value) return;
                var ok = medicina.value !== '' && o.dataset.medicina === medicina.value;
                o.hidden = !ok;
                o.disabled = !ok;
                if (!ok && o.selected) lote.value = '';
            });
        }

        function ajustarTipo() {
            var esEntrada = tipo.value === 'entrada';
            provBox.hidden = !esEntrada;
            prov.disabled = !esEntrada; // un campo deshabilitado no se envía
            if (!esEntrada) prov.value = '';
            precioLabel.textContent = esEntrada ? 'Precio de costo'
                : (tipo.value === 'salida' ? 'Precio de venta' : 'Precio costo / venta');
            document.querySelectorAll('.solo-entrada').forEach(function (el) {
                el.hidden = !esEntrada;
                el.querySelectorAll('input').forEach(function (i) { i.disabled = !esEntrada; });
            });
        }

        medicina.addEventListener('change', filtrarLotes);
        tipo.addEventListener('change', ajustarTipo);
        filtrarLotes();
        ajustarTipo();
    })();
</script>