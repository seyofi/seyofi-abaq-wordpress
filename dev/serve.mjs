// Local WordPress for the theme (PHP in WebAssembly). The site is rebuilt on every start.
// Uses the Playground CLI already installed for the منسوب theme (../mansoob-wp), so nothing new is downloaded.
import { spawn } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import path from 'node:path';
import fs from 'node:fs';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const at = (...parts) => path.join(root, ...parts);
const port = process.env.PORT || '4341';
const cli = [at('node_modules', '@wp-playground', 'cli', 'wp-playground.js'), path.resolve(root, '..', 'mansoob-wp', 'node_modules', '@wp-playground', 'cli', 'wp-playground.js')].find((p) => fs.existsSync(p));
if (!cli) throw new Error('Playground CLI not found: run npm install here, or keep the mansoob-wp folder beside this one.');

const args = [
  cli, 'server',
  '--port', port, '--wp', '7.1.5', '--php', '8.3', '--login',
  '--mount-dir', at('theme', 'abaq'), '/wordpress/wp-content/themes/abaq',
  '--mount-dir', at('plugin', 'abaq-core'), '/wordpress/wp-content/plugins/abaq-core',
  '--mount-dir', at('dev'), '/abaq-dev',
  '--blueprint', at('dev', 'blueprint.json'),
];
spawn(process.execPath, args, { stdio: 'inherit', cwd: root }).on('exit', (code) => process.exit(code ?? 0));
