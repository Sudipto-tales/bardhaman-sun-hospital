# 10 — Content update: Khoshbagan directory (Nov 2026)

Source: four photographs of the hospital's printed doctor directories and
advertisements (Unit-1 at 43/1 Ramkrishna Road and Seba Polyclinic at
43 Ramkrishna Road, Khoshbagan). Nothing in this plan is live yet. The live
seeds in `database/seeds/` are unchanged.

Drafts that come with this plan:

| File | What it is |
| --- | --- |
| `docs/content-update/doctors.draft.json` | 50 doctor records (48 to publish, 2 kept in draft) with clinic slots |
| `docs/content-update/department_doctors.draft.json` | team links for 19 departments |

The `_`-prefixed keys in the doctor draft (`_branches`, `_schedule_note`,
`_verify`, `_replaces_existing`) are review notes. Strip them before merging,
because the Seeder inserts every key as a column.

---

## 0. Decisions needed before anything ships

1. **Same hospital or a new location?** The site today says *The Sun Hospital,
   GT Road, Nabapally* with phone +91 90460 05557. The directory says
   *সান হাসপাতাল*, Ramkrishna Road, Khoshbagan, with completely different
   numbers. Two doctors appear in both (Bitoti/Bithoti Chatterjee and Sourav
   Khamaru/Khamar), so it is probably the same group.
   - **A. Replace (recommended if Khoshbagan is the real address):** the
     directory becomes the roster. The 34 current doctors who are not in it
     are set to `hidden`, not deleted.
   - **B. Add as locations:** keep the current roster and address, and add
     Unit-1 and Seba Polyclinic as extra locations. This needs a
     `locations` setting, which is not in the schema today.
2. **Spelling:** keep the English name **"The Sun Hospital"**. সান is "Sun";
   "San" is only how the ad transliterates it.
3. **Accreditation copy:** the ad prints *ISO 9001:2008*, a version of the
   standard that was withdrawn in 2018. Do not publish it until the hospital
   confirms its current certificate (ISO 9001:2015). The Swasthya Sathi
   "A" grade and WBP/WBHS empanelment claims can go up once the hospital
   confirms them.

---

## 1. Settings (`settings.json`)

| Key | Current | New |
| --- | --- | --- |
| `contact.addressLines` | The Sun Hospital / GT Road, Nabapally | The Sun Hospital (Unit-1) / 43/1 Ramkrishna Road, Khoshbagan |
| `contact.city` / `state` | Bardhaman / West Bengal | unchanged |
| `contact.pincode` | 713101 | 713101 *(confirm for Khoshbagan)* |
| `contact.directions` | Opposite the Nabapally bus stand… | Ramkrishna Road, Khoshbagan, near Bhutikhana More. Seba Polyclinic is next door at No. 43. |
| `contact.phones` | Reception +91 90460 05557; Emergency same | Reception (Unit-1) **+91 62973 93583** · Emergency **+91 94341 88262** (primary, shown in dock) · Emergency 2 **+91 83730 95419** · Seba Polyclinic **+91 93323 24714** · Seba Polyclinic **+91 96358 86822** |
| `contact.emergencyNumber` | +91 90460 05557 | +91 94341 88262 |
| `contact.whatsapp` | +91 90460 05557 | ask the hospital which number has WhatsApp. Until then, use +91 62973 93583 |
| `contact.departmentLines` | 4 rows, all one number | Emergency 94341 88262 · Hospital (Unit-1) 62973 93583 · Diagnostics & Pathology (Seba) 93323 24714 · Doctor appointments (Seba, 4–6 PM) 96358 86822 |
| `contact.mapEmbed`, `mapLat`, `mapLng` | Nabapally pin | new pin for 43/1 Ramkrishna Road *(needs a Google Maps share link)* |
| `general.maintenanceMessage` | …call +91 90460 05557 | …call +91 94341 88262 |
| `general.registrationNo`, `establishedYear` | WB/HOSP/1994/0412, 2019 | not in the source. These look like placeholders (1994 vs 2019 contradict each other), so confirm with the hospital |

Emails are not in the source, so leave them.

---

## 2. Doctors (`doctors.json` + `department_doctors.json`)

One record per doctor. Branches are carried by `schedule[].location`:

- `Unit-1 · 43/1 Ramkrishna Road`
- `Seba Polyclinic · 43 Ramkrishna Road`

