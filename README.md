# Orub Starter Theme

**English** · [Italiano](#italiano)

Classic (non-block) WordPress theme built as a base for new sites: lightweight, written for Gutenberg, with an **Options** panel in *Appearance → Customize* to set up header, footer, colors, fonts, blog, shop and performance without touching code.

- Author: Denis Burani · License: GPL v2 or later
- Requires WordPress 6.4+ and PHP 7.4+
- The interface and the documentation in `docs/` are in Italian.

> **To install, download the zip from the [Releases](https://github.com/BurOrub/StarterThemeWP/releases/latest) page (section *Assets*), not with the green *Code → Download ZIP* button.** The automatic zip puts the theme in a folder called `StarterThemeWP-main`, and the child theme looks for the parent in a folder called exactly `starter-theme`. If you already installed it that way, activate the theme and click **Correggi il nome** in the notice that appears in the admin (it renames the folder to `starter-theme` and keeps the theme and its options), or rename the folder yourself in `wp-content/themes/` (File Manager or FTP).

## What's included

| Area | Content |
|---|---|
| Options | *Customize → Options* panel: general (with optional site-wide password protection), typography (custom variable fonts with weight ranges), colors, header (5 versions, including transparent-over-hero *Essential*), footer (6 styles, each zone composed from a dropdown of components), buttons, announcement bar, custom code, blog, shop, performance, modules |
| Blocks | Gutenberg blocks of the Orub Blocks plugin (heroes including a full-height slideshow with slow zoom, slider, a list of large names that changes the background on hover, a property map with filters, side-by-side sections, reviews, team, map, blog, products...) |
| Legal & cookies | Ready-to-complete Privacy and Cookie policy pages (Italian, GDPR), one-click CookieYes setup (site colors, categories, Google Analytics / Clarity cookies with script blocking), privacy policy opening in a popup from forms, Contact Form 7 forms ready for Flamingo |
| Anti-spam | Automatic honeypot on every Contact Form 7 form. With the two Cloudflare Turnstile keys entered once in *Options → General → Anti-spam* (copied automatically to Contact Form 7) the widget sits right before the submit button; two checkboxes there also protect the WordPress login page (login, register, lost password) and orders (off by default; tested with the block checkout and WooPayments, so place a test order with each payment method after enabling it) |
| Modules | **Portfolio** and **Real estate** ("Immobili", with a filterable property map based on free OpenStreetMap data): switched on from *Options → Moduli*; when off they are not loaded |
| Shop | WooCommerce templates, wishlist and shared filters |
| Performance | AVIF/WebP images, local fonts, compiled CSS and JS, optional CSS/JS merging and HTML minification |
| Updates | Standard WordPress update notice, fed by the releases of this repository |

## System plugins

The theme works with the plugins below. After activating the theme, *Appearance → Installa plugin* downloads and activates them all in one go.

| Plugin | Role |
|---|---|
| **Orub Blocks** | Required: the theme's blocks and the Portfolio / Property fields (free, no license) |
| **Contact Form 7** | Required (forms) |
| Flamingo, Yoast SEO, CookieYes, LiteSpeed Cache, WooCommerce | Recommended |
| [Orub Live](https://github.com/BurOrub/StarterLiveWP) | Edit texts, images and links straight from the frontend |
| [Orub Security](https://github.com/BurOrub/StarterSecurityWP) | Basic hardening (headers, login, XML-RPC, API rate limits) |
| [Orub Lingue](https://github.com/BurOrub/StarterLingueWP) | Multilingual sites: one content, one translation per language, CSV export/import for translators |

## Installation

1. From the latest [release](https://github.com/BurOrub/StarterThemeWP/releases/latest) download:
   - `starter-pacchetto-completo.zip`: theme + child theme. WordPress's *Upload Theme* accepts only one theme per zip, so this one is unzipped into `wp-content/themes/` (File Manager or FTP);
   - or, to upload from WordPress, `starter-theme.zip` and [`starter-theme-child.zip`](https://github.com/BurOrub/StarterChildWP/releases/latest) separately, with *Appearance → Themes → Add New → Upload Theme*.
2. In *Appearance → Themes* **activate the child theme** (the parent stays installed).
3. Go to *Appearance → Installa plugin* and install Orub Blocks.
4. Configure the site in *Appearance → Customize → Options*.

Do not use the *Code → Download ZIP* button: GitHub's automatic zip has no compiled CSS/JS (the theme would still work, only slower) and the folder has a different name.

## Child theme

Working in a **child theme** ([StarterChildWP](https://github.com/BurOrub/StarterChildWP)) is recommended for every site, so parent updates never touch your customizations. With the child active, *Customize → Options* works as before: on first activation the child copies the parent's options, then you edit them from there. Your CSS goes in the child's `style.css`, which loads after all the parent's styles; templates are replaced by copying the file with the same path.
## Updates

The theme reads the latest release of this repository (`inc/updater.php`): when its version is higher than the installed one, WordPress shows the usual notice in *Dashboard → Updates*. Only the parent is updated; the child is left as it is. On local development copies (a folder containing `.git` on a `.local`, `.test` or `localhost` site) the notice is not shown, so your repository folder is never replaced; a live site installed with `git clone` is updated normally. *Tools → Site Health* has an "Aggiornamenti del tema da GitHub" check that shows the version found on GitHub and, if the notice does not appear, why. The three Starter plugins (Blocks, Live, Security) update the same way from their own repositories.

## Development

```
npm install
npm run build     # compiles CSS/dist and JS/dist
npm run smoke     # basic checks
```

Without `CSS/dist` and `JS/dist` the theme uses the source files (`CSS/*.css`, `JS/scripts.js`), so changes show up immediately.

### Publishing a version

1. Raise `Version:` in `style.css` (and `STARTER_THEME_VERSION` in `functions.php`).
2. Commit and create the tag with the same number: `git tag v1.2.3`.
3. `git push origin main v1.2.3`.

The workflow in `.github/workflows/release.yml` checks that tag and `Version:` match, compiles CSS and JS, builds `starter-theme.zip` (folder `starter-theme/`, without development tools) and attaches it to the release, together with `starter-pacchetto-completo.zip` (theme + latest child theme).

## Multilingual shops (WPML + WooCommerce)

After translating a variable product (for example "with / without chain") the translation does **not** inherit the pre-selected option. Without it the *Add to cart* button stays blocked ("Please select some product option…") until the visitor picks a value. Copy `_default_attributes` from the original product to every translation (the value must be the translated one), and check that stock (`_stock`, `_manage_stock`, `_stock_status`) is the same: WooCommerce Multilingual then keeps stock in sync between languages.

On translated pages the theme (`inc/wpml.php`) shows the alt text, title and caption of the image's WPML copy in the current language, even where the page points to the original image. Alt texts written by hand inside a page are left as they are.

## Documentation

In the [`docs/`](docs) folder (Italian):

- [`GUIDA-TEMA.md`](docs/GUIDA-TEMA.md): how to use the theme, option by option
- [`THEME-GUIDE.md`](docs/THEME-GUIDE.md): the same guide in English
- [`documentation.pdf`](docs/documentation.pdf): feature guide, also included in the theme zip
---

## Italiano

Tema WordPress classico (non a blocchi) pensato come base per nuovi siti: leggero, scritto per Gutenberg, con un pannello **Opzioni** in *Aspetto → Personalizza* che permette di configurare header, footer, colori, font, blog, shop e prestazioni senza toccare il codice.

- Autore: Denis Burani · Licenza: GPL v2 o successiva
- Richiede WordPress 6.4+ e PHP 7.4+

> **Per installare scarica lo zip dalla pagina [Releases](https://github.com/BurOrub/StarterThemeWP/releases/latest) (sezione *Assets*), non con il pulsante verde *Code → Download ZIP*.** Lo zip automatico mette il tema in una cartella chiamata `StarterThemeWP-main`, e il tema figlio cerca il padre in una cartella che si chiama esattamente `starter-theme`. Se l'hai già installato così: attiva il tema e premi **Correggi il nome** nell'avviso che compare in amministrazione (rinomina la cartella in `starter-theme` e mantiene tema e opzioni), oppure rinomina tu la cartella in `wp-content/themes/` (File Manager o FTP).

### Cosa include

| Area | Contenuto |
|---|---|
| Opzioni | Pannello *Personalizza → Opzioni*: generale (con protezione del sito con password), tipografia (font variabili caricati da te, con intervalli di peso), colori, header (5 versioni, tra cui *Essential*, trasparente sopra la hero), footer (6 stili, ogni zona si compone da un menu a tendina di componenti), pulsanti, barra annunci, codici e script, blog, shop, prestazioni, moduli |
| Blocchi | Blocchi Gutenberg del plugin Orub Blocks (hero, anche con slideshow a tutta altezza e zoom lento, slider, elenco di nomi grandi che cambia lo sfondo al passaggio, mappa degli immobili con filtri, sezioni affiancate, recensioni, team, mappa, blog, prodotti...) |
| Pagine legali e cookie | Pagine Privacy e Cookie policy complete da completare (GDPR), CookieYes adattato al sito con un clic (colori, categorie, cookie di Google Analytics e Clarity con blocco degli script), informativa privacy in una finestra dai moduli, moduli Contact Form 7 pronti per Flamingo |
| Antispam | Honeypot automatico in tutti i moduli Contact Form 7. Con le due chiavi Cloudflare Turnstile inserite una volta sola in *Opzioni → Generale → Antispam* (si copiano da sole in Contact Form 7) il riquadro sta subito prima del pulsante di invio; due caselle lì proteggono anche la pagina di accesso di WordPress (accesso, registrazione, password dimenticata) e gli ordini (spento di partenza; provato con cassa a blocchi e WooPayments, quindi dopo l'attivazione va fatto un ordine di prova con ogni metodo di pagamento) |
| Moduli | **Portfolio** e **Immobili** (con la mappa degli immobili, su dati gratuiti OpenStreetMap): si accendono da *Opzioni → Moduli*; da spenti non vengono caricati |
| Shop | Template WooCommerce, preferiti e filtri unificati |
| Prestazioni | Immagini AVIF/WebP, font in locale, CSS e JS compilati, unione di CSS/JS e HTML compresso (facoltativi) |
| Aggiornamenti | Notifica di WordPress dalle release di questo repository |

### Plugin del sistema

Il tema funziona con questi plugin. Dopo l'attivazione, *Aspetto → Installa plugin* li scarica e attiva in un colpo solo.

| Plugin | Ruolo |
|---|---|
| **Orub Blocks** | Obbligatorio: i blocchi del tema e i campi di Portfolio e Immobili (gratuito, senza licenze) |
| **Contact Form 7** | Obbligatorio (moduli) |
| Flamingo, Yoast SEO, CookieYes, LiteSpeed Cache, WooCommerce | Consigliati |
| [Orub Live](https://github.com/BurOrub/StarterLiveWP) | Modifica di testi, immagini e link direttamente dal frontend |
| [Orub Security](https://github.com/BurOrub/StarterSecurityWP) | Protezioni di base (header, login, XML-RPC, limiti alle API) |
| [Orub Lingue](https://github.com/BurOrub/StarterLingueWP) | Siti in più lingue: un solo contenuto, una traduzione per lingua, esporta/importa in CSV per chi traduce |

### Installazione

1. Dall'ultima [release](https://github.com/BurOrub/StarterThemeWP/releases/latest) scarica:
   - `starter-pacchetto-completo.zip`: tema + tema figlio. WordPress da *Carica tema* accetta un solo tema per zip, quindi questo si decomprime in `wp-content/themes/` (File Manager o FTP);
   - oppure, per caricare da WordPress, `starter-theme.zip` e [`starter-theme-child.zip`](https://github.com/BurOrub/StarterChildWP/releases/latest) separati, con *Aspetto → Temi → Aggiungi → Carica tema*.
2. In *Aspetto → Temi* **attiva il tema figlio** (il padre resta installato).
3. Vai in *Aspetto → Installa plugin* e installa Orub Blocks.
4. Configura il sito da *Aspetto → Personalizza → Opzioni*.

Non usare il pulsante *Code → Download ZIP*: lo zip automatico di GitHub non contiene CSS e JS compilati (il tema funzionerebbe, ma più lento) e ha la cartella con un altro nome.

### Tema figlio

Per ogni sito si consiglia di lavorare in un **tema figlio** ([StarterChildWP](https://github.com/BurOrub/StarterChildWP)), così gli aggiornamenti del padre non toccano le personalizzazioni. Con il figlio attivo le opzioni di *Personalizza → Opzioni* funzionano come prima: alla prima attivazione il figlio copia quelle del padre, poi si modificano da lì. Il tuo CSS va in `style.css` del figlio, che si carica dopo tutti quelli del padre; i template si sostituiscono copiando il file con lo stesso percorso.
### Aggiornamenti

Il tema legge l'ultima release di questo repository (`inc/updater.php`): se la versione è più alta di quella installata, WordPress mostra la notifica normale in *Bacheca → Aggiornamenti*. Si aggiorna sempre il padre; il figlio resta com'è. Sulle copie di sviluppo in locale (cartella con `.git` su un sito `.local`, `.test` o `localhost`) la notifica non compare, per non sostituire la cartella del repository; un sito online installato con `git clone` si aggiorna normalmente. In *Strumenti → Salute del sito* c'è il controllo "Aggiornamenti del tema da GitHub": mostra la versione trovata su GitHub e, se la notifica non compare, il perché. I tre plugin Starter (Blocks, Live, Security) si aggiornano allo stesso modo dai loro repository.

### Sviluppo

```
npm install
npm run build     # compila CSS/dist e JS/dist
npm run smoke     # controlli di base
```

Senza `CSS/dist` e `JS/dist` il tema usa i file sorgente (`CSS/*.css`, `JS/scripts.js`): le modifiche si vedono subito.

#### Pubblicare una versione

1. Alza `Version:` in `style.css` (e `STARTER_THEME_VERSION` in `functions.php`).
2. Fai il commit e crea il tag con lo stesso numero: `git tag v1.2.3`.
3. `git push origin main v1.2.3`.

L'automazione in `.github/workflows/release.yml` controlla che tag e `Version:` coincidano, compila CSS e JS, crea `starter-theme.zip` (cartella `starter-theme/`, senza strumenti di sviluppo) e lo allega alla release, insieme a `starter-pacchetto-completo.zip` (tema + ultimo tema figlio).

### Negozi multilingua (WPML + WooCommerce)

Dopo aver tradotto un prodotto variabile (per esempio "con / senza catenina") la traduzione **non** eredita l'opzione preselezionata. Senza, il pulsante *Aggiungi al carrello* resta bloccato ("Seleziona le opzioni…") finché il visitatore non sceglie un valore. Copia `_default_attributes` dal prodotto originale a ogni traduzione (con il valore tradotto) e controlla che lo stock (`_stock`, `_manage_stock`, `_stock_status`) sia uguale: poi WooCommerce Multilingual lo mantiene sincronizzato tra le lingue.

### Documentazione

Nella cartella [`docs/`](docs):

- [`GUIDA-TEMA.md`](docs/GUIDA-TEMA.md): come usare il tema, voce per voce
- [`THEME-GUIDE.md`](docs/THEME-GUIDE.md): la stessa guida in inglese
- [`documentation.pdf`](docs/documentation.pdf): guida alle funzioni, compresa anche nello zip del tema