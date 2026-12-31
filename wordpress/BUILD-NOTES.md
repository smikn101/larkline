# Larkline Estates: WordPress build notes

Site: https://sierrak5.sg-host.com/ (theme "Larkline Estates by Pencilino", framework prefix `pcl-`)
Source: github.com/smikn101/larkline, folder `wordpress/` (theme, theme zip, snippets, media)

## What lives where
- Theme: layout, design and motion. Editable text and images go through Pencilino; every page also renders with Pencilino off.
- Motion (assets/js/site.js) runs for visitors and logged-in editors, and pauses only while Pencilino edit mode is on (`pencil-selection-active` on `<html>`).
- FluentSnippets (source in `wordpress/snippets/`):
  - "Larkline: listings, agents and neighbourhoods" (post types, taxonomies, Agent role, own-listings filter, and the `larkline_fields_*` helpers the field snippets share). Listings live under /properties/.
  - One snippet per field group. Each registers its meta (type, default, sanitize, auth, REST), draws its box first in the main column and saves only fields that were on screen: "Larkline: listing fields", "Larkline: agent fields" (also lists the agent's properties and guides), "Larkline: article fields", "Larkline: neighbourhood guide fields".
  - "Larkline: fields admin style" (CSS, admin) and "Larkline: fields admin scripts" (JS, admin footer): the shared look, the sortable photo gallery and the searchable neighbourhood picker. The front end doesn't use them.
  - "Larkline: valuation requests" (emails the agent for the chosen neighbourhood, adds a "Followed up" entry status).
  - "Larkline: leads" (snippet 11, self-contained): admin menu item "Leads" with tabs Leads, Statuses and Access. Every submission of the valuation form is a lead. Status and notes are saved as Fluent Forms submission meta (`larkline_lead_status`, `larkline_lead_notes`); statuses are option `larkline_lead_statuses` and the extra users with access are option `larkline_lead_users`. Administrators always have access; the Access tab is administrators only. Switching the snippet off removes the menu and leaves the form and entries alone. Colours follow the user's WordPress admin colour scheme.
  - "Larkline: classic editor everywhere" (every post type uses the classic editor).
  - "Larkline: business details" (its own admin menu item after Pages: office phone, email, street, city, postal code, map link in option `larkline_business`; shortcodes [larkline_phone], [larkline_email], [larkline_address]).
- Field keys are unchanged from the first build (`listing_gallery` is still comma-separated attachment IDs), so no migration was needed.
- The header, footer, Privacy Policy and the form's thank-you message all read the phone, email and address from Business details. In Pencilino they link to that page.
- Properties page (template "Properties", page-templates/template-homes.php): filters on the left, the homepage card grid, Grid and Map tabs. Filters live in the address (area, type, status, min, max, beds, baths, agent, sort, view), so filtered links can be shared. assets/js/properties.js updates results through /wp-json/larkline/v1/properties (inc/properties.php). The map is an illustrated Vancouver drawn in the brand colours; pins use each listing's "Map pin latitude/longitude" fields, set at the cross streets.
- Archives: /properties/area/{neighbourhood}/ and /properties/type/{type}/ open the Properties page with that filter set. Blog categories keep their own archives. Listings and agents keep their single pages.
- Fluent Forms (free): "Larkline valuation request" (ID in option `larkline_valuation_form`). The theme script turns each section break into a step. Step words are Pencilino fields under home.valuation.step_*.
- Sub page heroes (template-parts/components/page-hero.php): title and intro on the page's own colour, photo inside the hero on the right (stacked on phones). An optional `after` argument adds buttons under the intro.
- Properties grid rhythm: a feature row (wide card plus a regular one, alternating sides), then a row of three regular cards, repeating.
- Pages visitors only see in certain situations:
  - 404 (404.php): sub-page hero with a search-free layout, a homepage button and four link cards (template-parts/components/next-links.php). Search results (search.php) are unchanged.
  - Thank you (/thank-you/, template "Thank you"): not indexed. The valuation form redirects to /thank-you/?area={neighbourhood} (Fluent Forms > Settings > Confirmation, custom URL), and the page names that neighbourhood's agent. Open it directly and it shows the same page without the agent line. The form's old on-page message is still saved as a fallback.
  - Terms of Use and Accessibility are plain block-editor pages (page.php) in the footer next to the Privacy Policy. They use [larkline_email], [larkline_phone] and [larkline_address]. Draft copy: have a lawyer review the Privacy Policy and Terms before launch, and update the accessibility page after any audit.
  - No maintenance page yet. Add one before launch (503 status, phone and email).
- Content: 4 agents (/team/), 12 listings (/properties/), 6 neighbourhood guides under /neighbourhoods/, Journal with 3 articles, Privacy Policy, Terms of Use, Accessibility, Thank you, private Brand guide page.

## Brand layer
- City colours: harbour (`--pcl-secondary-harbour-1/2`), cedar and sage (`--pcl-secondary-cedar-1/2`), blossom and rose (`--pcl-secondary-blossom-1/2`). Classes `pcl-bg-harbour`, `pcl-bg-harbour-2`, `pcl-bg-cedar`, `pcl-bg-sage`, `pcl-bg-blossom`, `pcl-bg-rose`.
- Pale pink and pale green never sit next to each other.
- Neighbourhood colours `--pcl-hood-{slug}` (Gastown brick, Yaletown plum, West End gold, Strathcona teal, Kitsilano pink, Mount Pleasant cobalt), applied with `hood-{slug}` on guide and listing bands, tiles, listing cards and neighbourhood pills.
- Patterns: street grid (`has-grid`) and soft houses (`has-houses`), on the home page and the sub page hero bands. Large houses watermark in the footer.
- Display headings: page and section titles in capitals with one italic word (its own Pencilino field `{section}.accent`, or a name). Card titles, quotes and article subheadings stay in sentence case.
- City details: neighbourhood name strip, coordinates labels (`global.coords.*`).

## Open items
- Search engines are asked not to index the site until launch.
- Stock photos are placeholders for the client's own photos.
- Agent lines, listing descriptions and two articles are drafts for review.
- SEO: Rank Math (free account connected) handles titles, descriptions, Open Graph, schema and the sitemap. Only Home is done (title, description, focus keyword, Article schema off); the other pages, title patterns, business details and the site-wide share image (media item "Larkline share image", 1200x630) are still to do. Rank Math prints no canonical or sitemap while "Discourage search engines" is on. The Home H1 is the small hero label ("Vancouver real estate agents"); the slogan is a styled paragraph.
- Security (December check): FluentAuth handles login protection. Snippets `comments-off` and `no-file-editing` close comments site-wide and switch off the dashboard file editors. The admin display name is "Larkline Admin" so the login email is not public. readme.html was deleted and WordPress brings it back after core updates. Still open: security headers from the host, Turnstile on the valuation form if spam appears.
- Email delivery may need SMTP.
- Before launch: turn off "Discourage search engines", add a maintenance page, and add conversion tracking on /thank-you/ if the client wants to count valuation requests.
