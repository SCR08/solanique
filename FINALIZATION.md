# Solanique Finalization Checklist

## Client Clarifications - Current Decisions

- [x] Client confirms receipt of the latest student acknowledgment and that
  Reply targets concierge@solaniquegroup.com. Internal alert receipt is still
  unknown; rechecked form Notifications: enabled, recipient Concierge, subject
  Solanique Concierge - Programa de Estudiantes Internacionales, native
  autoresponder off. No new test or email was sent.
- [x] Correct the phone-provider assumption: company number +16474666314 is
  currently with Sandra's Canadian mobile carrier, not Sonetel. Carrier name
  and supported GHL SMS integration remain unverified. Do not port/provision.
- [x] Client explicitly excludes all current contacts from seasonal/birthday
  campaigns because recurring-message permission is unknown. Submitted one
  bulk Add tags action for all 811 contacts using only
  seasonal-excluded-no-verified-consent. Consent/DND, inquiry workflows and
  language values were not overwritten. GHL Bulk Actions now shows Complete
  for that single 811-contact job; no duplicate bulk action was submitted.
- [x] Client approved Toronto-only Google coverage. Under Sandra's Google
  account, removed Canada and submitted Toronto, ON, Canada. Google displayed
  pending review; do not claim publicly approved yet. Street address remains
  hidden; no location, hours, phone or WhatsApp settings changed.
- [ ] Seasonal templates remain saved but inactive. Any future campaign must
  exclude the seasonal exclusion tag and require verified channel permission,
  known language and preferred channel. A label is not a native global DND.

These decisions supersede older Sonetel assumptions and the service-area hold.

## Non-WhatsApp Completion Pass - Latest Status

- [x] Commit/push runtime correction and closeout notes as `7d0e17e`. Rebuild
  the clean tracked theme export, pass ZIP integrity and excluded-path checks,
  replace `solanique-production-current.zip`, and remove the older November
  theme ZIP. Exactly one theme ZIP remains under WordPress-root output.
- [x] Compare the reloaded production i18n editor value with the exact prepared
  patch: identical. Estate and Concierge retain 6/6 and 7/7 explorer controls/images.
- [x] Fix the shared language-attribute matcher to handle lang as the first
  attribute, preserving whitespace and avoiding duplicate lang attributes.
  Seven isolated PHP checks pass for EN, ES and Spanish-only student routes.
- [x] Save the same two-line correction through production WordPress, verify
  it persists after reload, and purge LSCache. Logged-out Spanish Terms now
  reports html lang es; Spanish student routes retain es-CO.
- [x] Run a new public homepage PageSpeed Insights audit: mobile Performance
  93, Accessibility 100, Best Practices 100, SEO 100; desktop Performance 99
  and the other three categories 100. Mobile LCP 3.2 s, FCP 1.2 s, TBT 0 ms,
  CLS 0; desktop LCP 0.9 s, FCP 0.3 s, TBT 0 ms, CLS 0. These are single lab
  runs, not real-user data or scores for every page. Report:
  https://pagespeed.web.dev/analysis/https-solaniquegroup-com/swa1v0cvxlrgnj78mwd2hd
- [x] Verify 11 published Spanish routes at actual Chrome widths 320, 390,
  768 and 1440px: 44 cases, one h1, no horizontal overflow, empty/hash links
  or broken already-loaded images. An initial IAB resize attempt stayed at
  1280px and was discarded; it is not evidence of responsive coverage.
- [x] Check Capital service selection by keyboard: second control becomes
  aria-current true; correct Capital GHL dialog opens, Escape closes it and
  restores focus to CAPITAL ACCESS. No new form submission was made.
- [x] Email Analytics for the inspected test window reports 2 sent, 2
  delivered, 1 opened, 0 failed/bounced/complained. This is aggregate provider
  evidence; independent inbox, department alert and reply receipt await user.
- [x] Save the previously approved America/Toronto business timezone and
  recheck after reload. Do not change contact-specific timezones or their data.
- [x] Save approved company phone +16474666314 in GHL Business Profile.
  The browser masks the saved value; independent post-save value inspection
  is unavailable. Display-number saving does not establish SMS capability.
- [x] Add five Contact custom fields in Additional Info, with no defaults and
  no contact updates: Seasonal Email Permission (Verified/Withdrawn), Seasonal
  SMS Permission (Verified/Withdrawn), Seasonal Message Language (English/Spanish),
  Seasonal Preferred Channel (Email/SMS/Hold), Seasonal Permission Evidence.
  All five rows/keys verified. These are schema only, not active sending guards.
- [ ] Seasonal launch: obtain actual permission evidence/audience; no inferred
  language, blanket imported-list consent or enrollment. Existing approved
  templates remain; holiday/birthday workflows and sending are not completed.
- [ ] SMS provider setup: Phone System says configuration required/support;
  agency Phone Integration shows Solanique managed-by Not available and Create
  sub-account. No purchase, provisioning, porting or SMS activation performed.
- [ ] Facebook/Instagram: Connect remains; OAuth screen is signed in as
  Sebastian Cruz and asks for ongoing LeadConnector access. Explicit permission
  question is pending. LinkedIn/TikTok also show Connect; Google account and
  Google Business Profile show named connected accounts. No OAuth grant made.
- [ ] Sending-domain readiness: shared mg.msgsndr.org remains. No dedicated
  domain/DKIM or DNS change. Global reply/forward overrides remain blank and
  assigned-user forwarding off; preserve CRM tracking until policy confirmed.

WhatsApp was explicitly excluded and was not opened, purchased or activated.
Google service-area hold remains; do not invent coverage details. Phone support
chat did not expose a usable message composer; no support ticket/send claimed.
Current public lab opportunities are image delivery and cache lifetimes; these
are optional follow-up optimization, not an invented full-site score guarantee.

## Approved Terms Publication and Student Retest - Latest Status

- [x] Receive explicit user approval to publish Terms and proceed with the
  previously requested corrected student-form test.
- [x] Publish WordPress page 83. WordPress confirmed Page published and is now
  live. Logged-out English and Spanish routes render all ten sections without
  draft/sample markers; homepage footer now links Terms & Conditions.
- [x] Repeat published Terms DOM width checks at 320, 390, 768 and 1440px in
  both languages: eight cases, no horizontal overflow, ten sections each.
- [x] Verify student trigger uses Correo electrónico plus submission consent;
  pre-send eligibility retains Spanish preference, email/DND checks and the
  reciprocal Concierge membership guard. Publish only this student workflow.
- [x] Submit exactly one additional authorized Spanish student form using the
  existing approved test contact, inquiry consent and Email preference. Leave
  optional student personal fields empty. Spanish confirmation appeared.
- [x] Inspect the form-triggered execution: Added To Workflow, Eligible for
  email Executed, Estudiantes ES email Executed, 24-hour cooldown Waiting.
  Email event details show Success / Email queued successfully. The new email
  also appears in the approved test contact's conversation history.
- [x] Confirm student Publish switch remains true after execution. No separate
  action-test email, second retest, campaign, SMS or WhatsApp send occurred.
- [ ] Verify inbox delivery, department alert receipt and reply handling; a
  queued email and conversation entry are not proof of recipient inbox receipt.
- [ ] Spanish Terms text currently retains html lang en-US. Record this
  accessibility metadata issue separately; no language-attribute fix claimed.

This supersedes the Draft/publication and corrected-retest gates below. No theme
runtime source changed in this publication pass, so no new build was necessary.
The published website terms are not lawyer-certified. Provider timestamps and
WordPress modified-date display follow their existing clocks; timezone settings
were not changed.

## Installed Release and Public Checks - Latest Status

- [x] Commit and push `1a3a397` to `origin/main`; export the tracked production
  theme without internal notes, dependencies, contact files or review assets.
