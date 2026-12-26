// Cuenta los toques en los botones de Medilink, WhatsApp y correo. No guarda quién los hizo.
{
  const { ruta, token } = document.currentScript.dataset;
  for (const enlace of document.querySelectorAll("[data-clic]")) {
    enlace.addEventListener("click", () => {
      const datos = new FormData();
      datos.append("canal", enlace.dataset.clic);
      datos.append("_token", token);
      navigator.sendBeacon(ruta, datos);
    });
  }
}
