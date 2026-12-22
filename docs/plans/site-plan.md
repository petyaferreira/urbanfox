# Urban Fox website plan

Copy of the live plan, taken on 22 December 2026. The live version is the Claude Doc [Urban Fox website plan](https://claude.ai/artifact/SsRriuRJUeLTiHYW4NrJ5D): change it there, then copy it here again. The phases diagram does not survive the copy; it is shown as text below.

The site goes from today’s empty theme to a live, findable site in four stages; the first step is answering ten questions about the business, and the launch waits on Polina’s texts, photos and sign-off more than on the build.

*Diagram: Content is the critical path: launch follows Polina sign-off (Phases · 4 stages, 4 workstreams, 2 gates)*

1 Prepare · 2 Build · 3 Review · 4 Launch\
Questions 1 to 6 answered\
Polina signs off\
Content · Polina, Claude · Keywords, briefs, · texts and photos · Polina reviews · on staging\
Build · Claude, Petya · Clean template, · languages · Templates, · patterns, forms · Pages entered · on staging\
Legal, access, speed · Claude, Polina · Privacy policy, alt text, · accessibility and speed checks\
Hosting and SEO · Petya, Claude · Host, domain, · staging online · Google Business Profile, · keyword table, SEO plugin · Launch checklist, · Search Console

Build and content run side by side; staging goes online early so Polina reviews real pages. Each build step becomes one GitHub issue and one small PR. Once this plan is agreed, its build steps move into the repo as issues and a plan file.

## Build order

The work in priority order, each line one GitHub issue (or a group of issues where marked). Agent work starts at once on example content; only staging and the launch wait for Polina. Existing issues are numbered; the rest are to be created.

**Priority 1: foundations, nothing blocks them**

1. Small fixes already filed: favicon in wp-admin (#18), fallback theme (#17), logo script into the repo (#22), then the orange favicon (#21, after #22).
2. Replace Polylang with TranslatePress: Bulgarian default, English at `/en/` (#24).
3. Clean out the template: remove or rewrite the demo patterns and unused block styles. Separate issue: transliterate Cyrillic titles into Latin addresses automatically in `urbanfox-core` (see “Addresses” under the pages).
4. WooCommerce catalogue and quote orders (#23). Its first PR writes `docs/plans/rental-orders-plan.md` and splits it into issues, in this order: install and set up (euro, no payment, guest checkout, quote list and request pages); categories and an example catalogue; packages; checkout fields for the dates and guest count; extra services as fees with a settings page; the deposit (a fixed amount per order on the same settings page, €20 to start; shown as its own refundable line, not added to the price; Polina can change or remove it per order; a “deposit returned” tick on the order; paid in cash or by transfer at handover; no custom post type); order statuses; the email on every order change; WooCommerce blocks styled in the design system.

**Priority 2: the site itself, with example content**

5. Header and footer: navigation, phone menu, language switcher, contact details, social and legal links.
6. Templates: home, category, item, package, plain text page, contact.
7. Patterns from the build list (hero, category cards, packages, how it works, services, FAQ, call-to-action band, contact block).
8. Example content for all pages in Bulgarian and English, with Unsplash or Pexels photos and a list of each photo’s source. Example prices and terms marked as examples.
9. Contact form: Fluent Forms with a consent checkbox and spam protection without reCAPTCHA.

**Priority 3: online (production on Polina’s own Nordicway account once she has bought it and urbanfox.bg; staging there too, or on Petya’s account until then)**

10. Staging on Petya’s Nordicway account, on a subdomain of one of her domains, as soon as the theme shows something worth reviewing: GitHub environment and secrets, `DEPLOY_ENABLED`, password and `noindex` on staging.
11. Email on the domain: FluentSMTP, SPF, DKIM and DMARC; test the request emails.

**Priority 4: before launch**

12. SEO: plugin, titles and descriptions per page, `LocalBusiness` structured data, social preview image, sitemap.
13. Legal pages: privacy policy and rental terms, as examples for Polina to correct.
14. Accessibility and performance pass against the targets in Phase 3.
15. Polina’s review on staging; real texts, prices and photos replace the examples.
16. Launch: copy staging to production, the launch checklist, Search Console, Google Business Profile.

Only Petya or Polina can do: buying the domain and hosting, answering the open questions, the review on staging, and the yes for production.

## Where we are now

The technical base and the brand are done; no page content exists yet, and nothing is online.

| Area | State |
| --- | --- |
| Project setup | Done: repo renamed to Urbanfox, local Docker stack, CI, automated review, Dependabot |
| Logo | Done: Polina’s geometric fox traced to SVG, in the theme (PR #16) |
| Design system | Done: orange-led palette, Sofia Sans, buttons, design doc (PR #20) |
| Plugins | Fluent Forms and FluentSMTP installed; FluentSMTP not configured yet |
| Pages and content | Not started. The theme still holds the template’s demo patterns, in Danish and English |
| Languages | TranslatePress (free) replaces Polylang (decision 0019, issue #24); languages not set yet |
| Hosting and domain | Decided: urbanfox.bg (name checks clean) on Polina’s own Nordicway account. Not bought yet. The automatic deploy is built but switched off |

Open issues that are small and ready: favicon in wp-admin (#18), orange favicon (#21), logo script into the repo (#22), fallback theme (#17).

## Questions for Petya and Polina

Questions 1 to 8 are answered (below the table); what is left is under “Still open”.

| # | Question | Who answers | What it unlocks |
| --- | --- | --- | --- |
| 1 | What does Urban Fox offer, and to whom? (services, products, classes, events) | Polina | Site map, every page’s content, SEO keywords |
| 2 | Where does it operate: one city, several, or online? | Polina | Local SEO, Google Business Profile, contact page |
| 3 | What should a visitor do on the site? (call, book, send a form, buy, follow on Instagram) | Polina | Calls to action, forms, whether booking or a shop is needed |
| 4 | Are prices public? (one of the posters showed prices) | Polina | A pricing page, structured data for offers |
| 5 | Bulgarian only, or Bulgarian and English? | Polina | Language setup, double the content work if English |
| 6 | Who writes the texts, and who provides photos? | Petya and Polina | Content timeline, the biggest risk to the launch date |
| 7 | Which domain? Is one already registered? | Polina | Hosting, email, SEO (the domain is part of the brand) |
| 8 | Which host? | Petya | Deploy setup, PHP version check |
| 9 | Is there a launch date or an event to launch for? | Polina | The schedule |
| 10 | Which accounts exist already? (Instagram @urban\_fox\_in\_action, Facebook, Google Business Profile) | Polina | Social links, local SEO, reviews |

**Answered so far** (Petya, 22 December 2026)

- **Question 1:** Urban Fox rents out party equipment in a sustainable way. Reusable cups, plates and other tableware replace the disposable plastic that every party buys and throws away. It also rents tables, chairs and tents.
- **Question 2:** Sofia only, for now.
- **Question 3:** customers request a quote. They add items and quantities to a list, give the event date and address, and send it. Polina confirms availability and the price. No online payment.
- **Question 4:** prices are shown per item, and ready packages make ordering easier.
- **Delivery:** picking up, returning and washing the items yourself is free. Delivery and pickup, setup on site and washing by Urban Fox are paid extra services.

* **Pricing:** in euro. At launch every item has one price per event. The customer gives the event date and the dates they would like for delivery or pickup and return; Polina agrees the real dates with them. Start flexible, make it stricter later only if problems show up. Per-day pricing may come later, so the data allows for it.
* **Extra services:** each has one price that Polina sets.
* **Orders:** every request becomes an order on an Orders page in wp-admin. Polina sees who ordered and which items and packages, and can add or remove items, change quantities, and remove or change any fee, for example drop the delivery fee. Every change to an order emails a confirmation to both Polina and the customer.

- **Question 5:** Bulgarian and English, with no paid plugins. Free Polylang can’t translate WooCommerce, so TranslatePress (free, one extra language) replaces it. English pages keep the Bulgarian address under `/en/`, and English search titles need the paid SEO Pack; both are accepted. Recorded as decisions 0018 (WooCommerce) and 0019 (TranslatePress) in PR #25.

* **Question 6:** Petya and Claude write example content for all pages and use free photos; Polina updates both once she has access.

**Still open** (22 December 2026)

None of these blocks the start of the build: example content stands in until Polina answers. They block the launch.

| Question | Who answers | Blocks |
| --- | --- | --- |
| Polina’s go-ahead to buy urbanfox.bg and her own Nordicway account (host decided: Nordicway) | Polina | Production only; staging runs on Petya’s account |
| Launch date, or an event to launch for | Polina | The schedule |
| Which accounts exist: Facebook page, Google Business Profile, an email address | Polina | Social links, local SEO |
| Deposit: answered, a fixed €20 per order that Polina can change (Petya, 22 December 2026) | Polina | Rental terms, the request form |
| Delivery area: answered, Sofia only (Petya, 22 December 2026) | Polina | Services page, rental terms |
| Pickup address and opening hours | Polina | Contact page, structured data |
| Contact details to show on the site: name, phone, email (no company, no VAT: prices are shown as they are) | Polina | Footer, contact page, privacy policy |
| The real item list: items, quantities, prices, photos; the real packages | Polina | Catalogue content (examples until then) |
| Real rental terms: cleaning, breakage, cancellations | Polina | Rental terms page (example until then) |
| Visitor statistics: Google Search Console only, or also a self-hosted Matomo without cookies (both free) | Petya | Analytics setup |

Decided along the way, no question needed: free plugins only; the SEO plugin is chosen in its own issue among the free ones (Yoast SEO, Rank Math, The SEO Framework); spam protection without Google reCAPTCHA.

## Phase 1: content and structure

Content is the critical path: the build can run alongside it, but the site cannot launch without texts and photos. This phase starts as soon as questions 1 to 6 are answered.

1. **Goal and audience.** One sentence each: who the site is for, and the one action it should lead to. Every page is judged against it.
2. **Site map.** A starting point to adjust once question 1 is answered:

| Page (Bulgarian / English) | Address | What is on it |
| --- | --- | --- |
| Начало / Home | `/` | What Urban Fox is in one line, the reusable-instead-of-plastic idea, the three categories, popular packages, how it works in four steps, call to action: build a quote list |
| Каталог / Catalogue | `/katalog/` | All rental items, filterable by category, each with photo, price per event and “add to quote list” |
| Category pages | `/katalog/sadove/`, `/katalog/masi-i-stolove/`, `/katalog/shatri/` | Tableware (cups, glasses, plates, cutlery), tables and chairs, tents. Each with a short intro text written for search |
| Item page | one per item | Photos, description, price per event, minimum quantity, size or capacity, related items |
| Пакети / Packages | `/paketi/` | Ready packages by party size, for example 20, 50 and 100 guests, each with its contents and one price |
| Услуги / Services | `/uslugi/` | Delivery and pickup, setup, washing: what each includes and its price; that self pickup and self wash are free |
| Как работи / How it works | `/kak-raboti/` | Choose, send a request, Polina confirms, pick up or delivery, return. Dates, cleaning, breakage in plain words |
| За нас / About | `/za-nas/` | Polina, why reusable, how much plastic one party saves, the fox |
| Въпроси / FAQ | `/vaprosi/` | The questions customers ask: how far ahead to book, what if a glass breaks, do I wash it, delivery area |
| Контакти / Contact | `/kontakti/` | Phone, email, pickup address, hours, static map, a short contact form for questions that are not a quote |
| Quote list | `/oferta/` | WooCommerce cart, renamed: chosen items and packages, quantities, estimated total |
| Send request | `/zapitvane/` | WooCommerce checkout without payment: contact details, event date, wished dates, extra services, notes |
| Request received | under `/zapitvane/` | Thank you, what happens next, a copy is in your email |
| Общи условия / Rental terms | `/obshti-usloviya/` | Rental period, handover and return, cleaning, breakage and loss, cancellations. Polina confirms the real terms |
| Поверителност / Privacy policy | `/poveritelnost/` | GDPR: what the request form stores, why, for how long. Mentions WooCommerce’s cart cookie, which is strictly necessary and needs no banner |

**Addresses: Bulgarian words in Latin letters** (decided by Petya, 22 December 2026)

- Every address uses the Bulgarian word written in Latin letters, following the official Bulgarian transliteration (ъ → a, щ → sht, ю → yu): `/katalog/sadove/`, `/vaprosi/`. Not Cyrillic, which turns into `%D0%BA…` when copied into Viber or an email, and not English, which reads as foreign to the main, Bulgarian audience.
- English pages use the same address under `/en/` (`/en/katalog/sadove/`), because free TranslatePress cannot translate addresses; that needs the paid SEO Pack. The words in an address count little for Google next to the title, headings, text and language tags.
- New items get their address automatically: a filter in `urbanfox-core` transliterates Cyrillic titles, so "Чаши за вино" becomes `chashi-za-vino` without Polina typing anything. No plugin.
- Revisit when English visitors matter enough to pay for the SEO Pack; then old addresses get redirects.

Not at launch: a blog (only once someone writes regularly) and customer accounts (requests work without logging in). English pages are the same pages under `/en/`. Addresses use the official Bulgarian transliteration into Latin letters.

3. **Keyword research per page** (see SEO strategy): done before the texts are written, so the texts use the words people search for.
4. **Content brief per page:** goal, main keyword, headings, call to action, photos needed. One short brief per page, written by Claude for Polina to fill in or correct.
5. **Texts:** Petya and Claude write example content for every page now, in Bulgarian and English, so the site can be built and shown. Example prices, hours and terms are marked as examples. Polina replaces them with the real ones once she has access, and approves every page before launch.
6. **Photos:** free photos from Unsplash or Pexels as placeholders (both allow commercial use without credit), with the source of each noted so they are easy to find and replace. Polina swaps in real photos of the items and events. Sized and compressed before upload.
7. **Sign-off:** Polina approves each page’s text before it goes into the editor.

## Phase 2: build

The build turns the site map into templates and patterns that Polina can fill in the editor without touching layout. Each step is one GitHub issue and one small PR, built on the design system.

1. **Clean out the template.** Remove or rewrite the demo patterns (Danish and English copy, “Opret en begivenhed”), and the block styles the site won’t use. The editor then offers only Urban Fox parts.
2. **Languages.** Set Bulgarian (`bg_BG`) as the default, with no URL prefix, and English through TranslatePress (free, replacing Polylang) at `/en/`. Every theme and plugin string goes through a translation function, with a Bulgarian `.po` file.
3. **Header and footer.** Navigation (desktop and phone menu), the fox head and the name, a footer with contact details, social links and legal links.
4. **Page templates.** Home, a service page, a plain text page (for legal pages), contact, and blog post and archive if there is a blog.
5. **Patterns** for the sections pages are built from: hero with a call to action, service cards, prices, about with a photo, gallery, testimonials, call-to-action band (purple or teal, per the design doc), FAQ, contact block with a map.
6. **Forms.** A Fluent Forms contact form: name, phone or email, message, consent checkbox. Spam protection without Google reCAPTCHA (for example Fluent Forms’ honeypot or Cloudflare Turnstile). FluentSMTP configured on the server so the mail arrives.
7. **Booking or shop:** not needed: customers request a quote (question 3). Instead: the rental catalogue, packages, the quote list and the quote request form, described below.
8. **Content entry.** Pages built in the editor from the patterns, with Polina’s texts and photos, first on local, then on staging.
9. **Polina’s review on staging.** She clicks through every page on her phone and computer, and lists changes as comments or issues.

**Orders in wp-admin**

What Polina needs on the Orders page:

- A list of orders with number, customer, event date, total and status (new, confirmed, handed over, returned, closed, cancelled).
- One order’s page: the customer’s details and dates, the lines (items and packages, quantity, price), the extra services, the total.
- Add or remove lines, change quantities and prices, remove or change any fee. The total recalculates.
- Prices are copied into the order when it is made, so a later price change in the catalogue never changes an existing order.
- Every saved change emails the updated order to the customer and to Polina, with a history of changes on the order. A “save without email” option for small fixes, such as a typo in the address, avoids sending the customer five emails in a row.

**Decision (Petya, 22 December 2026): WooCommerce, with online payment switched off**

This orders screen is the largest piece of the site; WooCommerce already has most of it. WooCommerce itself is free (GPL), like WordPress. What costs money are some of its extensions, and the launch plan uses none of them. The comparison behind the decision:

|  | Our own (custom post types in `urbanfox-core`) | WooCommerce (free plugin) with payment switched off |
| --- | --- | --- |
| Orders admin | Built from scratch: order list, line editor, totals, history, emails | Ready: order list, add or remove items, fees, recalculate, order notes, status emails |
| Packages | Our own package post type | Grouped products (free) or Product Bundles (paid extension) |
| Email on every change | Built in from the start | Small custom addition: WooCommerce sends on status changes, not on every edit |
| Quote instead of payment | Our own quote list and form | Checkout with a “pay on agreement” method, relabelled as a quote request |
| Later: per-day prices, availability, online payment | All to build | Extensions exist (rental and booking add-ons, Bulgarian payment providers) |
| Weight and upkeep | Small and exact, but every feature is our code to maintain | Large plugin, frequent updates, more to style; well known and documented |
| Time to first working order | Several weeks of build | Days for the basics, then styling and the quote wording |

**How the catalogue maps onto WooCommerce**

| Urban Fox | In WooCommerce | Cost |
| --- | --- | --- |
| Rental item | Simple product, price per event in euro, photos, description | Free |
| Category | Product category | Free |
| Package | Simple product in a Packages category with one package price; its contents listed on its page. Polina can still change lines in the order | Free. Product Bundles (paid) only if packages must be built from stock items later |
| Quote list | The cart, renamed “quote list” | Free |
| Quote request | Checkout with no payment step, renamed “send request”, with extra fields: event date, wished delivery or pickup and return dates, guest count, notes (WooCommerce’s checkout fields API) | Free |
| Extra services | Options at checkout that add a fee line; prices set by Polina on a settings page. In the order she can remove or change the fee | Free, small custom code in `urbanfox-core` |
| Order statuses | New request, confirmed, handed over, returned, closed, cancelled | Free, small custom code |
| Email on every change | A custom WooCommerce email sent when Polina saves an order, to her and the customer, with “save without email” | Free, small custom code |
| English version | TranslatePress free | Free. Polylang for WooCommerce would cost from 139 EUR a year (Business Pack) |

## Phase 3: legal, accessibility and performance

These run alongside the build and are checked again before launch; none of them can be added at the end without rework.

**Legal (Bulgaria is in the EU, so GDPR applies)**

- Privacy policy in Bulgarian: what the contact form collects, why, how long it is kept, who to contact. Polina is the data controller, so she confirms the details.
- Cookies: the site sets none for visitors as built (self-hosted fonts, no Google services). A cookie banner is needed only if analytics or embeds that set cookies are added. Prefer cookie-free analytics, so no banner is needed.
- Company details in the footer or on the contact page: legal name, EIK (company number), address, as Bulgarian law asks of businesses online.
- Map embeds: a Google Maps iframe sends visitors’ data to Google. Use a static map image linked to Google Maps instead.

**Accessibility (WCAG 2.2 AA)**

- The colours already pass contrast (design doc). Keep it so: no orange or teal text on white.
- Every image has alt text in Bulgarian, written in the editor.
- Keyboard: the menu, forms and sliders work without a mouse, with a visible focus ring.
- Headings in order, one H1 per page. Forms have labels and readable error messages.

**Performance (targets for a phone on 4G)**

- Largest Contentful Paint under 2.5 s, Interaction to Next Paint under 200 ms, Cumulative Layout Shift under 0.1 (Google’s Core Web Vitals).
- Images uploaded at most 2000 px wide; WordPress serves WebP or AVIF and responsive sizes.
- Fonts are already self-hosted and split by script, so a Bulgarian page loads only the Cyrillic file.
- Page caching on the host, or a caching plugin if the host has none.

## SEO strategy

For a local business, most search traffic comes from people nearby searching for a service, so the strategy leads with local SEO and a Google Business Profile, then one well-written page per service. The keywords themselves wait for question 1; none are guessed here.

**1. Keyword research (before the texts are written)**

- List the services in Polina’s own words, then how customers would search for them in Bulgarian, with and without the city (“\[service\] \[city\]”).
- Check the volumes in Google Keyword Planner (free with a Google Ads account) and Google’s autocomplete; look at which sites rank for them today.
- Result: one main keyword and two or three related ones per page, in a table that stays in the repo docs.

**2. Local SEO (the biggest lever)**

- Google Business Profile: claim or create it, pick the right category, add hours, photos, the website link and services. Ask happy customers for reviews, and answer every review.
- The same name, address and phone everywhere: site footer, Google, Facebook, Instagram, directories.
- Also list the business on Bing Places and Apple Business Connect: free, and one afternoon’s work.

**3. On-page, per page**

- A title of up to about 60 characters with the main keyword and “Urban Fox”; a meta description of up to about 155 characters that makes people click.
- One H1 with the keyword, clear H2s, the keyword early in the text, written for people first.
- URLs in Latin letters (`/uslugi/` rather than `/услуги/`): Cyrillic URLs turn into long `%D1%83…` strings when copied and shared. Free TranslatePress keeps one address for both languages, so English pages use the Bulgarian address under /en/ (see “Addresses”).
- Internal links between related services, and from the home page to every service.
- Alt text on every image, describing what is in it.

**4. Technical**

- An SEO plugin for titles, descriptions, social previews and structured data. To decide in its own issue: Yoast SEO, Rank Math or The SEO Framework. All install through Composer like the other plugins.
- XML sitemap, submitted to Google Search Console and Bing Webmaster Tools at launch.
- Structured data: `LocalBusiness` (address, hours, phone, geo, logo), `Organization`, `BreadcrumbList`; `FAQPage` where a page has real questions and answers.
- Social sharing previews (Open Graph): the share image made with the logo files, a title and a description per page.
- If English is added: `hreflang` links between the two languages (TranslatePress adds them).
- **Staging must stay out of Google:** password-protected or `noindex`, checked before the first deploy. Production must not be `noindex` at launch: check “Discourage search engines” is off.
- If an old site or old URLs exist, 301 redirects from each old URL to its new page.

**5. Content over time**

- An FAQ that answers the questions customers really ask Polina.
- If someone can write regularly: one or two posts a month on topics people search for (from the keyword table). An empty blog is worse than none, so this starts only with a person to write it.
- Instagram posts link back to the matching page on the site.

**6. Measuring**

- Google Search Console: which searches show the site, clicks, position, indexing errors. Free, no cookies on the site.
- Visitor analytics without cookies, so no banner: Plausible or Fathom (paid, hosted in the EU) or a self-hosted Matomo without cookies. A decision for Petya and Polina.
- Review the numbers monthly for the first three months, then every quarter.

## Name and domain check

`urbanfox.bg` is free (Register.BG WHOIS, 22 December 2026), and no business called Urban Fox turned up in Bulgaria or in party rental anywhere. All four manual checks came back clean on 22 December 2026, so the name is clear to use and the domain is ready to register.

| Checked | Result |
| --- | --- |
| `urbanfox.bg` | Free |
| `urbanfox.com` | Taken since 1999: a UK site about broadcast camera training (redirects to urbanfox.tv). Other country, other trade |
| `urbanfox.eu` | Taken: redirects to a Swiss site about foxes (fuchsratgeber.ch) |
| Web search: “Urban Fox” in Bulgaria and Sofia, in Latin and Cyrillic | Only news about real foxes in Sofia. No company, shop or brand |
| Web search: “Urban Fox” party, event or tableware rental | Nothing in rental. Petya found urbanfox.clothing: Urban Fox Clothing Limited, London (UK Companies House 15967064, since September 2024), a sustainable clothing brand with an orange fox logo, not launched yet. Same name, a fox and “sustainable”, but another country outside the EU, another trade (clothing, not rental) and no EU mark found: low risk for a Sofia rental business. A Bulgarian class 43 trademark would settle it |
| Trademarks found by search | “URBAN FOX LONDON”, UK, for clothing, retail and IT (classes 25, 35, 42), likely the clothing brand above; two dead US marks. No EU or Bulgarian mark found, but search engines index those registers poorly |
| Competitors in Sofia | Catering firms rent glasses, tables and tents (for example NOVA Catering, Deli Catering & Rental). None is named like Urban Fox, and none leads with reusable instead of disposable |

**Still to check by hand** (their search pages block automated requests):

- [x] TMview ([tmdn.org/tmview](https://www.tmdn.org/tmview/)): “urban fox” in EU and Bulgarian marks, especially class 43 (rental of chairs, tables, glassware, tents) and 35

  Clean (Petya, 22 December 2026): no Bulgarian mark. In EU and international marks only L’Oréal’s “Naked Urban Decay Foxy”, makeup (class 3). The other 50 or so “Urban Fox” marks are in China, Japan, the UK and the US, and don’t apply in Bulgaria.
- [x] Bulgarian Patent Office trademark search ([bpo.bg](https://www.bpo.bg/))

  Clean (Petya, 22 December 2026): nothing for Urban Fox, Ърбан Фокс or Урбан Фокс.
- [x] Trade Register ([portal.registryagency.bg](https://portal.registryagency.bg/)): companies named Урбан Фокс or Urban Fox

  Clean (Petya, 22 December 2026): no company named Ърбан Фокс, Урбан Фокс or Urban Fox.
- [x] Instagram, Facebook and Google Maps: “urban fox” near Sofia

  Clean (Petya, 22 December 2026): nothing in Sofia or Bulgaria on Instagram, Facebook or Google Maps. Many “Urban Fox” accounts abroad (clothing, tattoo, pottery, barbers, a UK holiday home), none in events or rental. The name is common worldwide, so SEO pairs it with Bulgarian words and Sofia.

**Then:**

- Register `urbanfox.bg` in the name of Polina’s company, not Petya’s, so the business owns its domain.
- Optionally `urban-fox.bg` as well, redirected to the main one, for people who type the hyphen.
- If Polina wants to protect the name, a Bulgarian trademark in class 43 is the step that prevents what happened with Vandrekalender. That is her decision and her cost.

Sources: [Register.BG](https://www.register.bg/), [urbanfox.tv](http://www.urbanfox.tv/), [URBAN FOX LONDON, UK Trade Mark Journal](https://www.ipo.gov.uk/t-tmj/tm-journals/2025-021/UK00004201244.html), [NOVA Catering listing](https://bazar.bg/obiava-33792502/praznichno-kokteyl-i-ketaring-oborudvane-pod-naem-ot-nova-ketaring-za-stilno-sabitie), [news on foxes in Sofia](https://bta.bg/en/news/608271-fox-visits-sofia-s-slatina-district).

## Domain and hosting

Decided (Petya, 22 December 2026): Nordicway. Urban Fox is a hobby site for now: Polina has no company, so there is no VAT, no company details and no company registrant. Polina buys her own Nordicway PLUS+ account as a private person and gives Petya access to it, the same way as Petya’s other client sites work. She also registers urbanfox.bg herself as a private person. Together about €77 a year (about €47 hosting from year two, about €30 domain). Staging can start on Petya’s own Nordicway account before Polina’s is ready. Nordicway was chosen over a Bulgarian host (about €150 a year) because Allevandreture already runs there on the same template, so the deploy, SSH and PHP 8.4 are proven (PHP 8.4 runs on Petya’s other sites there), and Petya handles the Danish-language support. Prices below were read on 22 December 2026 and include VAT unless marked.

**The domain: urbanfox.bg**

- A .bg domain needs a registrant in Bulgaria and a qualified electronic signature (КЕП) as proof of identity; as a private person Polina needs a personal one. If she has none, she gets one first from a Bulgarian provider (for example Evrotrust, B-Trust or InfoNotary).
- The owner’s name, address, phone and email are public in the .bg WHOIS (no privacy option), ICDSoft says an organisation’s details are public; before paying, check what the registrar shows for a private person, and use an email made for the site rather than her private one.
- Price: about €30 a year. ICDSoft charges $25.45 a year with hosting and $34.70 without; Jump.bg €29.60. Same price at renewal at both.

Steps for Polina:

1. Have the КЕП ready.
2. At the chosen registrar (best the same company as the hosting), search for `urbanfox.bg`.
3. Registrant: Polina as a private person. Contact email: one she reads, ideally made for the site.
4. Choose the years (1 to 10) and pay.
5. Turn on automatic renewal or reminders: a .bg domain is renewed at least 30 days before it expires.
6. If the registrar allows a technical contact, add Petya; otherwise send Petya the login, so she can point the domain at the hosting.

**Hosting: the two options compared**

What the site needs: SSH access (the deploy copies files over SSH), PHP 8.4, enough power for WooCommerce, daily backups, free SSL, servers in the EU, a staging subdomain, email accounts on the domain, and a login for Petya.

|  | ICDSoft (Bulgarian company, data centre in Sofia) | Nordicway (Danish company, Aarhus) |
| --- | --- | --- |
| Plan | Core, Europe region. Advanced if the staging subdomain counts as a second website | PLUS+, the only plan |
| First year | Core $117.22 (Advanced $178.85) | 9.50 DKK a month + 110 DKK setup: about €30 |
| From year two | about $147 to $170 a year (Core) | 29 DKK a month: about €47 a year |
| Space | 20 GB, 1 website (Core); 50 GB, 50 websites (Advanced) | 10 GB, unlimited sites; up to 100 GB as an extra |
| SSH | Included, switched on in the control panel | Included |
| Language, invoices | Bulgarian; one place for domain and hosting | Danish site and support; invoice from a Danish company |
| For this project | Polina deals with a local company in her language | The template’s deploy was set up on Nordicway, and Petya knows it |

SuperHosting.bg is also popular in Bulgaria, but its price pages could not be read and SSH on its plans is not confirmed; it can be compared by hand.

**Petya’s access**

- Billing and ownership stay with Polina: the account, the invoices and the renewal reminders.
- Nordicway lets the account owner connect a developer’s own Nordicway account (confirmed by Petya, 22 December 2026): Polina connects Petya’s account, the same way as on Petya’s other client sites. No shared passwords.
- Renewal reminders for both domain and hosting go to Polina and to Petya.

**Yearly cost at a glance**

| Item | Nordicway route | ICDSoft route |
| --- | --- | --- |
| Domain urbanfox.bg | about €30 | about $25 (with hosting) |
| Hosting, from year two | about €47 | about $147 to $170 |
| Plugins | €0 | €0 |
| КЕП, only if Polina has none | provider’s price | provider’s price |
| **Total a year** | **about €77** | **about $170 to $195** |

Sources: [ICDSoft hosting](https://www.icdsoft.com/en/hosting), [ICDSoft .bg domains](https://www.icdsoft.com/en/domains/bg), [Nordicway webhotel](https://nordicway.dk/webhotel/), [Jump.bg domain prices](https://help.jump.bg/en/blog/how-much-does-a-domain-name-cost-en), [.bg on Wikipedia](https://en.wikipedia.org/wiki/.bg).

## Phase 4: hosting, deploy and launch

The deploy pipeline is already built; it needs a host, a domain and its secrets. Staging should be online early in Phase 2, so Polina reviews real pages on a real address, not screenshots.

**Set up once**

1. Hosting: Nordicway. Staging on Petya’s account now; Polina’s own PLUS+ account, bought as a private person, with access for Petya; staging can start on Petya’s account (see “Domain and hosting”).
2. Domain (question 7) and DNS. Staging on a subdomain, for example `staging.<domain>`, behind a password.
3. GitHub: environments `staging` and `production` with the deploy secrets, then the `DEPLOY_ENABLED` variable set to `true` (README, Deploy setup).
4. WordPress installed on both, with the plugins activated in wp-admin after the first deploy.
5. Email on the domain (for example `hello@<domain>`), FluentSMTP connected to it, and SPF, DKIM and DMARC records in DNS so the contact form’s mail doesn’t land in spam.
6. Content: pages are built on staging, then the database and uploads are copied to production once, before launch (WP-CLI export and search-replace of the URL).

**Launch checklist**

- [ ] Every page approved by Polina on staging
- [ ] Contact form tested on production: the email arrives and isn’t spam
- [ ] “Discourage search engines” is off on production, on on staging
- [ ] SSL works, `http` and `www` redirect to one address
- [ ] Favicon, social preview image and page titles checked
- [ ] Privacy policy and company details online
- [ ] Core Web Vitals checked with PageSpeed Insights on the home page and one service page
- [ ] Keyboard and screen-reader check on home, a service page and contact
- [ ] Search Console and Bing Webmaster verified, sitemap submitted
- [ ] Google Business Profile links to the new site
- [ ] Instagram and Facebook bios link to the new site
- [ ] Backup taken right after launch

## After launch

The first three months decide whether the site brings customers; after that it needs about an hour a month.

| When | What | Who |
| --- | --- | --- |
| First week | Check Search Console for indexing errors; fix broken links | Claude, Petya |
| Monthly, first 3 months | Search queries, clicks and form enquiries; adjust titles and texts of pages that show up but get no clicks | Claude drafts, Polina approves |
| Weekly | Dependabot and WordPress updates, merged after CI passes; the site test runs every Monday by itself | Agents, Petya |
| Every quarter | Review prices, hours, photos and the FAQ; ask for new Google reviews | Polina |
| Every quarter | Restore a backup once, to know it works | Petya |
| When the business changes | New service = new page, with its own keyword and a link from home | Claude builds, Polina writes |
