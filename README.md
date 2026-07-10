**Shruti's University — Summer Research Program Mini Site**

shrutis-university/
├── wp-content/plugins/scholarship-plugin/
│   └── scholarship-plugin.php          ← custom plugin (Scholarship Banner)
├── ACF field group: "Faculty Details"  ← exported via ACF > Tools > Export
├── Custom post type: team_members      ← registered via CPT UI
├── Pages: Home, About, Apply, Team, Contact
└── README.md                           ← this file



**Site structure & pages**

**Home** — hero section (heading, subheading, hero image, CTA buttons to
Apply and Meet Our Faculty) using the theme's Front Page template.
Primary nav in the header; footer repeats the same links plus a mailing
address for redundancy on longer pages.
**About the Program **— descriptive copy explaining the program's format,
duration, and goals, plus a full-width photo of students collaborating to
reinforce the hands-on, collaborative framing of the copy.
**Team** (the ACF-powered page) — a custom post type, team_members,
with an ACF field group ("Faculty Details") attached to it. Fields:

faculty_image (image)
faculty_name (text)
specialization (text)
email (text)
about (textarea)


Faculty entries are published as individual team_members posts and
displayed via the CPT's archive template using Gutenberg's Query Loop
block, so adding a new faculty member later only requires publishing a
new entry — no template edits needed.
Apply / Eligibility — a static page covering eligibility criteria,
program details (duration, format, stipend), and application steps.
This is also where the custom plugin's shortcode is embedded, displaying
a scholarship funding announcement banner at the top of the page.
Contact — contact information (email, office, office hours, phone,
program coordinator) for prospective applicants with questions.




**Custom plugin: Scholarship Banner**
Rather than hard-coding a scholarship announcement directly into page
content (which means editing page content and re-formatting every time the
message changes or funding availability changes), this plugin adds:

An admin settings page (Settings > Scholarship Banner) where the
banner message text can be edited and the banner can be toggled on/off,
without touching any page content.
A shortcode, [scholarship_banner], placed manually on the Apply
page, that renders the current message as a styled banner.

This keeps the announcement editable by whoever runs the site day-to-day
(not necessarily a developer), and keeps it decoupled from page content —
turning the banner off for next year's cohort, or changing the wording, is
a one-field settings change rather than a page edit.



**How to run locally**
Import the site into Local local WP install.
Activate the Scholarship Banner plugin from Plugins.
Go to Settings > Scholarship Banner and set the message text /
toggle it on.
Place [scholarship_banner] on any page (currently used on Apply).
Import the ACF field group via Custom Fields > Tools > Import if it
isn't already attached to the team_members CPT.
Confirm the team_members CPT is registered (via CPT UI or code) with
has_archive: true.

**CampusPress Deployment Notes**
If this site were deployed on CampusPress instead of standard WordPress, the core functionality remains unchanged: ACF field groups, the team_members custom post type, and Gutenberg Query Loop blocks are all CampusPress-approved. However, the custom Scholarship Banner plugin would require submission through CampusPress's SVN folder for review and approval before deployment. Once approved, it functions identically. Additionally, direct plugin uploads and server access via FTP would be replaced by CampusPress's managed workflow, meaning iterative testing happens locally but production changes go through their change-management process rather than instant uploads.