- [x] Upload that export through production WordPress and replace the installed
  Solanique theme. WordPress confirmed Theme updated successfully.
- [x] Create production WordPress page 83, Terms & Conditions, as Draft with
  the matching template and slug `terms-conditions`. Its authenticated preview
  is `https://solaniquegroup.com/?page_id=83`; publication approval is pending.
- [x] Check the Terms preview in English and Spanish at 320, 390, 768 and
  1440px: eight DOM layout cases, one h1, ten sections/index, no overflow or
  draft/sample wording. This is not inbox, Lighthouse or complete visual QA.
- [x] Check logged-out production Capital, Estates, Concierge, Club, Mandate,
  Inquiry, both student routes and Privacy at 390 and 1440px: eighteen DOM
  checks with one h1, no horizontal overflow, no broken already-loaded images,
  no video elements and no Suggested text/Lorem ipsum. Unloaded lazy images
  and full-page interactive behavior were not certified by those checks.
- [x] Inspect public homepage navigation: Home retained, Videos absent, Privacy
  linked and Draft Terms absent. No video element or horizontal overflow found.
- [ ] Obtain the separate corrected student-form retest and Terms-publication
  approvals. Student workflow remains Draft; no additional send was performed.

Export: WordPress-root `output/solanique-finalization-2026-12-12/solanique-production-current.zip`.
An older export remains; single-backup cleanup is not yet complete. No new
Lighthouse run, DNS change, paid provisioning, seasonal campaign or WhatsApp
integration was performed. This entry supersedes older local-only release notes.

## Student Test Finding and Terms Readiness - Latest Status

- [x] Obtain scoped user approval for one student-only email test, one form test,
  and student inquiry workflow launch if checks pass. No campaign/SMS approval.
- [x] Save reciprocal student/Concierge workflow-membership AND guards alongside
  their existing eligibility and 24-hour waits. Concierge remains Published.
  Ordinary active-workflow repeats are suppressed; simultaneous entries can be
  held for manual follow-up. Atomic/concurrency behavior was not certified.
- [x] Request the one approved action-test email; provider metrics changed from
  zero to one sent/delivered with zero failed. User inbox/reply not inspected.
- [x] Submit exactly one authorized Spanish student form test, without student
  personal/sensitive data. GHL saved the row and showed Spanish confirmation.
- [x] Find the real routing mismatch: submitted Correo electrónico versus the
  workflow's old Email filter. No execution appeared for that submission.
- [x] Pause student workflow; update its own custom-field options and both trigger
  and immediate eligibility checks to Spanish Correo electrónico. Preserve form
  ID, inquiry consent, email DND, template and Concierge internal alert.
- [ ] Obtain the requested one corrected-form retest approval, verify execution
  and delivery, then launch. Current student status is Draft despite its renamed
  title. Do not claim the initial form test passed end-to-end.
- [x] Prepare bilingual website Terms with ten full sections, index and editor
  override; remove sample/pending fallback and stale metadata in both languages.
- [x] Consult primary RECO, FSRA and CRTC materials. Terms are original website
  wording, not copied regulator text or certified legal advice. Scope/approval
  notes are in the dated output folder's TERMS_REVIEW.md.
- [x] Pass 18 isolated Terms rendering checks, changed-file PHP lint and build
  with unchanged CSS/JS hashes. No new styles/scripts or manual dist changes.
- [ ] Create a private WordPress review page/preview and obtain approval of the
  newly authored Terms before public linking. Existing Privacy remains live.

GHL's builder emitted platform errors during inspection; sending metrics and
saved submission records were checked independently. No second form submission,
new campaign, SMS/WhatsApp send, paid service, DNS or OAuth grant occurred.

## Published Privacy Correction - Latest Status

- [x] Obtain explicit user approval to use the existing Solanique bilingual
  Privacy Policy instead of WordPress starter copy, with no public draft text.
- [x] Save production WordPress page 3 with only a non-rendered source comment
  in its editor body; the existing template supplies complete bilingual content.
  WordPress confirmed Page updated; two revisions are available for recovery.
- [x] Verify both normal logged-out public language routes: correct heading,
  Solanique Group, privacy contact `inquiry@solaniquegroup.com`, ten policy
  sections/index, no Draft/Suggested text/sample/placeholder/pending-review text.
- [x] Preserve existing policy wording and date. No invented legal claims or
  legal-compliance certification. This supersedes the Privacy blocker below.
- [x] Save the footer public-page check in production and verify persisted PHP
  after editor reload; homepage still renders with the existing legal link.
- [x] Public Capital/student buttons open their correct GHL forms, and Escape
  closes/restores focus. No submissions, tests or messages were sent.
- [ ] Terms remains separate: no supplied approved body or published page was
  found in the 14-page production list. Do not publish the placeholder template.

Privacy is a live database correction, not a new theme-code change. No full-theme
upload, commit/push, campaign activation, DNS or paid configuration occurred.
Older local-only footer and Privacy-pending notes below are historical snapshots.

## Current Closeout Pass - Verified State and Remaining Gates

This current snapshot supersedes the December 4 GHL loading blocker. Historical
unchecked entries below are dated snapshots, not automatically reopened tasks.

### Verified complete or preserved

- [x] GHL loads in Sandra's Chrome profile in the correct Solanique subaccount.
- [x] Workflow list shows all four main department acknowledgments Published;
  student acknowledgment remains Draft/Saved. No publish toggle was changed.
- [x] Inspect student trigger: Spanish form `hxcGEXtxmFPRogVvXU72`, submission
  Terms and Conditions Yes, preferred contact method Email.
- [x] Inspect immediate email eligibility: email DND exclusion, Email preference
  and an available email address. Sender is Solanique Group / Concierge, with
  the existing Spanish subject and linked student acknowledgment template.
- [x] Confirm student post-email wait is 24 hours, re-entry ON. No SMS action
  appears in this workflow. No contact was enrolled or sent a message.
- [x] Confirm Spanish student form internal notification ON to
  `concierge@solaniquegroup.com`; reply-to same department; sender Solanique Group;
  PDF attachment OFF; native form autoresponder OFF. No duplicate alert added.
- [x] Recheck public Spanish homepage: localized review labels and corrected
  closing phrase remain; two Google reviews load. Provider widget controls and
  original testimonials stay English; no invented translations applied.
- [x] Fix local footer legal lookup so draft/private/future/pending/trash and
  password-protected pages cannot beat a public alias. Ten isolated regression
  cases passed, including canonical precedence, missing pages and Spanish URLs.
- [x] PHP 8.3.30 changed-file lint and `npm run build` pass. No CSS/JS source or
  output hash changed; distribution files were generated only by the build.
- [x] Produce a focused inc-only dependency map: 12 PHP files, 163 nodes,
  316 exported edges, 12 communities; no missing endpoints or self-loops. Nine
  repeated call-site edges collapse in export, with raw extraction retained.

### Actionable next, with explicit boundaries

- [ ] Student-only submission and isolated email test: fresh permission requested
  for the prior test mailbox; not performed. Draft status means action tests
  would not prove automatic form-triggered delivery. Obtain separate scoped
  publication approval if end-to-end execution is required.
- [ ] Resolve shared Concierge/student 24-hour suppression before student launch.
  Each workflow's enrollment wait alone does not prove a department-wide cap.
- [ ] Confirm a persistent consent/withdrawal mechanism if an immediate pre-send
  consent recheck is required. Native submission consent is available at entry,
  but Terms/consent was not exposed by the inspected contact-condition selector.
  An incomplete added segment was canceled; no consent history was fabricated.
- [ ] Review seasonal scheduling/audience implementation after eligibility and
  sender gates below are resolved. The workflow inventory inspected contains
  four published inquiry workflows and one student draft, not evidence of any
  holiday/birthday workflow. Existing approved templates are not active campaigns.

