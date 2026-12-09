// Builds docs/ (the static GitHub Pages preview) from the running local WordPress.
// Usage: node dev/serve.mjs   then, in a second terminal:   node dev/build-demo.mjs
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const site = `http://127.0.0.1:${process.env.PORT || '4341'}`;
const repo = 'https://github.com/seyofi/seyofi-abaq-wordpress';
const published = '/seyofi-abaq-wordpress/'; // where GitHub Pages serves the preview

// A visitor without cookies: Playground signs its first request in and redirects once.
const jar = new Map();
async function get(url) {
  for (let hop = 0; hop < 5; hop++) {
    const response = await fetch(url, { redirect: 'manual', headers: { cookie: [...jar].map((c) => c.join('=')).join('; ') } });
    for (const line of response.headers.getSetCookie()) {
      const [name, ...value] = line.split(';')[0].split('=');
      jar.set(name, value.join('='));
    }
    if (response.status < 300 || response.status >= 400) return response.text();
    url = new URL(response.headers.get('location'), url).href;
  }
  throw new Error('Too many redirects');
}

const slugs = ['dawn', 'jasmine', 'oud', 'amber', 'sandal', 'sidr', 'citrus', 'sea'];
const pages = ['', 'shop/', ...slugs.map((s) => `perfume/${s}/`)];

/** One rendered page made static; `up` leads from it back to the preview's root. */
function still(html, up) {
  const root = up || './';
  html = html
    .replace(/<link rel=(["'])(dns-prefetch|canonical|shortlink|alternate|https:\/\/api\.w\.org\/|EditURI)\1[^>]*>\n?/g, '')
    .replace(/<meta name="generator"[^>]*>\n?/g, '')
    .replace(/<style id="wp-emoji-styles-inline-css">[\s\S]*?<\/style>\n?/g, '')
    .replace(/<script type="speculationrules">[\s\S]*?<\/script>\n?/g, '')
    .replace(/<script id="wp-emoji-settings"[\s\S]*?<\/script>\n?/g, '')
    .replace(/<script type="module">[\s\S]*?wp-emoji[\s\S]*?<\/script>\n?/g, '')
    // product photographs live in the theme's own image folder in the preview
    .replace(/http:[/][/]127[.]0[.]0[.]1:\d+[/]wp-content[/]uploads[/]\d+[/]\d+[/](p-[a-z]+)[^"'\s]*?[.]jpg/g, `${root}assets/img/$1.jpg`)
    .replaceAll(`${site}/wp-content/themes/abaq/`, root)
    .replace(/(assets\/[^"'?]+)\?ver=[\d.]+/g, '$1')
    .replaceAll(`${site}/#`, `${root}#`)
    .replaceAll(`${site}/`, root)
    .replace('</footer>', `<div class="wrap static-note"><p>معاينة ثابتة لقالب WordPress. <a href="${repo}">الشيفرة وتجربة لوحة التحكم على GitHub</a></p></div></footer>`);
  if (/127\.0\.0\.1|localhost|wp-admin|nonce/.test(html)) throw new Error('A local address or form token is left in a page: ' + html.match(/.{40}(127\.0\.0\.1|localhost|wp-admin|nonce).{40}/)?.[0]);
  return html;
}

const docs = path.join(root, 'docs');
const built = [];
for (const page of [...pages, '404']) {
  const html = await get(`${site}/${page === '404' ? 'nothing-here/' : page}`);
  if (!html.includes('class="top"')) throw new Error(`Not a page of the theme: /${page}`);
  if (html.includes('wpadminbar')) throw new Error('The admin bar is showing.');
  if (page === '404') built.push(['404.html', still(html, published)]);
  else built.push([`${page}index.html`, still(html, '../'.repeat(page.split('/').length - 1))]);
}

fs.rmSync(docs, { recursive: true, force: true });
fs.cpSync(path.join(root, 'theme', 'abaq', 'assets'), path.join(docs, 'assets'), { recursive: true });
for (const [file, html] of built) {
  fs.mkdirSync(path.dirname(path.join(docs, file)), { recursive: true });
  fs.writeFileSync(path.join(docs, file), html);
}
fs.writeFileSync(path.join(docs, '.nojekyll'), '');
console.log(built.length, 'pages in docs/');