The source prints start times only, so `to` is blank throughout.

**Totals:** 50 unique doctors. 13 consult at both branches, 16 at Unit-1 only
and 21 at Seba Polyclinic only.

### Existing records that are kept and updated

| Existing slug | Change |
| --- | --- |
| `dr-bitoti-chatterjee` | name → **Dr. Bithoti Chatterjee** (directory spelling, confirm); role "Neurologist — Brain, Nerve & Spine" |
| `dr-sourav-khamaru` | name → **Dr. Sourav Khamar** (confirm); same role |

The slugs stay the same so existing links keep working.

### Existing records with no match in the directory

There are 34 of them. Under option A, set them to `status: hidden`. Doing it
this way keeps the rows, keeps their admin history, and lets the hospital
reinstate anyone who is still visiting but missing from the printed sheet.

### Kept in `draft` until confirmed

- **Dr. Supriya (surname unclear)**, Neurosurgeon, Unit-1. The name is hidden
  by the page fold.
- **Prof. Dr. Kalyan Bhattacharya**, Neurologist, Seba Polyclinic, monthly. The
  first name is partly illegible.

### Published, but the spelling needs a check

Dr. D. Naga, Dr. Sarituzzaman (single name as printed), Dr. B. K. Mandal.

### Schedules the schema cannot express

Slots are day + time only. These go into the doctor's bio as one sentence,
because monthly visits and missing times cannot be stored as slots:

| Doctor | Printed | Bio sentence to add |
| --- | --- | --- |
| Dr. Subrata Chakraborty | monthly | "Visits Seba Polyclinic once a month — call 96358 86822 for the date." |
| Dr. Kaushik Basu | monthly | same |
| Prof. Dr. Kalyan Bhattacharya | monthly | same |
| Dr. Bithoti Chatterjee | "multiple weekly sessions" | "Several clinics a week at Seba Polyclinic — call for days." |
| Dr. A. Bhattacharya | Thursday evening | slot `Thu`, time blank. Bio: "Thursday evening clinic." |
| Dr. Bishwarup Mukherjee, Dr. Shishir Ranjan Mandal, Dr. Ganesh Agrawal, Dr. D. Naga | day without a time | slots with a blank time |
| 16 Unit-1-only doctors, Dr. Soumitra Konar, Dr. Bishwamitra Bhattacharya | no times | no slots. "Call the hospital for clinic times." |

Each doctor's exact wording is in `_schedule_note` in the draft.

**Fields left empty on purpose:** qualification, experience, photo,
registration number, languages, fee and rating. The directory gives none of
them, and every one of them is a claim about a real person. Collect them from
the doctors; do not write them.

### Site-wide notice (under every schedule and on `/doctors`)

> Doctors' visiting times may change or be delayed for unavoidable reasons.
> Please call **96358 86822** (4–6 PM) to confirm before you travel.
>
> বিশেষ কারণে ডাক্তারবাবুদের আসার সময় পরিবর্তন বা দেরি হতে পারে। আসার আগে ফোন করে নিশ্চিত হয়ে নিন।

---

## 3. Departments (`departments.json`)

### Kept, with the team re-linked and the counter note updated

| Slug | Directory doctors | `menu_note` |
| --- | --- | --- |
| cardiology | 4 | 4 Doctors Available |
| neurology | 7 (5 published) | 5 Doctors Available |
| gynecology | 5 | 5 Doctors Available |
| urology | 1 | 1 Doctor Available |
| nephrology | 2 | 2 Doctors Available |
| medicine | 5 | 5 Doctors Available |
| general-physician | 2 | 2 Doctors Available |
| orthopedics | 2 | 2 Doctors Available |
| general-surgery | 4 | 4 Doctors Available |
| gastroenterology | 2 | 2 Doctors Available |
| ent | 4 | 4 Doctors Available |

The existing pages make specific claims that this source does not support:
Holmium laser, 16 dialysis stations, cath-lab door-to-balloon times, and
the per-department counters (procedures a year, babies delivered and so on).
**Recommendation:** set the department-scoped counters to hidden. For each
kept department, either have the hospital sign off on its `checks` and
`procedures` lists or cut them back to consultation-level services.

Rename **orthopedics** from "Orthopedics & Spine Surgery" to
**"Orthopaedics"**. Neither directory orthopaedic surgeon is listed for spine.