### Approval-dependent or client/provider blocked

- [ ] **Priority: legal content.** Live `/privacy-policy/?lang=es` displays the
  default English WordPress Suggested text. Nonempty page-editor content wins
  over the bilingual theme fallback; do not clear it or invent replacement copy
  without approval. Confirm client/legal-approved Privacy content and language.
- [ ] `/terms-conditions/` returned HTTP 404 in Chrome; no Terms footer entry was
  present. Confirm approved Terms wording and actual WordPress page/alias before
  publishing/linking it. Other aliases and database records were not inspected.
- [ ] Sender authentication: GHL currently uses `mg.msgsndr.org` shared domain.
  A dedicated domain/DKIM setup remains an approval/DNS task. Actual delivered
  headers and department reply delivery are not proven by this settings audit.
- [ ] Reply handling: global Forwarding, BCC and Reply Address overrides are blank;
  Forward to assigned user is OFF. Preserve behavior until the reply destination
  and CRM conversation tracking policy are confirmed. No unapproved user assigned.
- [ ] SMS: Phone System reports configuration required and directs to support.
  The Sonetel/WhatsApp Business number is not proof of a GHL SMS sender. Do not
  purchase, port or provision a number, or activate SMS, without authorization.
- [ ] WhatsApp CRM: subscription screen still requires $10/month plus agency-wallet
  usage charges. No subscription purchased or connection completed in this pass.
- [ ] Facebook/Instagram CRM: integration search shows Connect. Specific Meta
  assets/permissions need review and action-time approval before OAuth access.
- [ ] Seasonal audience: documented recurring/channel consent, known language,
  suppression, birthday/holiday collision and timing rules remain launch gates;
  do not treat the imported contacts or inquiry consent as campaign permission.
- [ ] Preserve service-area hold; await Sandra's accurate coverage, corrected
  phone-only contact records and any outstanding student/legal claim approvals.

No messages, test sends, enrollments, paid activations, DNS/global reply changes,
OAuth grants or Google service-area edits were made. The legal-link correction
is local, not committed, exported or deployed. Browser checks were native desktop
checks, not a new full responsive/Lighthouse certification. Focused graph and
test artifacts: WordPress-root `output/solanique-finalization-2026-12-12/`.

## December 4: Closeout Audit - Review Checks Passed; GHL Access Blocked

- [x] Verify the live homepage now automatically displays Karla Salas and Admin
  JD Eyewear, with two reviews and 5.00 rating, alongside four manual excerpts.
- [x] Native Chrome keyboard test: click the Google reviews heading, Tab to More,
  Enter expands Karla's complete review and changes the control to Less; Enter
  collapses it. This resolves the earlier November 29 keyboard/sync holds.
- [x] Submit four approved Google Business Profile social links; subsequent
  owner UI showed accepted Instagram/Facebook/TikTok/LinkedIn values.
- [x] Submit the user-confirmed active WhatsApp URL as primary Google chat.
  Last observed state was pending Google review, with the existing SMS option
  retained. This is not a GHL WhatsApp connection or campaign activation.
- [x] Preserve hidden street address and existing Canada service area while the
  user requests accurate coverage from Sandra. No guessed cities published.
- [x] Read public DNS without edits: apex SPF includes Microsoft 365 only;
  DMARC is `v=DMARC1; p=none`. This does not establish GHL DKIM alignment,
  sending-domain readiness or actual delivered-message authentication.
- [ ] GHL student workflow audit/configuration: Sandra's native Chrome tab at
  workflow b72f8653-9af5-48a3-b62d-99fb2e9302af remains on Loading fresh data,
  including after a normal reload. No workflow changes or status claims made.
- [ ] Obtain fresh student-only submission/email-test authorization; no tests,
  SMS, WhatsApp messages, enrollments or workflow publications in this pass.
- [ ] Verify GHL sending-domain/DKIM/reply settings, seasonal eligibility and
  suppression, SMS sender/opt-out configuration, Meta/WhatsApp CRM connections.
  Existing public social links and the WhatsApp app do not prove CRM integration.
- [ ] Obtain corrected client phone records and any final legal/client sign-off.

The later user request to continue remaining website/GHL tasks does not lift
the separate service-area hold, authorize paid activation, or blanket message
sending. No DNS, phone provisioning, contact consent or campaign settings changed.

## November 29: Google Reviews Connected and Homepage Feed Published

- [x] Verify Sandra's `solaniquegroup@gmail.com` Google connection in GHL after
  the user completed authentication. Select the actual Solanique Business Profile.
- [x] Confirm Admin JD Eyewear's November 27 review synchronized into the widget.
- [x] Reuse/save existing widget `6b0ca0aedbe7478aa277c41c` with dark styling,
  Any Rating, maximum six reviews, reviewer/date and no generated AI summary.
- [x] Publish the official lazy iframe/deferred script in the live homepage PHP,
  retain all four approved testimonials and the existing Google review button.
- [x] Confirm WordPress successful save and purge the front-page cache only.
- [x] Verify actual review on the normal logged-out homepage and responsive page
  bounds at 320/375/390/430/768/1440px. Script appears once; no browser errors
  captured. Click expansion automatically resizes the iframe on mobile.
- [x] Keep one original-template backup outside the theme and synchronize local
  source with the production edit. No commit, push or export in this pass.
- [x] Pass `npm run build`, PHP 8.3.30 changed-template lint and
  `git diff --check`; no manual distribution-asset edits.
- [x] December 4 native keyboard check passed for More/Less; see newer entry.
- [x] December 4 confirms Karla's genuine new review propagated automatically;
  a specific synchronization interval is still not guaranteed.

This supersedes historical Google-owner connection/no-feed holds below. Source
testimonials remain independent approved excerpts, not automatically synchronized
Google records. No messages, review campaigns, paid services or AI responses were
activated. No new OAuth consent was granted by the assistant.

## November 26: Approved Seasonal Emails and SMS Saved; No Sending

- [x] Read/extract and visually inspect Sandra's 28-page email and six-page SMS
  PDFs. Implement all 14 occasions in English/Spanish without shortening copy.
- [x] Preserve approved dark graphite/silver/Georgia/Arial design and reuse the
  14 supplied JPEG illustrations byte-for-byte plus the official logo.
- [x] Record user approval to retain the latest website footer, including
  “perfeccionado—Convierte”, rather than the older PDF closing line.
- [x] Update/reopen 26 existing GHL email drafts; add only two missing Christmas
  drafts. Verify saved copy and actual HTTPS media references across all 28.
- [x] Complete one native GHL media upload: 15 assets / 851.53 KB.
- [x] Update 26 existing SMS snippets; add two Christmas snippets. Reload both
  list pages and verify all 28 saved bodies exactly match supplied copy.
- [x] Check all 28 saved emails at measured GHL desktop/mobile preview widths
  670/390px: all 56 cases preserve text/language, load both images, retain one
  h1 and show no horizontal overflow. Inbox tests were not performed.
- [x] Produce/render the complete 28-page dark email and 14-page SMS PDFs;
  retain source mapping and before/after GHL HTML in the dated output folder.
- [x] Distinguish correct saved-HTML language attributes from GHL's own preview
  iframe wrapper, which has an empty lang attribute; no platform wrapper change.
- [ ] Obtain fresh authorization for specific test recipients/counts/messages.
- [ ] Verify sender-domain/reply readiness and actual unsubscribe/postal footer.
- [ ] Verify SMS Compliance opt-out text and sender capability before activation.
  New source SMS lacks opt-out instructions; body approval is not a safeguard waiver.
- [ ] Confirm recurring audience/channel/language/occasion eligibility and
  scheduling/suppression implementation, then separately approve activation.

