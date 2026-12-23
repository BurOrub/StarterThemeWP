#!/usr/bin/env python3
"""Traduzioni di Orub Starter Theme e dei plugin Orub (uso: python3 tools/i18n/build.py [--missing]).

Per ogni pacchetto raccoglie i testi da tradurre (PHP con il suo dominio, JSON dei blocchi, JSX dell'editor), scrive
languages/<dominio>.pot e languages/...en_US.po con le traduzioni inglesi, poi compila il .mo con msgfmt.
Le traduzioni stanno in tools/i18n/en/<dominio>.json (testo italiano -> inglese; con contesto: "contesto\\u0004testo";
plurale: [singolare, plurale]). Quelle già presenti nel vecchio en_US.po si tengono.
Con --missing scrive in tools/i18n/missing/<dominio>.json i testi ancora senza inglese.
"""
import glob
import json
import os
import re
import subprocess
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
THEME = os.path.abspath(os.path.join(HERE, '..', '..'))
WPC = os.path.abspath(os.path.join(THEME, '..', '..'))
PHP = sorted(glob.glob(os.path.expanduser('~/Library/Application Support/Local/lightning-services/php-*/bin/darwin*/bin/php')))
PHP = PHP[-1] if PHP else 'php'

PACKAGES = [
    # dominio, cartella, nome del file inglese (tema: en_US.po; plugin: dominio-en_US.po)
    ('slug-theme', THEME, 'en_US'),
    ('starter-blocks', os.path.join(WPC, 'plugins', 'starter-blocks'), 'starter-blocks-en_US'),
    ('starter-lingue', os.path.join(WPC, 'plugins', 'starter-lingue'), 'starter-lingue-en_US'),
    ('starter-live', os.path.join(WPC, 'plugins', 'starter-live'), 'starter-live-en_US'),
    ('starter-security', os.path.join(WPC, 'plugins', 'starter-security'), 'starter-security-en_US'),
]
BLOCKS = os.path.join(WPC, 'plugins', 'starter-blocks')
TEXT_KEYS = ('label', 'title', 'description', 'instructions', 'placeholder', 'button_label', 'message', 'prepend', 'append')


def add(entries, text, ref, ctx=None, plural=None):
    if not isinstance(text, str) or not text.strip():
        return
    key = (ctx or '', text)
    item = entries.setdefault(key, {'plural': plural, 'refs': []})
    if plural and not item['plural']:
        item['plural'] = plural
    if ref and len(item['refs']) < 3:
        item['refs'].append(ref)


def from_php(entries, domain, root):
    out = subprocess.run([PHP, os.path.join(HERE, 'extract-php.php'), root, domain], capture_output=True, text=True, check=True).stdout
    for line in filter(None, out.split('\n')):
        e = json.loads(line)
        add(entries, e['id'], e['ref'], e.get('ctx'), e.get('plural'))


def walk_json(entries, data, ref, kind=''):
    """Stesse regole di starter_blocks_i18n() (plugins/starter-blocks/inc/i18n.php)."""
    if isinstance(data, list):
        for v in data:
            walk_json(entries, v, ref, kind)
        return
    if not isinstance(data, dict):
        return
    kind = data.get('type') if isinstance(data.get('type'), str) else kind
    for k, v in data.items():
        if isinstance(v, str) and k in TEXT_KEYS:
            add(entries, v, ref)
        elif k == 'default_value' and isinstance(v, str) and kind in ('text', 'textarea', 'wysiwyg'):
            add(entries, v, ref)
        elif k in ('choices', 'keywords') and isinstance(v, (dict, list)):
            for t in (v.values() if isinstance(v, dict) else v):
                add(entries, t, ref)
        elif isinstance(v, (dict, list)) and k != 'conditional_logic':
            walk_json(entries, v, ref, kind)


def from_blocks_json(entries):
    files = glob.glob(os.path.join(BLOCKS, 'blocks', '*', 'block.json')) + glob.glob(os.path.join(BLOCKS, 'blocks', '*', 'fields.json'))
    files += glob.glob(os.path.join(BLOCKS, 'meta', '*.json')) + glob.glob(os.path.join(BLOCKS, 'templates', '*.json')) + [os.path.join(BLOCKS, 'block.json')]
    for f in sorted(files):
        walk_json(entries, json.load(open(f, encoding='utf-8')), os.path.relpath(f, BLOCKS))


