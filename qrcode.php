<?php // Vista: Generar Código QR (integrada al layout) ?>
<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title mb-3">Generar Código QR</h5>
          <p class="text-muted mb-3">Escribe un texto o URL y genera su QR al instante.</p>

          <div class="input-group mb-2">
            <input type="text" id="qrTexto" class="form-control" placeholder="Escribe el texto o URL aquí" />
            <button id="qrGenerarBtn" class="btn btn-primary">Generar QR</button>
          </div>
          <small class="text-muted">Sugerencia: Presiona Enter para generar rápidamente.</small>

          <div id="qrResultado" class="mt-3 p-3 bg-white border rounded d-flex justify-content-center">
            <!-- Aquí se renderiza el QR -->
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Librería QRCode.js desde CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function(){
  const input = document.getElementById('qrTexto');
  const btn   = document.getElementById('qrGenerarBtn');
  const cont  = document.getElementById('qrResultado');

  function generarQR(){
    cont.innerHTML = '';
    const texto = (input.value || 'Texto de ejemplo').trim();
    new QRCode(cont, {
      text: texto,
      width: 200,
      height: 200,
      colorDark: '#000000',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.H
    });
  }

  btn.addEventListener('click', generarQR);
  input.addEventListener('keydown', function(e){ if(e.key==='Enter'){ e.preventDefault(); generarQR(); }});
})();
</script>
