// Runs a local WordPress (via WordPress Playground — no Docker/PHP needed) at
// http://127.0.0.1:8080. WordPress files and its SQLite database persist in
// wordpress/site/. The first run downloads WordPress and seeds the content.
import { spawn } from 'node:child_process'
import { existsSync, mkdirSync } from 'node:fs'
import { resolve } from 'node:path'

const root = resolve(import.meta.dirname, '..')
const site = resolve(root, 'wordpress/site')
const port = process.env.WP_PORT || '8080'
mkdirSync(site, { recursive: true })

const installed = existsSync(resolve(site, 'wp-load.php'))
const args = [
  'server',
  `--port=${port}`,
  `--site-url=http://127.0.0.1:${port}`,
  '--mount-dir-before-install', site, '/wordpress',
  `--wordpress-install-mode=${installed ? 'install-from-existing-files-if-needed' : 'download-and-install'}`,
  '--mount-dir', resolve(root, 'wordpress/plugins/peacetree-headless'), '/wordpress/wp-content/plugins/peacetree-headless',
  '--mount-dir', resolve(root, 'wordpress/seed'), '/seed',
  `--blueprint=${resolve(root, 'wordpress/blueprint.json')}`,
  ...process.argv.slice(2),
]

console.log(installed ? 'Starting WordPress…' : 'First run: downloading and installing WordPress…')
const child = spawn('wp-playground-cli', args, { stdio: 'inherit', shell: false, cwd: root })
child.on('exit', (code) => process.exit(code ?? 0))