Current copy/artwork approval supersedes earlier seasonal draft-review holds.
It does not authorize sends or infer consent from imported contacts. No messages,
test sends, enrollments, workflow publication, WhatsApp, DNS, billing, forms,
acknowledgments or theme runtime changes occurred in this pass. Exact SMS drafts
estimate 2–5 segments before provider-added text. Evidence is at WordPress-root
`output/solanique-seasonal-approved-2026-11-26/`. No commit/export/deploy was done.

## November 20: Contact Import Completed; Email Campaign Readiness Still Pending

- [x] Obtain explicit user confirmation of all three native GHL import conditions
  for the 830 prepared records. Preserve the earlier 394 held source rows outside GHL.
- [x] Create the separately approved Contact `Middle Name` single-line field in
  General Info and map all five CSV columns. Verify a saved middle name in the UI.
- [x] Complete one Create-contacts import: 830 rows processed, 805 contacts
  created, 16 duplicate-email and two duplicate-phone rows skipped, seven
  phone-only rows rejected. Do not retry unchanged numbers or force duplicates.
- [x] Retain the seven rejected phone records privately beside the client source
  files with owner-only access. No contact CSV is in the webroot, theme or Git.
- [x] Verify workflow/tag enrollment options OFF, inquiry-workflow enrollment
  counters zero, and Email Services' sent-today counter zero after import.
- [x] Review the automatic risk report: 397 emails; dashboard displays 84%
  deliverable, 9% undeliverable and 5% unknown. The forwarded notification uses
  10% high-risk wording. Do not equate categories or invent unexplained counts.
- [x] Verify first-send Email Verification is OFF and leave it unchanged.
  Shared sending domain `mg.msgsndr.org` observed; no DNS/billing/SMTP changes.
- [ ] Client supplies corrected numbers for seven phone-only rows.
- [ ] Review risky/unknown emails, approve any paid verification use, and
  verify branded sender readiness before any separately approved campaign.
- [ ] Sandra reviews the complete 29-page seasonal collection. It is prepared
  locally, not sent or saved to GHL; the earlier email contained the 19-page version.
- [ ] Recurring-message audience, known language/channel eligibility and launch
  approvals remain separate. No seasonal, SMS or WhatsApp campaigns activated.

The 805 created contacts include 104 successful source rows with Middle Name.
Three other middle-name rows were rejected and remain preserved in private source
files. GHL marked the job Complete at 08:22 America/Bogota on November 20.
Import evidence and aggregate reconciliation are outside the theme under
`output/solanique-client-audit-2026-11-18/`. Earlier dated preparation-only notes
below are historical snapshots, not the current import status. No new theme
deployment, ZIP or runtime rebuild was required for this GHL/documentation pass.

## November 19: GHL Student Form and Seasonal Review Handoff

- [x] Save all supplied student audit questions/options, two optional referral
  fields, privacy helpers and exact inquiry-consent wording in the existing ES ID.
- [x] Reorder existing native contact fields without recreating them; keep all
  questions before consent/Submit. English future student form remains unlinked.
- [x] Reopen builder/public widget; verify six referral choices, unchecked initial
  consent and bounded mobile/desktop layouts. Native Short Label color corrected
  for contrast, with readable 14px/400 helpers and no parent-site iframe styling.
- [x] Verify public widget at 320/375/390/430/768/1440 and live V1 dialog at
  320/390/1440. Same form ID, no horizontal page overflow, Escape closes.
- [x] Send one approved review email to sandymedsol@gmail.com with only the
  19-page PDF; Outlook finished with "Ahora puede cerrar esta ventana."
- [ ] Sandra confirms receipt and approves/requests changes to seasonal drafts.
- [ ] Review cleaned contacts before any separately approved import.
- [ ] Student lead alert/workflow and approved submission-delivery tests remain
  separate work; no new notifications, submissions or campaigns were activated.

No inbox-receipt proof, Lighthouse rerun or end-to-end student submission is
claimed. No contacts imported; no SMS/WhatsApp or recurring campaigns sent.
The current November 18 theme ZIP remains the single retained runtime export.
Final six-width widget QA used measured in-app browser dimensions; Chrome's
post-reconnect unapplied viewport attempts were excluded. See
`student-form-responsive-final.json` for the requested and actual widths.

## November 18: Client Audit and Review Materials

- [x] Read and visually inspect both pages of Sandra's landing/form audit.
- [x] Apply shared V1/V2 Spanish copy corrections and Concierge envelope links.
- [x] Prepare Guillermo's exact supplied quote as WordPress draft 76; extend the
  approved-review query and optional another-brokerage context without new ratings.
- [x] Prepare 28 email and 28 SMS drafts, including Christmas. Canada Day is the
  only national-day theme requested. Four themed previews checked at 390/1440;
  all 28 HTML emails checked at 390, with no horizontal overflow/broken images.
- [x] Prepare contacts for review only, outside the webroot. No GHL import,
  inferred permission, database enrollment, SMS/WhatsApp or campaign sending.
- [x] Send one seasonal-review PDF to sandymedsol@gmail.com on November 19; no contact CSVs.
- [x] Finish/save student GHL form corrections on November 19; see verification above.
- [x] Commit `dae1e64`, push to origin/main, export/install reviewed theme and
  publish Guillermo (review 76). Native WordPress update and LSCache purge confirmed.
- [x] Verify 18 anonymous page/language cases and matching CSS/JS hashes; 30
  responsive cases pass without horizontal overflow/broken loaded images.
- [x] After successful deployment, retain one current theme ZIP and remove only
  explicitly inventoried older theme export archives. Preserve DB/source/client files.

Current ZIP: `output/solanique-client-audit-2026-11-18/solanique-production-2026-11-18-client-audit.zip`
at WordPress root; 541 files, 112 PHP lints, build passes. Ten older theme ZIPs
removed after verification, freeing 972,655,671 bytes. No source/client files,
database backups, Media Library assets or Git history deleted. The current ZIP
is a theme backup only, not a database/GHL backup. Private contact review files
were copied beside the original CSVs with owner-only access; nothing imported.

The November 18 email/access holds were resolved on November 19 with explicit
approval and a connected Chrome extension. Only the specified review email and
its PDF were sent. Unrelated mailbox messages were not reviewed, and no
seasonal/SMS/WhatsApp activation occurred.

These current tasks supersede earlier missing-copy lists only where explicitly
stated. Seasonal drafts are client-review material, not active campaigns.

## November 17: Authorized Consolidated Theme Release

- [x] User authorizes committing/publishing all recent theme changes.
- [x] Rebuild/lint, commit `5cd8757` and push the reviewed changes to origin/main.
- [x] Produce and install a clean 541-file current-theme archive; preserve WordPress data
  and the already-enabled Spanish student form setting.
- [x] Purge cache and verify public assets, phone, Simcoe image, student dialog,
  existing department forms, both languages and responsive layouts.

Eighteen anonymous page cases pass; both live built assets match local hashes.
Measured responsive QA: seven main routes at 390/1440 and student V1/V2 at
320/390/768/1440/3440, without horizontal overflow. No new Lighthouse or submission
delivery test is claimed. Evidence and clean ZIP are in the dated release folder.
No CRM messaging activation or account/billing change is included in this release.

## November 17: V1 Student Form Connection

- [x] User approves proposed questions for immediate connection; user fixes order.
- [x] Verify public Spanish GHL questions precede Message, consent and Submit.
- [x] Publish only the CRM/V1 button patch; retain before/after backups. Save
  `hxcGEXtxmFPRogVvXU72` and enabled approval control in native Customizer.
- [x] Verify click-only opening, lazy iframe, one embed script, Escape/focus return,
  responsive widths 320/375/390/430/768/1024/1440 and no horizontal overflow.
- [x] Verify public anonymous HTML after LiteSpeed URL purge, unchanged four
  department IDs and unchanged V2; build/PHP/routing/diff checks pass.
