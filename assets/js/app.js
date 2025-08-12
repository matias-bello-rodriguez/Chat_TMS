// Encapsular y validar existencia para evitar errores en páginas sin este botón
(function(){
    const btn = document.getElementById('btnSaludo');
    if(!btn) return;
    btn.addEventListener('click', function() {
        fetch('saludo.php')
            .then(response => response.text())
            .then(data => {
                const out = document.getElementById('respuesta');
                if(out) out.innerHTML = data;
            });
    });
})();
