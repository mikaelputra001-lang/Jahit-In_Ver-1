# Jahit-In --- Design System & UI Style Guide

> **Purpose:** This document is the visual and interaction source of
> truth for every Jahit-In web page and component. AI agents and
> developers MUST follow these rules when creating, extending, or
> modifying the interface.
>
> **Product basis:** Jahit-In PRD v1.0 (Draft), 22 November 2026. This
> guide translates the product requirements and approved homepage
> direction into practical UI rules. If a page-specific requirement is
> not defined here or in the PRD, choose the simplest consistent
> solution; do not invent new visual styles or product capabilities.

------------------------------------------------------------------------

## 1. Product identity

**Product name:** Jahit-In\
**Product type:** Responsive Indonesian tailoring-service marketplace.

### Brand character

The interface should feel:

-   **Lokal dan berbudaya:** Indonesian batik is part of the visual
    identity, not a decorative theme applied everywhere.
-   **Elegan:** restrained ornament, considered typography, and balanced
    spacing.
-   **Modern dan terpercaya:** clear prices, predictable interactions,
    visible order status, and straightforward language.
-   **Praktis:** users should quickly find a tailor, understand the
    service, and take the next step.

### Design principle

**Modern Indonesian Heritage:** combine a contemporary marketplace
interface with subtle Indonesian batik references.

The product UI must remain functional first. Batik must never compete
with navigation, forms, prices, status labels, or calls to action.

------------------------------------------------------------------------

## 2. Non-negotiable design rules

AI agents MUST:

1.  Use only the defined brand palette unless a semantic status color is
    required.
2.  Preserve the **60:30:10** color distribution across major page
    areas.
3.  Use flat colors only. **Never use gradients**, glow effects,
    glassmorphism, or glossy effects.
4.  Use batik as a subtle background, border, divider, or small
    ornament---not as a dense page texture.
5.  Keep content concise, scannable, and written in clear Bahasa
    Indonesia.
6.  Make prices, service scope, availability, and order status easy to
    understand.
7.  Design mobile-first and ensure all layouts work on narrow screens.
8.  Reuse the same components, spacing, radii, typography, and
    interaction patterns across pages.
9.  Use real product data when available. Never fabricate tailor names,
    ratings, prices, availability, reviews, or order progress in
    production UI.
10. Do not add features that are outside the current PRD scope or imply
    that a Rilis 2 feature is already available.

AI agents MUST NOT:

-   Create a different visual identity for each page.
-   Add random colors, random decorative illustrations, excessive
    shadows, gradients, or unnecessary animation.
-   Use emoji as substitutes for interface icons.
-   Use large batik patterns behind dense text or forms.
-   Make every section a separate rounded card. Use cards only when they
    help group related information.
-   Use tiny text, low-contrast labels, or ambiguous icon-only controls.
-   invent statistics, customer testimonials, ratings, discounts, or
    trust claims.

------------------------------------------------------------------------

## 3. Color system

### 3.1 Brand palette

  -----------------------------------------------------------------------
  Token                   Hex                     Role
  ----------------------- ----------------------- -----------------------
  `--color-maroon`        `#482326`               Primary brand color;
                                                  header, navigation,
                                                  strong emphasis, dark
                                                  surfaces

  `--color-cream`         `#F5E9D2`               Secondary brand color;
                                                  main page background
                                                  and light surfaces

  `--color-gold`          `#D9A441`               Accent; primary action,
                                                  active indicator, small
                                                  highlights
  -----------------------------------------------------------------------

### 3.2 60:30:10 rule

Apply the palette approximately across the visible page:

-   **60% Cream:** primary page canvas, content backgrounds, light
    cards, form surfaces.
-   **30% Maroon:** header, hero areas, footer, bottom navigation,
    strong brand surfaces, selected elements.
-   **10% Gold:** primary CTA, active navigation marker, key highlights,
    small decorative details.

The ratio is a visual guideline, not a requirement to color every
component mechanically. Keep the page calm and readable.

### 3.3 Text colors

Only use the standard text colors:

-   `#000000` for text on cream and other light surfaces.
-   `#FFFFFF` for text on maroon and other sufficiently dark surfaces.

Use maroon for headings or icons on cream when it is acting as a
brand-colored graphic, but ordinary body text should remain black for
clarity. Gold is an accent, not a body-text color on cream.

### 3.4 Semantic status colors

