// Sao chép các icon Lucide đang được dùng trong source vào resources/svg/lucide
// để server render inline SVG mà không cần node_modules. Chạy: npm run icons
import { readdirSync, readFileSync, writeFileSync, mkdirSync, existsSync, statSync } from 'node:fs';
import { join, extname } from 'node:path';

const root = new URL('..', import.meta.url).pathname.replace(/^\/([A-Za-z]:)/, '$1');
const sourceDir = join(root, 'node_modules/lucide-static/icons');
const targetDir = join(root, 'resources/svg/lucide');
const scanDirs = ['resources/views', 'app', 'config'].map((d) => join(root, d));

const names = new Set(['circle-help']);
const patterns = [
    /<x-icon[^>]*?\bname="([a-z0-9-]+)"/g,
    /\bicon\(\s*'([a-z0-9-]+)'/g,
    /'icon'\s*=>\s*'([a-z0-9-]+)'/g,
    /@icon\(\s*'([a-z0-9-]+)'/g,
    /\[\s*'[^']*',\s*'[a-z0-9.\-*]+',\s*'([a-z0-9-]+)'/g, // mục trong config/navigation.php
    /icon:\s*'([a-z0-9-]+)'/g,
];

function walk(dir) {
    if (!existsSync(dir)) return;
    for (const entry of readdirSync(dir)) {
        const full = join(dir, entry);
        if (statSync(full).isDirectory()) walk(full);
        else if (['.php'].includes(extname(full))) {
            const text = readFileSync(full, 'utf8');
            for (const pattern of patterns) {
                for (const match of text.matchAll(pattern)) names.add(match[1]);
            }
        }
    }
}
scanDirs.forEach(walk);

mkdirSync(targetDir, { recursive: true });
const missing = [];
let copied = 0;
for (const name of [...names].sort()) {
    const file = join(sourceDir, `${name}.svg`);
    if (!existsSync(file)) {
        missing.push(name);
        continue;
    }
    const svg = readFileSync(file, 'utf8')
        .replace(/<!--[\s\S]*?-->/g, '')
        .replace(/\s+/g, ' ')
        .trim();
    writeFileSync(join(targetDir, `${name}.svg`), svg);
    copied++;
}
console.log(`icons: ${copied} copied to resources/svg/lucide`);
if (missing.length) {
    console.warn(`icons MISSING in lucide-static (sẽ hiển thị icon dự phòng): ${missing.join(', ')}`);
    process.exitCode = 0;
}
