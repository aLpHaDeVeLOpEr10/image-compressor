# PicsCompressor — Backlink & Listing Kit

Prepared 3 December 2026. Everything here describes features that exist on the site today; keep it that way when you edit.
No paid links, link exchanges or mass directory submissions (see Google's spam policies:
https://developers.google.com/search/docs/essentials/spam-policies#link-spam).

Goal from the audit: 15–30 relevant referring domains in 90 days.

---

## 1. Check the current profile first (10 minutes)

1. Search Console → **Links** → "Top linking sites". Export it.
2. Ahrefs free Backlink Checker (https://ahrefs.com/backlink-checker) → enter `picscompressor.online` → note referring domains.
3. If both show close to zero, that confirms the audit's diagnosis. No disavow or cleanup is needed unless you see obvious spam.

---

## 2. Copy you can paste

**Name:** PicsCompressor
**URL:** https://picscompressor.online
**Category:** Image tools / Image compression / Developer & web tools
**Pricing:** Free, no account

**Tagline (≤60 characters):**
Free image compressor that hits an exact KB size

**Short description (≤160 characters):**
Compress JPG, PNG and WebP to an exact size like 20KB or 100KB, resize or crop, and batch up to 20 images — in your browser, free, no sign-up.

**Long description (~100 words):**
PicsCompressor is a free online image compressor for JPG, PNG and WebP. Set a quality level or an exact target size (from 5 KB to 20 MB) and it finds the highest quality that fits, resizing only when it must. It also resizes to exact pixels with crop-not-stretch framing, crops passport-shaped photos, converts between JPG, PNG, WebP and from AVIF, and compresses up to 20 images at once with a ZIP download. In modern browsers the images never leave your device. Every tool page shows real measured examples, and the site explains KB limits (1 KB = 1,024 bytes) for upload forms.

**Feature bullets:**
- Target size mode: 20 KB, 50 KB, 100 KB, 200 KB, 500 KB, 1 MB or any custom value
- Runs in the browser in modern browsers; images are not uploaded or stored
- Batch: up to 20 images, one ZIP download
- Resize by percentage or exact pixels; crops instead of stretching
- Passport/visa photo shapes with zoom and position framing
- Converters: PNG↔JPG, JPG/PNG→WebP, WebP→JPG, AVIF→JPG
- Removes EXIF/GPS metadata on re-encode

**Alternatives to list it against:** TinyPNG, iLoveIMG, Compressor.io, Squoosh, 11zon image compressor

---

## 3. Where to submit (do these yourself, one per day is fine)

| Site | Why | Notes |
| --- | --- | --- |
| AlternativeTo (alternativeto.net) | Ranks for "TinyPNG alternative" searches | Add as an alternative to TinyPNG and iLoveIMG; use the short description |
| Product Hunt (producthunt.com) | One-time launch, brand mentions | Launch on a weekday morning (US time); prepare 3–4 screenshots: target size, batch result, passport crop |
| SaaSHub (saashub.com) | Alternatives pages, indexed | Free listing |
| Free-for.dev style GitHub lists | Developer audience | Only lists whose rules allow free web tools; open one clear PR each |
| Your own GitHub profile/README | Easy, honest link | Link to the site from your profile README |

Skip "submit to 500 directories" services and any site that asks for payment or a reciprocal link.

---

## 4. Answering real questions (ongoing, 2–3 per week)

Where: Reddit (r/techsupport, r/webdev, r/photography, r/Wordpress), Stack Exchange (Super User, Photography, Webmasters), Quora.

Rules that keep this from being spam:
- Answer the question fully **without** needing the link. Add the link only when it is the direct solution.
- Disclose that you built it ("I made a free tool for this: …").
- Read each community's self-promotion rules first.

**Template — "How do I get a photo under 100KB for a form?"**
> The trick is to resize before lowering quality. A 12-megapixel phone photo only fits 100 KB at very low JPG quality, but the same photo resized to about 1200 × 900 fits at quality ~80 and looks clean. Also note many forms count 1 KB as 1,000 bytes, so aim for 95 KB. (Disclosure: I built a free browser-based tool that does this automatically — picscompressor.online/tools/compress-image-to-100kb — but any editor that lets you resize and export JPG works.)

**Template — "PNG to JPG made my logo bigger?"**
> That's expected: PNG stores flat colours very efficiently and JPG doesn't. In my tests a 13.7 KB transparent logo became 31 KB as a JPG and lost its transparency. Keep logos as PNG (reduce to a 256-colour palette) or use WebP. (Disclosure: I made picscompressor.online, which has the measurements on its PNG to JPG page.)

---

## 5. One linkable data asset (biggest link opportunity)

**"How much does WebP really save? A 100-image test"**
- 100 real photos/screenshots (your own or CC0 sources such as Unsplash, credited).
- For each: JPG q80, WebP q80, AVIF q50, PNG lossless, PNG 256 colours; record sizes and an SSIM or Butteraugli score.
- Publish a page with charts, the method and a downloadable CSV.
- Pitch to: web performance newsletters and blogs, WordPress/Shopify speed bloggers, r/webdev (as data, not promotion).

The site already has the measuring code (`php artisan` example image generator and the GD compressor), so this is mostly running a script and writing up results.

---

## 6. Track it

Every 2 weeks: Search Console → Links (new referring domains) and Performance (impressions for the tool pages). Expect weeks, not days, before links show up.