def from_jsx(entries):
    for f in sorted(glob.glob(os.path.join(BLOCKS, 'src', '*.jsx'))):
        for n, line in enumerate(open(f, encoding='utf-8'), 1):
            for m in re.finditer(r"__\( '((?:[^'\\]|\\.)*)' \)", line):
                add(entries, m.group(1).replace("\\'", "'").replace('\\\\', '\\'), os.path.relpath(f, BLOCKS) + ':' + str(n))


def theme_dynamic(entries):
    """Testi del tema tradotti al volo (translate( $valore )): scelte della scheda immobile e voci dei moduli."""
    def choices(data):
        if isinstance(data, list):
            for v in data:
                choices(v)
        elif isinstance(data, dict):
            if data.get('type') in ('select', 'checkbox', 'radio') and isinstance(data.get('choices'), dict):
                for t in data['choices'].values():
                    add(entries, t, 'meta/immobile.json')
            for v in data.values():
                if isinstance(v, (dict, list)):
                    choices(v)
    choices(json.load(open(os.path.join(BLOCKS, 'meta', 'immobile.json'), encoding='utf-8')))
    src = open(os.path.join(THEME, 'inc', 'modules.php'), encoding='utf-8').read()
    for m in re.finditer(r"'(?:label|description|title)'\s*=>\s*'((?:[^'\\]|\\.)*)'", src):
        add(entries, m.group(1).replace("\\'", "'"), 'inc/modules.php')
    # Termini iniziali degli immobili (starter_imm_term li crea con il nome tradotto).
    src = open(os.path.join(THEME, 'inc', 'modules', 'immobili', 'immobili-taxonomies.php'), encoding='utf-8').read()
    body = src[src.index('function starter_imm_immobile_initial_terms'):]
    body = body[:body.index('\n}')]
    for group in re.findall(r"array\(([^()]*)\)", body):
        for name in re.findall(r"'([^']*)'", group):
            add(entries, name, 'inc/modules/immobili/immobili-taxonomies.php')
    # Immobile di esempio: titolo e testi liberi (stesso elenco di starter_imm_demo_text()).
    sample = json.load(open(os.path.join(THEME, 'inc', 'modules', 'immobili', 'sample', 'immobile.json'), encoding='utf-8'))
    add(entries, sample['title'], 'sample/immobile.json')
    text = re.compile(r'^(titolo_pagina|apertura|nota_\w+|piano|epi|titolo_descrizione|descrizione|titolo_zona|testo_zona|etichette_\d+_etichette_testo|punti_di_forza_\d+_punti_di_forza_(titolo|testo)|blocchi_piano_\d+_blocchi_piano_(occhiello|titolo|testo)|punti_interesse_\d+_punti_interesse_(nome|distanza)|altri_dati_\d+_altri_dati_(etichetta|valore))$')
    for k, v in sample['meta'].items():
        if isinstance(v, str) and text.match(k) and re.search(r'[A-Za-zÀ-ú]', v):
            add(entries, v, 'sample/immobile.json')


def po_quote(s):
    s = s.replace('\\', '\\\\').replace('"', '\\"').replace('\t', '\\t')
    if '\n' in s:
        parts = s.split('\n')
        lines = [p + '\\n' for p in parts[:-1]] + ([parts[-1]] if parts[-1] else [])
        return '""\n' + '\n'.join('"%s"' % p for p in lines)
    return '"%s"' % s


