# Changelog / revision information

Repository seeded on 2026-12-05 with plugin **v2.4.451**.

> Note on earlier binaries: local builds before v2.4.439 reused the same
> `cff-event-reports.zip` filename and were overwritten on the workstation, so
> exact binaries for every pre-2.4.439 build were not retained locally. The
> seeded source contains those behaviours (listed under the baseline below).
> From v2.4.439 onward each build bumps the version and is recorded here.

## v2.4.605 — 2026-12-08

- Form 10 submissions now show `<%fieldname39%>`: its stored value (pulled server-side from each Form 10 submission’s data, labelled with the field’s own label) is displayed as an extra bold-labelled line in the backend entry details, in both populated and natively rendered details, without duplicating it if it is already shown. Plugin bumped to 2.4.605.

## v2.4.604 — 2026-12-08

- Backend Forms 10/16 details: each `fieldname20` (Beverage Options) selection now explicitly shows its quantity — trailing “(2)” becomes “(Quantity: 2)” — on its own line, in both populated and split native details. Plugin bumped to 2.4.604.

## v2.4.603 — 2026-12-08

- `.cff-event-data-details` is now only hidden on forms whose title (“This message list is from: …”) contains “Drinks Booking Form” — Forms 10/16 and any future drinks-booking copies by title, regardless of ID. Other forms are untouched. Plugin bumped to 2.4.603.

## v2.4.602 — 2026-12-08

- `.cff-event-data-details` elements in the Forms 10/16 entry-detail areas are now hidden (`display:none`) wherever our clean populated set is shown — i.e. CFF’s native duplicate detail container is hidden outright, not just its lines removed. Other forms’ native details are untouched. Plugin bumped to 2.4.602.

## v2.4.601 — 2026-12-08

- Backend rendering change (not CSS): on Forms 10/16, each `fieldname20` (Beverage Options) selection now displays on its own line in entry details — first selection on the labelled line, subsequent selections on following lines; natively rendered details with joined values are split likewise. Plugin bumped to 2.4.601.

## v2.4.600 — 2026-12-08

- The “Sum” field is now hidden in backend entry details on Forms 10/16 — excluded from the clean populated set and stripped from natively rendered/duplicate detail lines (alongside Unused Field/Hidden/Auxiliary). Plugin bumped to 2.4.600.

## v2.4.599 — 2026-12-08

- Reversed the duplicate handling on Forms 10/16 as requested: the clean first set is kept and the second native set (Unused Field … Hidden … Auxiliary, including its duplicate-colon lines) is deleted wherever CFF inserts it — same cell or a following detail row — preserving trailing Form Page/PDF lines. A MutationObserver plus periodic watcher remove it whenever it arrives. Plugin bumped to 2.4.599.

## v2.4.598 — 2026-12-08

- Fixed duplicated sets on Forms 10/16 properly: CFF’s native details arrive late (after the previous 5s check), so the fallback fill now watches for the native first-visible label for up to 2 minutes and removes itself when it appears, leaving a single set; the late native set is repeatedly cleaned (Unused Field/Hidden/Auxiliary stripped, labels bolded with duplicate colons removed) on Forms 10/16. Plugin bumped to 2.4.598.

## v2.4.597 — 2026-12-08

- Fixed duplicated entry-detail sets in the backend: the blank-detail fallback now waits and re-checks at 900ms/2.5s/5s, removes itself if Calculated Fields’ own details appear, and only inserts as a last resort. Labels remain bold with values unbold. Plugin bumped to 2.4.597.

## v2.4.596 — 2026-12-08

- Backend entry details: field labels are now bold while their values (input/selection text) stay normal weight — in both plugin-populated and natively rendered detail lines. Plugin bumped to 2.4.596.

## v2.4.595 — 2026-12-08

- Entry details on Forms 10 and 16 no longer display the “Unused Field” line in the backend. Plugin bumped to 2.4.595.

## v2.4.594 — 2026-12-08

- Payment Info / Registered User / Status hiding extended to Forms 9 and 10 entry lists as well as the archived forms. Plugin bumped to 2.4.594.

## v2.4.593 — 2026-12-08

- Archived/cloned forms’ entry lists now also hide the Registered User and Status columns (alongside Payment Info). Plugin bumped to 2.4.593.

## v2.4.592 — 2026-12-08

- Archived/cloned forms’ entry lists no longer show the Payment Info column in the backend (Forms 16/17 and any “Archived:” form); other forms unchanged. Plugin bumped to 2.4.592.

## v2.4.591 — 2026-12-07

- ID/Invoice No search grey sub-box now sits inline on the Filter / Export to CSV / Reset row at the far right (after Reset, floated/auto-margined to the right edge), matching the supplied screenshot layout. Plugin bumped to 2.4.591.

## v2.4.590 — 2026-12-07

- ID/Invoice No grey sub-box dropped down into reserved space at the bottom of the filter box, so it no longer covers the Username/Filter controls above it. Plugin bumped to 2.4.590.

## v2.4.589 — 2026-12-07

- ID/Invoice No search is now presented in its own grey sub-box inside the bigger filter box, pinned at its bottom-right. Plugin bumped to 2.4.589.

## v2.4.588 — 2026-12-07

- ID/Invoice No search box moved back below the Filter / Export to CSV / Reset filter box (right-aligned under the Username filter), rather than inline on the filter row. Plugin bumped to 2.4.588.

## v2.4.587 — 2026-12-07

- ID/Invoice No search box order reversed: label and text box first, with the Search and Clear buttons now to the right of the text box. Plugin bumped to 2.4.587.

## v2.4.586 — 2026-12-07

- ID/Invoice No search box pinned to the bottom-right corner of the filter box (same row as Filter / Export to CSV / Reset), so it sits fully to the right under the Username field as in the mockup. Plugin bumped to 2.4.586.

## v2.4.585 — 2026-12-07

- ID/Invoice No search layout matched to the requested mockup: on the Filter / Export to CSV / Reset row, right-aligned as **[Search] [Clear] Search by ID or Invoice No: [input]**. Plugin bumped to 2.4.585.

## v2.4.584 — 2026-12-07

- ID/Invoice No search box lifted back up onto the filter row itself, inline immediately after the Reset button (same line as Filter / Export to CSV / Reset), instead of on its own line below. Plugin bumped to 2.4.584.

## v2.4.583 — 2026-12-07

- ID/Invoice No search box moved to its own line under the Username filter, right-aligned so it sits under the Username box, with clear spacing after the “Search by ID or Invoice No:” label (no longer touching the Clear button). Plugin bumped to 2.4.583.

## v2.4.582 — 2026-12-07

- ID/Invoice No search box: added a line return after the Clear button. Plugin bumped to 2.4.582.

