document.querySelectorAll('.qr-toggle').forEach(toggle => {
    toggle.addEventListener('change', async function (){
        const id = this.dataset.id;
        const estado = this.checked ? 1 : 0;
        const estadoText = this.closest('.qr-right')?.querySelector('.estado-text');

        this.disabled = true;

        try{
            const res = await fetch('../../Api/Conexiones/ToggleQrBackend.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, estado })
            });

            const data = await res.json();

            if(!data.success){
                throw new Error(data.error || 'Error');
            }
            if(estadoText){
                estadoText.textContent = estado ? 'Activo' : 'Desactivado';
                estadoText.style.color = estado ? '#22c55e' : '#ef4444';
                showToast(estado ? 'QR activado correctamente' : 'QR desactivado correctamente', 'success', 3500);
            }
        } 
        catch(err){
            showToast('Error al actualizar el estado', 'error');
            this.checked = !this.checked;
        } 
        finally{
            this.disabled = false;
        }
    });
});

function toggleImage(id){
    const row = document.getElementById("qr-img-" + id);
    if(row){
        row.style.display = row.style.display === "none" ? "table-row" : "none";
    }
}

function showToast(message, type = 'success', duration = 3000){
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');

    toast.className = `toast ${type}`;
    toast.textContent = message;

    const progress = document.createElement('div');

    progress.className = 'toast-progress';
    progress.style.animationDuration = duration + 'ms';

    toast.appendChild(progress);
    container.appendChild(toast);

    setTimeout(() => toast.classList.add('show'), 10);

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 350);
    }, duration);
}

let currentQrId = null;

function openQrModal(id){
    const modal = document.getElementById('qrModal');
    const img = document.getElementById('qrModalImage');

    currentQrId = id;

    img.src = "../../Api/Conexiones/VerQrBackend.php?id=" + id

    modal.classList.add('active');
}

function DescargarQrBackend(formato){
    if(!currentQrId) return;

    window.location.href = 
        "../../Api/Conexiones/DescargarQrBackend.php?id=" + currentQrId + "&formato=" + formato;
}
function closeQrModal(){
    document.getElementById('qrModal').classList.remove('active');
}

window.addEventListener('click', function(e){
    const modal = document.getElementById('qrModal');
    if(e.target === modal){
        closeQrModal();
    }
});

let formularioActual = null;

document.querySelectorAll(".btn-eliminar").forEach(btn => {
    btn.addEventListener("click", function () {
        formularioActual = this.closest("form");
        document.getElementById("modalEliminar").style.display = "flex";
    });
});

document.getElementById("cancelarEliminar").addEventListener("click", function () {
    document.getElementById("modalEliminar").style.display = "none";
});

document.getElementById("confirmarEliminar").addEventListener("click", function () {
    if (formularioActual) {
        formularioActual.submit();
    }
});