def po_read(path):
    """Legge un .po: {(contesto, testo): traduzione o [singolare, plurale]}."""
    if not os.path.exists(path):
        return {}
    out, cur, field = {}, {}, None

    def unq(s):
        return re.sub(r'\\(.)', lambda m: {'n': '\n', 't': '\t'}.get(m.group(1), m.group(1)), s)

    def flush():
        if cur.get('msgid'):
            val = [cur.get('msgstr[0]', ''), cur.get('msgstr[1]', '')] if 'msgid_plural' in cur else cur.get('msgstr', '')
            if (isinstance(val, list) and val[0]) or (isinstance(val, str) and val):
                out[(cur.get('msgctxt', ''), cur['msgid'])] = val

    for raw in open(path, encoding='utf-8'):
        line = raw.strip()
        if not line or line.startswith('#'):
            if not line and cur:
                flush()
                cur, field = {}, None
            continue
        m = re.match(r'^(msgctxt|msgid_plural|msgid|msgstr(?:\[\d\])?)\s+"(.*)"$', line)
        if m:
            if m.group(1) in ('msgctxt', 'msgid') and 'msgstr' in ''.join(cur.keys()):
                flush()
                cur = {}
            field = m.group(1)
            cur[field] = unq(m.group(2))
        elif line.startswith('"') and field:
            cur[field] += unq(line[1:-1])
    flush()
    return out


def header(domain, lang):
    h = 'Project-Id-Version: %s\nMIME-Version: 1.0\nContent-Type: text/plain; charset=UTF-8\nContent-Transfer-Encoding: 8bit\n' % domain
    if lang:
        h += 'Language: %s\nPlural-Forms: nplurals=2; plural=(n != 1);\n' % lang
    h += 'X-Domain: %s\n' % domain
    return 'msgid ""\nmsgstr %s\n' % po_quote(h)


def write(path, domain, entries, trans, lang):
    chunks = [header(domain, lang)]
    for (ctx, text), item in sorted(entries.items(), key=lambda kv: (kv[1]['refs'][0] if kv[1]['refs'] else '', kv[0])):
        tr = trans.get((ctx, text), '') if lang else ''
        c = ''.join('#: %s\n' % r for r in item['refs'])
        if ctx:
            c += 'msgctxt %s\n' % po_quote(ctx)
        c += 'msgid %s\n' % po_quote(text)
        if item['plural']:
            tr = tr if isinstance(tr, list) else [tr, tr]
            c += 'msgid_plural %s\nmsgstr[0] %s\nmsgstr[1] %s\n' % (po_quote(item['plural']), po_quote(tr[0]), po_quote(tr[1]))
        else:
            c += 'msgstr %s\n' % po_quote(tr if isinstance(tr, str) else tr[0])
        chunks.append(c)
    open(path, 'w', encoding='utf-8').write('\n'.join(chunks))


def main():
    missing_mode = '--missing' in sys.argv
    for domain, root, en_name in PACKAGES:
        entries = {}
        from_php(entries, domain, root)
        if domain == 'starter-blocks':
            from_blocks_json(entries)
            from_jsx(entries)
        if domain == 'slug-theme':
            theme_dynamic(entries)
            for _, other, _ in PACKAGES[1:]:  # i render dei blocchi e Orub Lingue usano anche il dominio del tema
                from_php(entries, domain, other)
            css = open(os.path.join(THEME, 'style.css'), encoding='utf-8').read()
            for m in re.finditer(r'^(?:Theme Name|Description):\s*(.+)$', css, re.M):
                add(entries, m.group(1).strip(), 'style.css')

        lang_dir = os.path.join(root, 'languages')
        os.makedirs(lang_dir, exist_ok=True)
        po_path = os.path.join(lang_dir, en_name + '.po')
        trans = po_read(po_path)
        mine = os.path.join(HERE, 'en', domain + '.json')
        if os.path.exists(mine):
            for k, v in json.load(open(mine, encoding='utf-8')).items():
                ctx, _, text = k.rpartition('\u0004')
                if v:
                    trans[(ctx, text)] = v

        write(os.path.join(lang_dir, domain + '.pot'), domain, entries, {}, None)
        write(po_path, domain, entries, trans, 'en_US')
        subprocess.run(['msgfmt', '-o', po_path[:-3] + '.mo', po_path], check=True)

        missing = {('%s\u0004%s' % (c, t) if c else t): ([item['plural'], ''] if item['plural'] else '') for (c, t), item in entries.items() if not trans.get((c, t))}
        print('%-17s %4d testi, %4d senza inglese' % (domain, len(entries), len(missing)))
        if missing_mode:
            os.makedirs(os.path.join(HERE, 'missing'), exist_ok=True)
            json.dump(missing, open(os.path.join(HERE, 'missing', domain + '.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)


if __name__ == '__main__':
    main()