## v2.4.581 — 2026-12-07

- ID/Invoice No search now sits inline on the filter row at the right-hand side, immediately after the Reset button (same row as Filter / Export to CSV / Reset), instead of below the Username filter box. Plugin bumped to 2.4.581.

## v2.4.580 — 2026-12-07

- The ID/Invoice No search box now sits under the Username filter box on entry lists (instead of at the top of the page). Plugin bumped to 2.4.580.

## v2.4.579 — 2026-12-07

- New separate **Search by ID or Invoice No** box at the top of Calculated Fields entry lists: type a number and click Search (or press Enter) to display only entries matching either the entry ID or its Invoice No; Clear restores the full list. Calculated Fields’ own Search box is untouched. Plugin bumped to 2.4.579.

## v2.4.578 — 2026-12-07

- Rolled back the search-by-ID/Invoice No feature (v2.4.576–v2.4.577): all search interception code removed, entries Search behaves as standard Calculated Fields again. Everything else unchanged. Plugin bumped to 2.4.578.

## v2.4.577 — 2026-12-07

- Entries Search by ID/Invoice No hardened: the Search box is now found via its label association (including wrapped inputs) with fallbacks, numeric terms filter live as you type and on the Filter button (capture phase, stops the server search for numbers), and clearing restores the list. Plugin bumped to 2.4.577.

## v2.4.576 — 2026-12-07

- Entries lists: the Search box now also searches by entry ID or Invoice No — typing a number and filtering shows only the matching record(s) (clearing the number restores the list; text searches still go through Calculated Fields as normal). Plugin bumped to 2.4.576.

## v2.4.575 — 2026-12-07

- Invoice No matching fixed for the first Form 16 record: time+IP matching across all forms is now the primary pass (earliest matching entry wins), so a copied record whose data/paid status changed no longer self-matches and blocks the fallback. Detail fill now re-checks after a short delay to avoid duplicating CFF’s own rendered details, and Hidden/Auxiliary lines are stripped from native detail cells too. Plugin bumped to 2.4.575.

## v2.4.574 — 2026-12-07

- Invoice No matching hardened further with time+data and time-only fallback passes (different form), so the first Form 16 record traces back to its Form 10 original even when content/IP details differ slightly. Plugin bumped to 2.4.574.

## v2.4.573 — 2026-12-07

- Invoice No mapping hardened: exact-content matching is now backed up by submission time + IP (+notify-to) matching against other forms, so records whose paid status or edited fields differ from the original still show the correct Form 10 source ID. Plugin bumped to 2.4.573.

## v2.4.572 — 2026-12-07

- Entries lists: the Invoice No column is now filled with the ID number from the original source form the entry was created from (copied entries map back to their source entry; entries created in the current form show their own ID). Plugin bumped to 2.4.572.

## v2.4.571 — 2026-12-07

- Entries lists: the Invoice No column heading is now bold. Plugin bumped to 2.4.571.

## v2.4.570 — 2026-12-07

- Corrected Invoice No placement: removed from the Archive cloned-forms table and added instead to Calculated Fields **entry lists**, immediately after the ID column (empty cells), on any form’s Message List screen. Plugin bumped to 2.4.570.

## v2.4.569 — 2026-12-07

- Archive box cloned-forms table gains an extra **Invoice No** column immediately after ID (header only, empty cells). Plugin bumped to 2.4.569.

## v2.4.568 — 2026-12-07

- Same Archived: relabelling extended to Form 17 (2026 Awards Food Menu Order Form → “Archived: 2026 Awards Food Menu Order Form”) and to any other “Cloned:” forms, once, on first admin load after upload. Plugin bumped to 2.4.568.

## v2.4.567 — 2026-12-07

- Generate Full ID Backup now names the new form **Archived: {old form name}** automatically (no “Cloned:” naming anywhere); the existing Form 16 is renamed the same way on first admin load after upload, and the Archive box relocates Archived: rows. Plugin bumped to 2.4.567.

## v2.4.566 — 2026-12-07

- Archive box: reduced the top spacing before the grey Backups box and the inner heading, and relabelled that heading from “Generate Full ID Backup” to **Store Old Forms** (button unchanged). Plugin bumped to 2.4.566.

## v2.4.565 — 2026-12-07

- Screen order on the Calculated Fields forms-list screen fixed to: Form List / Items List at the top, then the Archive box, then the New Form box below it (the New Form box is moved below the Archive box when it would otherwise appear above it). Plugin bumped to 2.4.565.

## v2.4.564 — 2026-12-07

- Placement on the Calculated Fields forms-list screen: the Archive box is now inserted immediately before the New Form box, so the New Form box sits below the Archive box. Plugin bumped to 2.4.564.

## v2.4.563 — 2026-12-07

- Archive box spacing: the Generate Full ID Backup line drops down with extra space above it, and the grey Backups sub-box gets an extra line-space below it. Plugin bumped to 2.4.563.

## v2.4.562 — 2026-12-07

- Archive box placement on the Calculated Fields forms-list screen: it is now inserted immediately after the Form List table (outside the list’s form, but inside its box when applicable), so the Calculated Fields New Form box sits below the Archive box. Plugin bumped to 2.4.562.

## v2.4.561 — 2026-12-07

- Archive box cloned-form table rebuilt as an exact clone of the Form List table (same header, columns and widths, minus the non-cloned rows), so its layout matches the Form List / Items List above precisely. Plugin bumped to 2.4.561.

## v2.4.560 — 2026-12-07

- Archive box cloned forms now sit in a single table with one header row and shared fixed column widths copied from the Form List above, so all rows — including the Shortcode column — line up with each other and with the list above. Plugin bumped to 2.4.560.

## v2.4.559 — 2026-12-07

- Archive box: the Backups (JSON) sub-box no longer touches the sides — it now has an even 12px margin on all sides inside the big Archive box. Plugin bumped to 2.4.559.

## v2.4.558 — 2026-12-07

- Generate Full ID Backup button now prompts **“Are you sure?”** with **Yes / No** buttons (custom modal) before duplicating the form and copying records. Plugin bumped to 2.4.558.

## v2.4.557 — 2026-12-07

- Archive box cloned-form rows: the Form List column headings (Form Name, Category, Shortcode, etc.) now appear only on the first cloned form’s table, not repeated above every new clone. Plugin bumped to 2.4.557.

## v2.4.556 — 2026-12-07

- Archive box layout: the backups list (JSON backup files with download links) now sits in its own sub-box on the right-hand side of the big Archive box, beside the Generate Full ID Backup controls. Plugin bumped to 2.4.556.

## v2.4.555 — 2026-12-07