Use familiar, conventional status colors only when communicating a
status. These are functional indicators, not additional brand colors.

  -----------------------------------------------------------------------
  Meaning                 Color guidance          Example
  ----------------------- ----------------------- -----------------------
  Success / available /   Green                   Buka, pembayaran
  completed                                       berhasil, pesanan
                                                  selesai

  Warning / limited /     Amber or orange         Slot terbatas, menunggu
  waiting                                         konfirmasi

  Error / rejected /      Red                     Pembayaran gagal,
  urgent                                          pesanan ditolak,
                                                  laporkan masalah

  Informational / neutral Blue or neutral grey    Informasi, belum
                                                  diproses, detail
                                                  tambahan
  -----------------------------------------------------------------------

Rules:

-   Always pair a status color with a text label or clear icon. Never
    rely on color alone.
-   Use semantic colors sparingly and consistently.
-   Do not use green, red, or blue as decorative brand colors.
-   Ensure status text remains readable against its background.

### 3.5 Suggested CSS variables

``` css
:root {
  --color-maroon: #482326;
  --color-cream: #F5E9D2;
  --color-gold: #D9A441;

  --color-text: #000000;
  --color-text-inverse: #FFFFFF;

  --color-success: #2E7D32;
  --color-warning: #ED9B25;
  --color-danger: #C62828;
  --color-info: #1976D2;
  --color-neutral: #6B7280;

  --color-border: rgba(72, 35, 38, 0.18);
  --color-surface: #FFF9EF;
}
```

The semantic values above are implementation suggestions. Keep their
meaning consistent if the project already defines approved values.

------------------------------------------------------------------------

## 4. Typography

### 4.1 Font roles

Use a restrained two-font system:

-   **Headings / brand display:** `Playfair Display` or a similar
    elegant serif.
-   **Body / UI / forms / buttons / data:** `Inter` or a similar clean
    sans-serif.

Use the same font choices throughout the product. Do not introduce extra
display fonts for individual pages.

### 4.2 Type scale

Suggested desktop and mobile scale:

  Role                    Desktop          Mobile Weight
  ------------------- ----------- --------------- ----------
  Hero heading          48--56 px       32--38 px 600--700
  Page heading          32--40 px       26--32 px 600--700
  Section heading       24--28 px       20--24 px 600
  Card title            18--20 px       16--18 px 600
  Body                      16 px       14--16 px 400
  Supporting text           14 px       13--14 px 400
  Metadata / helper     12--13 px   12 px minimum 400--500

Rules:

-   Body text must be comfortable to read; do not shrink text to fit a
    crowded layout.
-   Use sentence case, not all caps, for normal labels.
-   Use serif typography selectively. Do not use serif for dense tables,
    form labels, or long paragraphs.
-   Keep line lengths moderate. Break long explanations into short
    paragraphs or lists.

------------------------------------------------------------------------

## 5. Layout and spacing

### 5.1 General layout

-   Use a consistent centered content container on desktop.
-   Keep page sections visually distinct through spacing, background
    changes, and subtle dividers.
-   Align section headings, cards, and content to a consistent grid.
-   Avoid unnecessary full-width text blocks.
-   Do not force every section into a card.

### 5.2 Spacing scale

Use a consistent 4 px base spacing system:

  Token          Value Typical use
  ------------ ------- ------------------------------
  `space-1`       4 px Tight icon/text gap
  `space-2`       8 px Small internal gap
  `space-3`      12 px Compact component spacing
  `space-4`      16 px Standard component padding
  `space-5`      20 px Mobile side padding
  `space-6`      24 px Card padding / section gap
  `space-8`      32 px Section spacing
  `space-10`     40 px Large section spacing
  `space-12`     48 px Desktop section spacing
  `space-16`     64 px Hero / major section spacing

### 5.3 Width and grid

-   Desktop: use a responsive 12-column grid or equivalent.
-   Tablet: reduce columns and preserve comfortable gutters.
-   Mobile: use a single-column content layout unless a compact action
    group clearly benefits from two or three columns.
-   Keep mobile side padding around 16--20 px.
-   Prevent horizontal scrolling except inside intentionally scrollable
    data regions.

### 5.4 Corners, borders, and shadows

-   Standard card radius: 12--16 px.
-   Input and button radius: 10--14 px; pill shapes are acceptable for
    search fields or compact filters.
