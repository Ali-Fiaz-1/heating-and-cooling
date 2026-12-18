# Test report, additions and what was not verified

**City change:** the site was first built for Las Vegas, NV and then switched to Dallas, TX on request (Settings defaults, 11 Dallas area suburbs, phone area code 214 placeholder, time zone America/Chicago, seed copy, FAQs, schema, tests, docs). The two photos named after Las Vegas were renamed to neutral names and their alt text no longer mentions mountains or desert. No Las Vegas or Nevada text remains in code, docs or tests. Tests and baseline were re-run after the change: 62/62 and 31/31, and the Home audit was re-run at 320, 768 and 1536 plus Contact at 320 (no issues). The full width matrix above was run before the city change.

Run on the local site (PHP 8.2 built-in server, port 8102, Windows). Final run after the last code change: round trip **62 of 62**, security and quality **31 of 31**. Scripts: `tests/cms_test.php`, `tests/quality_test.php`, `tests/responsive_audit.js` (served temporarily and evaluated in the browser on each page) and `tests/baseline/baseline.php` + `after.php`.

The tests need a signed in admin. A temporary account was created by a throwaway script for the run, its password was random and never written down, and all users were deleted afterwards. The database was checked at the end: 0 users. Run `php bin\set_admin.php` to create the real admin.

## Baseline crawl before and after

All public pages return 200 with the same titles, descriptions, H1, canonical, robots, schema (`HVACBusiness`), image counts and zero images missing alt text. `/admin/` redirects to login (302), `/robots.txt` and `/sitemap.xml` return 200. The only differences are small word count changes on Home (1783 to 1786), Services (851 to 857) and About (355 to 359). These come from copy edits made after the baseline was recorded (service renamed, wording softened), not from the CMS tests.

## Responsive audit (no horizontal scroll, no clipped text, tap targets of 44px or more, no unexpected wraps)

| Width | Pages | Result |
|---|---|---|
| 320, 375, 768, 1024, 1536 | Home, Services, About, Contact, Thank you, 404 | No issues |
| 414, 600, 820, 1280, 1920 | Home | No issues |

Service card columns on Home: 1 (up to 600), 2 (768, 820), 3 (1024, 1280), 4 (1536, 1920). The audit was re-run on Home at 320 and 375 after the final fix. Scrollbar width makes some reports read 1521 instead of 1536.

## Additions in this site

- "Thermal" look: frost, ink, ice blue and ember/coral, Unbounded and Figtree fonts, pill shapes and liquid glass panels.
- Loader: thermostat ring counting 50 to 72 degrees, then six vent louvers swing open.
- Hero: heat layers that shift from warm to cool with scroll, temperature readout and bar, airflow lines, heat shimmer.
- Mobile menu: "blind drop" panel with staggered pill links.
- Arched service cards, thermometer timeline for the process, pricing explainer tabs.
- Quote builder with a draggable thermostat dial (pointer and keyboard, slider role) that adds the feel to the request.
- Cooling and Heating mode switch in the closing call to action.
- `HVACBusiness` schema, `hvsess` session cookie, widened claims rule in the SEO suggestions (licensed, certified, insured, emergency, lowest price, savings and similar).
- 12 hidden placeholder service pages (draft, noindex), 8 FAQs, gas smell and carbon monoxide safety notice with no DIY steps.

## Not built

- No real team photos or logo. No real service page copy. No reviews, licence numbers, certifications, prices or savings figures.
- No analytics, email delivery set up, or live domain.

## Not verified

- Real phones and tablets, Safari and Firefox (checked in the built-in browser only).
- Real time animation feel (the browser pane throttles animations, end states were forced and checked).
- Email delivery, page speed on a live host, Apache or nginx rules.
- Photos were checked by eye for logos and readable brand text, not reverse searched. The brand name "Frostember Heating and Air" is a placeholder checked by judgment only, no trademark search.

## Photo credits (Pexels, free to use)

Pexels photo IDs: 5463587, 5463581, 6471914, 6471912, 5463585, 32588555, 41253532, 41253546, 41329784, 30312507, 36818203, 36077581, 34558052, 36730582, 8293646, 36248286, 34578854, 38788452, 8054853, 36567831, 36567847. The hero and rooftop repair images have the top edge cropped to hide a sign.
