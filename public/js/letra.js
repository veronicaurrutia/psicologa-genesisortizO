// Botón "Letra más grande": agranda toda la página y recuerda la elección.
{
  const boton = document.getElementById("letra");
  const aplicar = grande => {
    document.documentElement.classList.toggle("grande", grande);
    boton.textContent = grande ? "Letra normal" : "Letra más grande";
  };

  let guardada = false;
  try { guardada = localStorage.getItem("letra") === "grande"; } catch {}
  aplicar(guardada);

  boton.addEventListener("click", () => {
    const grande = !document.documentElement.classList.contains("grande");
    aplicar(grande);
    try { localStorage.setItem("letra", grande ? "grande" : "normal"); } catch {}
  });
}
