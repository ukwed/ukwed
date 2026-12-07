=== Catering & Drinks Reports ===
Contributors: roboneill
Requires at least: 6.9
Requires PHP: 8.0
Stable tag: 2.4.589
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Builds the awards catering and drinks CSV, Excel and HTML files from
Calculated Fields Form submissions without leaving WordPress.

== Description ==

Two independent reports share one plugin:

* Catering report - one row per guest from the food menu order form.
* Drinks report - one row per item ordered from the drinks booking form.

Each report has its own admin menu, settings, output files, change tracking
and REST endpoints. Refreshing one never touches the other.

== Install ==

1. Plugins > Add New > Upload Plugin.
2. Choose cff-catering-report.zip, Install Now, then Activate.
3. Two menus appear in the admin sidebar: "Catering Report" and
   "Drinks Report". Drinks Report sits directly below Catering Report and uses
   a wine-glass icon.

== Catering Report ==

Press "Refresh now". Five files are rebuilt in wp-content/uploads/:

  awards-food-menu-entries.csv     one row per guest, 11 columns
  awards-food-menu-entries.xlsx    Guests / Menu totals / Bookings
  awards-food-menu-report.html     the full styled report
  recent-menu-additions.csv        only what changed since the last refresh
  recent-menu-additions.xlsx       same, as a single-sheet workbook

Settings
  Form ID               Calculated Fields Form form to read (default 9)
  Excluded entry IDs    comma separated, e.g. 68, 75 (test/duplicate entries)

Pre-Order Table Drinks is the table-drinks pre-order answer from the form, shown
in its own column after the dietary notes. It appears only on the first guest
row of each booking; continuation rows are left blank.

== Drinks Report ==

Press "Refresh now". Five files are rebuilt in the same uploads folder:

  awards-drinks-entries.csv        one row per item ordered, 11 columns
  awards-drinks-entries.xlsx       Orders / Package totals / Drink tally / Bookings
  awards-drinks-report.html        the full styled report
  recent-drinks-additions.csv      only what changed since the last refresh
  recent-drinks-additions.xlsx     same, as a single-sheet workbook

Settings
  Form ID               Calculated Fields Form form to read (default 10)
  Excluded entry IDs    comma separated; empty by default

How the figures are built
  Booking total         taken from the submission's stored price; shown once,
                        on the first item row for each booking
  Line items            read from the auxiliary order table on the form,
                        falling back to the beverage options field
  Drinks counted        read from the package names, e.g. "Budweiser (4)"
                        becomes four Budweisers per package ordered
  Paid                  taken from the submission's payment status

== Windows Refresh Scripts ==

Both report pages offer a Batch file and a PowerShell script under "Windows
refresh script".

  Catering Report    refresh-food-report.bat / refresh-food-report.ps1
  Drinks Report      refresh-drinks-report.bat / refresh-drinks-report.ps1

Download both files for one report into the same folder and double-click the
.bat. It asks this site to refresh, downloads the five files into a folder named
"Food menu report" or "Drinks report" beside the script (or the folder it is
already in) and opens the HTML report.

The PowerShell files are prepared with this site's URL. They read opencode.json
for credentials when present; otherwise they ask for a WordPress username and
application password. No password is stored in either file. The form ID and
excluded entries always come from the matching report page, so both scripts
keep working when those settings change.

== Change tracking ==

Each entry is fingerprinted (SHA-256 of its ID, date and every field value).
Fingerprints live in the cffcr_state and cffdr_state options. A refresh lists
only entries whose fingerprint is new or different. "Clear baseline" resets
one report so its next refresh treats every submission as already known and
writes empty recent-additions files.

== REST endpoints ==

For automation, with an administrator application password:

  POST /wp-json/cffcr/v1/refresh     rebuild the catering files
  GET  /wp-json/cffcr/v1/status      last summary and file details
  GET  /wp-json/cffcr/v1/file/{key}  download a catering file
  POST /wp-json/cffdr/v1/refresh     rebuild the drinks files
  GET  /wp-json/cffdr/v1/status      last summary and file details
  GET  /wp-json/cffdr/v1/file/{key}  download a drinks file

Keys are csv, xlsx, report, recent-csv and recent-xlsx.

== Security ==

Every page, action, download and REST route requires the manage_options
capability (administrators). Downloads are streamed through PHP after a nonce
check, and the uploads folder is also blocked by .htaccess.

== Requirements ==

The WordPress Abilities API and the cff/get-entries ability registered by
Calculated Fields Form. PHP 8.0+ with the zip extension.

== Supplier Choice Report ==

Gravity Forms form 7 (default). A heart-icon admin page that builds
awards-supplier-choice-entries.csv / .xlsx and
awards-supplier-choice-report.html from the Supplier Choice Award form.
Columns are discovered from the form at refresh time, so new questions appear
automatically. Refresh from the Supplier Choice Report page.

== Sponsorship Report ==

Gravity Forms form 8 (default). Columns: Company Name, First Name, Last Name,
Email Address, Phone Number, Sponsorship Package, Quantity (field 17), VAT (18),
Total (16), Payment Date, Payment Status, Payment Method (field 7).
Pay by Invoice entries show Payment Status Outstanding and Payment Date TBC.
Outputs: awards-sponsorship-entries.csv / .xlsx, awards-sponsorship-report.html,
and recent-sponsorship-additions.csv / .xlsx. Refresh from the Sponsorship Report page.
