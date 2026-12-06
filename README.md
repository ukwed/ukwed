# Event Reports — ukwed

WordPress plugin source for The Yorkshire Wedding Awards reports (catering, drinks, sponsorship, tickets and supplier choice).

- **Current version:** 2.4.517
- **Release zip:** `releases/cff-event-reports-v2.4.517.zip`
- **Plugin source:** `cff-catering-report/`
- **Revision history:** see `CHANGELOG.md`

## Install

WordPress → Plugins → Add New → Upload Plugin → choose the release zip → **Replace current with uploaded**.

## Notes

- Tables 23 and 24 are intentionally excluded from the catering table-plan outputs.
- Yearly frozen archives are stored on the site in `wp-content/uploads/cff-catering-report-…/archive/` with a `YYYY-` filename prefix and are never overwritten once created.
- Frozen table-plan shortcode: `[cff-table-plan archive="YYYY"]` (for example `[cff-table-plan archive="2026"]`). Use **Generate New Archive** on the Catering Report dashboard to capture the next year.
- From v2.4.439 onward, each build bumps the plugin version (header, `CFFCR_VERSION` constant and readme Stable tag) and should be committed/tagged here.