-   Use thin, low-contrast borders in place of heavy shadows.
-   Use shadows only when needed to establish elevation, such as a
    floating menu or sticky navigation.
-   Avoid excessive rounding. Not every container needs a pill or
    capsule shape.

------------------------------------------------------------------------

## 6. Batik visual language

### 6.1 Approved use

Batik should reference the supplied Indonesian/Javanese floral and
geometric motif:

-   Low-contrast floral silhouettes in large hero backgrounds.
-   Repeating geometric or floral patterns in a narrow footer strip.
-   Thin patterned borders or small decorative separators.
-   Small motif-based brand mark, when it remains legible at small
    sizes.

### 6.2 Contrast and density

-   Keep background motifs subdued and behind content.
-   Prefer a single motif treatment per section.
-   Use a low visual contrast between the motif and its background.
-   Keep patterns away from text fields, prices, status labels, and
    important buttons.
-   Use flat, solid colors; no gradient overlays.

### 6.3 Avoid

-   Full-page repeating batik wallpaper.
-   Multiple competing motifs in one viewport.
-   Oversized ornaments that push useful content below the fold.
-   Decorative patterns inside dense forms, tables, or order details.
-   Treating batik as a substitute for information hierarchy.

**Rule of thumb:** if the user notices the pattern before the page's
main action, the pattern is too prominent.

------------------------------------------------------------------------

## 7. Navigation

### 7.1 Desktop navigation

The main navigation may include:

-   Beranda
-   Cari Penjahit
-   Cara Kerja
-   Untuk Penjahit
-   Masuk
-   Daftar

Use a maroon navigation surface with cream text. Mark the active
destination with a small gold underline or another restrained gold
indicator.

### 7.2 Mobile navigation

Use a fixed or sticky bottom navigation for the primary customer
destinations:

1.  Beranda
2.  Cari
3.  Pesanan
4.  Akun

Rules:

-   Show icon and text label together.
-   Clearly distinguish the active item using gold and/or a restrained
    indicator.
-   Keep the bar compact and prevent it from covering page content.
-   Add bottom content padding equal to the navigation height plus
    safe-area inset.
-   Do not place every feature in the bottom navigation; secondary
    destinations belong in the relevant page or account menu.

### 7.3 Role-aware navigation

The PRD defines customer, tailor, and admin roles. Navigation must
reflect the signed-in role:

-   Customer: discovery, orders, account.
-   Tailor: incoming requests, offers, order management,
    profile/services.
-   Admin: verification, transactions, disputes, reports.

Do not show customer-only navigation as if it were the tailor or admin
dashboard.

------------------------------------------------------------------------

## 8. Core components

All components must use the shared palette, typography, spacing,
borders, and interaction rules.

### 8.1 Buttons

Use three clear levels:

-   **Primary:** gold background with black text; reserved for the main
    action in a section or form.
-   **Secondary:** maroon background with white text, or a maroon
    outline on a light surface.
-   **Tertiary:** text button or subtle icon action for low-priority
    actions.

Rules:

-   Button labels start with clear action verbs: "Cari Penjahit", "Buat
    Pesanan", "Kirim Permintaan".
-   Avoid multiple competing primary buttons in the same visual group.
-   Provide hover, focus, pressed, disabled, and loading states.
-   Disabled buttons must remain legible and must not look active.

### 8.2 Search and filters

The discovery flow is central to Jahit-In.

Search should support the PRD's discovery needs:

-   Location or address.
-   Service category.
-   Distance.
-   Price range.
-   Rating.
-   Service mode: datang or antar sendiri.
-   Availability.

Rules:

-   Make the search action obvious.
-   Keep filters understandable and easy to reset.
-   On mobile, filters may open in a bottom sheet or dedicated filter
    screen.
-   Display selected filters as removable chips where useful.
-   Do not imply that location tracking is live in Rilis 1.

### 8.3 Tailor cards

A tailor card may show:

-   Business / tailor name.
-   Profile image or portfolio thumbnail.
-   Main service categories.
-   Price range.
-   Rating and review count, if real data exists.
-   Availability: Buka, Penuh, or Tutup.
-   Distance, if supported by available location data.
-   A clear action to open the profile.

Rules:

-   Price ranges must be formatted consistently,
    e.g. `Rp40.000–Rp50.000`.
-   Do not display a single fixed price if the service is configured as
    a range.
