# Larkline Estates: website plan (approved)

**Direction:** calm editorial, inspired by design idea 1 (serif headlines, panels overlapping photos). Logo orange #e06e1c, warm off-white and charcoal. Newsreader + DM Sans. Main CTA: "Request a free valuation". No generic skyline; street-level neighbourhood photos.

**Sitemap:** Home (v1) · Property template (v1) · Homes archive (later) · Journal archive + article template (later). Team and valuation are home sections. Valuation form repeated at the end of each property page.

**Home:** header, hero, proof strip, small on purpose (office photo), homes for sale (filter pills), streets we know, team, valuation form, journal, footer.
**Property:** photo mosaic, title block, facts, description, at a glance, sticky agent card (call, WhatsApp, email, no form), neighbourhood, more from the agent, seller bridge, footer.

**Open items:** office photo reads as New York, replace before launch. Real listing descriptions, agent bios and photos, article texts, testimonials, sold stats still needed. Valuation response time to confirm with Claire. CMS needs: agents edit only their own listings, valuation requests routed to the neighbourhood agent and tracked until followed up. Commission is never shown.

## v2 changes
- Pages: Home, Homes archive (homes.html, JS filters by neighbourhood, type, agent, status, plus sort; reads ?n= and ?agent= from links), Property template, Journal archive, Article template (draft text marked for Claire's review).
- Curtain footer reveal with parallax (js/site.js), static footer when taller than the screen.
- Headroom header: tint after 40px, hides on scroll down, returns on scroll up, never in the first 100px or with the menu open.
- Count-up stats, inline team with headshots, journal thumbnails, featured listing cards (span two columns), valuation section over a Strathcona photo.
- Neighbourhood photos supplied by Sierra: Kitsilano, Mount Pleasant, West End, Yaletown, Strathcona. Kitsilano carries a photographer signature, confirm licence. Mount Pleasant is low resolution (720px).

## v3 changes
- Buttons: light text on orange everywhere. Button fill uses the deeper orange (#b4540f, 4.7:1 with the light text); the logo orange with white text is only 3.1:1.
- One lighter overlay for every photo and video section; colour photos instead of greyscale.
- Square curtain edge (radius 0).
- Regular listing cards stretch to match featured cards; team uses subgrid so names, areas and phone links line up.
- Streets rail: arrow buttons plus mouse drag (touch keeps native swipe).
- New video quote section (Davie Street video, Claire's words from the call, needs her approval), with a pause button.
- Journal on home: list with a large hover preview image.
- Sub-pages: photo hero with an overlapping title panel.
- New Yaletown photo (640px wide, fine for tiles, too small for a full-width hero).

## v4 changes
- Home hero: larger photo that wipes in, title panel offset well down with the valuation button inside, words rise in line by line, small Kitsilano inset photo, subtle parallax, scroll cue.
- Scroll-scrubbed Davie Street video (assets/video/davie-street-scrub.mp4, keyframe every 5 frames, 3.6 MB) with three captions; static poster and list for reduced motion or no JS.
- Valuation section: placeholder testimonial (clearly labelled) and two recently sold homes from Claire's spreadsheet.
- Sub-page hero panel now light-2 with full rounded corners.
- New pages: agent-[name].html (4) and neighbourhood-[name].html (6: Gastown, Yaletown, West End, Strathcona, Kitsilano, Mount Pleasant). Guide copy and agent lines are drafts for review.
- Neighbourhoods without a photo (Coal Harbour, Kerrisdale, Fairview, Downtown, Olympic Village, The Drive) link to the filtered homes page until they get a guide.

## Map view: what it needs
- Map library: Leaflet with free OpenStreetMap or CARTO tiles (no key), or Mapbox/Google Maps (API key, billing account, usage limits).
- Coordinates per listing: an approximate latitude and longitude for each cross street, stored as two fields on the listing (ACF in WordPress). Pins should sit at the intersection, not the house, since Claire keeps house numbers off the site.
- In WordPress: a listing post type with price, status, agent and coordinates; the archive outputs the visible listings as JSON for the map, so the filters drive both grid and map.
- Design: grid/map toggle, price pins in the brand style, a small card on pin click, and the list beside the map on desktop.

## v5 changes
- Removed the placeholder testimonial from the valuation section (recently sold stays).
- Agent cards on the home page link to the agent page from anywhere on the card; call and WhatsApp links still work on their own.
- Streets rail shows about half of the next tile.
- Home hero back to the v3 layout (photo, title panel, dark selling box) with the v4 motion; title panel now starts 96px below the top of the photo.

## v6 changes
- Section headings rise in word by word when they scroll into view (same motion as the hero headline).
- Office photo wipes in and its card slides up when the section comes into view.
- Both are skipped with reduced motion, and content stays visible without JavaScript.
- Neighbourhood rail pins on desktop: the mouse wheel moves the cards sideways, then the page continues. Arrows and mouse drag move along the same path. Phones keep a normal swipe; reduced motion keeps the plain rail.
