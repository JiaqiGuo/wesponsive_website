#!/usr/bin/env python3
"""Writes the WordPress site running on this computer to static/, which is what wesponsive.com serves.

    python3 static-export.py http://127.0.0.1:8765

It follows the links from the home page, copies the files the pages use, and replaces the last
export. Pushing static/ to master puts it live (.github/workflows/deploy.yml).
"""
import re
import shutil
import sys
import urllib.request
from pathlib import Path
from urllib.parse import unquote, urlsplit

LOCAL = sys.argv[1].rstrip('/')
LIVE = 'https://wesponsive.com'
ROOT = Path(__file__).resolve().parent
OUT = ROOT / 'static'
# Addresses the previous site gave its pages, still in search results and bookmarks.
OLD = {'index.html@p=37.html': '/contact/', 'index.html@p=39.html': '/about/', 'index.html@p=56.html': '/services/'}
# What only a running WordPress answers.
HEAD = re.compile(
    r'''<link[^>]+(?:application/rss\+xml|json\+oembed|xml\+oembed|https://api\.w\.org/|application/json|rel=["'](?:EditURI|shortlink)["'])[^>]*>\n?'''
    r'''|<meta name="generator"[^>]*>\n?''')
FILE = re.compile(r'''/wp-(?:content|includes)/[^\s"'<>()\\?#&,]+\.\w+''')


def fetch(path):
    with urllib.request.urlopen(LOCAL + path) as r:
        return r.read().decode()


pages, todo = {}, ['/']
while todo:
    path = todo.pop()
    if path in pages:
        continue
    html = HEAD.sub('', fetch(path))
    # Addresses a search engine or another site reads stay complete; the rest are relative to the site.
    html = re.sub(r'(<(?:link rel="canonical"|meta (?:property|name)="(?:og:|msapplication)[^>]*)[^>]*?)' + re.escape(LOCAL), r'\1' + LIVE, html)
    html = re.sub(r'<script type="application/ld\+json">.*?</script>',
                  lambda m: m[0].replace(LOCAL, LIVE).replace(LOCAL.replace('/', r'\/'), LIVE.replace('/', r'\/')), html, flags=re.S)
    html = html.replace(f'href="{LOCAL}"', 'href="/"').replace(LOCAL, '').replace(LOCAL.replace('/', r'\/'), '')
    pages[path] = html
    for href in re.findall(r'''<a\s[^>]*?href=["'](/[^"'?#]*)''', html):
        if not href.startswith(('//', '/wp-')):
            todo.append(href)

files = {f for html in pages.values() for f in FILE.findall(html)}
missing = [f for f in files if not (ROOT / unquote(f)[1:]).is_file()]
left = [p for p, html in pages.items() if urlsplit(LOCAL).netloc in html or 'admin-post.php' in html or 'role="search"' in html]
if missing or left:
    sys.exit(f'Nothing written. Missing files: {missing}. Pages that still need WordPress: {left}')

shutil.rmtree(OUT, ignore_errors=True)
for path, html in pages.items():
    page = OUT / path.strip('/') / 'index.html'
    page.parent.mkdir(parents=True, exist_ok=True)
    page.write_text(html)
for name, path in OLD.items():
    (OUT / name).write_text(pages[path])
for f in files:
    target = OUT / unquote(f)[1:]
    target.parent.mkdir(parents=True, exist_ok=True)
    shutil.copyfile(ROOT / unquote(f)[1:], target)
urls = ''.join(f'<url><loc>{LIVE}{p}</loc></url>\n' for p in sorted(pages))
(OUT / 'sitemap.xml').write_text(f'<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n{urls}</urlset>\n')
(OUT / 'robots.txt').write_text(f'User-agent: *\nAllow: /\n\nSitemap: {LIVE}/sitemap.xml\n')
print(f'{len(pages)} pages, {len(files)} files, {sum(f.stat().st_size for f in OUT.rglob("*") if f.is_file()) / 1e6:.1f} MB')
print('\n'.join(sorted(pages)))