-   Never invent rating, review count, availability, or distance.
-   Use a clear empty state if no tailor is found.
-   Keep cards scannable; do not place every profile detail on the
    discovery card.

### 8.4 Service cards

The initial customer-facing service categories include:

-   Permak pakaian.
-   Jahit baru.

The PRD's initial scope includes alteration and garment tailoring such
as kemeja, daster, gamis, and baju rumahan.

A service card should communicate the service name and a short
description. Show the price range and estimated completion time when
those values are available.

### 8.5 Forms and inputs

-   Use visible labels; placeholders are supplementary and must not
    replace labels.
-   Group related fields into short sections.
-   Explain required information and validation errors near the relevant
    field.
-   Use clear units and examples for measurements, prices, dates, and
    distance.
-   Preserve user input when validation fails.
-   Use inline validation for simple errors and a summary for longer
    forms.
-   Do not place decorative batik behind form fields.

### 8.6 Status badges

Use concise text labels with semantic color and, where helpful, a small
icon.

Examples grounded in the product workflow:

-   Ketersediaan: Buka, Penuh, Tutup.
-   Order progress: Diukur, Dipotong, Dijahit, Finishing, Siap.
-   Visit progress: Mencari penjahit, Diterima, Dalam perjalanan, Tiba,
    Dikerjakan, Selesai.
-   Payment: Menunggu pembayaran, Berhasil, Gagal, Dikembalikan.

Do not invent additional workflow states without a product requirement.

### 8.7 Trust and safety indicators

Use clear, factual indicators for:

-   Harga final disetujui sebelum DP.
-   Progres pesanan tercatat.
-   Garansi revisi 7 hari for eligible sewing errors.
-   Tailor verification.
-   Arrival code for a visit.

Do not imply that every feature is automated or available in real time.
Describe Rilis 1 behavior accurately.

------------------------------------------------------------------------

## 9. Page patterns

### 9.1 Customer homepage

Recommended information order:

1.  Header / navigation.
2.  Hero statement and concise value proposition.
3.  Location and service search.
4.  Quick access to Permak Pakaian, Jahit Baru, and Penjahit Datang.
5.  Nearby tailor list or discovery results.
6.  Trust information: agreed price before DP, order progress, 7-day
    revision warranty.
7.  Footer with secondary links and restrained batik ornament.

The hero should communicate the primary value quickly. Do not fill it
with long marketing copy.

### 9.2 Search results

Prioritize:

1.  Search location and service context.
2.  Result count, if known.
3.  Filters and sorting.
4.  Tailor list / map.
5.  Empty, loading, and error states.

On mobile, show results as a readable list and make filters easy to
access. A map must not prevent users from accessing the list.

### 9.3 Tailor profile

Prioritize:

1.  Tailor identity and verification status.
2.  Availability.
3.  Portfolio.
4.  Services and price ranges.
5.  Estimated completion time.
6.  Reviews.
7.  Clear action to request a service or start an order.

### 9.4 Order creation

Make the required choices explicit:

-   Service.
-   Material source: customer or tailor.
-   Work scope: sewing only, or pattern + cutting + sewing.
-   Measurements.
-   Reference photo.
-   Notes.

Explain the difference between work scopes before price approval. Do not
hide important cost-affecting choices.

### 9.5 Order detail and progress

Show:

-   Order summary and agreed final price.
-   Deposit and remaining balance.
-   Current progress stage.
-   Progress notes and photos, when available.
-   Chat entry point.
-   Payment actions relevant to the current state.

Use a clear timeline or stepper for the stages: Diukur → Dipotong →
Dijahit → Finishing → Siap.

### 9.6 Penjahit datang

For Rilis 1, the customer selects an available partner and a schedule.
Do not design this as automatic live matching or real-time tracking.

Clearly show:

-   Visit purpose.
-   Location selection.
-   Schedule.
-   Visit fee estimate and service estimate.
-   Selected tailor.
-   Visit status.
-   Arrival code process and help/report action where applicable.

### 9.7 Tailor workspace

Prioritize practical work management:

-   Incoming requests.
-   Requests around the tailor's service radius.
-   Offers and quotes.
-   Active orders and progress updates.
-   Service catalog and price ranges.
-   Availability and visit mode.

Keep the interface task-oriented. Avoid decorative hero sections in
operational dashboards.

### 9.8 Admin workspace

Prioritize:

-   Tailor verification.
-   Transaction monitoring.
-   Dispute handling.
-   Reports.

