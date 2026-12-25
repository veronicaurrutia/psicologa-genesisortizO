{
  const C = window.CONFIG;
  const $ = id => document.getElementById(id);
  const esc = s => String(s).replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);
  const DIAS_POR_TANDA = 6;
  const est = { paso: 1, dia: null, hora: null, nombre: "", telefono: "", modalidad: "", visibles: DIAS_POR_TANDA };
  if (C.modalidades.length === 1) est.modalidad = C.modalidades[0];

  // ---- Fechas (siempre en hora local) ----
  const dos = n => String(n).padStart(2, "0");
  const clave = f => `${f.getFullYear()}-${dos(f.getMonth() + 1)}-${dos(f.getDate())}`;
  const semana = f => f.toLocaleDateString("es", { weekday: "long" });
  const fecha = f => f.toLocaleDateString("es", { day: "numeric", month: "long" });
  const largo = f => `${semana(f)} ${fecha(f)}`;

  const horasDe = f => {
    if (C.diasCerrados.includes(clave(f))) return [];
    return (C.horario[f.getDay() || 7] || []).filter(h => !C.horasTomadas.includes(`${clave(f)} ${h}`));
  };
  const diasLibres = () => {
    const hoy = new Date(), dias = [];
    for (let i = 1; i <= C.diasHaciaAdelante; i++) {
      const f = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate() + i);
      if (horasDe(f).length) dias.push(f);
    }
    return dias;
  };

  // ---- Enlaces ----
  const wa = texto => `https://wa.me/${C.whatsapp}?text=${encodeURIComponent(texto)}`;
  const mail = (asunto, texto) =>
    `mailto:${C.correo}?subject=${encodeURIComponent(asunto)}&body=${encodeURIComponent(texto)}`;
  const mensaje = () => [
    `Hola ${C.nombre}, quiero pedir una hora.`, "",
    `Día: ${largo(est.dia)}`, `Hora: ${est.hora}`, `Atención: ${est.modalidad}`,
    `Nombre: ${est.nombre}`, `Teléfono: ${est.telefono}`
  ].join("\n");

  // ---- Pasos ----
  const botonesHora = lista => `<div class="opciones horas">${lista.map(h =>
    `<button type="button" data-hora="${h}" aria-pressed="${h === est.hora}">${h}</button>`).join("")}</div>`;
  const volver = `<button type="button" class="volver" data-volver>Volver al paso anterior</button>`;

  const pasos = {
    1() {
      const dias = diasLibres();
      if (!dias.length) return `<h2 tabindex="-1">No quedan horas disponibles</h2>
        <p class="ayuda">Escribe por WhatsApp o correo para buscar una hora.</p>`;
      return `<h2 tabindex="-1">¿Qué día te acomoda?</h2>
        <p class="ayuda">Toca un día para ver sus horas.</p>
        <div class="opciones">${dias.slice(0, est.visibles).map(f =>
          `<button type="button" data-dia="${clave(f)}" aria-pressed="${!!est.dia && clave(est.dia) === clave(f)}"><b>${semana(f)}</b>${fecha(f)}</button>`).join("")}</div>
        ${dias.length > est.visibles ? `<button type="button" class="boton otro" data-mas>Ver más días</button>` : ""}`;
    },
    2() {
      const h = horasDe(est.dia), am = h.filter(x => x < "12:00"), pm = h.filter(x => x >= "12:00");
      return `<h2 tabindex="-1">¿A qué hora?</h2>
        <p class="elegido">Elegiste el ${largo(est.dia)}.</p>
        ${am.length ? `<h3>En la mañana</h3>${botonesHora(am)}` : ""}
        ${pm.length ? `<h3>En la tarde</h3>${botonesHora(pm)}` : ""}
        ${volver}`;
    },
    3() {
      return `<h2 tabindex="-1">Tus datos</h2>
        <p class="elegido">Elegiste el ${largo(est.dia)} a las ${est.hora}.</p>
        <form id="datos" novalidate>
          <label class="campo" for="nombre">Nombre y apellido</label>
          <input type="text" id="nombre" autocomplete="name" value="${esc(est.nombre)}" aria-describedby="e-nombre">
          <p class="error" id="e-nombre"></p>
          <label class="campo" for="telefono">Teléfono</label>
          <input type="tel" id="telefono" autocomplete="tel" value="${esc(est.telefono)}" aria-describedby="e-telefono">
          <p class="error" id="e-telefono"></p>
          ${C.modalidades.length > 1 ? `<fieldset aria-describedby="e-modalidad"><legend>¿Cómo prefieres la sesión?</legend>
            ${C.modalidades.map((m, i) => `<label class="radio"><input type="radio" name="modalidad" id="modalidad-${i}" value="${esc(m)}" ${m === est.modalidad ? "checked" : ""}>${esc(m)}</label>`).join("")}
          </fieldset><p class="error" id="e-modalidad"></p>` : ""}
          <button type="submit" class="boton">Continuar</button>
        </form>${volver}`;
    },
    4() {
      const filas = [["Día", largo(est.dia)], ["Hora", est.hora], ["Atención", est.modalidad], ["Nombre", est.nombre], ["Teléfono", est.telefono]];
      return `<h2 tabindex="-1">Revisa y envía</h2>
        <dl>${filas.map(([a, b]) => `<div><dt>${a}</dt><dd>${esc(b)}</dd></div>`).join("")}</dl>
        <p>Se abrirá un mensaje ya escrito. Solo tienes que enviarlo.</p>
        <a class="boton" data-enviar="WhatsApp" target="_blank" rel="noopener" href="${esc(wa(mensaje()))}">${$("i-wa").innerHTML}Enviar por WhatsApp</a>
        <a class="boton otro" data-enviar="tu correo" href="${esc(mail("Quiero pedir una hora", mensaje()))}">${$("i-mail").innerHTML}Enviar por correo</a>
        ${volver}`;
    },
    5() {
      return `<h2 tabindex="-1">Falta un toque: enviar el mensaje</h2>
        <p class="ayuda">Busca el mensaje en ${est.canal} y toca enviar. Tu hora queda reservada cuando ${esc(C.nombre)} te responda para confirmarla.</p>
        <p class="elegido">Pediste el ${largo(est.dia)} a las ${est.hora}</p>
        <h3>¿No se abrió el mensaje?</h3>
        <button type="button" class="boton otro" data-copiar>Copiar el mensaje</button>
        <p class="ayuda" id="copiado" role="status"></p>
        <button type="button" class="boton otro" data-reintentar>Volver a intentar</button>
        <button type="button" class="volver" data-nueva>Pedir otra hora</button>`;
    }
  };

  const pintar = (mover = true) => {
    $("paso").innerHTML = pasos[est.paso]();
    $("avance").textContent = est.paso < 5 ? `Paso ${est.paso} de 4` : "Último paso";
    $("barra").innerHTML = [1, 2, 3, 4].map(n => `<i class="${n <= est.paso ? "lista" : ""}"></i>`).join("");
    if (!mover) return;
    $("paso").querySelector("h2").focus({ preventScroll: true });
    if ($("tarjeta").getBoundingClientRect().top < 0) $("tarjeta").scrollIntoView();
  };
  const ir = n => { est.paso = n; pintar(); };

  $("paso").addEventListener("click", e => {
    const b = e.target.closest("button, a");
    if (!b) return;
    const d = b.dataset;
    if (d.dia) {
      const [a, m, x] = d.dia.split("-").map(Number), f = new Date(a, m - 1, x);
      if (!horasDe(f).includes(est.hora)) est.hora = null;
      est.dia = f;
      ir(2);
    } else if (d.hora) { est.hora = d.hora; ir(3); }
    else if ("mas" in d) {
      const antes = est.visibles;
      est.visibles += DIAS_POR_TANDA;
      pintar(false);
      $("paso").querySelectorAll("[data-dia]")[antes]?.focus();
    } else if ("volver" in d) { guardar(); ir(est.paso - 1); }
    else if (d.enviar) { est.canal = d.enviar; setTimeout(() => ir(5), 400); }
    else if ("reintentar" in d) ir(4);
    else if ("nueva" in d) { Object.assign(est, { dia: null, hora: null, visibles: DIAS_POR_TANDA }); ir(1); }
    else if ("copiar" in d) {
      const listo = t => { $("copiado").textContent = t; };
      Promise.resolve().then(() => navigator.clipboard.writeText(mensaje()))
        .then(() => listo("Mensaje copiado. Ya puedes pegarlo donde quieras."),
              () => listo(mensaje().split("\n").filter(Boolean).join(" · ")));
    }
  });

  function guardar() {
    if (!$("datos")) return;
    est.nombre = $("nombre").value.trim();
    est.telefono = $("telefono").value.trim();
    const m = document.querySelector("[name=modalidad]:checked");
    if (m) est.modalidad = m.value;
  }

  $("paso").addEventListener("submit", e => {
    e.preventDefault();
    guardar();
    const digitos = est.telefono.replace(/\D/g, "").length;
    const errores = [
      ["nombre", est.nombre.length < 2 && "Escribe tu nombre."],
      ["telefono", (digitos < 8 || digitos > 15) && "Escribe un teléfono con al menos 8 números."],
      ["modalidad", !est.modalidad && "Elige una de las opciones."]
    ];
    let primero = null;
    for (const [id, texto] of errores) {
      const salida = $(`e-${id}`);
      if (!salida) continue;
      const campo = $(id) || $("modalidad-0");
      salida.textContent = texto || "";
      campo.setAttribute("aria-invalid", !!texto);
      if (texto && !primero) primero = campo;
    }
    primero ? primero.focus() : ir(4);
  });

  // El error desaparece apenas la persona corrige ese campo.
  $("paso").addEventListener("input", e => {
    e.target.removeAttribute("aria-invalid");
    const salida = $(`e-${e.target.name || e.target.id}`);
    if (salida) salida.textContent = "";
  });

  // ---- Contacto directo ----
  const saludo = `Hola ${C.nombre}, tengo una consulta.`;
  document.querySelectorAll("[data-wa]").forEach(a => { a.href = wa(saludo); });
  document.querySelectorAll("[data-mail]").forEach(a => { a.href = mail("Consulta", saludo); });
  $("numero").textContent = C.whatsappVisible;
  $("direccion").textContent = C.correo;
  $("aviso").hidden = C.horarioConfirmado;

  // ---- Tamaño de letra ----
  const letra = grande => {
    document.documentElement.classList.toggle("grande", grande);
    $("letra").textContent = grande ? "Letra normal" : "Letra más grande";
  };
  let guardada = false;
  try { guardada = localStorage.getItem("letra") === "grande"; } catch {}
  letra(guardada);
  $("letra").addEventListener("click", () => {
    const g = !document.documentElement.classList.contains("grande");
    letra(g);
    try { localStorage.setItem("letra", g ? "grande" : "normal"); } catch {}
  });

  pintar(false);
}
