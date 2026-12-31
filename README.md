# Larkline Estates

Larkline is a fictional Vancouver real estate agency: the people, listings, prices and contact details are made up.

## Current version: the WordPress site

The live site at https://sierrak5.sg-host.com/ is built from the `wordpress/` folder:

- `wordpress/larkline-estates/` is the custom theme (Pencilino plugin rules, LWPR framework with the `pcl-` prefix). `wordpress/larkline-estates.zip` is the same theme ready to upload.
- `wordpress/snippets/` holds the Fluent Snippets code: content types, custom fields, business details, valuation routing, the Leads manager, comments off and no file editing.
- `wordpress/media/` has the images used by the site.
- `wordpress/BUILD-NOTES.md` explains the setup, pages, plugins, SEO and security notes, and what is still open before launch.

## Earlier versions: HTML prototype

The clickable HTML prototype (v6) at the top level of this repo is the design round that came before the WordPress build, and v1 to v5 are in `archive/`. It is kept for reference and does not match the live site.

### Prototype pages


- `index.html` home
- `homes.html` homes for sale, with filters
- `property.html` single listing template
- `neighbourhood-*.html` neighbourhood guides (Gastown, Yaletown, West End, Strathcona, Kitsilano, Mount Pleasant)
- `agent-*.html` agent pages (Daniel Reyes, Priya Nair, Marcus Bell, Sofia Lindqvist)
- `journal.html` and `article.html` journal archive and article template

## Built with

- Plain HTML, one stylesheet (`css/styles.css`) using the LWPR CSS framework variables and classes, and one script (`js/site.js`) for the header, footer reveal, counters, filters, rails and scroll video.
- Fonts: Newsreader and DM Sans from Google Fonts.

## Still placeholder

- Listing descriptions, agent personal lines, neighbourhood guide copy and the article text are drafts for review.
- Interior photos and headshots are free stock from Unsplash and Burst. The office photo and the street photos are temporary.
- The valuation form shows its steps and confirmation only; nothing is sent.

See `website-plan.md` for the approved plan and the notes from each round.