Use compact tables with clear headings, filters, status labels, and
detail views. Do not apply decorative batik to dense data tables.

------------------------------------------------------------------------

## 10. Responsive behavior

Design mobile-first, then enhance for larger screens.

### 10.1 Mobile

-   Single-column page structure.
-   16--20 px horizontal page padding.
-   Full-width search and primary actions where appropriate.
-   Tailor cards stacked vertically.
-   Compact but readable navigation.
-   Touch targets ideally at least 44 × 44 px.
-   Forms use full-width fields.
-   Avoid side-by-side content that becomes cramped.
-   Keep key actions reachable without excessive scrolling.

### 10.2 Tablet

-   Use two-column layouts only when each column remains comfortably
    readable.
-   Keep card widths consistent.
-   Do not simply stretch the mobile layout to fill the screen.

### 10.3 Desktop

-   Use a centered content container and a clear grid.
-   Use horizontal navigation.
-   Discovery may use a list-and-map arrangement if the map is
    implemented.
-   Keep text blocks and cards at readable widths.
-   Preserve the same hierarchy and component styles as mobile.

### 10.4 Breakpoint guidance

Suggested breakpoints (adapt to the implementation framework if it
already has a standard):

``` css
/* Mobile first */
@media (min-width: 640px) { /* small tablet / large phone */ }
@media (min-width: 768px) { /* tablet */ }
@media (min-width: 1024px) { /* desktop */ }
@media (min-width: 1280px) { /* wide desktop */ }
```

Do not design only for a single screenshot size.

------------------------------------------------------------------------

## 11. Icons and imagery

-   Use one consistent line-icon family throughout the application.
-   Prefer simple, recognizable icons for location, search, sewing
    machine, scissors, garment, calendar, chat, order, profile, and
    status.
-   Pair unfamiliar icons with text labels.
-   Do not mix filled, outline, hand-drawn, and 3D icon styles randomly.
-   Use real tailor portfolio imagery when available.
-   Use neutral placeholders when images are missing; do not generate
    fake portfolio evidence.
-   Crop portfolio images consistently and preserve the garment as the
    focal point.
-   Do not use generic AI-generated people or workshop imagery as if
    they were real local tailor profiles.

------------------------------------------------------------------------

## 12. Interaction and motion

The interface should feel responsive but calm.

-   Use short, functional transitions for hover, focus, opening menus,
    and state changes.
-   Avoid decorative motion, parallax, bouncing, or constant animation.
-   Never use animation to communicate information that should be
    visible by default.
-   Respect reduced-motion preferences.
-   Use loading indicators only when an action is actually processing.
-   Provide confirmation for consequential actions such as placing an
    order, submitting an offer, cancelling, or paying.
-   Provide clear success and error feedback after actions.

------------------------------------------------------------------------

## 13. Content and language

-   Use Bahasa Indonesia as the default interface language.
-   Prefer familiar, direct words over technical jargon.
-   Use consistent terms throughout the application:
    -   "Penjahit" for tailor.
    -   "Permak pakaian" for alterations.
    -   "Jahit baru" for new garment tailoring.
    -   "Penjahit datang" for the visit service.
    -   "Rentang harga" for price range.
    -   "DP" for deposit, with an explanation where needed.
    -   "Pelunasan" for remaining payment.
-   Use Indonesian Rupiah formatting consistently, e.g. `Rp15.000` and
    `Rp40.000–Rp50.000`.
-   Keep button labels short and action-oriented.
-   Avoid exaggerated marketing claims such as "termurah", "nomor satu",
    or "100% aman" unless independently supported.

------------------------------------------------------------------------

## 14. Accessibility and usability

-   Maintain readable contrast for text, controls, borders, and focus
    indicators.
-   Never communicate status by color alone.
-   Use semantic HTML elements and accessible labels.
-   Ensure keyboard navigation and visible focus states.
-   Provide meaningful alternative text for informative images.
-   Ensure forms have associated labels and understandable error
    messages.
-   Use touch targets suitable for mobile.
-   Do not rely on hover as the only way to reveal important
    information.
-   Keep text zoom and responsive reflow usable.

------------------------------------------------------------------------

## 15. Product truth: Rilis 1 vs Rilis 2

The UI must not promise functionality that the current release does not
provide.

### Rilis 1 (MVP) --- design for this now