- [x] User explicitly authorizes student-only initial-height correction. Save exact
  approved PHP, recheck persistence, purge route cache and verify anonymous HTML.
  Normal first loads at 320/390/1440 retain scrollTop 0; frame-element inspection can
  cause its own scrolling, so final QA avoids that focus/inspection side effect.
- [ ] Student department alerts/workflows and scoped end-to-end submission tests
  remain separate work. No new alert, autoresponder or test was enabled/sent.

This limited live integration is not deployment of all outstanding local changes.
English student form remains separate/unlinked; V2 and hero CTAs unchanged.

## November 16: Later Company-Number Decision and Handoff

Supersedes the phone separation in the historical entries below.

- [x] Company AND WhatsApp number confirmed as `+1 647 466 6314`.
- [x] Local shared phone helper updated; GHL Business Profile saved and reloaded.
- [x] All 26 local seasonal email HTML files updated; Spanish birthday GHL save
  verified. No sends, imports, purchases or new workflow activation.
- [x] Prepare Spanish four-page contacts guide, three-page review checklist and
  unsent client email. Verify native Contacts-only CSV import setup without data.
- [ ] Recheck English birthday saved content after editor rendering failure, then
  update/verify the remaining 25 saved GHL seasonal phone references.
- [ ] Obtain specific Meta asset/access approval; no OAuth grant made. Explain
  WhatsApp native/app/third-party options and obtain any billing authorization.
- [ ] Finish student form order and client approvals before tests/link activation.
- [ ] Confirm meeting availability separately. No invitation or client email sent.

Build, helper PHP lint and exact phone values pass. New website phone changes
remain local; November 12 is still the last verified production theme release.
The prior Google phone suggestion is no longer needed under the latest number
decision; no public Google edit was submitted.

## November 16: Saved CRM Session Verified

- [x] Open saved Solanique GHL login using Sebastian's Chrome profile.
- [x] Record client-confirmed WhatsApp Business `+1 647 466 6314`, separate from
  company voice/contact phone `+1 647 947 5580`; GHL business phone is already correct.
- [x] Recheck all four inquiry workflows show Published. Capital trigger/eligibility,
  24-hour cooldown and disabled SMS verified; no workflow changes or sends.
- [x] Obtain approval and save separate ES/EN student presentation review drafts:
  ES `hxcGEXtxmFPRogVvXU72`; EN `Ny674NtxyDuyYqj2fqI4`. Student dropdowns use
  separate language-specific field IDs. Notifications/autoresponders remain OFF.
- [x] Check saved rendered forms at actual 320/390px: no horizontal overflow;
  consent unchecked. No personal data, submissions or messages used in QA.
- [ ] Correct student form order manually in GHL: all questions, then Message,
  consent and Submit. Browser dragging does not retain the move. Re-save/recheck.
- [ ] Approve required fields/privacy/routing, configure the future Concierge
  alert, authorize scoped tests and only then enable the dedicated website ID.
  Both drafts stay unlinked and the local approval gate remains empty/OFF.
  Draft names do not make GHL share endpoints private.
- [ ] Authorize/complete Google-owner connection for review syncing. GHL shows
  Connect and No Reviews Yet; no new access granted.
- [ ] Decide on paid GHL WhatsApp activation. Its UI offers Agency Purchase at
  $10/month, not a connected number. No purchase, billing or channel change made.

Google phone-suggestion authorization is still pending separately. The old number
is now confirmed as the WhatsApp endpoint; do not confuse a WhatsApp destination
with the approved company voice number. The November 15 account-login blocker is
resolved, but connection/approval gates remain. See the dated CRM status evidence.

## November 15: Meeting Follow-Through - Local Only

- [x] Fill V1 Simcoe's empty editorial column with an existing responsive student
  photo, retaining attribution and illustrative-use limitations.
- [x] Prepare gated, dedicated Spanish student-form wiring using the existing
  click-only dialog; empty/off defaults retain email and generate no iframe.
- [x] Prepare a Spanish contacts import/export PDF and a bilingual seasonal-message
  review PDF, plus student questions, attribution draft and client approval checklist.
- [x] Verify public Google weekly hours already match the meeting agreement.
- [ ] Sign into GHL; create/review the real dedicated student form and its alert,
  connect the verified Google profile/widget, and recheck current automation state.
- [ ] Submit/verify the Google phone correction after explicit approval, or use
  Solanique's owner account. A public edit is prepared but was blocked before
  submission. No unrelated profile/SMS endpoint was edited. Confirm WhatsApp separately.
- [ ] Receive student-copy revisions, remaining two reviews, approved historical
  attribution and seasonal-copy/audience approval. Prepared materials are not sent.
- [ ] Obtain scoped testing/release approval after these account/content checks.

No campaigns/SMS/WhatsApp activated, no submissions/tests sent, no production
deployment, no commit/push/export. Evidence and client documents are outside the
theme in `output/solanique-follow-through-2026-11-15/`. November 12 remains the last
verified deployed theme. Historical pending lists below are not new instructions.

## November 12: Theme Release Verified

- [x] User authorizes save, commit, clean export and upload of current theme.
- [x] Preserve pending closing-message, phone and both student-palette changes.
- [x] Verify clean ZIP/build/PHP: 541 files, 112 PHP files lint clean; release
  archive fingerprint is in the November 12 release manifest.
- [x] Commit runtime as `3ff2b78`; native WordPress confirms theme update success.
- [x] Anonymous public CSS/JS hashes match the release; 18 HTTP page checks pass.
- [x] Transfer approved reviews to production 67/69/72; public names/texts match,
  italics/quotation marks present in both language versions.
- [x] LiteSpeed purge confirmed; main/student responsive checks pass as detailed
  in README and the release artifact directory. No GHL activation or Git push.

## November 12: Homepage Reviews - Published

- [x] Add a bilingual homepage review invitation before the closing contact area.
- [x] Link the client's exact Google review-writing destination.
- [x] Add native staff-managed Reviews entries with source/language/approval gates.
- [x] Keep empty state honest: no testimonials, ratings or counts were invented.
- [x] Verify the actual WordPress empty state in EN/ES at seven widths from
  320-1920px; keyboard navigation, visible focus and no horizontal overflow.
- [x] Read-only WP-CLI verifies native registration and editor permissions;
  collection has no public route/REST endpoint.
- [x] Add client-supplied Claudia/Ervin/Joselin testimonials exactly as supplied
  to local entries 37/38/39, ordered and original-English on both page versions.
- [x] Verify populated EN/ES layouts at seven widths from 320-1920px, all three
  texts/names match, no overflow, no fake ratings or invented Google attribution.
- [ ] Optional individual source URLs and any approved Spanish translations.
- [ ] Optional automatic sync: authorize Google Business Profile in GHL Reputation,
  obtain actual review-widget embed and review appearance/privacy/performance.
  No automatic feed or external review script is enabled by this local change.
- [x] Deploy theme and separately add the three approved review database entries.

## November 2: Approved Inquiry Email Activation

- [x] Obtain fresh approval for four email-only tests and the four inquiry workflows.
- [x] Save a 24-hour post-email cooldown in each existing department workflow.
- [x] Preserve consent/Email-only triggers, DND/preference guards and disabled SMS.
- [x] Verify matching department form alerts ON and form autoresponders OFF.
- [x] Request exactly four tests and verify all four same-day GHL conversation
  records; save three immediate Email sent confirmations. No fifth test sent.
- [x] Publish the four inquiry workflows under the scoped user authorization.
- [x] Record approved birthday-over-holiday and single permitted/preferred-channel
  policies. These are not yet activated seasonal automations.
- [ ] Confirm actual inbox/reply delivery and separately test form-triggered
  suppression, duplicates and elapsed cooldown if required. No new form tests
  were authorized in this pass.
