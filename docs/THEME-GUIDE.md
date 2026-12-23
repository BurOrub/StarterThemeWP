# Orub Starter Theme · Documentation

*Theme version 1.0.27 · updated 23 December 2026.* This is the English translation of [`GUIDA-TEMA.md`](GUIDA-TEMA.md) (Italian), which is generated from the same sources as `documentation.pdf`. The two guides go hand in hand.

> **Note on language.** The labels of the theme's own panels (**Options**, its sections and fields) are currently shown **in Italian** inside WordPress, whatever language the site uses. In this guide each label is given in English, and the on-screen Italian label is listed once in the glossary below. WordPress' own menus (Appearance, Tools, Settings…) follow the language of your admin.

| English (this guide) | On screen (Italian) |
|---|---|
| Options | Opzioni |
| General | Generale |
| Header | Header |
| Footer | Footer |
| Typography | Tipografia |
| Text style | Stile testi |
| Colors | Colori |
| Buttons | Pulsanti |
| Announcement bar | Barra annunci |
| Blog | Blog |
| Shop | Shop |
| Performance | Prestazioni |
| Portfolio | Portfolio |
| Real estate | Immobili |
| Modules (CPT) | Moduli (CPT) |
| Site identity | Identità del sito |
| Demo content | Contenuti di prova |
| Optimize images | Ottimizza immagini |
| Edit content (Orub Live button) | Modifica contenuti |
| Header version / Footer version | Versione header / Versione footer |
| Footer content | Contenuto del footer |
| Button style | Stile del pulsante |


# Welcome

## What is Orub Starter Theme

**Orub Starter Theme** is a WordPress theme designed as a **starting point for building new sites** without starting from scratch every time. It is a "classic" (non-block) theme, light and fast, that combines two things:

- **an Options panel** inside *Customize*, to decide header, footer, colors, fonts, buttons, blog, shop and performance without touching code;
- **a collection of ready-made blocks** (hero, slider, side-by-side sections, reviews, team, map, lists…) to build pages in the WordPress editor, with no page builder.

It also comes with two **optional modules**, Portfolio and Real estate, which you turn on only when needed, and it works together with two plugins from the same system: one to **edit content directly on the site** and one for **basic security**. For multilingual sites there is a third plugin, to install only when needed.

## What it is for

Orub Starter Theme suits:

- **brochure sites** for companies, studios and professionals;
- **portfolios** for creatives, agencies and photographers;
- **real estate sites**, with listings, filters and PDF sheets;
- **blogs** with a well-kept list, archives and search;
- **WooCommerce shops** with filters, wishlist and an invoice-ready checkout.

It is meant for people who build **many sites on the same base**: you set everything up once, and every new site starts out tidy. Updates arrive on their own, and each site's customizations stay safe in a child theme.

## How the system is made

The system is made of these pieces, each with its own repository on GitHub:

| Piece | What it does |
|---|---|
| **Orub Starter Theme** (parent theme) | The theme itself: options, blocks, modules. Updates itself. |
| **Orub Child Theme** (child theme) | The theme you activate on the site. Holds that site's customizations. |
| **Orub Live** (plugin) | Edit texts, images and links directly on the site. |
| **Orub Security** (plugin) | Basic protections: security headers, login, XML-RPC, API limits. |
| **Orub Lingue** (plugin, optional) | The site in more than one language. Only needed if you translate. |

There is also an optional **skill for Claude** that explains to the assistant how the theme is built, useful for anyone developing with its help.

## How to use this guide

The guide is written for people who know WordPress at a **basic or intermediate** level: no code, just "where do I click to change this". It is split into five chapters, to read in order the first time and to consult freely afterwards.

| Chapter | What you will find |
|---|---|
| **1 · Installation and first steps** | Downloading and installing theme, child theme and plugins; first steps on a new site; updates; the skill. |
| **2 · The Options** | The heart of the theme: every section of the Options panel, one by one. |
| **3 · The modules (CPT)** | Portfolio, Real estate and list filters: how to turn them on and how to use them. |
| **4 · The custom blocks** | The blocks available in the editor, what they are for and how to set them up. The complete list with the field names is in `BLOCCHI.md` on GitHub (Orub Blocks repository). |
| **5 · The multilingual site** | The Orub Lingue plugin: turning languages on, translating, export and import. |

**How to read paths.** Directions on where to click are written like this: **Appearance → Customize → Options → General**. Read it as: in the WordPress menu on the left *Appearance*, then *Customize*, then the *Options* panel and the *General* section.

**The colored boxes** flag the things not to miss:

> **Note.** Useful information to know.

> **Tip.** A more convenient or safer way to do something.

> **Warning.** Something that can change the site in a way that is hard to undo, or a trap already met.

**Content and options** do not travel with the theme files: they live in each site's database. When you put a site built locally online, they must be aligned too.

# 1 · Installation and first steps

*From download to the first working site: theme, child theme, plugins, first steps and updates.*

## What you need

- **WordPress 6.4 or later** and **PHP 7.4 or later** (better a recent PHP 8). The theme has been tested with **WordPress 7.2**, **WooCommerce 11.4** and PHP 8.5.
- An **empty WordPress site** to work on: local (for example with Local) or on a host. The theme is also designed for LiteSpeed hosting such as Hostinger.
- No paid license: the blocks and fields are in the **Orub Blocks** plugin, included in the system.
- About twenty minutes.

## 1.1 Downloading the system

Everything is downloaded from the **Releases** pages of the repositories on GitHub. Always take the **latest release**.

| What | Where | File to download |
|---|---|---|
| Theme + child theme | github.com/BurOrub/StarterThemeWP/releases/latest | `starter-pacchetto-completo.zip`, or `starter-theme.zip` |
| Child theme alone | github.com/BurOrub/StarterChildWP/releases/latest | `starter-theme-child.zip` |
| Orub Blocks | github.com/BurOrub/StarterBlocksWP/releases/latest | `starter-blocks.zip` (usually not needed: the theme installs it) |
| Orub Live | github.com/BurOrub/StarterLiveWP/releases/latest | `starter-live.zip` (usually not needed: the theme installs it) |
| Orub Security | github.com/BurOrub/StarterSecurityWP/releases/latest | `starter-security.zip` (same) |
| Orub Lingue | github.com/BurOrub/StarterLingueWP/releases/latest | `starter-lingue.zip` (multilingual sites only; the theme installs it) |
| Skill for Claude | github.com/BurOrub/StarterSkillWP/releases/latest | `starter-theme-skill.zip` |

> **Warning.** Do not use GitHub's green *Code → Download ZIP* button. That zip does not contain the compiled CSS and JavaScript (the theme would work, but slower) and the folder has a different name from the right one.

> **Note.** If you already did it (the folder is called, for example, `StarterThemeWP-main`), the theme notices: an admin notice appears with a **Fix the name** button (*Correggi il nome* on screen), which renames the folder to `starter-theme` and keeps the theme active with the options already saved. If WordPress cannot rename it, rename it by hand with the File Manager or FTP.

## 1.2 Installing theme and child theme

You activate the **child theme** on the site; the parent stays installed next to it and does the work. There are two ways to install them.

### Way A · Two zips from WordPress

1. **Appearance → Themes → Add → Upload theme**: upload `starter-theme.zip`. **Do not activate it.**
2. Again **Appearance → Themes → Add → Upload theme**: upload `starter-theme-child.zip`.
3. Activate **Orub Child Theme**.

### Way B · Complete package

1. Unzip `starter-pacchetto-completo.zip`: inside there are two folders, `starter-theme` and `starter-theme-child`.
2. Copy both into the site's `wp-content/themes/` (with the host's File Manager or with FTP).
3. In **Appearance → Themes** activate **Orub Child Theme**.

> **Note.** Why not upload the complete package from *Upload theme*? Because from that screen WordPress accepts only one theme per zip. The complete package must therefore be unzipped directly into the themes folder.

## 1.3 The Orub Blocks plugin

The theme's blocks and the fields of Portfolio and Real estate live in the **Orub Blocks** plugin (free, no licenses). It must be installed and activated together with the theme: without it, a notice appears in the admin and the blocks are not shown. It is downloaded from the release of its repository on GitHub, like the other Starter plugins. The list of all the blocks, with a short description and the fields of each, is in the `BLOCCHI.md` file of the same repository.

## 1.4 Installing the plugins in one go

After activation, WordPress shows the notice *"This theme requires the following plugins"*. To install everything:

1. Go to **Appearance → Install plugins**.
2. Select the plugins (the checkbox at the top selects them all) and choose **Install**, then **Apply**.
3. Come back to the same screen and choose **Activate**.

| Plugin | Role | Level |
|---|---|---|
| **Orub Blocks** | Theme blocks and fields of Portfolio and Real estate | Required |
| **Contact Form 7** | Contact and newsletter forms | Required |
| Flamingo | Archive of messages sent by the forms | Recommended |
| Yoast SEO | SEO; also provides the breadcrumbs | Recommended |
| WooCommerce | Online shop | Recommended, only for sites with a shop |
| CookieYes | Cookie notice (the theme translates it into Italian) | Recommended |
| LiteSpeed Cache | Page cache on LiteSpeed hosting (e.g. Hostinger) | Recommended |
| **Orub Live** | Edit from the site | Recommended |
| **Orub Security** | Basic security | Recommended |
| **Orub Lingue** | Translations (see chapter 5) | Recommended, only for multilingual sites |

