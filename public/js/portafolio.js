(() => {
    const uno = (s, en = document) => en.querySelector(s);
    const todos = (s, en = document) => [...en.querySelectorAll(s)];
    const marcar = (botones, activo) => botones.forEach((b) => b.setAttribute('aria-pressed', String(b === activo)));

    // Menú en teléfono
    const menu = uno('#menu');
    const abrir = uno('.abrir-menu');
    const alternarMenu = (abierto) => {
        menu.classList.toggle('abierto', abierto);
        abrir.setAttribute('aria-expanded', String(abierto));
        abrir.textContent = abierto ? 'Cerrar' : 'Menú';
    };
    abrir.addEventListener('click', () => alternarMenu(!menu.classList.contains('abierto')));
    menu.addEventListener('click', (e) => { if (e.target.closest('a')) alternarMenu(false); });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && menu.classList.contains('abierto')) {
            alternarMenu(false);
            abrir.focus();
        }
    });

    // Sección actual en el menú
    const secciones = todos('[data-seccion]');
    const enlaces = todos('#menu nav a');
    let pendiente = false;
    const ubicar = () => {
        pendiente = false;
        const alFinal = innerHeight + scrollY >= document.documentElement.scrollHeight - 4;
        const actual = alFinal ? secciones.at(-1) : secciones.filter((s) => s.getBoundingClientRect().top <= innerHeight * 0.4).at(-1) ?? secciones[0];
        enlaces.forEach((a) => {
            if (a.hash === `#${actual.id}`) a.setAttribute('aria-current', 'true');
            else a.removeAttribute('aria-current');
        });
    };
    if (secciones.length) {
        addEventListener('scroll', () => {
            if (!pendiente) { pendiente = true; requestAnimationFrame(ubicar); }
        }, { passive: true });
        ubicar();
    }

    const quieto = matchMedia('(prefers-reduced-motion: reduce)');

    // Los diagramas se animan una vez, al aparecer en pantalla
    const ver = todos('[data-ver]');
    if (ver.length && !quieto.matches && 'IntersectionObserver' in window) {
        const vista = new IntersectionObserver((entradas) => entradas.forEach(({ isIntersecting, target }) => {
            if (!isIntersecting) return;
            target.classList.add('visto');
            vista.unobserve(target);
        }), { threshold: 0.35 });
        ver.forEach((e) => { e.classList.add('animar'); vista.observe(e); });
    }

    // Gráficas: valor de la semana al pasar el cursor
    todos('[data-grafica]').forEach((g) => {
        const puntos = JSON.parse(g.dataset.grafica);
        const trazo = uno('.trazo', g);
        const guia = uno('.guia', g);
        const globo = uno('.globo', g);
        trazo.addEventListener('pointermove', (e) => {
            const { left, width } = trazo.getBoundingClientRect();
            const n = Math.round(Math.min(1, Math.max(0, (e.clientX - left) / width)) * (puntos.length - 1));
            const [x, y, valor, fecha] = puntos[n];
            guia.style.cssText = `left:${x}%;--y:${y}%`;
            globo.style.cssText = x > 50 ? `right:calc(${100 - x}% + 12px)` : `left:calc(${x}% + 12px)`;
            globo.textContent = `${valor}, semana del ${fecha}`;
            guia.hidden = globo.hidden = false;
        });
        trazo.addEventListener('pointerleave', () => { guia.hidden = globo.hidden = true; });
    });

    // Lo que sigue solo existe en la portada
    if (!uno('[data-recorrido]')) return;

    // Recorrido de la búsqueda a la venta
    const recorrido = uno('[data-recorrido]');
    const pasos = todos('[data-paso]', recorrido);
    const paneles = todos('[data-panel]', recorrido);
    const filas = todos('[data-fila]', recorrido);
    const irAlPaso = (n) => {
        marcar(pasos, pasos[n]);
        paneles.forEach((p, i) => p.classList.toggle('visible', i === n));
        filas.forEach((fila, i) => {
            const valor = uno('dd', fila);
            valor.textContent = i <= n ? valor.dataset.valor : 'Pendiente';
            fila.classList.toggle('actual', i === n);
            fila.classList.toggle('espera', i > n);
        });
    };
    pasos.forEach((b, i) => b.addEventListener('click', () => irAlPaso(i)));
    irAlPaso(0);

    // Filtro de proyectos
    const filtros = todos('[data-filtro]');
    const proyectos = todos('[data-tipos]');
    filtros.forEach((b) => b.addEventListener('click', () => {
        marcar(filtros, b);
        proyectos.forEach((p) => { p.hidden = b.dataset.filtro !== 'todos' && !p.dataset.tipos.split(' ').includes(b.dataset.filtro); });
        const visibles = proyectos.filter((p) => !p.hidden).length;
        uno('[data-conteo]').textContent = `${visibles} ${visibles === 1 ? 'proyecto' : 'proyectos'}`;
    }));
})();