### New departments (copy in §6)

dermatology · oncology · endocrinology · pulmonology · paediatrics ·
rheumatology · haematology · psychiatry

### No doctor in the directory, so hide under option A

cardio-thoracic-vascular-surgery · plastic-surgery · maxillofacial-surgery ·
physiotherapy · dietetics

**radiology** and **pathology** stay. They become the diagnostics pages (§4),
with no team strip.

---

## 4. Facilities and diagnostics (`facilities.json`)

Replace the 12 generic cards with what the ads actually advertise:

| Title | Text | Where |
| --- | --- | --- |
| 24-Hour Hospital | Admissions and emergency care round the clock. Emergency: 94341 88262. | both |
| USG-4D & Doppler | 4D ultrasound for pregnancy scans, plus Doppler studies of blood flow in the heart, limbs and abdomen. | Unit-1 |
| Computerised Pathology | Blood, urine and other laboratory tests, processed and reported by computer. | both |
| Ultrasonography | Abdominal, pelvic and obstetric ultrasound. | Seba |
| ECG & Echocardiography | Heart rhythm tracing and ultrasound of the heart, done on site. | Seba |
| TMT & Holter Monitoring | Treadmill stress test, and 24-hour ECG recording for palpitations and blackouts. | Seba |
| EEG & Polysomnography | Brain-wave recording for seizures, and an overnight sleep study for snoring and sleep apnoea. | Seba |
| PFT | Pulmonary function test, which measures lung capacity for asthma and COPD. | Seba |
| Colonoscopy & ERCP | Endoscopic examination of the large bowel, and ERCP for bile-duct and pancreatic stones. | Seba |
| Laparoscopic Surgery | Keyhole surgery for gallbladder, hernia, appendix and gynaecological operations. | Unit-1 |

Drop these unless the hospital confirms them: Intensive Care, Modular OTs,
Blood Bank Link, 24-Hour Pharmacy, Ambulance Fleet, Hospital Kitchen.

**`lab_tests.json`:** the 9 test packages have prices that are not in the
source. Get the hospital's rate card, or set them to hidden.

---

## 5. Counters (`counters.json`)

| Counter | Current | New |
| --- | --- | --- |
| Doctors & consultants (global) | 36 | **48** |
| Specialities | — | **19** (new, global) |
| Beds 204, Staff 240, Years 32, Patients/yr 96,000, ICU beds 34, Ambulances 6, Rating 4.8 | | **hide until the hospital supplies figures.** None of them are in the source |
| All `scope = department` counters | | hide (see §3) |

---

## 6. New content: department pages

Each block maps onto the department columns. Banner and intro images reuse
the current Unsplash pattern until the hospital provides photos.

### Dermatology — `dermatology` · icon `fa-hand-dots`
- **title:** Skin & **Venereal Diseases**
- **lead:** Consultations for skin, hair and nail problems, and confidential care for sexually transmitted infections. Three dermatologists hold clinics at Seba Polyclinic through the week.
- **chips:** Clinics six days a week · Confidential STI care · Hair & nail problems
- **intro_title:** Most skin problems need a diagnosis, **not another cream**
- **intro_body:** "Rashes, itching, acne and pigment changes are easy to treat wrongly with an over-the-counter tube. A dermatologist looks first, tests where needed, and treats the cause." / "Venereal diseases are seen in the same clinic, privately, without judgement."
- **checks:** Acne and scarring · Eczema and psoriasis · Fungal infections · Hair fall and dandruff · Pigmentation and vitiligo · STI testing and treatment
- **conditions:** Acne · Eczema · Psoriasis · Ringworm · Urticaria · Vitiligo · Hair loss · Warts · STIs
- **menu_note:** 3 Doctors Available

### Oncology — `oncology` · icon `fa-ribbon`
- **title:** Cancer **Care**
- **lead:** Specialist cancer consultations, planning for chemotherapy, and guidance on radiation treatment, with surgical oncology at Unit-1.
- **chips:** Medical oncology · Chemotherapy · Cancer surgery
- **intro_title:** A cancer plan starts with **the right diagnosis**
- **intro_body:** "Every plan begins with confirming the type and stage of the cancer, using biopsy, pathology and imaging. The oncologist then explains the options in plain language: surgery, chemotherapy, radiation, or a combination." / "Where radiation is needed, the team advises on it and arranges referral."
- **checks:** Diagnosis and staging · Chemotherapy planning · Radiation advice and referral · Cancer surgery · Follow-up and surveillance
- **badge:** fa-circle-info · "Radiation therapy" · "Confirm with the hospital whether radiation is given on site before publishing."
- **menu_note:** 3 Doctors Available

