"""Print a compact outline of a design page body: tag.class and text, skipping the switcher, spec bar, header and footer."""
import sys, re, html
from html.parser import HTMLParser

SKIP = {'sw', 'spec', 'hd', 'ft', 'mob'}
VOID = {'img', 'br', 'input', 'meta', 'link', 'hr', 'source'}

class P(HTMLParser):
    def __init__(self):
        super().__init__(); self.d = 0; self.skip = 0; self.out = []; self.instyle = False
    def handle_starttag(self, t, a):
        a = dict(a)
        if t in ('style', 'script', 'helmet'): self.instyle = True; return
        cls = a.get('class', '') or ''
        if self.skip or (set(cls.split()) & SKIP) or t in ('header', 'footer'):
            if t not in VOID: self.skip += 1
            return
        extra = ''
        for k in ('href', 'src', 'alt', 'style', 'type', 'placeholder', 'aria-label'):
            if a.get(k): extra += f' {k}="{a[k][:60]}"'
        self.out.append('  ' * self.d + f'<{t}{"." + ".".join(cls.split()) if cls else ""}{extra}>')
        if t not in VOID: self.d += 1
    def handle_endtag(self, t):
        if t in ('style', 'script', 'helmet'): self.instyle = False; return
        if self.skip:
            if t not in VOID: self.skip -= 1
            return
        if t not in VOID: self.d -= 1
    def handle_data(self, x):
        if self.instyle or self.skip: return
        x = re.sub(r'\s+', ' ', x).strip()
        if x: self.out.append('  ' * self.d + '"' + x + '"')

p = P(); s = open(sys.argv[1]).read()
p.feed(s); print('\n'.join(p.out))