> **Tip.** "Required" plugins make the notice appear while they are missing; "recommended" ones do not. You can install only those the site needs: for a site without a shop, for example, skip WooCommerce; for a single-language site, skip Orub Lingue.

## 1.5 Orub Live and Orub Security

### Orub Live · edit from the site

After installing Orub Live, anyone allowed to edit a page sees the **✎ Edit content** button at the bottom center (also in the admin bar).

1. Hover over an element: it is highlighted with its label.
2. Click it and change the content, then press **Apply**: the preview is immediate.
3. **Save and close** writes all the changes together; **Cancel** discards them.

You can edit texts (with bold, italic, underline and links), images, videos, galleries, links, icons, map address and shortcodes, both in editor blocks and in theme blocks. A link is changed in a small window: text, address, opening in a new tab and an **icon** on the right (which can also be added where there was none), both for the buttons of theme blocks and for native Gutenberg ones. It also works on property and project pages, and on WooCommerce products. Every save creates a WordPress **revision**, so you can always go back.

> **Note.** On screens up to 782 px (phone) editing from the site is disabled, because it is too awkward: use it from tablet up. With LiteSpeed Cache, if the button does not appear, exclude `starter-live` from Minify / Combine / Delay JS.

### Orub Security · basic protections

Each measure is turned on and off from **Settings → Orub Security**. Deactivating the plugin brings everything back as before.

| Measure | What it does |
|---|---|
| Security headers | Standard protections sent by the server on every page (HSTS optional) |
| CSP | Report-only mode: blocks nothing, shows the reports |
| XML-RPC | Closed (answers 403) |
| WordPress version | Hidden in the code |
| Users | Usernames cannot be discovered from `/?author=N` or from the public APIs |
| Login | Generic error; IP blocked after 5 failed attempts in 15 minutes |
| File editor | Removed from the admin |
| PHP in `uploads` | Blocked with an `.htaccess` rule (Apache / LiteSpeed) |
| API limits | Search, wishlist and form submission limited per IP address |

> **Note.** If the site sits behind Cloudflare or a proxy, choose in the settings where to read the IP address from, otherwise the limits count all visitors as one.

## 1.6 The child theme

The **child theme** is the theme that stays active on the site. The parent (`starter-theme`) is updated from GitHub and never touched; everything specific to that site lives in the child, and parent updates do not overwrite it.

- **The options** of the Options panel work the same with the child active. WordPress saves them separately for each active theme, so **on first activation the child copies those of the parent** (if it already has some, its own value wins). From then on they are edited from the child.
- **Your CSS** goes in the child's `style.css`. It loads **after** all the parent's CSS, so its rules win. This also applies in the block editor.
- **To change a template** (for example `header.php`, `page.php` or `template-parts/content/card.php`), copy the file from the parent into the child **with the same path** and edit it there: WordPress uses the child's one.
- **To add code** use the child's `functions.php`, with `add_action` and `add_filter`. The parent's `starter_*` functions are not redefined.
- **A child block** (folder `template-parts/name/` with its own `block.json`) replaces the parent block with the same name.
- **An header or footer of your own** (an extra version, for that site only): in the child, with two filters, add an entry to the *Header version* and *Footer version* menus in Customize. For the footer a file `footer-{name}.php` in the child's `template-parts/footer/` is enough (if you also declare its zones with the `starter_footer_style_slots` filter, it gets the *Footer content* panel); for the header you choose which layout to start from (Centered, Standard, Reduced or Pills) and write the look in the child's `style.css`, on the class `body.header-style-{name}`. The parent's versions remain available. A ready example is in the child's `esempi/header-footer-propri/`.
- The child does not depend on its folder name: for a new site you can copy it, rename it and change `Theme Name` in `style.css`.

> **Warning.** Do not write the site's style in the **parent's** `style.css`: the parent does not load it. The file the parent works on is `CSS/starter.css`, but on sites the rule is to work in the child.

## 1.7 First steps on the site

A checklist to get a new site going, in the most convenient order.

1. **Logo and icon.** In **Appearance → Customize → Site identity** upload the **logo**, the **site icon** (square, at least 512×512 px) and, if you want, the **light logo** for the transparent header and for the footer. The logo also appears on the WordPress login page.
2. **Demo content.** **Tools → Demo content** creates in one click basic pages (Home, About us, Services, Contact, Privacy and Cookie to complete, Wishlist, Blog), a menu with a submenu, 7 posts and, with WooCommerce, 12 fake products. It can be run again without duplicating, and **"Delete the demo content"** removes everything marked as demo.
3. **Homepage.** In **Settings → Reading** choose *A static page* and indicate the Home page and the posts page (Blog).
4. **Menu.** In **Appearance → Menus** create the main menu and assign it to the **Header** location (see chapter 2).
5. **Options.** Go through the sections of **Appearance → Customize → Options**: General, Header, Footer, Typography, Colors, Buttons.
6. **Social.** Fill in the addresses in **Options → General → Social**: both the header and the footer use them.
7. **Legal pages.** Complete the Privacy Policy and Cookie Policy, and link Terms of Service and Credits if you use them: the footer links are there, the destination pages must be created for each site.
8. **Modules and plugins.** Turn on the modules you need in **Options → Modules (CPT)** (chapter 3).

> **Note.** Normal **pages** do not show an automatic title at the top: they leave you free to build the heading with blocks (a hero, the *Page header* block, or nothing). **Posts**, on the other hand, show title, date, author and category on their own.

### Useful tools in the admin

| Tool | Where | What it is for |
|---|---|---|
| Demo content | **Tools → Demo content** | Sample pages, posts, products, projects and properties to see the theme at work |
| Clone | Entry next to *Edit* and *View* | Creates an identical draft of a page, post or project (content, fields, image, categories), without a plugin |
| CookieYes | **Tools → Demo content** | *Set up CookieYes in Italian* translates banner and categories; *Adapt CookieYes to the site* applies the palette colors (Accept and Reject identical), the 6-month expiry, the texts with links to the Privacy and Cookie pages, the categories in use and the Google Analytics 4 and Microsoft Clarity cookies, each with the script to block until consent is given. It does not delete cookies you have already added |
| Optimize images | **Media → Optimize images** | Prepares the images already in the Library (see *Performance* in chapter 2) |

> **From the command line (WP-CLI).** The theme allows SVG uploads only for an administrator user: with `wp media import` add `--user=1` (or the ID of an administrator), otherwise the SVG is rejected.

## 1.8 Updates

The theme and the Starter plugins (Blocks, Live, Security, Lingue) check on their own, every 6 hours, the latest release on GitHub. When a newer one exists, WordPress shows the **normal notification** in **Dashboard → Updates** and on the Themes or Plugins page, with the **Update** button.

- **The parent is updated**, not the child: the site's customizations stay intact.
- To force the check right away: **Dashboard → Updates** and the *Check again* link at the top.
- **Automatic updates** can also be turned on from the themes and plugins page.
- To exclude a site from the checks: in its `wp-config.php` set the repository empty (`STARTER_UPDATE_REPO`, `STARTER_BLOCKS_UPDATE_REPO`, `STARTER_LIVE_UPDATE_REPO`, `STARTER_SECURITY_UPDATE_REPO`, `STARTER_LINGUE_UPDATE_REPO`).

- **If you do not see the update:** open **Tools → Site Health** and look at the **Theme updates from GitHub** check. It says whether the connection works, which version it found on GitHub, when it last checked and, if something is wrong, why (GitHub not responding, protected working copy). The check repeats on its own every few hours; the *Check again* link brings it forward.
- **Compatibility with WordPress and WooCommerce.** The theme declares which versions it has been tested with (now WordPress 7.2 and WooCommerce 11.4). If a site runs a **newer** one, a notice appears in *Dashboard*, *Updates*, *Themes* and *Plugins*, and a check in **Tools → Site Health**. It blocks nothing: it reminds you to check the site (pages, shop, modules) after the update.

> **Warning.** On the **local working copy** (theme folder with a Git repository, `.git`, on a `.local`, `.test` or `localhost` site) the notification does not appear on purpose: an update would replace the whole folder and delete the repository. An **online** site installed with `git clone` updates normally instead.

## 1.9 The skill for Claude (optional)

Anyone developing with the help of **Claude** can install the Orub Starter Theme skill: Claude learns how the theme is built, where to work and which rules not to break, without having to be told again each session. The skill activates on its own when you work on a project with this theme.

1. Download `starter-theme-skill.zip` from the latest release of **StarterSkillWP**.
2. **Claude Code:** unzip so that the `starter-theme` folder (the one with `SKILL.md` inside) sits in `~/.claude/skills/` for all projects, or in `.claude/skills/` inside a single project.
3. **Claude app (web or desktop):** upload the zip from the *Skills* section of the settings.
4. Start a new session.

To update it, just download the new release and replace the `starter-theme` folder.

# 2 · The Options

*The heart of the theme: the whole look and behavior of the site is adjusted from a single panel, without touching code.*

## Where they are and how they work

The options are in **Appearance → Customize → Options**. The panel opens inside WordPress' *Customize*, with the site preview beside it: every change is seen at once, and becomes final only when you press **Publish**.

- **Everything is optional.** A field left empty changes nothing: the theme's base value stays.
- **Gutenberg always wins.** A color or font chosen on a single block in the editor takes precedence over the one set here.
- **With the child theme** the options work the same way (on first activation the child copies those of the parent).
- Many options have a short description in the panel itself.