- Cloned-form rows inside the Archive box now carry the Form List column headings (including Form Name, Category and Shortcode), copied from the list table’s own header row. Plugin bumped to 2.4.555.

## v2.4.554 — 2026-12-07

- Newly generated cloned forms now drop into the Archive box below its last entry: every “Cloned:” form row is relocated from the Form List into the Archive box in ID order (newest clone last), including forms created by Generate Full ID Backup. Plugin bumped to 2.4.554.

## v2.4.553 — 2026-12-07

- Entry detail displays no longer show the **Hidden** or **Auxiliary** fields: they are skipped when details are populated from the API and removed where already rendered. Plugin bumped to 2.4.553.

## v2.4.552 — 2026-12-07

- Calculated Fields entry lists: “Show all entry details” and per-entry toggle arrows now work reliably — the plugin sets detail-row visibility directly from the checkbox state (applied on load too) and toggles a single entry when its arrow or ID cell is clicked, instead of relying on CFF’s own toggle script. Plugin bumped to 2.4.552.

## v2.4.551 — 2026-12-07

- Fixed blank Form 16 entry details (diagnostic showed Forms 10/16 structures are identical and entry data complete, so this is the Message List’s own detail rendering failing on affected browsers): the plugin now detects blank detail rows on Calculated Fields entry lists and populates them from the entries API (label: value lines), leaving normally-rendered details untouched. Diagnostic removed. Plugin bumped to 2.4.551.

## v2.4.550 — 2026-12-07

- Temporary read-only diagnostic (`cffcr/v1/diag-cff-pdf3`) comparing Form 10 vs Form 16 structures field-by-field and classifying stored submission data format, following the report that Form 16 entry detail text renders blank on another computer. To be removed once fixed. Plugin bumped to 2.4.550.

## v2.4.549 — 2026-12-07

- Archive box wording changed to: “Duplicates the selected form with a new ID including copies of all records (and PDFs) automatically.” Plugin bumped to 2.4.549.

## v2.4.548 — 2026-12-07

- Archive box simplified to a single action: select a form, then **Generate Full ID Backup** automatically backs up its records, duplicates the form with a new ID (copying its PDF/payment settings), and copies all records and PDFs across to the new form. The Step 2 section is removed. Plugin bumped to 2.4.548.

## v2.4.547 — 2026-12-07

- Archive copy box: added spacing after the Generate Backup and Copy records buttons (right margin on buttons, bottom margin on their rows) for a cleaner layout. Plugin bumped to 2.4.547.

## v2.4.546 — 2026-12-07

- Simplified the Archive box layout: Step 1 is one line (form-to-copy-from select + entry count + Generate Backup button, backups list beneath), Step 2 shows “Copy from: <selected form>” as text with the target select and Copy button on one line. The old duplicate source select, long notes and PDF-repair line were removed from the box. Plugin bumped to 2.4.546.

## v2.4.545 — 2026-12-07

- Archive box copy process restructured into two clear steps: **Step 1 — Generate Backup** (select the form to copy from first, then Generate Backup; backups listed with download links) and **Step 2 — Copy records** (source synced from Step 1, select target form, copy — now requires the Step 1 backup for that source form first). Plugin bumped to 2.4.545.

## v2.4.544 — 2026-12-07

- Archive box generalised: choose **any** source form and target form (defaults 10 → 16, entry counts update live). **Generate Backup** button saves a JSON backup of the selected source form’s records (downloadable from the box’s backup list); **Copy records to target form** copies field-for-field to a duplicated/cloned target with identical fields (compatibility checked, target must be empty, once per pair, PDFs mirrored). Plugin bumped to 2.4.544.

## v2.4.543 — 2026-12-07

- Fixed the Form 16 PDF repair (diagnostic removed): per-entry PDFs live in `uploads/cff-pdf/` (not `uploads/cff/`), and Form 16 already has its active PDF template config. The one-time repair now copies each PDF from `md5(old_id)` to `md5(new_id)` in `cff-pdf` (with positional fallback matching), and future record copies mirror PDFs the same way. Plugin bumped to 2.4.543.

## v2.4.542 — 2026-12-07

- Temporary read-only diagnostic (`cffcr/v1/diag-cff-pdf2`) to check PDF template rows for Forms 10/16, locate per-entry PDF files under uploads, and inspect the uploads .htaccess — following the report that Form 16 entries show no PDF lines. To be removed once fixed. Plugin bumped to 2.4.542.

## v2.4.541 — 2026-12-07

- Diagnostic removed. One-time PDF repair for the Form 10 → 16 copy: copies the CFF PDF template config to Form 16 if missing (so its Message List calls through PDF links like Form 10) and copies each per-entry PDF (`md5(old_id).pdf` → `md5(new_id).pdf` in uploads/cff) matched by identical submission rows. Results are shown in the Archive box (“PDF links repaired …”). Note the diagnostic found no uploads/cff folder/files on the server, so originals may report as not on server. Plugin bumped to 2.4.541.

## v2.4.540 — 2026-12-07

- Temporary read-only diagnostic (`cffcr/v1/diag-cff-pdf`) to locate Calculated Fields Form per-entry PDF files on the server (their links are `md5(entry_id).pdf` under uploads) ahead of linking Form 16 copies through to them. To be removed once the PDF copy lands. Plugin bumped to 2.4.540.

## v2.4.539 — 2026-12-07

- Archive box heading size now matches the Form List / Items List heading on the Calculated Fields screen (copied from that heading’s computed font size when the page loads). Plugin bumped to 2.4.539.

## v2.4.538 — 2026-12-07

- On the Calculated Fields forms-list screen, the Form 16 (“Cloned: Awards Drinks Booking Form”) row is now relocated from the Form List into the Archive box below it (its Build/Entries links move with it; the form itself remains in CFF). Plugin bumped to 2.4.538.

## v2.4.537 — 2026-12-07

- Copy-to-Form-16 box heading changed from h2 to **h3** (“Archive”). Plugin bumped to 2.4.537.

## v2.4.536 — 2026-12-07

- Copy-to-Form-16 box on the Calculated Fields forms-list screen: header relabelled from “Copy records to Form 16” to **Archive** (h2). Copy function unchanged. Plugin bumped to 2.4.536.

## v2.4.535 — 2026-12-07

- Removed the Archive ID 10 submenu page and all of its coding (raw/displayed export generation, archive snapshots, downloads and handlers). A one-time cleanup deletes its working files and archived copies from the server on first admin load after upload. The separate Copy records to Form 16 box on the Calculated Fields forms-list screen is retained (its backup now saves to the base folder). Plugin bumped to 2.4.535.

## v2.4.534 — 2026-12-07