- [ ] Verify corporate sender authentication and any desired reply forwarding;
  no DNS/global-routing changes made. Existing shared sending service is healthy.
- [ ] Resolve seasonal eligible audience, final copy/public footer and scheduling
  checks before separate activation. SMS is blocked by account configuration.
- [ ] WhatsApp setup deferred explicitly to the user; no changes made.

Earlier Draft-only and no-message statements below are historical. This pass
does not authorize website deployment or activate seasonal/SMS/WhatsApp sending.
Evidence: WordPress-root `output/solanique-automation-launch-2026-11-02/`.

## November 2: Student Palette Clarification - Local Only

- [x] Restore V1's full dark Solanique palette, superseding V1-light notes below.
- [x] Center both V1 photo figures with the text containers, including ultrawide.
- [x] Keep V2 light/student-focused; replace green with graphite, silver and gold.
- [x] Preserve both routes, Spanish copy, images/map and updated company phone.
- [x] Pass 20 responsive cases, loaded images, copy comparison, two keyboard map
  checks and sampled contrast; console clean and npm run build passes.
- [ ] Obtain client visual approval and separate release authorization.

No production publication, GHL edit, commit, push or export. Review evidence:
WordPress-root `output/solanique-palette-correction-2026-11-02/`.

## October 30: Refinements and Seasonal Messaging - Not a Release

- [x] Preserve the existing local bilingual closing-line correction.
- [x] Apply scoped V1 light/silver/graphite branding and V2 wide-screen sizing.
- [x] Centralize the approved public phone: +1 647 947 5580 / +16479475580.
- [x] Update both program contact links; no active old number remains in theme PHP.
- [x] Save GHL Business Profile phone and verify it after reload.
- [x] Audit Phone System: configuration required; SMS sender remains unverified.
- [x] Save 26 EN/ES email templates and 26 SMS text snippets as DRAFT REVIEW.
- [x] Prepare 2026-2028 calendar, recurrence/source notes and SMS segment estimates.
- [x] Recheck all four acknowledgment workflows: Draft and zero enrollments.
- [x] Keep existing inquiry responders, opt-outs, timezone and sender setup unchanged.
- [x] Build, three changed PHP lints, diff whitespace and scoped CSS detector pass.
- [x] Complete recorded WordPress QA: 20 student-page sizes, 14 main-page cases,
  loaded images, map keyboard checks, Spanish routing and database phone audit.
- [x] Preview 26 saved emails on desktop/mobile (52 passing cases); no sends.
- [x] Inspect four public forms and four acknowledgment email/SMS bodies for old
  company numbers; no matches. Workflows rechecked November 2: Draft, zero enrolled.
- [x] Record sender inquiry@solaniquegroup.com, 10 AM recipient-local, Easter
  Sunday, March 1 leap-day fallback and exclusion of unknown language/permission.
  Save approved sender on all 26 seasonal email templates; leave account timezone.
- [ ] Confirm actual eligible recurring audience records, sender authentication/
  replies, mailing address/footer, SMS connectivity and collision/channel policy.
- [ ] Verify native scheduling/leap-day behavior with separately approved tests.
- [ ] Approve respectful remembrance copy and optional family/religious occasions.
- [ ] Obtain separate testing, activation and website release authorization.

Evidence, saved CRM IDs, drafts and sources:
WordPress-root `output/solanique-refinements-2026-10-30/`.
No test messages, campaigns, enrollments, new workflow responders, commits,
pushes, exports or deployment occurred. Historical production entries below
remain historical. Local layout QA is recorded, not production deployment or
final client sign-off. Fresh OS reduced-motion testing and Lighthouse were not run.

## October 24: Both Student Pages Authorized for Release

**Completed and verified on production:** original page 60 at
`/international-student-program/`; lighter page 62 at
`/international-student-program-v2/`. Correct native page templates were selected
and WordPress confirmed publication for each. Theme replacement and LiteSpeed
cache purge succeeded. Public CSS/JS hashes match `main-DmfzBBvv.css` /
`app-CfR_540f.js`; implementation is committed as `cb00ac9`.
Six content/language HTTP cases, 15 image URLs, 16 program responsive cases and
14 main-page smoke cases passed. The Capital dialog opens the existing form,
Escape closes it and restores focus; no form submission or automation action.
Videos remains absent; the former gallery route redirects 302 to Home. Release
proof is under WordPress-root `output/solanique-release-2026-10-24-student-pages/`.
Previous local-only hold entries below are historical, superseded by this release.

User requested: publish both student versions and commit everything. This
supersedes the previous publication hold and single-version recommendation only
for the current theme/page release. Both Spanish routes are to be created with
their dedicated templates; main navigation remains unchanged, public videos stay
retired and hero intake actions remain removed. GHL/workflow settings are outside
scope. Deployment must still be verified; see WordPress-root release evidence in
`output/solanique-release-2026-10-24-student-pages/` for actual status.

## Student Landing Alternatives: October 24, Local Only

V2 is available locally at `/international-student-program-v2/` (page 36, dedicated
template), with the client's explicit approval for lighter sections on this option
only. V1 remains `/international-student-program/` (page 35, dark). Both use the
same unchanged Spanish content data and now include a shared schematic Simcoe
community explorer. V1 adds two student-life photos; V2 uses three locally stored,
responsive Pexels photographs with visible illustrative-use notices. Source/license
links and geographic limitations are recorded in WordPress-root
`output/solanique-student-options/PHOTO-SOURCES.md`. No actual school placement or
host-family availability is implied by the map or stock photos.

No video, hero intake CTA, new navigation tab, student application, GHL change,
production publication, export or git operation was added. Concierge still points
to V1. Choose the preferred layout before release and publish only that version;
the existing supplied-claim confirmations below still apply. WordPress page 36 is
local preview setup, not a production page or a launch-ready approval.

## October 24 Corrections: Local Only, Production Hold Continues

The client superseded public video/gallery approval: remove all public video
presentation, not only its navigation tab. Source now removes gallery discovery,
the remaining Concierge film slot, player initialization/markup and video CSS;
retained gallery/video/poster source and stored media are not deleted. Gallery
pages assigned `page-videos.php`, `/videos/` page records and video/poster
attachment documents redirect to the localized homepage; missing routes retain
their real 404. Search, core sitemap and configured-menu filters exclude retired
records. Raw uploaded media URLs remain public unless separately restricted.

Capital/Estate/Inquiry and existing Investor/JV compatibility hero intake links
are removed; non-hero GHL contacts still work. Club received scoped sizing/wrapping
protection; the current baseline did not reproduce the reported clipping, so no
unproven root cause is claimed. The 6/6/7 explorer copy/images and unpublished
inner-stage scrolling correction were preserved.

Spanish-only student page: local WordPress page 35 at
`http://solanique.local/international-student-program/`, with the dedicated page
template and contextual Concierge education link. It remains Spanish even for
`?lang=en`, and has no student GHL form or hero form action. Contact uses the
supplied Concierge email and phone. README records the PDF-to-section mapping,
CHN exclusion, retained supplied service wording and pre-launch confirmation
items (SCDSB status, immigration provider/scope, custodianship, screening and
safety/admission implications). No English translation is needed for this page.

This is not a deployment or final client approval. No commit, push, export,
production WordPress change, DNS change, GHL modification, message, workflow
publication or submission occurred. Existing October 21 ZIPs are not this release.
After approval, production needs the new WordPress page and retirement/cache/
plugin-output checks described in README; do not treat local checks as live proof.

