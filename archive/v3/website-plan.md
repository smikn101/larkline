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