- Moved the “Copy records to Form 16” box from the Archive ID 10 page to the Calculated Fields Form forms-list screen, directly below the Form List box (injected after the list table/box on that page only, with the copy result notice shown there; the handler now returns to that screen). Plugin bumped to 2.4.534.

## v2.4.533 — 2026-12-07

- Removed the temporary diagnostic endpoint. Archive ID 10 page gains a **Copy records to Form 16** box (live Form 10/Form 16 entry counts): one-time guarded copy of all Form 10 submissions into the identical clone Form 16 in the CFF submissions table, with a JSON backup saved to the archive folder first; blocked if Form 16 already has entries or the copy has already run. Plugin bumped to 2.4.533.

## v2.4.532 — 2026-12-07

- Temporary read-only diagnostic REST endpoint (`cffcr/v1/diag-cff-copy`, manage_options) to inspect Calculated Fields Form tables/schemas and Forms 10/16 structures ahead of a one-time record copy. To be removed once the copy tool lands. Plugin bumped to 2.4.532.

## v2.4.531 — 2026-12-07

- Archive ID 10 “as displayed” HTML is now a **working copy** of the CFF Message List: Search/From/To/Paid Only/Username filtering, select-all checkboxes, Show all entry details toggle (plus per-entry expand via the ID), Export to CSV of the filtered rows, and working Change to PAID/UNPAID, Edit (Raw) dialog, Send Mails (mailto) and Delete (with confirmation) — all within the archived page copy. Previous ID 10 saves are cleared once on upload (working files and `YYYY-` archive copies removed by a one-time guarded cleanup). Plugin bumped to 2.4.531.

## v2.4.530 — 2026-12-07

- Archive ID 10 “as displayed” HTML rebuilt to mirror the Calculated Fields Form **Message List** screen: title, filter box (“This message list is from: …”, Use AI Filter, Filter/Export to CSV/Reset), Show all entry details, ID/Form/Date/Email/IP Address/Payment Info/Registered User/Status/Options columns, month separator rows, Final price + Not Paid/Payment status, Anonymous user status cell, Change to PAID/Edit (Raw)/Send Mails/Delete buttons, and the expanded “Label: value” entry details (with Form Page link) under each entry. Plugin bumped to 2.4.530.

## v2.4.529 — 2026-12-07

- Archive ID 10 “as displayed” copy is now a standalone **HTML** page (`calculated-fields-id-10-displayed.html`, label “Calculated Fields ID 10 as displayed (HTML)”) styled like the Calculated Fields Form entries list — ID, Date, field-label columns in form order, striped table, order-summary tables rendered as tables — replacing the displayed CSV/Excel from v2.4.528. It is generated with the raw export and frozen into the yearly archive (with Open-in-new-tab on the Archive ID 10 page). Plugin bumped to 2.4.529.

## v2.4.528 — 2026-12-07

- Archive ID 10 gains a second copy mirroring Calculated Fields Form’s own entries-list display for form 10: **Calculated Fields ID 10 as displayed (CSV/Excel)** (`calculated-fields-id-10-displayed.csv/.xlsx`) — ID, Date, then field-label columns in form order with values as shown on screen (HTML tables flattened readably). Generated and archived yearly alongside the raw export; raw-export headers are now tag-stripped. Plugin bumped to 2.4.528.

## v2.4.527 — 2026-12-07

- Corrected Archive ID 10 (from direct user clarification): the submenu page now stores the **raw Calculated Fields Form ID 10 entry export** — every CFF field in CFF’s own format, exactly as submitted, with no Drinks Report processing or excluded-ID filtering (trashed records still skipped). Working files `calculated-fields-id-10-entries.csv/.xlsx` are generated on demand and frozen into `archive-calculated-fields-id-10/` with the usual `YYYY-` prefix via Generate New Archive. Plugin bumped to 2.4.527.

## v2.4.526 — 2026-12-07

- Added an **Archive ID 10** submenu item under the Calculated Fields Form menu (parent slug detected by menu title at late admin_menu priority). The page shows the Archive box for Calculated Fields Form ID 10 (Drinks Orders): per-year frozen downloads, the archive folder path below the frozen-copies sentence, and the existing Generate New Archive action. Plugin bumped to 2.4.526.

## v2.4.525 — 2026-12-07

- Fixed the Calculated Fields Form menu move (did not take effect in v2.4.524): the menu-order filter now identifies the two items precisely by their dashboard titles (“Calculated Fields Form…” and “Contact” allowing for its count badge), with slug fallbacks and explicit exclusion of this plugin’s own report slugs (including Winner Graphics), then places Calculated Fields Form immediately above Contact. Plugin bumped to 2.4.525.

## v2.4.524 — 2026-12-07

- Dashboard menu order: Calculated Fields Form (Platinum) now sits higher, immediately above Contact (Contact Form 7), instead of just before Catering Report. The Forms menu remains just before Catering Report. Plugin bumped to 2.4.524.

## v2.4.523 — 2026-12-07

