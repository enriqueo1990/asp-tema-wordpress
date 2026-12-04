// Capturas reales del sitio, pantalla por pantalla, con Chrome headless por CDP.
//
// Emula el viewport de verdad (390×844 con táctil, o escritorio), así que los
// vh, los media queries y el ancho salen como en un teléfono. Reemplaza el
// truco del iframe, que estiraba todo lo medido en vh al alto del iframe.
//
// Uso:  node tools/capturas.mjs URL DIR_SALIDA nombre [movil|escritorio]
//   movil      → 390×844, táctil   (por defecto)
//   escritorio → 1280×800
// Escribe DIR_SALIDA/nombre-00.png, -01.png… (una por pantalla) e imprime
// el ancho de documento y los elementos que desbordan a la derecha.
// Sin dependencias: Node 22+ (fetch y WebSocket nativos) y Google Chrome.

import { spawn } from 'node:child_process';
import { writeFileSync, mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

// Si la salida va a un `| head` que se cierra antes, seguir sacando capturas.
process.stdout.on('error', () => {});

const [url, dir, nombre, modo = 'movil'] = process.argv.slice(2);
if (!url || !dir || !nombre) {
	console.error('Uso: node tools/capturas.mjs URL DIR_SALIDA nombre [movil|escritorio]');
	process.exit(1);
}
const movil = modo !== 'escritorio';
const [w, h] = movil ? [390, 844] : [1280, 800];
mkdirSync(dir, { recursive: true });

const port = 9300 + Math.floor(Math.random() * 500);
const perfil = mkdtempSync(join(tmpdir(), 'asp-capturas-'));
const chrome = spawn('/Applications/Google Chrome.app/Contents/MacOS/Google Chrome', [
	'--headless=new', '--disable-gpu', '--hide-scrollbars',
	`--remote-debugging-port=${port}`, `--user-data-dir=${perfil}`, 'about:blank',
], { stdio: 'ignore' });
const dormir = (ms) => new Promise((r) => setTimeout(r, ms));
const cerrar = async () => {
	try { chrome.kill(); } catch {}
	await dormir(800); // Chrome sigue escribiendo el perfil un momento después de cerrarse.
	try { rmSync(perfil, { recursive: true, force: true, maxRetries: 3, retryDelay: 300 }); } catch {}
};

try {
	let pagina;
	for (let i = 0; i < 50 && !pagina; i++) {
		try {
			const t = await (await fetch(`http://127.0.0.1:${port}/json`)).json();
			pagina = t.find((x) => x.type === 'page');
		} catch {}
		if (!pagina) await dormir(200);
	}
	if (!pagina) throw new Error('Chrome no respondió');

	const ws = new WebSocket(pagina.webSocketDebuggerUrl);
	await new Promise((r) => (ws.onopen = r));
	let id = 0;
	const pend = {};
	ws.onmessage = (m) => { const d = JSON.parse(m.data); if (d.id && pend[d.id]) { pend[d.id](d); delete pend[d.id]; } };
	const send = (method, params = {}) => new Promise((r) => { const i = ++id; pend[i] = r; ws.send(JSON.stringify({ id: i, method, params })); });
	const evaluar = async (expr) => (await send('Runtime.evaluate', { expression: expr, returnByValue: true })).result.result.value;

	await send('Page.enable');
	await send('Emulation.setDeviceMetricsOverride', { width: w, height: h, deviceScaleFactor: 1, mobile: movil });
	if (movil) await send('Emulation.setTouchEmulationEnabled', { enabled: true });
	await send('Page.navigate', { url });
	await dormir(5000);

	const medida = JSON.parse(await evaluar(`JSON.stringify({
		ancho: document.documentElement.scrollWidth,
		alto: document.documentElement.scrollHeight,
		desbordan: [...document.querySelectorAll('body *')]
			.filter(e => e.getBoundingClientRect().right > innerWidth + 1)
			.slice(0, 15)
			.map(e => e.tagName.toLowerCase() + (e.className && typeof e.className === 'string' ? '.' + e.className.trim().split(/\\s+/).join('.') : '') + ' → ' + Math.round(e.getBoundingClientRect().right))
	})`));
	console.log(`${modo} ${w}×${h} · documento ${medida.ancho}×${medida.alto}${medida.ancho > w ? '  ⚠ DESBORDE HORIZONTAL' : ''}`);
	medida.desbordan.forEach((d) => console.log('  pasa el borde (puede estar oculto): ' + d));

	let n = 0;
	for (let y = 0; y < medida.alto; y += h) {
		await evaluar(`window.scrollTo(0, ${y})`);
		await dormir(1200);
		const shot = await send('Page.captureScreenshot', { format: 'png' });
		const archivo = join(dir, `${nombre}-${String(n).padStart(2, '0')}.png`);
		writeFileSync(archivo, Buffer.from(shot.result.data, 'base64'));
		console.log(archivo);
		n++;
	}
	ws.close();
} finally {
	await cerrar();
}