| Section | What it controls |
|---|---|
| **Site identity** (WordPress) | Logo, site icon, light logo |
| **Menus** (Appearance → Menus) | The menu locations |
| **General** | Width, borders, page loading, scroll, social, breadcrumbs, WhatsApp, password protection |
| **Header** | Site header, CTA button, icons, logo |
| **Footer** | Page footer: 6 styles, columns, final row |
| **Typography** | The site fonts |
| **Text style** | Size and look of headings and paragraphs |
| **Colors** | Palette and site colors |
| **Buttons** | The four button variants |
| **Announcement bar** | Strip with scrolling texts above the header |
| **Blog** | List, archives, search and post |
| **Shop** | WooCommerce shop (only with WooCommerce) |
| **Performance** | Site speed |
| **Portfolio**, **Real estate** | Module options (appear with the module on) |
| **Modules (CPT)** | The module switches |

## 2.1 Site identity

**Appearance → Customize → Site identity**

| Option | What it does |
|---|---|
| **Logo** | The normal logo. It also appears on the WordPress login page (`/wp-login.php`) in place of the WordPress icon, linking to the site's home. |
| **Site icon** | The favicon, the one in the browser tab. A square image of at least 512×512 px. From this the theme also generates the icons for Google, Android and Apple. |
| **Logo for the transparent header** | An optional second logo, **light**, for when the header is still transparent over a dark hero. As soon as you scroll and the header takes its background, the normal logo comes back automatically. The same light logo is reused in the footer. |

## 2.2 Menus

**Appearance → Menus**

The theme has five menu locations:

| Location | Where it appears |
|---|---|
| **Header** | The main menu. It appears in the header and, without submenus, also as a footer column. |
| **Mobile** *(optional)* | A different menu only for the mobile panel and for the "Reduced" header. If you assign nothing, the panel uses the *Header* menu. |
| **Privacy** | Set aside for future use; it is not automatically linked to any area. |
| **Footer: Links column** and **Footer: References column** | The two menu columns of Footer Style 4. The title of each column is the menu's name. |

To create a **submenu**, in the menu editor drag an item slightly to the right and under another one. In the footer only the top-level items appear.

## 2.3 General

**Appearance → Customize → Options → General**

| Option | What it does |
|---|---|
| **Comments** | Turns off comments and pingbacks on the whole site: hides the form and the *Comments* entry in the menu. Reversible. |
| **Content width** | Maximum width of the content in px (default 1280). "Wide" sections are 200 px wider. |
| **Page loading** | Animation when each page opens: *none*, *fade* or *curtain from the bottom*. It shows a custom text, a percentage from 0 to 100%, the site name or the logo; background and text are chosen from the Palette. |
| **Smooth scroll** | Makes scrolling smoother. It switches itself off for people who have "reduce motion" set on their device. |
| **SVG as vectors** | SVGs are inlined in the HTML and can be colored with CSS. |
| **Pagination: alignment** | Left, center or right: applies to all paginations (blog, shop, portfolio, real estate). |
| **Anti-spam (Cloudflare Turnstile)** | The two Turnstile keys (*site key* and *secret key*, from dash.cloudflare.com → Turnstile) are entered **here, once only**: on saving, the theme also copies them into Contact Form 7, so the forms use them with no further steps (the box sits right before the submit button). If the keys were already in Contact Form 7 and the fields here are empty, they are imported once, the first time the dashboard is opened. Two checkboxes also use them for **shop orders** (off by default: after turning it on, place a test order with every payment method) and for the **WordPress login page** (login, registration and "lost password"). Without the two keys entered here the login page shows and checks nothing. If Cloudflare does not answer or the secret key is wrong, the login page lets people through; in an emergency it is switched off with `define( 'STARTER_TURNSTILE_LOGIN_OFF', true );` in wp-config.php. |
| **Social** | Seven addresses (Instagram, LinkedIn, Facebook, X, YouTube, TikTok, Substack) and up to 5 **custom icons**. Empty field = icon hidden. |
| **Site borders** | Rounding of cards, tabs, images, boxes and fields: none, small, medium (default 20 px), large, very large or a value of your own. Applies across the site, also inside the blocks, except buttons (which have their own option). |
| **Breadcrumbs** | Shows or hides the *Home / page* path; you choose the style (in the page title or in a strip under the header). They use Yoast SEO if it is present. |
| **WhatsApp** | Link and text of the fixed button at the bottom right. Empty field = no button. It becomes round when the footer comes into view. |
| **Password protection** | At the bottom of the section, after the separator. *Protect the site with a password* + the *Password* field. Anyone not logged in to WordPress sees a page with only the password field; after typing it the site stays open for 7 days on that browser. Logged-in users get in without a password. The site is not indexed and the page is not cached. Meant for sites under construction: it replaces the *Password Protected* plugin. With the site protected and an empty password, protection stays off. |

### Custom social icons

For platforms that are not in the list (Threads, Pinterest, an external site):

1. Upload an **SVG** file of the icon in the *Custom icon 1 — SVG file* field.
2. Write the link in the field next to it.
3. Press **+ Add custom icon** to unlock the next one (up to 5).

The SVG is "read" and treated like the other icons, inheriting the theme's colors.

> **Note.** The two animations (page loading and smooth scroll) load an external library (GSAP, plus Lenis for scrolling) only if at least one of them is on. If you turn both off, the theme loads no additional file.

## 2.4 Header

**Appearance → Customize → Options → Header**

### Header version

| Version | What it looks like |
|---|---|
| **Standard** | Logo on the left; menu, CTA and icons grouped on the right. |
| **Centered** | Logo on the left, menu in the middle, CTA and icons on the right. |
| **Reduced** | Only the logo and a **Menu** button that opens a panel with everything else, at any screen size. The button has a three-line icon that turns into an X, and the text changes to *Close*. |
| **Pills** | No background, always visible, with menu and button in two "pills" on the right. Shows only the shop icons, no social. |
| **Minimale** | Logo on the left and menu on the right, **with no background over the hero** (light logo and items). As soon as you scroll it becomes a light, thinner bar with dark logo and items; below 820 px the menu is full-screen with the hamburger button. The light logo is the one in the *Logo for the transparent header* field, the dark logo the normal one: if you upload only one, the theme darkens it by itself. Without a hero, the bar is light from the start. Search and CTA included (they can be turned off), scroll logo too; no social or shop icons. |

*Standard* and *Centered* below 1180 px automatically become like the *Reduced* version.

### The other options