### Endocrinology & Diabetes — `endocrinology` · icon `fa-droplet`
- **title:** Diabetes, Thyroid **& Hormones**
- **lead:** Sugar, thyroid and hormone disorders, managed by a visiting endocrinologist and consultant physicians who see diabetes every day.
- **chips:** Diabetes clinic · Thyroid disorders · Hormone specialist monthly
- **intro_title:** Sugar control is **a long game**
- **intro_body:** "Diabetes and thyroid disease rarely need dramatic treatment. They need steady numbers, regular reviews and early checks for complications." / "Tests are done at Seba Polyclinic's computerised pathology lab, so results are ready for your consultation."
- **checks:** Type 1 and Type 2 diabetes · Insulin initiation · Thyroid disorders · PCOS and hormone imbalance · Obesity and metabolic risk
- **conditions:** Diabetes · Hypothyroidism · Hyperthyroidism · Goitre · PCOS · Obesity
- **menu_note:** 3 Doctors Available

### Chest Medicine — `pulmonology` · icon `fa-lungs`
- **title:** Chest **Medicine**
- **lead:** Asthma, COPD, chest infections and sleep-related breathing problems, with PFT and overnight sleep studies on site at Seba Polyclinic.
- **chips:** PFT on site · Sleep study · Critical-care physicians
- **checks:** Asthma and COPD · Chest infections and TB work-up · Persistent cough · Snoring and sleep apnoea · Breathlessness evaluation
- **menu_note:** 3 Doctors Available

### Paediatrics — `paediatrics` · icon `fa-baby`
- **title:** Child & **Newborn Care**
- **lead:** Care for newborns and children, from the first check-up to childhood illness, with a paediatric surgeon at Unit-1.
- **chips:** Newborn care · Child specialist clinic · Paediatric surgery
- **checks:** Newborn check-ups · Fever and infections · Growth and nutrition · Vaccination advice · Paediatric and laparoscopic surgery
- **menu_note:** 3 Doctors Available

### Rheumatology — `rheumatology` · icon `fa-bone`
- **title:** Bone & **Joint Pain**
- **lead:** A monthly rheumatology clinic for arthritis and joint pain that has not settled with ordinary treatment.
- **checks:** Rheumatoid arthritis · Gout · Ankylosing spondylitis · Lupus and connective-tissue disease · Chronic joint pain
- **menu_note:** 1 Doctor · monthly

### Haematology — `haematology` · icon `fa-vial`
- **title:** Blood **Disorders**
- **lead:** Consultation for anaemia, bleeding and clotting problems, and abnormal blood counts.
- **checks:** Anaemia · Thalassaemia · Low platelets · Bleeding and clotting disorders · Abnormal blood counts
- **menu_note:** 1 Doctor Available

### Neuropsychiatry — `psychiatry` · icon `fa-brain`
- **title:** Mind & **Behaviour**
- **lead:** Clinics three days a week for anxiety, depression, sleep problems, memory concerns and behaviour changes that follow neurological illness.
- **checks:** Anxiety and depression · Sleep disorders · Memory and dementia · Seizure-related behaviour · Addiction
- **menu_note:** 1 Doctor Available

---

## 7. Order of work

1. Get the decisions in §0 answered, plus the spelling checks in §2.
2. Update `settings.json` (§1).
3. Merge `doctors.draft.json`: strip the `_` keys, add bio sentences for the
   monthly and no-time schedules, and set the 34 unmatched doctors to hidden.
4. Add the 8 new departments to `departments.json` and hide the 5 with no
   doctors. Replace `department_doctors.json` with the draft.
5. Update facilities, counters and lab tests (§4–5).
6. Add the schedule notice to the doctor templates. Check that
   `app/page/site/doctors.php` actually renders `schedule`; nothing on the
   public side reads it yet.
7. Run `php vayu seed` locally. Click through `/doctors`, each department
   page, the contact page and the header and footer numbers.
8. Update the contact-page description in `seo_meta.json`, which still names GT Road, Nabapally.