- Drinks Report Windows Refresh Scripts wording updated to match Catering: supplied two-paragraph text (download all files / double-click refresh-drinks-report.bat / Drinks Report folder; PowerShell configured for https://theyorkshireweddingawards.uk, credentials from opencode.json or prompt, neither file stores password, form ID and exclusions taken from the page). Plugin bumped to 2.4.523.

## v2.4.522 — 2026-12-07

- Catering Report Windows Refresh Scripts wording replaced with the supplied two-paragraph text (download all files / double-click refresh-food-report.bat / Food Menu Report folder; PowerShell configured for https://theyorkshireweddingawards.uk, credentials from opencode.json or prompt, neither file stores password, form ID and exclusions taken from the page). Plugin bumped to 2.4.522.

## v2.4.521 — 2026-12-07

- Every report’s Archive box now shows “Archive folder on this server: …” directly below the “Frozen copies of the files above…” sentence — Catering, Drinks, Tickets, Supplier Choice and Award Contenders added (Sponsors + More already had it). Plugin bumped to 2.4.521, Award Contenders module to 1.3.77.

## v2.4.520 — 2026-12-07

- Sponsors + More Archive box: the “Archive folder on this server: …” line moved from the top of the box to directly below the “Frozen copies of the files above…” sentence. Plugin bumped to 2.4.520.

## v2.4.519 — 2026-12-06

- Sponsors + More now shows the exact server archive folder (“Archive folder on this server: …”) at the top of the Archive box, and the `cffsp/v1/status` endpoint returns `base_dir`/`archive_dir`, so the full FTP path can be found without inspecting `wp_options`. Plugin bumped to 2.4.519.

## v2.4.518 — 2026-12-06

- Sponsors + More (Additional Info) archives gain the same **one-time override per year** as Award Contenders: a “Replace {year} archive with current files (one-time override)” button under each year in the Archive box (with confirmation). It regenerates and force-replaces that year’s frozen copies (removing stale renamed files), records the year in `cffsp_archive_overridden` so it cannot be repeated, then freezes again. The REST refresh endpoint also accepts `force_archive`/`archive_year` with the same once-only guard. Plugin bumped to 2.4.518.

## v2.4.517 — 2026-12-06

- Trash records are now never included anywhere: every Gravity Forms fetch in the plugin uses `status => active` criteria (sponsorship/Additional Info fetcher generalised from Newsletter-only, Supplier Choice fetcher, and the three Form 5 vote/score fetches in Award Contenders), with an explicit `trash` status filter as a safeguard. Plugin bumped to 2.4.517, Award Contenders module to 1.3.76.

## v2.4.516 — 2026-12-06

- Fixed missing values in generic Excel exports (Suppliers Review Survey): survey/rating answers were exported as internal `gsurvey…` codes. They are now resolved to the readable choice labels via each field’s choices, with Gravity Forms’ `get_value_export` as fallback. Plugin bumped to 2.4.516.

## v2.4.515 — 2026-12-06

- Dashboard sidebar tab for the Additional Info Report renamed to **Sponsors + More**. Page heading remains Additional Info Report; slug and menu position unchanged. Plugin bumped to 2.4.515.

## v2.4.514 — 2026-12-06

- Newsletter (ID 1) Excel export now always excludes trashed entries: it fetches with `status => active` criteria and additionally filters out any entry whose status is `trash`, regardless of the Excluded entry IDs setting. Plugin bumped to 2.4.514.

## v2.4.513 — 2026-12-06

- ID 10 Excel renamed to the plural **Accommodation Bookings (Excel)**, file `accommodation-bookings.xlsx`, worksheet “Accommodation Bookings”. Plugin bumped to 2.4.513.

## v2.4.512 — 2026-12-06

- Removed “(ID …)” from the Additional Info Report Excel labels: **Newsletter (Excel)**, **Suppliers Review Survey (Excel)** and **Accommodation Booking (Excel)**. File names and worksheets unchanged. Plugin bumped to 2.4.512.

## v2.4.511 — 2026-12-06

- ID 10 Excel renamed by removing “2026 Awards”: **Accommodation Booking (ID 10) (Excel)**, file `accommodation-booking.xlsx`, worksheet “Accommodation Booking”. Plugin bumped to 2.4.511.

## v2.4.510 — 2026-12-06

- Form ID 1 Excel file renamed to `newsletter.xlsx` and worksheet to “Newsletter” (label remains **Newsletter (ID 1) (Excel)**). Form ID 10 Excel renamed to **2026 Awards Accommodation Booking (ID 10) (Excel)**, file `2026-awards-accommodation-booking.xlsx`, worksheet “Awards Accommodation Booking” (full name exceeds Excel’s 31-character sheet limit). Plugin bumped to 2.4.510.

## v2.4.509 — 2026-12-06

- Form ID 9 Excel renamed to **Suppliers Review Survey (ID 9) (Excel)**, file `suppliers-review-survey.xlsx` (was `id-9.xlsx` / “ID 9 (Excel)”); worksheet renamed to “Suppliers Review Survey”. Plugin bumped to 2.4.509.

## v2.4.508 — 2026-12-06

- Additional Info Report’s HTML file label renamed back to **Sponsorship Report (HTML)**. Menu/page heading remain Additional Info Report. Plugin bumped to 2.4.508.

## v2.4.507 — 2026-12-06

- Renamed Sponsorship Report to **Additional Info Report** (admin menu item, page heading, HTML file label/section heading, error title and empty-state text). The report still contains the sponsorship orders/files exactly as before; internal slug, file names and archive folder (`archive-sponsorship-report`) unchanged.
- Additional Info Report now also generates three generic Excel exports on Refresh (one row per entry, Entry ID + Date Created + one column per form field, sub-inputs joined): **Newsletter (ID 1) (Excel)** (`newsletter-id-1.xlsx`), **ID 9 (Excel)** (`id-9.xlsx`) and **ID 10 (Excel)** (`id-10.xlsx`). Failures for an individual form are reported as warnings without stopping the sponsorship files. Included in archive snapshots going forward. Plugin bumped to 2.4.507.

## v2.4.506 — 2026-12-06

- Reverted the Drinks Reports + More rename: dashboard is **Drinks Report** again (menu item, page heading, HTML file label “Drinks report (HTML)”, generated HTML section heading and notices, exactly as before v2.4.505). Plugin bumped to 2.4.506.

## v2.4.505 — 2026-12-06

- Renamed the Drinks Report dashboard to **Drinks Reports + More**: admin menu item, page heading, HTML file label (“Drinks Reports + More (HTML)”), generated HTML report section heading, and refresh notices. Internal slug (`cff-drinks-report`), file names, REST routes and archive folder (`archive-drinks-report`) unchanged. Plugin bumped to 2.4.505.

## v2.4.504 — 2026-12-06

- Combined Excel file relabelled to **Combined Finalist Score and Feedback (Excel)** and its filename renamed to match: `combined-finalist-score-and-feedback.xlsx` (was `awards-contender-scores-comments.xlsx`). Generated on next Refresh; award-contender archive snapshots pick up the new name (one-time override cleans up the old-named archive copy). Award Contenders module bumped to 1.3.75.

## v2.4.503 — 2026-12-06

- Excel label renamed to **Individual Finalist Score and Feedback (Excel)** to match the Individual Finalist ZIP labels. Filename unchanged. Award Contenders module bumped to 1.3.74.

## v2.4.502 — 2026-12-06

- Award Contenders per-business ZIP labels now read **Individual Finalist Feedback & Scores for {year} (ZIP)** and **Individual Finalist Feedback for {year} (ZIP)**. File names unchanged. Award Contenders module bumped to 1.3.73.

## v2.4.501 — 2026-12-06

- Award Contenders archives gain a **one-time override per year**: a “Replace {year} archive with current files (one-time override)” button under each year in the Archive box (with confirmation). It regenerates the working files and force-replaces that year’s frozen `YYYY-` copies (removing stale renamed files), records the year in the `cffac_archive_overridden` option so it cannot be repeated for that year, and then freezes again. Award Contenders module bumped to 1.3.72.

## v2.4.500 — 2026-12-06

- Restored the by-business ZIP with scores, renamed dynamically to **Finalist Feedback & Scores for {year} (ZIP)** (file `finalist-feedback-and-scores-for-{year}.zip`, e.g. 2026 this year), alongside Finalist Feedback for {year} (no scores). Combined Excel file renamed in the list to **Finalist Score and Feedback (Excel)**. Award Contenders module bumped to 1.3.71.

## v2.4.499 — 2026-12-06

- Removed the “Individual scores & comments by business (ZIP)” download from the Award Contenders dashboard (Files list and generation). The Finalist Feedback ZIP (no scores) and the combined Business Scores workbook remain. Award Contenders module bumped to 1.3.70.

## v2.4.498 — 2026-12-06

- Alternative feedback ZIP renamed dynamically to **Finalist Feedback for {current year} (ZIP)** — file `finalist-feedback-for-{year}.zip` (2026 this year, rolling forward annually). Award Contenders module bumped to 1.3.69.

## v2.4.497 — 2026-12-06

- Award Contenders gains an alternative **Business feedback by business (ZIP)** download: same flat per-business workbooks as the scores ZIP, but with all score fields removed (Value for Money, Quality of Work, Communication, Friendliness, Reliability and Survey Total Score), keeping Business Type, Business to Vote For, voter name/email, Wedding Date, Submitted and Additional Comments. Included in archive snapshots going forward. Award Contenders module bumped to 1.3.68.

## v2.4.496 — 2026-12-06

- Combined business record 1679 with 3RDEYEIMAGES WEDDING PHOTOGRAPHY (added to the vote alias map): its 8 Best Wedding Photographer votes — comments referring to James (and Amy) — now attribute to the 3rdEyeImages entry in vote counts, survey scores, Business Scores rows and by-business ZIP grouping/sorting. Award Contenders module bumped to 1.3.67.

## v2.4.495 — 2026-12-06

- Combined business record 1599 with CHARLES TYRWHITT (added to the vote alias map alongside 1007 → KS PHOTOBOOTHS LTD and 891 → The Cottage Quill Co.): those votes now attribute to the Charles Tyrwhitt entry in vote counts, survey scores, Business Scores rows and by-business ZIP grouping/sorting. Award Contenders module bumped to 1.3.66.

## v2.4.494 — 2026-12-06

- Business Scores: The Cottage Quill Co.’s Business Type is now shown as **Best Alternative Service** (its votes were cast under “Best Wedding Stationery” on the voting form), including in the sort order so its entries stay together. Award Contenders module bumped to 1.3.65.

## v2.4.493 — 2026-12-06

- Combined business record 891 with The Cottage Quill Co. (generalised the vote alias map: 1007 → KS PHOTOBOOTHS LTD, 891 → The Cottage Quill Co.), applied to vote counts, survey scores, Business Scores rows and by-business ZIP grouping/sorting. Award Contenders module bumped to 1.3.64.

## v2.4.492 — 2026-12-06

- Business Scores sorting now uses the resolved business (including the 1007 → KS PHOTOBOOTHS LTD alias), so all of a business's individual entries are listed together under its name instead of the alias rows sorting as blank-name at the start of their type group. Award Contenders module bumped to 1.3.63.

## v2.4.491 — 2026-12-06

- Combined business record “1007” with KS PHOTOBOOTHS LTD: Form 5 votes carrying business ID 1007 are now attributed to the KS PHOTOBOOTHS LTD Form 4 entry everywhere votes are counted/scored and in the Business Scores workbooks/ZIP (previously they appeared as a separate “1007” business and KS showed only 1 vote). Award Contenders module bumped to 1.3.62.

## v2.4.490 — 2026-12-06

- Fix scores-by-business ZIP not generating: temporary per-business workbooks were deleted immediately after `ZipArchive::addFile()` but before the archive was closed/written, leaving empty/missing entries. Temp files are now kept until the zip is closed, then cleaned up. Award Contenders module bumped to 1.3.61.

## v2.4.489 — 2026-12-06

- Individual scores & comments by business (ZIP) rebuilt correctly: flat zip root with one workbook per business name, each containing all of that business's Form 5 entries together (grouped strictly by business name, no category folders). Duplicate sanitized filenames are suffixed. Award Contenders module bumped to 1.3.60.

## v2.4.488 — 2026-12-06

- Business Scores Survey Total Score now displays with three decimal places in Excel: added a `0.000` number-format style (numFmt 165 / cell style 12) and applied it to the Survey Total Score column in the combined workbook and by-business ZIP sheets (previously the numeric value displayed in General format, trimming trailing zeros). Award Contenders module bumped to 1.3.59.

## v2.4.487 — 2026-12-06

- Business Scores Survey Total Score now formatted to three decimal places (e.g. 69.700) in the combined workbook and by-business ZIP sheets. Award Contenders module bumped to 1.3.58.

## v2.4.486 — 2026-12-06

- Business Scores individual score columns now show the voter rating with its weighted mark in brackets, e.g. Communication “9 (18/20)”, Value for Money “8 (12/15)”, Friendliness “10 (17/17)” — weighted points from the Survey API over each field’s maximum choice score. Applies to the combined workbook and by-business ZIP sheets. Award Contenders module bumped to 1.3.57.

## v2.4.485 — 2026-12-06

- Business Scores and Feedback: removed the Average Score column; the total column is now **Survey Total Score**, populated from each Form 5 entry’s `gsurvey_score` value (falling back to the sum of the five ratings). Award Contenders module bumped to 1.3.56.

## v2.4.484 — 2026-12-06

- Fix Business Scores values: individual Likert answers now use the exported choice label (the voter’s 1–10 rating) instead of the Survey weighted-points score (each question is weighted differently, e.g. Communication ×2). Totals/Averages are recomputed from the five rating labels. Temporary diagnostic endpoint removed. Award Contenders module bumped to 1.3.55.

## v2.4.483 — 2026-12-06

- Temporary diagnostic REST endpoint (`cffac/v1/diag-scores`, manage_options only) returning recent Form 5 entries' raw Likert values, export values, Survey API scores and this plugin's extracted scores, to correct the Business Scores extraction. To be removed in the following fix release. Award Contenders module bumped to 1.3.54.

## v2.4.482 — 2026-12-06

- Business Scores and Feedback workbook/ZIP column layout and extraction fixes: removed the Business ID column and the derived Category column; order is now Business Type, Business to Vote For, First Name, Last Name, Your Email, Wedding Date, Submitted, the five individual scores, Total/Average and Additional Comments. Individual Likert scores are read via the Survey score/export APIs (raw values are internal codes), totals recomputed from them, and business resolution falls back from entry ID to choice label/name match/direct entry lookup so names are not blank. File label renamed to **Business Scores and Feedback (Excel)**. Award Contenders module bumped to 1.3.53.

## v2.4.481 — 2026-12-06

- Business Scores and Feedback workbook fixes: removed the Business ID column; individual Likert scores are now read via the Survey field score/export APIs (raw entries store internal Likert codes, not numbers); business name resolution falls back to the voted-for choice label, a name match, and a direct Form 4 entry lookup so names are no longer blank for name-valued votes. File renamed in the list to **Business Scores and Feedback (Excel)**. Award Contenders module bumped to 1.3.52.

## v2.4.480 — 2026-12-06

- Fix fatal error in Award Contenders generation: `cffac_stamp()` was called but does not exist in that module. Added `cffac_vote_stamp()` (formats a Form 5 entry’s submission date) and use it for the scores rows. Award Contenders module bumped to 1.3.51.

## v2.4.479 — 2026-12-06

- Award Contenders gains a **by-business ZIP** download (`awards-contender-scores-comments-by-business.zip`): one workbook per business inside category folders, each containing all of that business's individual Form 5 entries (scores + comments) together. Included in archive snapshots going forward. Award Contenders module bumped to 1.3.50.

## v2.4.478 — 2026-12-06

- Award Contenders gains a separate **Individual scores & comments (Excel)** workbook (`awards-contender-scores-comments.xlsx`): one row per Form 5 voting entry with linked Form 4 Category/Business, the five individual Likert scores (Value for Money, Quality of Work, Communication, Friendliness, Reliability), Total/Average, Additional Comments (field 14), and voter details. It is included in future archive snapshots (and added to an existing year archive on next generation). Award Contenders module bumped to 1.3.49.

## v2.4.477 — 2026-12-06

- Correct fix for the Wipedown Results link names: they live in WPCode snippet 42122, so a one-time admin-only migration rewrites “wipedown form 4/7” labels inside that snippet to “Wipedown Form 4 - All Nomination Entries” / “Wipedown Form 7 - Supplier Choice Entries”. The earlier submenu/JS overlay attempts (v2.4.475/v2.4.476) are removed. Plugin bumped to 2.4.477.

## v2.4.476 — 2026-12-06

- Wipedown Results rename made robust: submenu matching now runs at very late menu priority and matches by title/slug containing “wipedown” plus a standalone 4/7; the in-page script matches by link text *or* href, runs repeatedly (MutationObserver + retries, incl. same-origin frames) to catch late-added links. Plugin bumped to 2.4.476.

## v2.4.475 — 2026-12-06

- Gravity Forms “Wipedown Results” links renamed: “wipedown form 4” → **Wipedown Form 4 - All Nomination Entries** and “wipedown form 7” → **Wipedown Form 7 - Supplier Choice Entries** (admin submenu titles plus identical in-page link text on the wipedown_results screen).

## v2.4.474 — 2026-12-06

- Supplier Choice archive copies created before the rename now have their long comments column header patched to **Additional Comments** in place (CSV/HTML text replace; XLSX zip entry replace) on the next generation — archived data otherwise remains frozen. Plugin bumped to 2.4.474.

## v2.4.473 — 2026-12-06

- Supplier Choice: the long comments field label (“Share any additional comments about why your nominated supplier is deserving…”) is now shown as **Additional Comments** in all Supplier Choice outputs (CSV, XLSX and HTML column headers).

## v2.4.472 — 2026-12-06

- Tickets, Sponsorship and Supplier Choice reports now archive like Catering/Drinks/Contenders: on generation, frozen `YYYY-` copies are saved to their own archive folders (`archive-tickets-report/`, `archive-sponsorship-report/`, `archive-supplier-choice-report/`) and never overwritten. Each admin page gains an Archive box with per-year downloads and a **Generate New Archive** button for the next year. Supplier Choice menu item also moved down two places in the admin menu.

## v2.4.471 — 2026-12-06

- Drinks Report files now archive like Catering/Contenders: on generation, frozen `YYYY-` copies are saved to `archive-drinks-report/` and never overwritten. The Drinks admin page gains an Archive box (per-year “{YYYY} Archive Information” sections with downloads) and a **Generate New Archive** button that refreshes then freezes the next year (2027, 2028, …). Downloads/REST resolve archived year keys.

## v2.4.470 — 2026-12-05

- Award Contenders files now archive like Catering: on generation, frozen `YYYY-` copies are saved to `archive-award-contenders/` and never overwritten. The Award Contenders admin page gains an Archive box (per-year “{YYYY} Archive Information” sections with downloads) and a **Generate New Archive** button that refreshes then freezes the next year (2027, 2028, …). Downloads/REST resolve archived year keys. Award Contenders module bumped to 1.3.48.

## v2.4.469 — 2026-12-05

- Renamed the winners tab/sheet heading from “2026 Award Winners” to **Adjusted 2026 Winners** (HTML tab and XLSX sheet). Award Contenders module bumped to 1.3.47.

## v2.4.468 — 2026-12-05

- Award Winners tab/sheet renamed to **2026 Award Winners** and gains a leading **Award Order** column numbered 1–26 in attachment order (HTML tab and XLSX sheet). Award Contenders module bumped to 1.3.46.

## v2.4.467 — 2026-12-05

- HTML tab renamed to **2026 Award Winners (Listed in Order)**. The XLSX sheet keeps the shorter “2026 AWARD WINNERS” name because Excel sheet names are limited to 31 characters. Award Contenders module bumped to 1.3.45.

## v2.4.466 — 2026-12-05

- Renamed the red-winners tab/sheet to **2026 AWARD WINNERS**. First-column Category values are now shown in ALL CAPS. Top two category labels set exactly to “BEST SUPPLIER CHOICE AWARD (WEDDING CAKES)” and “BEST SUPPORTED WEDDING BUSINESS (BRIDALWEAR)”. Award Contenders module bumped to 1.3.44.

## v2.4.465 — 2026-12-05

- Award Contenders report gains a **Red Winners** tab (HTML) and sheet (XLSX) listing the Category + Company pairs shown in red (dark-red fill) in the supplied “Awards Order & Winners.xlsx” attachment, in attachment order (26 rows). Award Contenders module bumped to 1.3.43.

## v2.4.464 — 2026-12-05

- Award Contenders XLSX now also includes an **Alphabetical** sheet (grouped by category, A–Z by business name within each — same rows as the existing Awards A–Z sheet), mirroring the HTML Alphabetical tab. Award Contenders module bumped to 1.3.42.

## v2.4.463 — 2026-12-05

- Award Contenders HTML **Alphabetical** tab now groups contenders by category in the same layout as By Category (category heading with count + per-category table), sorted A–Z by business name within each category. Award Contenders module bumped to 1.3.41.

## v2.4.462 — 2026-12-05

- Removed the Award Contenders admin “Form 4 Image Field” section (current-type line and “Convert field 19 to File Upload” button) and its now-unused converter handler/helper, as field 19 is the permanent logo field. Award Contenders module bumped to 1.3.40.

## v2.4.461 — 2026-12-05

- Award Contenders HTML report gains an **Alphabetical** tab: all contenders in one list sorted A–Z by business name (category/name tie-breaks), with the same columns and red 0/1-vote highlighting as the All view. Award Contenders module bumped to 1.3.39.

## v2.4.460 — 2026-12-05

- Award Nominees image field moved from Form 4 field 18 to field 19 (`cffac_image_field_id()` now 19): display lookup, upload-path field check, and the admin converter/info section all target field 19. Entries that only have the former field 18 value still fall back to it for display. Award Contenders module bumped to 1.3.38.

## v2.4.459 — 2026-12-05

- Fix single-file uploads being miscounted (“Number of files (5) exceeds limit (1)” for one attached file). The type-flipped Post Image field retained `input-type-post_image`/legacy storage, so Gravity Forms double/multi-counted existing + new + value files. Converter now also sets `inputType = fileupload` and `storageType = json` (as native/multi-file fields use), and the admin section displays the field's input/storage/multiple/max settings for verification. Award Contenders module bumped to 1.3.37.

## v2.4.458 — 2026-12-05

- Form 4 field 18 converter now also enables multi-file upload (multipleFiles = true, maxFiles = 10) and always normalises the field settings. Fixes “Number of files (5) exceeds limit (1)” when submitting several files: the converted field was still single-file. Nominees image parsing now handles multi-file JSON values (first file) before stripping `|:|` metadata. Award Contenders module bumped to 1.3.36.

## v2.4.457 — 2026-12-05

- Fix fatal error in the field 18 converter: `GFAPI::update_form()` takes the form array first (form ID is optional second), not `( $form_id, $form )`. Call corrected to `GFAPI::update_form( $form )` and wrapped in try/catch so failures report cleanly with the backup path. Award Contenders module bumped to 1.3.35.

## v2.4.456 — 2026-12-05

- Award Contenders admin page gains a “Form 4 Image Field” section with a one-click, admin-only converter that changes field 18 from Post Image to File Upload (keeping the field ID and existing entry values; form JSON backup saved first). Display/upload-path handling already supports File Upload values. Award Contenders module bumped to 1.3.34.

## v2.4.455 — 2026-12-05

- Form 4 field 18 uploads now save to `gravity_forms/logosforawards/` (dropping the `4-` prefix). The Award Nominees display now points at that folder too: existing field 18 images still in the old hashed/`4-logosforawards` folders are copied across (same sub-path) on the next nominees page load and served from `logosforawards/`. Award Contenders module bumped to 1.3.33.

## v2.4.454 — 2026-12-05

- Form 4 field 18 uploads now save to `gravity_forms/4-logosforawards/` instead of the default `gravity_forms/4-<hash>/` folder (via `gform_upload_path_{form_id}`), so logo uploads land in the requested folder. Existing files/URLs are unchanged. Award Contenders module bumped to 1.3.32.

## v2.4.453 — 2026-12-05

- Award Nominees field 18 fix: Gravity Forms file-upload values append metadata after `|:|` separators (e.g. `image.jpg|:|…`). Strip everything from the first `|:|` onward so the actual uploaded image URL is used. Award Contenders module bumped to 1.3.31.

## v2.4.452 — 2026-12-05

- Award Nominees page: images uploaded to Gravity Forms Form 4 field 18 are now called automatically. The plugin feeds each active Form 4 entry's field 18 URL to the page (queried live, so new submissions appear without editing the page's hard-coded logo map) and swaps the nominee logo to that image when present. Award Contenders module bumped to 1.3.30.

## v2.4.451 — 2026-12-05

- Archive box: shortcode label changed to **Old table-plan shortcode:**.

## v2.4.450 — 2026-12-05

- Moved the shortcode line to directly below “Frozen copies of the files above, saved in the archive folder. They are not updated by future refreshes.” inside each year's Archive section.

## v2.4.449 — 2026-12-05

- Tried the Frozen table-plan shortcode line (label + shortcode) just above the Archive box.

## v2.4.448 — 2026-12-05

- In the Table Plan for Name Cards row, added a blank line before the label and made **Frozen table-plan shortcode:** bold.

## v2.4.447 — 2026-12-05

- Moved the Frozen table-plan shortcode line into the Table Plan for Name Cards (CSV) row, below `YYYY-awards-catering-tableplan-combined.csv`. Removed the separate bottom-of-box lines.

## v2.4.446 — 2026-12-05

- Put Frozen table-plan shortcode lines at the bottom inside the Archive box (one per archived year).

## v2.4.445 — 2026-12-05

- Moved the Generate New Archive button/text inside the Archive box at the bottom, below the frozen shortcode line(s).

## v2.4.444 — 2026-12-05

- Moved the Generate New Archive button/text to just above the Archive box.

## v2.4.443 — 2026-12-05

- Button text simplified to **Generate New Archive**.

## v2.4.442 — 2026-12-05

- Button and explanatory text laid out side by side.

## v2.4.441 — 2026-12-05

- Explanatory text set to: “Press the button to generate a new Archive record for each year when you are ready to save the existing entry.”

## v2.4.440 — 2026-12-05

- Explanatory text reworded to lead with “Archive for each year: …”.

## v2.4.439 — 2026-12-05

- Capitalised **Archive** on the generate button.
- Started bumping the plugin version on every build (2.4.438 → 2.4.439).

## Baseline present in seeded source (v2.4.438 and earlier behaviours)

- Catering, drinks, sponsorship, tickets and supplier-choice reports with REST refresh/download endpoints and Windows refresh scripts.
- Removed Tables 23 and 24 from catering table-plan generation (HTML report, CSV and XLSX). Coniston Hotel remains correctly on Table 21; its Table 24 duplicate was wrong.
- Combined table-plan CSV labelled **Table Plan for Name Cards (CSV)**; its single-column “name + 40 spaces + company” layout is intentional for name cards.
- `[cff-table-plan]` centres a lone last card in the middle column (Table 22 physically under Table 20 on desktop).
- HTML report table-plan view: fixed table layout (40% Guest / 60% Company) so the Company column aligns across entries.
- Catering Report dashboard **Archive** section:
  - **Archive** heading styled like the other dashboard section headings.
  - `{YYYY} Archive Information` sub-heading inside the box.
  - Per-year **Generate New Archive** flow: creates the next year (2027, 2028, …), refreshes the report, then freezes that year's files in the site `archive/` folder with a `YYYY-` prefix. Existing snapshots are never overwritten.
  - `[cff-table-plan archive="YYYY"]` renders the frozen table-plan entries for that year, independent of later live refreshes.
- “Headingley Stadium” removed from Archive descriptions (venue-neutral `{YYYY} Archive Information`).
