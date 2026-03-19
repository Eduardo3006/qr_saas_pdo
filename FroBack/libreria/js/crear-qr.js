document.addEventListener("DOMContentLoaded", () => {
  const qrContainer = document.getElementById("qrPreview");
  const destino = document.getElementById("destino");
  const color = document.getElementById("color");
  const tipo = document.getElementById("tipo");
  const logoInput = document.getElementById("logo");
  const logoSize = document.getElementById("logo_size");
  const logoSizeText = document.getElementById("logoSize");
  const guardarBtn = document.getElementById("guardarQR");

  let logoBase64 = "";

  const qr = new QRCodeStyling({
    width: 500,
    height: 500,
    data: destino.value || "https://ejemplo.com",
    image: "",
    dotsOptions:{
      color: color.value,
      type: tipo.value
    },
    imageOptions:{
      crossOrigin: "anonymous",
      margin: 5,
      imageSize: logoSize.value / 100
    },
    backgroundOptions:{
      color: "#ffffff"
    }
  });

  qr.append(qrContainer);

  function actualizarQR(){
    qr.update({
      data: destino.value || " ",
      image: logoBase64,
      dotsOptions:{
        color: color.value,
        type: tipo.value
      },
      imageOptions:{
        margin: 5,
        imageSize: logoSize.value / 100
      }
    });
  }

  destino.addEventListener("input", actualizarQR);
  color.addEventListener("input", actualizarQR);
  tipo.addEventListener("change", actualizarQR);

  logoSize.addEventListener("input", e => {
    logoSizeText.innerText = e.target.value + "%";
    actualizarQR();
  });

  logoInput.addEventListener("change", function(){
    const file = this.files[0];
    if(!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
      logoBase64 = e.target.result;
      actualizarQR();
    };
    reader.readAsDataURL(file);
  });

  guardarBtn.addEventListener("click", async () => {

    const blob = await qr.getRawData("png");

    if(!blob){
      alert("Error generando QR");
      return;
    }

    const form = document.getElementById("qrForm");
    const formData = new FormData(form);
    formData.append("qr_image", blob, "qr.png");

    fetch("CrearQr.php", {
      method: "POST",
      body: formData
    })
    .then(res => res.text())
    .then(data => {
      console.log(data);
      location.reload();
    });
  });
});