Local QA: build and 107 PHP lints pass; 128 responsive cases, three language-query
variants, short-landscape Club checks, complete unchanged bilingual source data,
settled explorer image/content bounds and four non-hero dialog regressions were
checked. Desktop/mobile screenshots and JSON reports are in WordPress-root
`output/solanique-client-feedback-2026-10-24/`. No form was submitted. No fresh
Lighthouse, OS-level reduced-motion or actual browser-200%-zoom audit is claimed.
An additional 32 responsive confirmation cases and 28 HTTP checks passed. A Node
logic test verified immediate reduced-motion reveals and no parallax frames for
mobile/reduced-motion settings; this is not OS/browser preference verification.

Baseline: October 21, 2026. This document supersedes older pending-input lists;
dated QA reports remain historical evidence. Configuration is not activation or
proof of end-to-end delivery. The overall finalization sprint is not complete.

## October 21 Website Release Update

### Subsequent Gallery / Explorer Release

Production publication was verified: Videos page ID 56 is published at `/videos/`
using the Videos template. Home/Videos navigation and all 6/6/7 service explorers
are live. WordPress confirmed replacement with
`solanique-production-2026-10-21-gallery-final.zip`, then LiteSpeed confirmed
"Purged all caches successfully." Both gallery languages show the correct new
interface labels. All 38 rendered service items across English/Spanish match the
approved source copy exactly after whitespace normalization. Twenty responsive
production smoke checks and twelve gallery-view checks passed with no page
horizontal overflow. Manual video playback reached readyState 4 and advanced
past ten seconds; no source is attached before interaction. Capital's existing
GHL dialog still opens with the correct form and Escape returns focus. No form
submission or workflow publication occurred.

A subsequent local-only scroll-alignment fix is packaged in
`solanique-production-2026-10-21-gallery-release.zip` but is NOT yet deployed.
It isolates service selection to the inner stage and clears inherited page-anchor
scroll margins, fixing a partially obscured description after selection.
Preflight confirmed the last card's copy fits the stage on desktop and remains
inside the card on mobile. Build, 105-file PHP lint, copy/image checks and
`git diff --check` passed. Chrome control was repeatedly interrupted during tab
switching before this last upload; finish that upload and purge, then recheck
the production assets and selected-card bounds. Do not confuse the two ZIPs.

Current deployed assets: `app-BvG1qdIN.js`, `main-Dd6r3ZPu.css`.
Prepared alignment-fix assets: `app-DIYgFKm9.js`, `main-CZWHpKX4.css`.
The gallery chunk is `video-gallery-DwvgG0xs.js` in both packages.
No fresh Lighthouse or OS-level reduced-motion test was performed. Existing
third-party GHL/Cloudflare console errors were observed; no new theme error was
identified. Spanish gallery labels translate, but the pre-existing document
language attribute remains `en-US` on the Spanish query preview; that is outside
this release's layout scope and should be reviewed separately.

The user explicitly authorized Home and Videos navigation, gallery publication,
theme export/deployment and restoration of the three image-based service explorers.
This supersedes earlier navigation restrictions and gallery proposal-only status.
The new gallery reuses the six approved hosted videos and existing accessible
playback dialog, with Masonry, Editorial and Cinema views. Capital/Estate/Concierge
render all 6/6/7 services and images from the current bilingual approved copy.
Neither Concierge video placement nor Mandate order was changed. No GHL edits,
messages, workflow activation, commits or pushes are included in this release.

Build and PHP lint passed. An isolated actual-template preflight verified both
languages and 20 responsive page cases; Local WordPress was not available, so this
is not represented as local WordPress runtime QA. Deployment and production proof
are recorded separately in `output/solanique-release-2026-10-21-gallery/`.

The user separately authorized exporting/uploading the current theme, authorized
SCR08 Chrome autofill login, and confirmed an existing backup export on the PC.
Backup existence was user-confirmed; no new live backup or restore test was made.
WordPress reported "Theme updated successfully" after replacing the active
Solanique theme with `solanique-production-2026-10-21.zip`. Production runs
WordPress 7.1.3/PHP 8.3.35, meeting the package requirements.

LiteSpeed initially served stale Estate markup. A fresh request showed the new
composition; the existing plugin's Purge All action then reported successful
purging. Ordinary public URLs subsequently served the new structure and current
`app-C9gkLzDr.js` / `main-BFOi9bq2.css` assets. No cache optimization/security
settings, plugins, WordPress page content or navigation settings were changed.

Release smoke checks covered Home, Capital, Estate, Concierge, The Mandate,
Inquiry and Solanique Club at 320, 390 and 1440px. All 21 checks found one h1,
no page horizontal overflow, no broken already-loaded images and no empty/#-only
links. All four GHL dialogs were separately opened at those three widths: correct
form IDs, one embed script per page, no outer or iframe horizontal overflow,
and Escape closing with focus returned to the opener. No test submissions,
messages or workflow activation occurred. History immediately follows
Mission/Vision on the deployed Mandate page.

These are smoke checks, not full copy, accessibility, performance or delivery
certification. Lazy images not requested in the viewport are not certified by
the loaded-image check. GHL's Cloudflare challenge frames still emitted third-party
console warnings/errors; no security controls were bypassed. No new Lighthouse,
reduced-motion or end-to-end acknowledgment test was run for this release.
Terms content/routes and other approval-dependent items below remain unresolved.

The release ZIP and proof live outside the theme in WordPress-root
`output/solanique-release-2026-10-21/`. It includes the native update-success
screenshot, cache-purge proof, 21-page-check JSON, 12-dialog-check JSON and mobile
and desktop screenshots. Runtime files were unchanged after packaging; only local
project notes were updated. No commit/push or workflow publication was performed.

## Complete / Currently Verified

- [x] Preserve the existing dirty worktree, approved copy and visual system.
  This pass changes project documentation and GHL draft guards, not site layouts.
- [x] Confirm the four live English click-only dialog mappings in `inc/crm.php`.
  The separate disabled planning manifest must not be enabled as a duplicate.
- [x] Reopen all four existing acknowledgment workflows and saved branded emails.
  Keep approved subjects, body wording, logo, signatures and department senders.
- [x] Save form-specific, consented Email-only triggers and pre-email guards in
  those same workflows. Reopen saved guards; negative branches end without email.
- [x] Recheck all four SMS steps as Disabled and all workflows as Draft, with
  zero total and active enrollments in the final workflow list.
- [x] Recheck all four form notification panels: correct department recipient,
  internal notification ON, form autoresponder OFF. No duplicate alerts added.
- [x] Recheck all four workflow settings: re-entry ON, multiple opportunities ON,
  Stop on response OFF, specific sending window OFF, mark-as-read OFF. Leave these
  settings unchanged pending repeat-send policy approval.
- [x] Inspect sender service and reply settings without changing them.
- [x] Confirm approved social URLs and six approved hosted videos are already
  supplied. They are not missing client inputs.

## Exact Form / Department / Workflow Mapping

| Department | Form ID | Sender and internal alert | Workflow ID |
| --- | --- | --- | --- |
| Capital | `A09fGOKG0qMdqOm3kNBF` | `capital@solaniquegroup.com` | `66a3da18-cee4-4823-9d30-2740ba4456d8` |
| Estates | `ZkIp2RDdL2MT2ZiwUABK` | `estate@solaniquegroup.com` | `eac5e5ef-ee7f-4ea5-87f8-a37450294426` |
| Concierge | `mLgnoua7O94pvh4kYsFc` | `concierge@solaniquegroup.com` | `0b8a2cd5-f025-4edc-bb2b-89a95c660d6d` |
| Inquiry | `7RZNMVuqafSzVAnKkhn4` | `inquiry@solaniquegroup.com` | `d13a284a-a114-48d9-9c4c-40b9f1f32c04` |

From name: Solanique Group. Estates deliberately uses singular `estate`.
Route by the submitted form, never by the contact's original source.

## Saved Email-Only Logic