-   One-city launch.
-   Customer, tailor, and admin accounts.
-   Nearby tailor search, profile, portfolio, service catalog, and price
    ranges.
-   Orders, deposit and final payment, progress, chat, and reviews.
-   Request board and tailor offers.
-   Simple tailor visit: customer chooses a partner and schedule; tailor
    updates status manually.
-   Admin verification and dispute panel.

### Rilis 2 --- do not present as available in Rilis 1

-   Automatic matching to the nearest active tailor.
-   Live location tracking and arrival-time estimate.
-   Collective orders.
-   Seasonal tailoring quotas.
-   Tailor premium subscriptions.

If a Rilis 2 concept is shown in a roadmap or teaser, label it clearly
as "Segera hadir" or "Rilis berikutnya". Do not make it look
operational.

------------------------------------------------------------------------

## 16. Empty, loading, and error states

Every data-driven page must account for these states.

-   **Loading:** use restrained skeletons or a small progress indicator
    that matches the page layout.
-   **Empty:** explain what is missing and offer one relevant next
    action.
-   **Error:** state what happened in plain language and provide a retry
    or recovery action when possible.
-   **Unavailable:** distinguish closed, fully booked, and temporarily
    unavailable states.
-   **No search results:** offer filter adjustment or a broader search;
    do not fabricate results.

Examples:

-   "Belum ada penjahit di area ini."
-   "Coba ubah lokasi atau filter pencarian."
-   "Jadwal penjahit sedang penuh."
-   "Gagal memuat data. Coba lagi."

------------------------------------------------------------------------

## 17. Data integrity rules

These rules are mandatory for AI-generated interfaces:

-   Do not invent business names, profile photos, ratings, review
    counts, prices, distances, availability, or order statuses.
-   Do not calculate or display a final price unless the required
    pricing data and rules are available.
-   Clearly distinguish an estimated price range from a final price
    agreed by the customer.
-   Show DP only after the final price is approved and the applicable
    deposit rule is known.
-   Do not imply that funds are released before the order completion
    rules are satisfied.
-   Do not expose a tailor's exact location publicly; follow the PRD's
    privacy rule that exact location is shown only after an order is
    accepted.
-   Do not expose personal measurements or identity documents in public
    views.
-   Do not imply live location tracking in Rilis 1.
-   Use sample data only in clearly marked prototypes, never as real
    production data.

------------------------------------------------------------------------

## 18. AI agent implementation checklist

Before completing any page or component, verify:

-   [ ] Uses Jahit-In's maroon, cream, and gold palette.
-   [ ] Respects the approximate 60:30:10 color balance.
-   [ ] Contains no gradients or unnecessary visual effects.
-   [ ] Uses the approved serif + sans-serif typography roles.
-   [ ] Uses batik subtly and only as supporting decoration.
-   [ ] Uses consistent spacing, borders, radii, and icon style.
-   [ ] Has a clear information hierarchy and one obvious primary
    action.
-   [ ] Works on mobile, tablet, and desktop.
-   [ ] Has appropriate loading, empty, error, disabled, and success
    states.
-   [ ] Uses clear Bahasa Indonesia and consistent product terminology.
-   [ ] Does not fabricate data or unsupported product capabilities.
-   [ ] Reflects the correct user role and Rilis 1 scope.
-   [ ] Meets basic accessibility and keyboard/touch usability
    expectations.

------------------------------------------------------------------------

## 19. Instruction to AI agents

When asked to create or modify any Jahit-In page:

1.  Read this `style.md` before writing UI code.
2.  Read the relevant PRD requirements for the page's user role and
    workflow.
3.  Reuse existing project components and tokens before creating new
    ones.
4.  Follow the page patterns and component rules in this document.
5.  Implement responsive behavior, not just a static desktop mockup.
6.  Use only data supplied by the application or explicitly marked
    prototype fixtures.
7.  If a requirement is unclear, choose the simplest option consistent
    with this guide and the PRD. Do not invent new features, colors, or
    visual patterns.
8.  Keep the result visually consistent with the approved Jahit-In
    homepage direction.

**Priority order when requirements conflict:**

1.  Product correctness, user safety, privacy, and the PRD.
2.  This design system's non-negotiable rules.
3.  Existing project architecture and established reusable components.
4.  Page-specific visual preferences.

The goal is not to make every page look identical. The goal is to make
every page unmistakably part of the same Jahit-In product.
