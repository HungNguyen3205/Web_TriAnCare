"""Công cụ dev: chèn method vào cuối class PHP. Dùng: python -I append-methods.py <file.php> <snippet.txt>"""
import sys

path, snippet = sys.argv[1], sys.argv[2]
source = open(path, encoding='utf-8').read().rstrip()
addition = open(snippet, encoding='utf-8').read().rstrip('\n')
marker = addition.strip().splitlines()[0].strip()
if marker in source:
    print('skip (already present):', path)
    sys.exit(0)
assert source.endswith('}'), path
open(path, 'w', encoding='utf-8', newline='\n').write(source[:-1].rstrip() + '\n\n' + addition + '\n}\n')
print('patched', path)