| Option | What it does |
|---|---|
| **Fixed header** | Combines with **any** version: the header stays visible while scrolling (off, it hides scrolling down and returns scrolling up). In Minimale that is all it does. In the other versions it also detaches from the edges, with a light background and rounded corners, and is always visible (no transparency over the hero). It always uses the normal logo. |
| **Full-width header** | Logo and menu reach the edges of the page (maximum 1920 px). Combines with everything; with the fixed header the card also widens. |
| **CTA button text and link** | The contact button. Empty text = it does not appear. A checkbox makes it open in a new tab. |
| **Submenus** | Not an option, always on. Items become buttons with an arrow: in the mobile panel the sub-items stay closed and open on tap; on desktop they also open on mouse hover. |
| **Show social** | Decides whether the social icons (filled in under *General → Social*) appear in the header. Independent from the footer equivalent. |
| **Icon style** | With border and animation (like the social ones), simple, simple and close together. Applies to social and icons. |
| **Order and divider** | Social first or icons first, with an optional divider. |
| **Icons in the header** | Search, Account, Wishlist, Cart: each one is turned on or off. Account, Wishlist and Cart appear only with WooCommerce. |
| **Translations menu** | Only with Orub Lingue or WPML. **Show the language switcher** turns it on or off (off, you can use another one, for example WPML's switcher in the menu). **Look**: button with icon, list or dropdown menu; list and dropdown take the colours, text and dropdown of the menu. For list and dropdown you also choose the **position** (after the menu, after the social icons or last), the **text** (name, for example *English*, or code, *EN*), the **flags** and whether to show the **current language**. |
| **Logo on scroll** | When the page is scrolled the logo stays the same, gets smaller or becomes an icon you uploaded. |

> **Warning.** The parent item **does not lead to its page**. Add it as the first sub-item (for example *See all*).

The **search** (the magnifier in the header) opens a panel with a preview split into Products (only with WooCommerce), Pages and Posts. The shop icons have a tooltip on mouse hover (cart with items and subtotal, wishlist with photo and price, account) and, below 600 px, only the cart remains in the bar.

> **Note.** With the drop-down menu open (phone, or the *Reduced* header) the page behind stays still and only the menu scrolls, and the header does not hide: with many items the menu can be scrolled all the way down.

## 2.5 Footer

**Appearance → Customize → Options → Footer**

### The six styles

| Style | What it looks like |
|---|---|
| **Style 1** | The richest: an intro row (title and text) and a contacts column beside the menu, then the social icons and the newsletter form, the full-width logo and the final row. |
| **Style 2 · editorial** | Logo and description at the top; below, three columns: menu with large bold items and social, contacts, newsletter. |
| **Style 3 · compact** | A single row with logo, inline menu and social: for sites that need no columns or newsletter. |
| **Style 4 · 4 columns** | Four columns with newsletter and two menu columns (*Footer: Links column* and *References*). By default it has contacts and social, the two menus, the newsletter form and, for shops, the payment methods image. |
| **Style 5 · big title** | A giant site name with a large sentence, contacts with social and locations. |
| **Style 6 · linear** | On one row the logo on the left and the menu on the right, then a thin line, then the social icons on the left and copyright and legal links on the right. Solid-color background (colors in *Colors → Menu, footer and social*). For essential sites. |

Each style is a starting layout: **what to put in each zone is up to you** (see *Building the footer*). On tablet and phone the order of the elements changes on its own.

### Building the footer

Under the style choice there is **Footer content**: the list of zones (columns and rows) of the chosen style, for example *Column 1*, *Column 2*, *Final row: right*. Changing style changes the zones.

- **Open a zone** and choose from the **+ Add a component…** menu what to put in it. You can put several components in a zone, one under the other.
- **Each component** has its own settings (they open when you click it) and three buttons: **↑ ↓** to move it and **✕** to remove it. The *Component* menu inside the card turns it into another type.
- **Empty zone** = the column does not appear. A zone you do not touch stays as it is.
- **Restore the default footer of this style** resets the modified zones of that style.

| Component | What it adds |
|---|---|
| **Text** | Title and text, in five looks: column, presentation, large text, huge uppercase sentence, small line. The text accepts links and bold. |
| **Logo** | The light logo (or the site name), linking to the home and with a height of your choice. |
| **Giant logo or name** | The full-width logo (Style 1) or the huge site name with the line below it (Style 5). |
| **Menu** | A menu of your choice (the main one, the two footer locations, any one created in *Appearance → Menus*, or the shop pages), with title and look: list, large items or on one row. |
| **Link list** | Hand-written links, one per line: `Text | address`. |
| **Contacts** | The *Items* of *Options → Footer → Contacts*, or items written right there in the component. |
| **Social** | The social links of *Options → General → Social*: icons in a circle, as in the header, with "Follow us on…" or just the names. |
| **Form or shortcode** | Title, subtitle and content: a shortcode (for example a Contact Form 7 form), text or HTML. |
| **Image** | An image from the library (for example the payment methods), with link and maximum width. |
| **Locations** | One location per block, separated by an empty line: the first line is the title. |
| **Copyright** and **Legal links** | The copyright text and the Privacy, Cookie, Terms and Credits links of *Options → Footer → Final row*. |

On tablet and phone the columns stack on their own.

### Common data

| Option | What it does |
|---|---|
| **Contacts** | **Items** field, one per line (address, phone, email, opening hours). Emails and phone numbers become clickable links; you can also write an HTML link. |
| **Final row** | Copyright text (with the `{anno}` and `{sito}` placeholders, for year and site) and four links: **Privacy Policy**, **Cookie Policy**, **Terms of service**, **Credits**, each with text, address and optional CSS classes. A link without text does not appear. Addresses can also be external (for example Iubenda). |
| **Footer colors** | Background, text, link hover and current page: in *Colors*. |

> **Warning.** The footer's **newsletter form** is a Contact Form 7 form created by the *Demo content*, but **for now it is not connected to any service**: it must be connected to an external service (for example Mailchimp) or to an email send when needed. Under the form there is a mandatory privacy acceptance checkbox, whose text is written in the relevant field.

## 2.6 Typography

**Appearance → Customize → Options → Typography**

You choose up to **four fonts** and assign each to specific elements: H1…H6 or *Body* (all the site's text).

| Slot | Which font |
|---|---|
| **Font 1 and Font 2** | Drop-down with **system fonts** (Arial, Georgia, Times New Roman…, already on every computer) and **Google Fonts** (a selection of popular fonts). While the menu stays on *— Select Font —* the font is not loaded. |
| **Font 3 and Font 4** | Fonts **uploaded by you** (for a brand font): press *+ Add Font*, write the name and upload the files (TTF, WOFF, WOFF2, EOT, SVG: only the ones you need). |

- Each uploaded font has **up to 4 variants** (Regular, Bold, Italic, Extra Bold…, chosen by weight and style): so bold or italic text uses the right file instead of a fake bold drawn by the browser.
- **Variable font** (a single file holding all weights): in the variant's *weight* field choose a range, for example *Variable: from 400 to 900*. **One variant** is enough for all weights; add a second variant only for italic.
- **Apply to**: under each font there are seven checkboxes (H1…H6 and *Body*). If the same element is ticked on several fonts the last one wins (Font 4 beats 3, which beats 2, which beats 1): better not to repeat.
- **Remove this variant** / **Remove this font** empty the fields, to go back.

> **Tip.** With *Performance → Google Fonts served from your site* the fonts chosen here are downloaded once onto your site: no requests to Google, faster and more privacy-compliant.

## 2.7 Text style

**Appearance → Customize → Options → Text style**

Size and look of every text style. The values are already filled in and **adapt on their own to every screen**.

| Style | What can be adjusted |
|---|---|
| **Large title** (hero), **H1…H6**, **Paragraph** | Size, line height, letter spacing, weight, uppercase and bottom margin. |
| **Sizes** XXL, XL, large, medium, small | The measures chosen by Gutenberg's size selector. |
| **Buttons** | Size and look of the button text. |

For each style the values can differ for **desktop, tablet and mobile**. *Empty Tablet and Mobile = same as Desktop.* Emptying a field brings back the standard value.

## 2.8 Colors

**Appearance → Customize → Options → Colors**

A single section with **four groups** that open with a click. Everything is optional.

| Group | What it contains |
|---|---|
| **Palette** | Up to 10 colors, each with its own name. They are then chosen in all the other options and in the block fields: changing a color here changes it wherever it is used. |
| **Backgrounds, texts and links** | Site background and text, primary and secondary color (assignable to the H1…H6 headings), link color (normal, hover, underline). |
| **Menu, footer and social** | Mobile menu, footer newsletter form, footer colors, social icons. |
| **Tags and categories** | Color, hover and border of tags and categories. |

> **Note.** All these colors also appear as **ready swatches** in the color picker of every Gutenberg block, under *Default*: there is no need to copy the codes. And a color chosen on a block always wins over the one set here: if the site text is dark gray but a section is dark, that paragraph can be made white without touching the options.

## 2.9 Buttons

**Appearance → Customize → Options → Buttons**

The look of **all** the site's buttons, including those of Gutenberg, of the blocks and of the header.

| Option | What it does |
|---|---|
| **Rounding** | Like the rest of the site, square, light, medium, soft, pill-shaped, or a value of your own in px. |
| **Size and padding** | Normal, small or very small; vertical and horizontal padding can be customized. |
| **Uppercase** | Button text in uppercase. |
| **Filled 1 and Filled 2** | Buttons with a background: resting color and mouse-hover color (background, text, border). |
| **Outline 1 and Outline 2** | "Border only" buttons, with the same fields. |

*Filled 1* and *Outline 1* are also the *Fill* and *Outline* styles of Gutenberg's Button block; *Filled 2* and *Outline 2* are two additional styles. Colors are chosen from the Palette. In the theme's blocks each button has a **Button style** menu to choose the variant (see chapter 4) and a field for the **text**, the **link** and an **icon** on the right (without an icon nothing appears). Gutenberg's Button block also has the **Icon** field, with the same library, and the icon is already visible in the editor. The font and text size stay in *Typography* and *Text style*.

On mouse hover the text rotates away while a duplicate of it takes its place, and a bright color slides in from the left.

## 2.10 Announcement bar

**Appearance → Customize → Options → Announcement bar**

A **strip above the header** with texts that scroll continuously, for announcements, events or promotions.

| Option | What it does |
|---|---|
| **Show the announcement bar** | Turns the strip on. |
| **Announcements** | One announcement per line. |
| **Bold label, link, separator** | A highlighted label, an optional link and the separator between announcements. |
| **Speed** | How fast the text scrolls. |
| **Pause on mouse hover** | Stops the scrolling. |
| **Colors** | Background and text, from the Palette. |

The bar scrolls away with the page and the fixed header follows it. With "reduce motion" on at device level, the text stands still.

## 2.11 Blog

**Appearance → Customize → Options → Blog** (the page and the number of posts are chosen in **Settings → Reading**)

The same rules apply to the Blog page, categories, tags, authors, date archives and search. In these archives a small label appears at the top with the section you are in ("Category", "Tag", "Author", "Search results") and below it the large title.

| Option | What it does |
|---|---|
| **Aside** (filters and search) | The right-hand column with search, categories with the post count, latest posts and tags. It is turned on **separately** for list/archives/search and for posts, and can be **fixed**. If the *Blog Sidebar* area has widgets in **Appearance → Widgets**, those are used. On tablet and mobile it becomes a panel sliding in from the right. |
| **Grid columns** | 1, 2, 3 or 4 (3 by default). With *1 column* the photo sits on the left and the text on the right. On tablet and mobile they drop on their own. |
| **Posts per page** | How many posts per page in the list. |
| **Maximum post width (px)** | Only with the posts aside off: title, image and text do not exceed this width and sit in the center. Empty or 0 = the whole available width. |
| **Category filters above the list** | Only on the Blog page: the categories with the post count in a circle, between the opening text and the posts (same look as the classic Portfolio filters). Choosing one makes the page show only those posts. |
| **Latest post featured** | A full-width post, only on the first page. On the Blog page it is chosen, in this order, from: the **hand-picked post** (menu below), the most recent one with the **Featured** category or tag (slug `in-evidenza`), the latest post. Without the aside its image is 4:3, taller. |
| **Hand-picked featured post** | Any post of your choice among the latest 100; it takes precedence over everything. |
| **List card** | Shows or hides date, author (also clickable), categories, tags. |
| **Post** | Date, author, categories, **table of contents**, tags (at the end of the post), **author box** (avatar, name and bio from the user profile), **related posts** ("Keep reading", same category), **Share** buttons. |

The title and introductory text of the Blog page are edited by editing the "Blog" page.

## 2.12 Shop

**Appearance → Customize → Options → Shop** (the section appears only with WooCommerce active)

All colors, fonts and sizes come from the theme's options: there is no hand-written value in the shop's CSS. The WooCommerce pages (shop, categories, product page, cart, checkout, account) already have the theme's style.

| Group | What can be adjusted |
|---|---|
| **Filters** | Turned on for the Shop page and, if you want, for the categories too. Each filter turns on by itself: search with suggestions, category, price (from/to), attributes (Color, Material… one for each attribute that has products). Product columns and count. The address stays shareable. |
| **Product card** | Wishlist heart, *Add to cart* button on mouse hover, second photo on hover, categories, short description. |
| **Pages and checkout** | **Wishlist** page (with the `[starter_preferiti]` shortcode, created by the demo content; wishlists live in the visitor's browser, with no account). Optional invoice fields: VAT number, tax code, SDI code/PEC. |
| **Shop under test** | A notice with the text you choose, shown as a yellow strip at the bottom of the page, under the footer. |

## 2.13 Performance

**Appearance → Customize → Options → Performance**

The site is designed to be fast and to please search engines (Core Web Vitals) with no extra plugins.

### Always on

Images become **WebP** automatically; the theme's scripts do not block loading; the connection to Google Fonts and external libraries is anticipated only if used; CSS and JavaScript are compressed and split by page type; the page head is cleaned of emoji, feeds and useless scripts.

### The panel checkboxes

| Option | What it does |
|---|---|
| **Compression and browser cache** | The theme writes into the `.htaccess` file the rules to compress text files and make the browser remember images, fonts, CSS, JS and video for a year (not the HTML). Works on Apache and LiteSpeed (for example Hostinger). Turning the checkbox off removes them. |
| **Google Fonts served from your site** | The *Typography* fonts are downloaded once onto your site: no requests to Google, faster and more privacy-compliant. |
| **Preload the opening photo (hero)** | If the page begins with a hero with a photo, the browser downloads it right away, at the right size. |
| **Contact Form 7 only where there is a form** | No form scripts and styles on the other pages. |
| **AVIF images (with WebP fallback)** | Next to each image the theme creates a lighter `.avif` file; the browser picks the format it can read by itself. You upload JPG or PNG as always. Quality is adjusted from 40 to 90 (default 60: with already heavily compressed photos a higher value can give an AVIF no lighter than the original, which the theme discards). |
| **WebM video (with mp4 fallback)** | Upload to the Library a `.webm` with the **same name** as the mp4 (exported by hand with HandBrake or ffmpeg): the theme offers the WebM first and then the mp4. |
| **Favicon .ico and icons** | From the site icon it generates `favicon.ico`, the icons for Google, Android and Apple, and the manifest. |
| **Merge CSS and JS into one file** | Off by default. Merges consecutive files into one, in the same order. To see the page without compression (as administrator) add `?starter-raw=1` to the address. |
| **Compress the HTML code** | Off by default. Removes comments, line breaks and double spaces, without changing what you see. |
| **Remove jQuery Migrate** | Removes a small script meant for old plugins. |

### Images already in the Library

**Media → Optimize images** creates the missing AVIFs (in batches, with a progress bar) and converts the remaining JPGs and PNGs to WebP, updating the addresses in posts and options.

> **Warning.** Before converting the existing Library make a **backup** of the database and of the `uploads` folder.

> **Note.** SVGs, the favicon, the WooCommerce email logo and files with `email` or `nowebp` in the name are left out of the conversion. PHP with AVIF support is needed: the *Optimize images* page tells you whether the server has it; if it does not, the WebPs remain.

**To do on the hosting side** (not by the theme): updated PHP, the provider's page cache (on Hostinger LiteSpeed Cache or the built-in cache) and a CDN if needed. To check, use PageSpeed Insights and make sure the server response has the `content-encoding: br` or `gzip` header.

## 2.14 Legal pages, cookies and analytics tools

### Privacy policy and Cookie policy

**Tools → Demo content** creates the two pages with a **complete notice** (GDPR and the Italian Privacy Code) already written, in the theme's `inc/legal/privacy-policy.html` and `inc/legal/cookie-policy.html` files. Site name, address, email, phone and registered office (from the footer fields), date and links between the two pages fill themselves in. **"[to complete: …]"** stays highlighted for the registered office (if missing from the footer) and the VAT number: they must be written by hand.

- The text is a **template**: it describes technical cookies, Google Analytics, Microsoft Clarity and Google Tag Manager (with consent), message retention of 24 months and logs of 12 months, no DPO. Before publishing have the owner read it and remove or add whatever does not apply to the site. It is written in Italian, for Italian law.
- The Cookie policy's cookie list is CookieYes' **`[cky_outside_audit_table]`** shortcode (not `[cookie_audit]`, which belongs to the old plugin). It fills in with *Adapt CookieYes to the site*.
- The pages use a Group with the `legal-page` class, headings with the `title-h4` and `title-h5` classes (sizes from the options, not giant) and the theme's standard width.
- Pages that already exist are not touched.

### CookieYes and analytics tools

- **Where to paste the codes.** Tools that require consent (Tag Manager, Analytics, Clarity, pixels) go in **Code and scripts → In the head** or **End of the body**. With CookieYes active the *In the head* field is printed **after** the script that blocks the tools, so consent is respected in both cases.
- **How the blocking works** (free CookieYes, no account): only scripts with an address (`src`) are blocked, and only those added after the banner script. Scripts written out in full in the page (inline) do not reactivate by themselves after consent.
- **Tag Manager:** always use the official loader (the one that creates the script with `document.createElement`): CookieYes blocks it and activates it after consent without reloading. Do not paste the `<noscript>` part, which loads Google even without consent. To avoid polluting the statistics with development visits, start the code only on the real domain (`if (location.hostname === 'mysite.com')`).
- **Clarity:** linking "Google Analytics ↔ Clarity" in Clarity's panel does **not** install tracking: a Clarity tag inside the Tag Manager container is needed.
- **Google Consent Mode:** in the free version the plugin prints it only if it is connected to a CookieYes account; the setting leaves it off because script blocking is enough.
- After adding a tool, check with the browser's DevTools (Network tab): before consent and after "Reject all" no request to Google or Microsoft must start.

### Privacy in a window
In Contact Form 7 forms the *Privacy Policy* link next to the acceptance checkbox **opens in a window** over the page (like Iubenda), without making the visitor lose the filled-in form. The text is read from the Privacy page itself, so it is always the published one; it closes with the X, with Esc or by clicking outside. It applies to all forms, even those already made: the link just needs to be inside the acceptance checkbox. To open another link (to a page of the same website) in a window add the `data-starter-popup` attribute; to **not** do it on a link in the checkbox add `data-starter-popup-off`. A child theme that already has a window of its own (links with a `data-something-popup` attribute) keeps it: the theme does not open a second one. Without JavaScript, or if the page cannot be read, the link opens the page in another tab.

### Forms and Flamingo

The **Contact** form and the **Newsletter** form created by the theme use the fields **`your-name`**, **`your-email`** and **`your-subject`** (the latter hidden, with a fixed value): these are the names Flamingo reads on its own. With other names, name, email or subject stay empty in the message list. In Contact Form 7 values the `|` character is a separator: to write it in a fixed subject use `&#124;` (`[hidden your-subject "Contact form &#124; Site name"]`).

## 2.15 Module options

**Appearance → Customize → Options → Modules (CPT)** holds a switch for each module. The **Portfolio** and **Real estate** sections appear only if the module is on. How the modules work is explained in chapter 3; here is the list of options.

### Portfolio

| Group | What can be adjusted |
|---|---|
| **Project page** | Whether to show the data in the header (services, agencies, links) and the *Other projects* section at the bottom. |
| **Transition between projects** | The animation when moving from the page to another project: none, **full-screen cover**, **curtain** or **fade**; loading text or a percentage from 0 to 100%; background and text colors. |
| **Other projects: categories** | Style of the categories on the cards: text with symbol, tabs under or over the image, filled or empty tabs, symbol and colors, position relative to the title, uppercase. |
| **Other projects: summary and client** | Order, show or hide, HTML tag, size, position and colors (also on hover). |
| **Other projects: image** | Image ratio (16:9, 3:2, 4:3, 1:1, 4:5), **card style** (*Logo*: on hover the client name slides over the image; *Classic*: title and client name written under the image, with order, HTML tag and text size of your choice in "Other projects: summary and client"). The options are in this order: image, summary and client, categories; for image, summary, client and categories there is also the **space below** (MB05, MB1, MB2… up to MB10 and MB20), the same as in the Project list block, logo with the background color, **video on mouse hover**. |

### Real estate

| Option | What it does |
|---|---|
| **Shortcode of the "Request information" form** | The form shown on the property page. It is created by itself with Contact Form 7 when you turn the module on. |

# 3 · The modules (CPT)

*Optional features that bring with them content types, fields, blocks and pages: you turn them on only if needed.*

## 3.1 What modules are

A **module** is an optional feature of the theme that brings with it everything it needs: a **custom content type** (CPT) with its categories, its fields, its blocks, the detail page and a list page. Today there are two modules, **Portfolio** and **Real estate**; others may be added.

They are turned on and off from **Appearance → Customize → Options → Modules (CPT)**: one switch for each module, with its description. **On new sites they all start off.**

| | Module **off** | Module **on** |
|---|---|---|
| **Code** | It is not even loaded: no content type, fields, blocks, CSS, JS or extra requests. | Loads only what the page needs; the module's CSS and JS start only where they are used. |
| **Page** | The pages created by the theme for that module go back **to draft** (their links, and those of the single pages, give 404). | Creates the module page (Portfolio, Real estate) with the list block already inside, or republishes it. |
| **Content** | **Stays in the database** and comes back by turning the module on again. | Its blocks and options appear in the editor. |

After changing a switch, **publish and reload** the Customize page: the site's addresses update on the next request. A hand-made page that uses the block of a module that is off stays published, but the block prints nothing.

> **Tip.** For a site that will never use a module, its files can also be left out when uploading online: the theme does not break, because it checks that the module file exists before loading it.

The demo content of each module that is on is created from **Tools → Demo content**.

## 3.2 Portfolio

**Appearance → Customize → Options → Modules (CPT) → Portfolio**. Once on, the WordPress menu on the left shows the **Portfolio** entry (briefcase icon) for the projects.

### How it works

**There is no automatic archive.** The project list is a **normal page** (for example *Portfolio*): you create it, put in a title, texts and the other blocks you want, and wherever you want the **Project list** block. You can have more than one, for example a logos-only list on another page. Categories have no pages of their own.

### The Project list block

It is set from the block's fields:

| Field | What it does |
|---|---|
| **Columns and projects per page** | 2, 3 or 4 columns; how many projects to show per page. |
| **View** | See *The views* below. The panel shows only the fields needed by the chosen view (tabs with no useful fields disappear). |
| **Category tabs** | *All, Web design…* with or without the project count; only some categories can be shown. |
| **Card** | Progressive number, categories on the cards, title and summary (order, tag, size, position, colors also on hover). |
| **Filters** | Line (Classic), large text, pills, sentence; with counts; on the same page or with a reload; on phone in a scrollable row. |
| **Animations** | **Logo animation**: the logo (SVG too) is always seen whole, in the background color, and on hover the name slides from right to left, always in uppercase. **Video on hover**: the cover video starts on mouse hover. |

### The views

| View | What it looks like |
|---|---|
| **Classic**, **Masonry** | Columns with images of the same height (format of your choice, vertical too) or with the original format. |
| **Block layout** | Classic pattern (2 horizontal + 1 vertical), **2 side by side and 1 large** or **1 large and 2 side by side**; then it repeats. |
| **Staggered** | Two columns, the second one lower. |
| **List** | Rows one under the other with category, name and one data item: *name in the center*, *name on the left* (large, tilted cover) or *image in the name* (the cover opens in the middle of the words while the letters shuffle). |
| **Preview with video** | Vertical columns: the project cover in the background and in the center the site's video, which starts on mouse hover; name at the top, categories on the right, summary at the bottom. |
| **Slider** | Four versions: **overlapping cards** (the new card rises and covers the previous one, which shrinks and blurs), **full screen** (one section per project that stops at the top while the next one covers it), **horizontal full screen** (scroll vertically and the sections move sideways, then vertical scrolling resumes; texts appear when the section arrives) and **with panel** (one slide at a time with arrows, number at the bottom right, video or cover in the background and a panel with cover, name and categories). |
| **Carousel** | Three versions: **classic** (scrolling cards with dots that stretch, automatic scrolling and continuous loop), **animated** (image parallax and cards that tilt with speed) and **scrolls with the page** (when the carousel is fully in view the page stops and the cards move sideways; large cards with the next one cut off, format of your choice or screen height with texts over the image). |

Other common choices: **full screen** (also just the grid), columns for **Over 1920 px**, **Desktop**, **Tablet** and **Mobile**, horizontal and vertical gap, image ratio (16:9, 3:2, 4:3, 1:1, 4:5 and vertical 3:4, 2:3, 9:16). Title, category and summary have, where it makes sense for the view, **HTML tag**, **size** (the same classes as the theme's headings and texts), **color** and **position**. Slider and preview with video have no filters.

On **tablet and phone** the blocks that move sideways with vertical scrolling (horizontal slider and the carousel that scrolls with the page) show the label *Swipe to browse* (*Scorri per sfogliare* on screen), which disappears at the end of the scroll. With *reduce motion* on in the system the animations stop and the horizontal versions are scrolled by hand.

> **Note.** The movement of sliders and animated carousels uses GSAP (with ScrollTrigger), which the theme loads **only on the pages that need it** and which follows the theme's smooth scroll.

Tabs and pagination are links to the same page (`?categoria=…`, `?pagina=2`): they also work without JavaScript.

### A project

A project is put together like this:

- **Title**, **featured image** (it is also the cover of the cards) and **categories** (Web design, Graphic design, Logo design…): they are created from **Portfolio → Portfolio categories** and are used for the list's tabs.
- **Project details** (fields under the editor): **client logo**, **full-screen cover** (checkbox), **link to the online project**, **cover video** (optional: replaces the image), **text under the title** and **communication agency or partner** (type, name and link; more than one can be added). There is also a **Related projects** tab.
- **Content** with the blocks *Project — text*, *Project — media* and *Project — credits* (see chapter 4), mixed in whatever order is needed. Normal Gutenberg blocks and the theme's other blocks work too.
- In the editor, the *Project — header* block shows a **preview** of cover, title and data; it is not saved and does not appear on the site.
- At the bottom, **Other projects** (same category, then the most recent) with the *All projects* button leading to the list page. If you indicate **related projects** (up to 3), the missing ones are taken from the latest projects, never the project itself and never duplicates.

On the page, the summary is the H1 (formatted as an H5, uppercase) and the project name is the H2; the client name is the project title. The **services** are the categories: adding one makes it appear in the tabs. The *Visit the project* link shows the site's domain (for example `artistica3.com`) in the same style as the agency names.

### Transitions between pages

From the list to a project's page, and from one project to another, the theme can animate the page change (chosen in *Options → Portfolio → Transition between projects*):

| Transition | What it looks like |
|---|---|
| **Full-screen cover** | The card's image grows and lands on the cover. If the cover is a video, the transition is a fade, with no jumps. |
| **Curtain** | A veil rises from the bottom with the name. |
| **Fade** | A screen with text or with the percentage from 0 to 100%. |
| **None** | Normal page change. |

The same animations (none, fade, curtain) can be used **when opening every page** of the site from the *Page loading* choice in *General*.

### Editing from the site and demo content

With **Orub Live** active, from a project's header you can edit title, summary, text under the title, agency names and links and the project link, and the *Project —* blocks like all the other blocks. **Tools → Demo content** creates the **Portfolio** page (header and Project list block), 3 complete pages with different structures (visual identity, website with video, logo and graphics) and 6 short projects, with placeholder images and the theme's sample videos. *Delete* removes the demo projects; the page stays.


## 3.3 Real estate

**Appearance → Customize → Options → Modules (CPT) → Real estate**. The module has the theme's style: colors, fonts, sizes and **buttons** are those of your options, the same as the rest of the site.

### What it includes

- **Property content type** (title and image; the rest are fields) and the categories **Type**, **Contract**, **Construction status** (planned, under construction, built), **Area**, **Consultant** and **Featured** (the latter decides which properties appear in *Hero home* and *Featured*).
- **The property page**: scrolling gallery with zoom, summary data, strengths, features and other data, **floor plan** (with download), **3D virtual tour** (link or iframe code, for example Matterport), video, map and points of interest, consultant and *Request information* form, *Other properties* section.
- **PDF sheet** (*Download property sheet* button): generated on the first request with the theme's colors and logo, then kept; it is rebuilt when you save the property.
- **The Real estate page** with the *Real estate — List* block: filter box identical to the shop's; **keyword search** only on properties; filters by type, contract, construction status (shown once at least one property uses it), area, price, surface, rooms, bedrooms, bathrooms, **energy class** ("B or better") and **features** (multi-select dropdown: lift, garage box, pool…); 9 per page with pagination. In the block's *Filters* tab each one is switched on or off.
- **Features in the filters:** the dropdown reads the choice-based items of the record (*Other data*: Lift, Furnishing, Garage box, Garage, Concierge, Home automation, Balcony, Terrace, Cellar, Pool, Garden…) by itself and shows only those used by at least one property. A new item added to the field shows up without touching the code. A property has the feature if the value is neither *No* nor *Pre-installation* (for example Garage box *Double*, Concierge *24-hour security*).
- **The four blocks** (in the editor they have the *Immobili —* prefix): *List*, *Map*, *Featured* and *Hero home* (featured property with a card). See chapter 4.

### How to work with it

- **Options → Real estate:** the shortcode of the *Request information* form, created by itself with Contact Form 7 when the module is turned on.
- **Editable from the site with Orub Live:** on the page you can change title, opening, price, surface, rooms, bedrooms, bathrooms, notes, floor, other data, descriptions, strengths, address, area, points of interest, gallery photos and floor plan. Numbers are written "clean" (for example `1500000`) and the page formats them itself.
- **Demo content:** 3 properties (one for sale, one for rent and one at auction, with different rooms, bathrooms, prices, types, areas, energy classes and features to try the filters), 4 photos and a neutral floor plan, with all the fields filled in.

### The property map

The *Real estate — Map* block (*Immobili — Mappa*) shows on a map the properties that have a position. Clicking a marker opens a card with photo, area, main details, price and link.

- **Position of a property:** in its page, *Posizione* tab, type the address and press *Trova sulla mappa* (find on the map); if needed drag the marker or click the right spot. If you change the address later, search again. A property without a position is not on the map.
- **Area only:** with *Sul sito si vede → Solo la zona* an area of about 400 metres is shown. The address and the exact point never leave the site, not even in the property page and its PDF (take care not to write them in the texts).
- **Filters:** colored buttons for a category of your choice (contract, type, construction status or area) and drop-downs for the others. The map frames the results by itself.
- **Look:** light, colored or dark style, height, width, category colors, grouping of nearby properties; HTML tag and size of the title.
- **Provider:** maps come from OpenFreeMap (OpenStreetMap data), free and without keys, but with no service guarantee. If it does not answer, the list of properties appears in place of the map. In *Options → Real estate* you can enter the style of another provider.

> **Note.** The map connects to an external service: mention it in the privacy policy. The base text created by the theme already does; a page created earlier must be updated by hand.

## 3.4 List filters

Shop, Real estate and every future content type with filters use **the same filter block**, with the same look and behavior. So a new module never needs a separate filter CSS.

| | How it behaves |
|---|---|
| **Desktop** | 12-column grid, 3 fields per row (for Real estate you pick 2, 3 or 4 in the block's *Filters* tab); the two buttons (*Search* and *Reset filters*) in the last column of their row (with 2 or 4 fields per row, in the right half). |
| **Tablet and mobile** (up to 1024 px) | A *Filters* button next to the sorting opens a panel from the left, with the buttons fixed at the bottom and a shadow above that shows the filters continue. |
| **Multiple choice** | Drop-downs with several choices (type, area…) work the same way everywhere. |

## 3.5 Adding a new module

This part is for developers. A module is an entry in the `starter_modules()` list (file `inc/modules.php`) with its file, its blocks, its page and its demo content: the switch in the Options appears by itself. If it uses filters, it loads the shared stylesheet with `add_filter( 'starter_needs_filters_css', … )`: an example is in the Real estate module (`inc/modules/immobili/immobili.php`).

# 4 · The custom blocks

*Ready-made sections to insert in the editor: hero, content, reviews, map, lists and the modules' blocks.*

## 4.1 How to use them

The theme's blocks are Gutenberg blocks of the **Orub Blocks** plugin (see chapter 1): they are inserted from the WordPress editor like any other block, but they are complete sections with their own fields.

> **Note on block names.** Block titles are currently shown **in Italian** in the editor (for example *Elenco progetti* for "Project list"). In this chapter each block is given its English name and, where needed, the on-screen title in italics.

- **Where to find them.** In the editor's **+** button, in the **Starter** category. The *Test blocks* page (from the *Demo content*) shows them all.
- **How to fill them in.** With the block selected, the **pencil** in the block toolbar opens a window with all the fields, split into tabs (Content, Layout, Advanced…); *Save* updates the preview, *Cancel* discards. The background options and the CSS classes are also in the right-hand column.
- **Titles** have the HTML tag selector (H1…H6, p, span): it matters for SEO, to keep a correct hierarchy (a single H1 per page).
- **Texts** allow bold, italic and links; in many blocks also underline (**B / I / U** bar).
- **The buttons** of the blocks have a **Button style** menu: *Block default*, *Filled 1*, *Filled 2*, *Outline 1*, *Outline 2* and, over photos, *Light*. The colors of each variant are decided in *Options → Buttons*.
- **Photos** go through the Media Library and automatically become AVIF and WebP (see *Performance*).
- **With Orub Live** active, almost all the blocks' texts, images and links can be changed directly from the site.
- **The complete list with the field names.** For each block (29 in all) the `BLOCCHI.md` file in the Orub Blocks repository on GitHub gives title, short description and all the fields with name and type; it is regenerated every time a block is added.

### Quick spacing

To adjust a block's margins without writing CSS, write the classes in the block's **Additional CSS classes** field:

| Class | Effect |
|---|---|
| `mt2`, `mb1`, `pt3`, `pb4`, `p2`… | Margin above (`mt`) or below (`mb`), inner space above (`pt`) or below (`pb`), or all around (`p`); the number is the measure in rem. |
| `no-gutter` | Only for **full-width Groups**: removes the side margin the theme adds by default, so the section (colored band, image) goes from edge to edge. The content inside stays within the site width. |
| `-tab`, `-sma` | Variants for tablet and mobile: `mt4 mt2-tab mt1-sma` = 4 on desktop, 2 on tablet, 1 on phone. |

### A hero without a theme block

The opening section can also be a normal Gutenberg **Cover** block with the `hero-section` class: the header recognizes the hero by looking at the page content, so any page that begins with that block gets the transparent header.

## 4.2 Page openings (hero)

| Block | What it does | Main options |
|---|---|---|
| **Hero with slider** (*Hero con slider*) | Full-width photos **and videos** (even mixed) that change with a fade, with title, text and up to two buttons. With a single item no animation starts: a single video loops on its own. | 1–6 photos or videos, duration, two links |
| **Hero with slideshow** (*Hero con slideshow*) | Photos at full height (like the screen) that change with a fade and a **slow zoom**; fixed title and text at the bottom left, arrows and bars at the bottom right. It stops with "reduce motion" and when it is out of view. No buttons or videos: for those use *Hero with slider*. | 1–6 photos, seconds per photo (0 = does not change by itself), zoom yes/no, arrows and bars yes/no, vertical focal point of the photos, title tag |
| **Hero with video** (*Hero con video*) | Full-width video (muted, looping) with a dark veil, title, text and buttons. | mp4/webm video, cover, two links |
| **Hero text + photo** (*Hero testo + foto*) | First section with eyebrow, title, text, two buttons and a photo at the side. | Photo on the left or right |
| **Hero with photo and video** (*Hero con foto e video*) | Opening with text, client photos and, on the right, a photo and a vertical video with labels. | Labels and colors, video |
| **Page header** (*Intestazione pagina*) | Eyebrow, H1 title and paragraph at the top of the page, with automatic breadcrumbs. | Text below or on the right |

> **Tip.** If the page begins with a hero with a photo, turn on *Performance → Preload the opening photo*: the browser downloads it right away.

## 4.3 Content sections

| Block | What it does | Main options |
|---|---|---|
| **Side-by-side section** (*Sezione affiancata*) | Photo (1 or 2) next to a text written with Gutenberg blocks (title, paragraphs, buttons). | Photo format, side, background |
| **Side-by-side text** (*Testo affiancato*) | Text and up to 2 composed photos, side by side; checklist, quote, link. | Side, light background, title level |
| **Items section** (*Sezione voci*) | Title and a list of items in 4 layouts: numbered list (with text beside it), cards with text, narrow cards with icon, numbered step cards. | 4 layouts, icons, link |
| **Values strip** (*Striscia valori*) | Row of items with icon and title (warranty, shipping, support…). | Icon + title |
| **Two boxes** (*Due riquadri*) | Two (or more) boxes side by side on a light background; the second one highlighted with the accent color. | Eyebrow, title, text |
| **Services list** (*Elenco servizi*) | A side menu that follows the scroll (on tablet and phone it becomes a fixed icon bar at the bottom) and a card per service: anchor, icon, eyebrow, title, photo, checked list, button. | Icon, photo, button |
| **List with background** (*Elenco con sfondo*) | The names of projects, properties, posts (or another content type) in large type, one below the other: on hover the background becomes that item's cover or video. On phones the item lights up while scrolling. | See below |
| **Slider** | Single slider or carousel of images and videos. | See below |
| **Team** | Grid of people: square photo, name, role and short bio. | Photo, name, role, bio |
| **Reviews** (*Recensioni*) | Carousel of testimonials with 5 stars, scrollable with arrows or by dragging with the mouse, in a continuous loop. | Name, text, date, video |
| **Instagram** | Static photos from the profile with a link (no external connection). | Account, photos |

### The Slider block

The most configurable one. It uses a **gallery** (captions come from the Media Library) and you choose:

- **Type** (single slider or carousel) and **width** (at the site's measure or full screen);
- **how many images to see** on desktop, on tablet (up to 1100 px) and on mobile (up to 640 px);
- **gap** between images, **peek** of the neighboring slides (how many pixels are glimpsed), **ratio** and corners;
- **arrows**: on the image at the sides, above or below, with the style of one of the four buttons;
- **pagination**: dots (the active one stretches), counter or bar, centered;
- **automatic scrolling**, restart from the beginning and captions.
It scrolls with arrows, dots, keyboard, finger and mouse dragging.

### The List with background block

A list of large names over a full-width background. It presents a few selected items, also as the page opening (in that case it counts as a hero). In the pencil window:

- **Content** (*Contenuto*): what to show (Portfolio, Real estate, Posts or another public content type; not products), which items (all, by category or hand-picked), how many and in what order, an image for items without a cover and the link below the list.
- **Texts** (*Testi*): HTML tag and size of the name, among the sizes already in the theme; colors; uppercase. The **line below the name** can hold the category or role (for properties, the area): *always, with the description beside it* or *only on hover*. The **description** is the item's excerpt, it is switched on separately and appears after a dot; with the mouse it stays on one line.
- **Appearance** (*Aspetto*): the **initial background**, shown when no item is lit: a palette **color** (black if none is chosen; on a light color the texts turn dark by themselves) or an **image** you upload. Then the background change (fade, curtain or image following the mouse), the black veil over photos and videos, the minimum height, the alignment and the dash beside the active item.

If the item has a video, the background is the video (muted, under the veil). Photos and videos load only when needed. With "reduce motion" the videos do not start.

> **Tip.** Give every item a different cover: if two items share the same image, the background does not change when moving from one to the other.

## 4.4 Contacts and map

| Block | What it does | Main options |
|---|---|---|
| **Contacts** (*Contatti*) | List of contact details (taken from the footer data) and contact form with Contact Form 7. | Contact details with icon, form shortcode |
| **Map** (*Mappa*) | Full-width Google map with a directions button, from the address alone. | Address, button |

> **Note.** Every Contact Form 7 form has an invisible anti-spam (trap field and time) and two hidden fields, **pagina** and **pagina-url** ("page" and "page URL"), which say which page the message comes from: you see them in Flamingo and at the bottom of the email. You do not need to touch the forms.

## 4.5 Blog and shop

| Block | What it does | Main options |
|---|---|---|
| **Latest posts** (*Ultimi articoli*) | The most recent posts (also from a single category) with the blog card. | Category, number |
| **Featured products** (*Prodotti in evidenza*) | Grid of WooCommerce products with the shop card (WooCommerce required). | Featured, best sellers, recent, by category or hand-picked |

## 4.6 Portfolio blocks

They appear with the **Portfolio** module on (chapter 3).

| Block | What it does | Main options |
|---|---|---|
| **Project list** (*Elenco progetti*) | The projects in many views (grids, list, preview with video, sliders, carousels), with category filters and pagination where needed. It goes in a normal page. | View and its versions, columns, image format, title, categories, filters, animations |
| **Project — text** (*Progetto — testo*) | Text block of the project page: eyebrow (for example *Context*), title and paragraphs. | Side by side or centered |
| **Project — media** (*Progetto — media*) | Images and videos of the project page in 1, 2 or 3 columns. | Ratio; image or video per item |
| **Project — credits** (*Progetto — crediti*) | Roles and names of the collaborators; each name can have a link to their site (for example the photographer). | Role, name, link |
| **Project — header** (*Progetto — testata*) | Editor only: read-only preview of the project's cover, title and data. It is not saved and does not appear on the site. | — |

## 4.7 Real estate blocks

They appear with the **Real estate** module on (chapter 3).

| Block | What it does | Main options |
|---|---|---|
| **Real estate — List** (*Immobili — Elenco*) | All the properties with filters and pagination, 9 per page. | Eyebrow, title, text |
| **Real estate — Map** (*Immobili — Mappa*) | The properties on a map, with category filters and the details on click. | See chapter 3.3 |
| **Real estate — Featured** (*Immobili — In evidenza*) | Grid with the 3 most recent properties marked *Featured on home*. | Title, link |
| **Real estate — Hero home** (*Immobili — Hero home*) | First section of the home: text, buttons, image and the featured property card. | Title, two buttons |

## 4.8 Creating a new block

This part is for developers. To see how the existing blocks are made (names and types of all the fields) open `BLOCCHI.md` in the Orub Blocks repository on GitHub. A new block registers itself, without writing JavaScript:

1. In the `blocks/` folder of the Orub Blocks plugin (or, for a single site, in `blocks/` of the **child theme**) create a folder named after the block, starting from the example in the child's `esempi/blocco-esempio`.
2. `block.json`: name and title. `fields.json`: the list of fields (text, text area, choice, buttons, switch, number, link (text, address, opening and optional icon), photo, file, gallery, icon, repeater, category, hand-picked content; with tabs and *show only if* conditions). `render.php`: what the block prints, reading the fields with `starter_bf( 'name' )`.
3. The editing panel (pencil, tabs, repeaters) is drawn by the plugin from the fields.

The block appears in the **Starter** category. When you add one to the plugin, regenerate `BLOCCHI.md` so the list on GitHub stays aligned. With the same system the fields of a content type (for example a Service) are declared in a JSON file in the `meta/` folder: they appear in a box on the edit screen and in the template they are read with `starter_field( 'name' )`.

# 5 · The multilingual site

*The Orub Lingue plugin: turning languages on, translating pages and texts, sending everything to a translator.*

## 5.1 Turning languages on

A site in more than one language uses the **Orub Lingue** plugin. It is optional: a single-language site does not need it. If it stays installed with no other language on, the site does not change.

1. Install and activate **Orub Lingue** from **Appearance → Install plugins**.
2. Open **Appearance → Customize → Options → Translations** (*Traduzioni* on screen).
3. Turn on the languages you need and publish. The switcher with the flags appears in the header.

| Option | On screen | What it does |
|---|---|---|
| **Site languages** | *Lingue del sito* | The languages besides the main one, which is the language set in WordPress. |
| **The language switcher leads to** | *Il selettore di lingua porta* | The same page translated, or the home page of that language. |
| **Open the site in the browser's language on the first visit** | *Alla prima visita apri il sito nella lingua del browser* | First-time visitors get the site in their language, if available. |

**Available languages:** Italian, English, French, German, Spanish, Portuguese, Dutch, Polish, Romanian, Russian, Ukrainian, Czech, Swedish, Danish, Chinese, Japanese and Arabic.

Each language has its own address: `/en/…`, `/de/…`, `/ar/…`. With **Arabic** the page turns right to left by itself.

> **Warning.** Orub Lingue and WPML do not work together: if WPML is active, Orub Lingue stays off.

## 5.2 Translating pages and detail pages

This applies to pages, posts, projects, properties and products. The content stays **one**: the translation is attached to the original and does not show up in the lists as an extra page.

1. Open the original content. On the right you find the **Translations** box (*Traduzioni*), with one row per language.
2. Choose the language, then **Start from a duplicate** (*Parti da un duplicato*: blocks, photos and texts are already there, you only translate) or **Start from scratch** (*Parti da zero*: an empty page).
3. Translate in the normal editor and publish. While it is a draft, it is not visible on the site.

**Seeing only the translated items.** The black bar at the top has a languages item. Pick a language from its menu and the lists of pages, posts, projects, properties and products show only the items translated into that language (drafts too), with the translated title: clicking opens the translation. **All languages** (*Tutte le lingue*) removes the filter. The choice stays until you change it.

**When the original changes**, the translation shows a notice with the list of changes. Bring them over one by one with *Riporta*, or remove them from the list with *Archivia*. Texts already translated do not change.

## 5.3 All the other texts

Menus, header, footer, forms, categories, shop texts and cookie banner are translated in **Appearance → Translated texts** (*Testi tradotti*): original on the left, translation on the right.

- The theme's **fixed texts** (buttons, messages, shop) come ready in **English and German**. In the other languages they show in English until you translate them here.
- **Images** are translated from the Media Library: open the image and you find alternative text, title, caption and description for each language. At the bottom of *Testi tradotti* there is the list of those still to translate: a click opens the image in the Media Library.

## 5.4 Sending the texts to a translator

**Export** (*Esporta*) and **Import** (*Importa*) are at the bottom of **Appearance → Customize → Options → Translations**.

1. **Export** downloads a CSV file with all the texts of the site: titles, addresses, excerpts, content, Yoast title and description, menus and the rest. Choose **one language** or **all together** (one column per language); existing translations are already filled in. You can also export only the texts to translate or update. It opens in Excel, Numbers, LibreOffice and Google Sheets.
2. The translator fills in the language column, next to the original, and saves as **CSV UTF-8**.
3. **Import** loads the file back. Before changing anything it tells you what it found. Missing pages are created **as drafts**, the others are updated. Cells left empty change nothing; an empty address comes from the translated title.

> **Note.** With Yoast SEO active the *Meta description* row is always there, even when the page has none. You can write it in the file both in the other languages and in the main one: there it is only added where missing, it never replaces an existing one.

> **Warning.** Do not delete the first row and the last column (the codes) of the file: they are needed to put each text back in its place.

## 5.5 Search engines

There is nothing to set up. On every page the plugin writes by itself:

- the **page language**, in the `<html lang="…">` tag;
- the links to the **other languages** (`hreflang`), in the head: they tell Google which version to show to people searching in another language;
- with **Yoast SEO** active, the title and description of each language and the translations in the sitemap.

## 5.6 Good to know

- **Shop:** products, cart, checkout, account and customer emails come out in the language of the order.
- **Property PDF sheet:** it works in languages with Latin and Cyrillic letters. In Chinese, Japanese and Arabic the button does not appear, because those characters would not print.

## 5.7 The admin language

The theme and the Orub plugins speak Italian. With WordPress in any other language (Settings → General → Site Language), options, blocks, fields, messages and site texts switch to **English**. To add a language (for example Spanish), put its file in the `languages` folder of the theme or plugin: any missing sentence stays in English.

The **sample content** (standard pages, posts, products, projects, properties, contact forms, Privacy and Cookie Policy, terms such as Types and Contracts) is also created in the site language: in English when WordPress is in a language other than Italian. Addresses (slugs) stay Italian. Whatever you write yourself stays as you wrote it. The **Install Plugins** screen also follows the WordPress language.

**For developers:** after adding or changing texts, run `python3 tools/i18n/build.py --missing` from the theme folder. The script regenerates the `.pot`, `.po` and `.mo` files of the theme and the 4 plugins, and writes the sentences still without English to `tools/i18n/missing/`. Add the translations to `tools/i18n/en/<domain>.json` and run the script again.
