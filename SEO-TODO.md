# Off-site SEO to-do: Pars & Pints

The website changes get Google to understand and trust the site. For searches like
"golf simulator near me" and "indoor golf Southaven", though, the **Google Maps results
(the "map pack")** decide who gets the clicks. Those rank mostly on the Google Business
Profile, reviews and consistent listings. That's where Back Nine (a franchise) gets its
head start. None of this needs code. Most of it is a one-time job for the owners.

Order = biggest impact first.

---

## 1. Google Business Profile (do this week)

Manage it at https://business.google.com

- [ ] **Confirm the profile is claimed and verified** by the owners.
- [ ] **Categories.** Primary category: pick the closest golf option Google offers
      (type "golf" and "simulator" in the category box and choose the best match).
      Add as secondary categories: *Sports bar*, *Pub* or *Irish pub*, *Event venue*,
      *Party venue* and *Bar & grill*. Categories are the strongest map-ranking signal.
- [ ] **Website:** `https://www.parsandpints.com/` (with the `www` and the `https`).
- [ ] **Booking / appointment link:** `https://yourgolfbooking.com/venues/pars-and-pints/booking`
- [ ] **Hours:** the bar's hours (Sun–Thu 12–10 PM, Fri–Sat 12 PM–12 AM). The owners should decide
      whether to list the business as open 24 hours instead, since golf is 24/7 for everyone.
- [ ] **Description** (750 chars max). Lead with: "Southaven's TrackMan golf simulator bar
      in Silo Square. Bays from $25/hour, open 24/7 to everyone…"
- [ ] **Products / Services with prices:** Golf simulator bay ($25 to $55/hr by day and time),
      Memberships, Birthday parties, Corporate events, Virtual mini golf. Link each one
      to its page on the site.
- [ ] **Photos:** at least 20 to start (bays, people playing, the bar, food, outside with
      the sign), then add 2–3 new ones every week. Profiles with fresh photos rank better.
- [ ] **Posts:** one a week (a tournament, a league announcement, a game-day special).
- [ ] **Q&A:** post and answer your own top questions (price, walk-ins, kids, membership).

## 2. Reviews (start now and keep going)

Review count, rating and how recent the reviews are are huge map-pack factors.

- [ ] Put a **QR code to the Google review link** on the bar, in each bay and on receipts.
- [ ] Staff ask every happy group before they leave.
- [ ] Text or email a review link after each booking or party, if the booking system allows it.
- [ ] **Reply to every review.** Naturally mention what they did ("Glad you enjoyed the
      golf simulator for your birthday party!"). Google reads replies.
- Never buy reviews or offer anything in exchange for them. That's against Google's rules.

## 3. Fix listings that point to the wrong place

Google cross-checks the business name, address, phone number and website everywhere.
Mismatches hurt rankings.

- [ ] **YourGolfBooking venue page** lists the website as `pars-and-pints.square.site/home`.
      Change it to `https://www.parsandpints.com`.
- [ ] **Old Square Online site** (`pars-and-pints.square.site`): unpublish it, or point it
      to the new site, so Google doesn't see two competing websites.
- [ ] Use exactly this everywhere: **Pars & Pints, 2842 May Boulevard, Suite 105,
      Southaven, MS 38672, (662) 733-6363, https://www.parsandpints.com**
- [ ] Instagram and Facebook bio links: use `https://www.parsandpints.com`.

## 4. Get listed where Back Nine already is

These directories rank for "golf simulator Southaven" themselves, and each one is a link back to you.

- [ ] Discover DeSoto (DeSoto County tourism): https://www.discoverdesoto.org (Back Nine is listed)
- [ ] Southaven Chamber of Commerce member directory (Back Nine is listed)
- [ ] TrackMan's "find a location" locator (ask your TrackMan rep)
- [ ] Indoor golf directories: indoorgolffinders.com, golfsim.co, golfsimmap.com, teebly.io
- [ ] Yelp, Apple Business Connect (Apple Maps), Bing Places, TripAdvisor
- [ ] Silo Square's own website tenant directory, with a link to the site

## 5. Google Search Console (15 minutes, Evan)

- [ ] Verify `parsandpints.com` at https://search.google.com/search-console
      (a DNS record in cPanel's Zone Editor is easiest).
- [ ] Submit the sitemap: `https://www.parsandpints.com/sitemap.xml`
- [ ] Use *URL Inspection* → *Request indexing* on the home page and the new pages:
      /indoor-golf, /birthday-parties, /corporate-events, /mini-golf, /sports-bar,
      /things-to-do-in-southaven, /golf-simulator-memphis
- [ ] Do the same in Bing Webmaster Tools (it can import from Search Console).
- Check back in 4–6 weeks: *Performance* shows which searches you appear for.

## 6. Links from local sites

- [ ] Ask the press that covered the opening (DeSoto Times, DeSoto County News,
      WhatNow Memphis, Kids Out & About Memphis) to add a link to parsandpints.com.
- [ ] Sponsor or host something local (high school golf team, a charity tournament) and
      get a link from their website.
- [ ] When league details are ready, announce them to the same outlets.

## 7. Keep the site fresh

- [ ] Post every tournament in the admin panel. The tournament pages are indexed.
- [ ] When league details are ready, update /leagues (send them to Evan).
- [ ] If bay prices change, update `$BAY_RATES`, `$PRICE_FROM` and `$PRICE_MAX` in `site/includes/head.php`.
      The prices are also written out in the FAQ text on the home page, /indoor-golf,
      /birthday-parties, /mini-golf and /golf-simulator-memphis.

---

### Measuring it

Google Analytics (already on the site) now records these clicks as events:
`book_bay_click`, `membership_click`, `phone_click`, `directions_click`,
`event_inquiry_click`. In GA4, go to *Reports → Engagement → Events*. You can mark
`book_bay_click` as a key event to track bookings that came from search.