1. Form Submitted trigger: matching form AND Terms and Conditions = Yes AND
   Preferred Contact Method = Email.
2. Immediately before the existing email, `Email acknowledgment eligibility`:
   DND enabled channels does not include Email AND current Preferred Contact
   Method is Email AND contact Email is not empty.
3. `Eligible for email` reaches the original approved acknowledgment. The old
   SMS step remains Disabled; its draft wording is preserved.
4. `No automatic email` ends. Phone, WhatsApp, blank preference, absent submitted
   consent or Email DND must not generate an acknowledgment. Form-level alerts
   remain separate for manual handling regardless of preferred contact channel.

Consent is checked at submission by the trigger. GHL did not expose that
submission consent field in the If/Else selector; do not describe the guard as
rechecking a live consent record. There are no wait steps between guard and email.
Current preference, email and channel DND are read from the shared contact record,
not an immutable per-submission snapshot. Concurrent submissions and subsequent
preference changes therefore require controlled tests before launch.

GHL's documented email action behavior also skips outbound Email DND. This was
not established by a new delivery test in this pass. No DND resets, verification
upsells, promotional permissions or opt-out bypasses were added.

Reference: [GHL email DND behavior](https://help.gohighlevel.com/support/solutions/articles/155000008249-auto-enable-email-dnd-when-a-contact-s-email-bounces).

## Approval-Dependent Decisions

- [ ] Repeat-send policy: current Allow re-entry = ON permits another run after
  completion; a submission while already enrolled is skipped according to the
  settings UI. No cooldown, per-submission idempotency key or deduplication action
  was added. Confirm acknowledgment for every new eligible inquiry versus once
  per contact/department. Multiple opportunities is also ON; there is no
  opportunity trigger in these form workflows. Do not change it silently.
- [ ] Reply handling: no Reply Address override, forwarding address or BCC is
  configured; forwarding to assigned user is OFF. Confirm GHL Conversations versus
  direct department mailbox replies. The UI warns that a Reply Address override
  prevents reply conversation tracking. Do not alter routing until approved.
- [ ] Lead ownership: no approved staff assignment target was provided. Existing
  assignments are untouched; department alerts are not owner assignment.
- [ ] Spanish intake: approve translated labels, options, consent, validation,
  success messages, sender copy and language-specific form IDs. Reuse approved
  bilingual service headings, but do not invent the missing form translations.
- [ ] Investor Admission / Capital, Estate and Concierge JV applications: approve
  fields, destinations, consent and form IDs. Do not use sales forms as applications.
- [ ] Media: confirm gallery route/location/navigation label, selected videos and
  Concierge placement. Preserve the six approved WordPress uploads and masters;
  do not request them again. Only Concierge currently calls a service video slot
  in local page composition; other placements remain manifest-ready after audit
  corrections. Optimize playback copies only after placement approval.
- [ ] Obtain separate authorization for tests, workflow publication, commits,
  pushes, exports and deployment. Earlier test permissions were already consumed.

## Blocked / Unverified Before Launch

- [ ] Sender authentication: GHL currently reports `send.lcmsgsndr.com` as a
  shared sending domain. Solanique From-domain SPF/DKIM/DMARC alignment has not been
  verified; prior inbox receipt is not proof. Obtain authorized domain/admin
  review before changing DNS, billing or global settings.
- [ ] Reply delivery: current settings were read, not tested. Confirm the chosen
  reply destination and run an approved reply test after routing is approved.
- [ ] Terms: inspect the actual production WordPress page/editor body. The
  documented `/terms-conditions/` route failed to load in the browser this pass
  (`ERR_HTTP_RESPONSE_CODE_FAILURE`; exact HTTP status unknown). The homepage
  footer displayed Privacy Policy but no Terms link. A PHP fallback does not prove
  the actual database is empty. Obtain approved copy if it is absent; do not
  invent legal language or merely hide a public pending notice.
- [ ] Verify any required additional broker/disclosure wording with the client.
  Existing supplied credentials and `BROKERAGE: #12052` are not missing; no extra
  license numbers or claims may be invented.
- [ ] Construction affiliation remains pending company name, approved logo,
  authorization and category/description if the client still wants it.
- [ ] CRM data ownership: validate account access, field export completeness,
  costs/security posture and a Solanique-controlled backup/export procedure.
- [ ] Client sign-off: page-specific screenshot review with Sandra; preserve
  History immediately after Mission/Vision unless explicitly changed. Keep any
  Solani/Solanic spelling change unimplemented pending explicit brand approval.
- [ ] Production parity: the public homepage inspected this pass still displayed
  older repeated content blocks and two video placements not matching local audit
  corrections. This does not identify the deployed commit or exclude cache effects.
  Review version/cache/database overrides before a separately approved release.
- [ ] Final responsive, keyboard, reduced-motion, link/media and Lighthouse QA on
  the approved build and actual production. No new score is claimed here.

## Evidence and Test Boundaries

Evidence is outside the theme at WordPress-root
`output/solanique-finalization-2026-10-21/`: saved guards/canvases, workflow list,
four notification panels, four workflow settings, sender service/reply settings
and production homepage snapshot. Keep these local; do not package private CRM
evidence or test-contact data in the theme export.

This pass sent zero emails/SMS/WhatsApp messages, made zero form submissions and
enrolled zero contacts. All workflows remain unpublished. October 18 action-test
success and user-confirmed inbox receipt remain historical results, not evidence
that the new guards have run from real form submissions. Capital and Estates
saved email previews were rechecked for loaded logo and bounded desktop content;
Concierge and Inquiry saved message content was reopened. No new cross-client
Outlook/Gmail/mobile inbox rendering test was performed.

Current artifact checks: `npm run build` passed with Vite 8.1.2, generating
`main-BFOi9bq2.css` (300.59 kB; 39.09 kB gzip) and `app-C9gkLzDr.js`
(14.12 kB; 4.51 kB gzip). PHP 8.3.30 syntax checks passed for 35 files: current
changed/new PHP files plus `inc/crm.php` and `page-terms-conditions.php`.
`git diff --check` passed. No distribution files were manually edited. These
checks do not establish runtime PHP-warning absence, new browser-console
cleanliness, responsive behavior or Lighthouse scores. No new local layout or
Lighthouse run was performed during this Sections 1-2 configuration pass.

After fresh scoped approval, test each department with: eligible Email+consent;
unchecked consent; Phone; WhatsApp; missing preference; Email DND/unsubscribed;
empty email if the form permits it; repeat after completion; rapid/concurrent
cross-department submissions; department alert delivery; and acknowledgment reply.
Record expected outcome, actual form event, execution branch, message log and
confirmed inbox receipt separately. Tests requiring workflow activation need
explicit limited activation approval and a plan to return to Draft.

## Release and Rollback Gate

- [ ] Complete decisions and missing-input checks above, then approve a bounded
  test plan. Manual department follow-up remains the fallback while drafts are off.
- [ ] Snapshot current theme, WordPress database/settings and approved GHL
  workflow configurations before any authorized release. Document restore steps.
- [ ] Run build and PHP checks; review the accumulated local diff without reverting
  client changes. Perform responsive and performance QA on that exact artifact.
- [ ] Obtain separate release authorization, then prepare a clean theme ZIP using
  the existing export checklist. Exclude output evidence, local previews, private
  data, dependencies, reference/review/incoming assets and repository metadata.
- [ ] After authorized deployment, verify production content, form mapping,
  legal routes, logo URLs used by received emails and performance. Keep a known
  good theme/database backup for rollback; do not remove a public logo asset used
  by already-sent emails. Workflow rollback is return to Draft, not SMS activation.

Optional enhancements, not blockers to an approved English email-only launch:
SMS/WhatsApp sending, promotional campaigns, additional social platforms, new
partner logos, broader editor controls and video galleries not yet approved.
