# Village Marathon --- Website UI Design Specification

## 1. Project Overview

**Project:** Village Marathon\
**Website type:** Marathon / community running event website\
**Primary language:** বাংলা (Bangla)\
**Design direction:** Minimal, modern, welcoming, energetic, and
community-focused\
**Primary goal:** Introduce the marathon, communicate event details, and
encourage visitors to register.

The website should feel inspiring and trustworthy without looking overly
decorative or crowded. The design should celebrate running, community
participation, health, and a greener Bangladesh.

------------------------------------------------------------------------

## 2. Visual Direction

### Design principles

-   Keep the layout clean, spacious, and easy to scan.
-   Use a strong hero section with a real marathon/running photograph.
-   Use green as the primary brand color, supported by white and very
    light green.
-   Use rounded corners selectively for cards, images, and buttons.
-   Keep typography bold and clear, especially for Bengali headings.
-   Use subtle curves and organic shapes to suggest movement and outdoor
    activity.
-   Avoid excessive gradients, shadows, animations, and decorative
    elements.
-   Prioritize mobile usability and clear registration calls to action.

### Color palette

  Purpose           Color               Suggested value
  ----------------- ------------------- -----------------
  Primary green     Deep forest green   `#075B35`
  Action green      Fresh green         `#078A45`
  Light green       Pale green          `#EAF6EC`
  Accent green      Leaf green          `#79C84A`
  Main background   White               `#FFFFFF`
  Soft background   Off-white           `#F8FBF8`
  Main text         Charcoal            `#202820`
  Muted text        Grey-green          `#66736A`
  Borders           Soft grey           `#E4ECE5`

Use deep green for important headings and footer areas. Use fresh green
for primary buttons and active navigation states. Keep most page
backgrounds white or off-white.

------------------------------------------------------------------------

## 3. Typography

Use a Bengali-friendly font with strong readability.

**Suggested font pairing:** - Bengali: `Hind Siliguri` or
`Noto Sans Bengali` - English / numerals: `Inter` or `Poppins`

### Type scale

  Element             Desktop guidance   Mobile guidance
  ----------------- ------------------ -----------------
  Hero heading                56--68px          36--44px
  Section heading             34--42px          28--32px
  Card heading                20--24px          18--20px
  Body text                   16--18px          15--16px
  Small/meta text             13--14px          12--13px
  Button text                 15--16px          14--15px

Use bold weights for headings and medium/regular weights for body copy.
Avoid long paragraphs.

------------------------------------------------------------------------

## 4. Homepage Structure

### 4.1 Header / Navigation

**Layout** - White background. - Village Marathon logo on the left. -
Main navigation centered or aligned to the right. - Prominent green
registration button at the far right. - Sticky header on scroll, with a
subtle divider or shadow.

**Navigation labels** - হোম - আমাদের সম্পর্কে - রেসের তথ্য - নিবন্ধন -
গ্যালারি - যোগাযোগ

**Primary button:** `এখনই নিবন্ধন করুন`

**Behavior** - Logo links to the homepage. - Navigation links scroll to
their sections or open the relevant pages. - Registration button opens
the registration page/form. - On mobile, collapse navigation into a menu
button. - Keep the registration action easy to find on mobile.

### 4.2 Hero Section

**Purpose:** Immediately communicate the event and motivate visitors to
participate.

**Suggested content** - Eyebrow: `দৌড়াই, এগিয়ে যাই —` - Main heading:
`ভিলেজ ম্যারাথন ২০২৬` - Supporting line:
`সুস্থ সমাজ, সক্রিয় মানুষ, সুন্দর বাংলাদেশ` - Event date: `২১ ডিসেম্বর, ২০২৬`
*(পরিকল্পিত তারিখ; প্রকাশের আগে নিশ্চিত করতে হবে)* - Location:
`যশোর, বাংলাদেশ` *(প্রকৃত ভেন্যু নিশ্চিত করে আপডেট করতে হবে)* - Primary CTA:
`এখনই নিবন্ধন করুন` - Optional secondary CTA: `রেসের তথ্য জানুন`

**Visual** - Use a high-quality photograph of a diverse group of runners
on a tree-lined road. - Keep the text readable with a white/soft
gradient overlay on the text side. - Use a curved green divider or
organic shape at the bottom, but keep it subtle. - The primary
runner/photo subject should not obstruct the heading or CTA.

**Responsive behavior** - Desktop: two-column composition or text over
the left side of a wide image. - Mobile: text first, image below or as a
carefully cropped background. - Keep date, location, and CTA visible
without excessive scrolling.

### 4.3 About Section

**Section label:** `আমাদের সম্পর্কে`

**Heading:** `ভিলেজ ম্যারাথন কী?`

**Suggested copy:**

ভিলেজ ম্যারাথন একটি জনসচেতনতামূলক দৌড় প্রতিযোগিতা, যার লক্ষ্য সুস্থ জীবনযাপন,
শারীরিক সক্রিয়তা এবং সামাজিক সম্প্রীতিকে উৎসাহিত করা। আমরা চাই, দৌড়ের
মাধ্যমে মানুষ একসঙ্গে এগিয়ে আসুক---গড়ে উঠুক সুস্থ, সচেতন ও সুন্দর সমাজ।

**Layout** - One event photograph on the left. - Heading, short
description, and `আরও জানুন` link/button in the center/right. - Three
concise value statements with simple icons: 1. সুস্থ জীবনের জন্য দৌড়াই 2.
একসাথে গড়ি সুন্দর সমাজ 3. সবুজ বাংলাদেশ আমাদের লক্ষ্য

Avoid oversized text blocks. Keep the section balanced and compact.

### 4.4 Race Highlights / Features

**Section heading:** `রেসের বিশেষ আকর্ষণ`

Use four equal cards on desktop and a two-column or horizontal-scroll
layout on smaller screens.

**Suggested cards** 1. **বিভিন্ন ক্যাটাগরি**\
`৫ কিমি, ১০ কিমি ও ২১ কিমি` 2. **পুরস্কার ও সম্মাননা**\
`সেরা দৌড়বিদদের জন্য আকর্ষণীয় পুরস্কার` 3. **ফ্রি মেডিকেল সাপোর্ট**\
`দৌড়ের সময় প্রয়োজনীয় চিকিৎসা সহায়তা` 4. **পরিবেশবান্ধব আয়োজন**\
`সবুজ পরিবেশে দায়িত্বশীল আয়োজন`

Use simple, consistent icons. Do not use emoji as icons. Use an icon
library such as Font Awesome or Lucide.

**Important:** Categories, awards, and medical services must be
confirmed by the event organizer before publication.

### 4.5 Registration Call to Action

**Headline:** `এই দৌড়ে অংশ নিতে চান?`

**Supporting copy:** `এখনই নিবন্ধন করে নিজের নাম নিশ্চিত করুন!`

**Button:** `নিবন্ধন করুন`

**Visual direction** - Deep green horizontal banner. - Optional subtle
runner silhouettes or a low-contrast running photograph. - White text
and a clear contrasting button. - Keep the banner focused on one action.

### 4.6 Latest News / Updates

**Section heading:** `সাম্প্রতিক খবর`

Show three recent updates with: - Small thumbnail image - Short title -
Publication date - Link to read more

Example placeholder titles: - `ভিলেজ ম্যারাথন ২০২৬-এর নিবন্ধন শুরু` -
`রেসের রুট ও অন্যান্য তথ্য প্রকাশ` - `সবাইকে অংশগ্রহণের আহ্বান`

These are sample content only. Replace them with real announcements and
dates.

### 4.7 Social Media Section

**Heading:** `আমাদের সাথে থাকুন`

**Supporting copy:**
`সর্বশেষ আপডেট পেতে আমাদের সামাজিক যোগাযোগমাধ্যমে যুক্ত থাকুন।`

Show only the social platforms the organization actively uses. Each icon
must link to the correct official profile.

### 4.8 Footer

**Layout** - Deep green background. - White logo. - Short brand line:
`একসাথে দৌড়াই, সুস্থ সমাজ গড়ি` - Useful links: আমাদের সম্পর্কে, রেসের তথ্য,
গ্যালারি, যোগাযোগ - Official social links - Copyright line:
`© ২০২৬ ভিলেজ ম্যারাথন। সর্বস্বত্ব সংরক্ষিত।`

Do not add fake phone numbers, email addresses, or social URLs. Use
verified organization contact details.

------------------------------------------------------------------------

## 5. Components and UI Details

### Buttons

**Primary button** - Fresh green background. - White text. - Rounded
pill or 10--14px radius. - Clear hover and keyboard-focus states. -
Example: `এখনই নিবন্ধন করুন`

**Secondary button** - White or transparent background. - Green border
and green text. - Example: `আরও জানুন`

### Cards

-   White background.
-   16--22px corner radius.
-   Very subtle border or shadow.
-   Consistent padding and icon size.
-   Equal heights within a row where practical.

### Images

Use authentic event photographs whenever available: - Runners on a
village or tree-lined road. - Group start-line photographs. - Volunteers
and event activities. - Medal, bib, and race-day details.

Image guidance: - Use optimized WebP images. - Keep image aspect ratios
consistent within the same component. - Use meaningful alt text in
Bengali. - Avoid generic corporate stock photos where real event imagery
is available.

### Icons

Use one icon family throughout the site. Suggested icon subjects: -
Calendar - Map pin - Trophy - Medal - Medical kit / first aid - Leaf -
Users - Heart / health

Use green icons on pale-green circular backgrounds. Keep icon style and
stroke/weight consistent.

------------------------------------------------------------------------

## 6. Responsive Layout

### Desktop (1200px and above)

-   Centered content container, approximately 1120--1240px wide.
-   Full navigation visible.
-   Four feature cards in one row.
-   Two-column About and News sections.
-   Large hero image with text clearly separated.

### Tablet (768px--1199px)

-   Reduce hero heading size.
-   Allow navigation to wrap or switch to a compact menu.
-   Use two-column feature cards.
-   Reduce section spacing.

### Mobile (below 768px)

-   Compact header with logo and menu toggle.
-   Stack hero content vertically.
-   Use full-width primary CTA where appropriate.
-   Stack About content and images.
-   Use two-column feature cards only when cards remain readable;
    otherwise use one column.
-   Stack news and social sections.
-   Ensure buttons and navigation controls are comfortably tappable.
-   Prevent horizontal overflow.

------------------------------------------------------------------------

## 7. Interaction and Motion

Keep motion restrained and purposeful.

-   Smooth scrolling for in-page navigation.
-   Subtle hover transitions on buttons and cards.
-   Small fade/slide-in effects when sections enter the viewport.
-   Sticky header with a restrained scroll-state change.
-   Mobile menu opens and closes accessibly.
-   Registration buttons consistently lead to the registration flow.

Respect `prefers-reduced-motion` so visitors who request reduced motion
are not forced to see animations.

Do not use constant floating, bouncing, or parallax effects that
distract from the content.

------------------------------------------------------------------------

## 8. Accessibility and Usability

-   Use semantic HTML landmarks: `header`, `nav`, `main`, `section`, and
    `footer`.
-   Maintain readable contrast between text and backgrounds.
-   Provide visible keyboard focus styles.
-   Give informative images descriptive alt text; use empty alt text for
    decorative images.
-   Ensure all controls work with a keyboard.
-   Label form fields clearly in Bengali.
-   Show validation messages beside the relevant form fields.
-   Do not communicate important information through color alone.
-   Optimize images and avoid layout shifts.

------------------------------------------------------------------------

## 9. Suggested Homepage Content Order

1.  Header and navigation
2.  Hero / event introduction
3.  About Village Marathon
4.  Race highlights and categories
5.  Registration CTA
6.  Latest news and updates
7.  Social media
8.  Footer

------------------------------------------------------------------------

## 10. Content and Assets Required Before Launch

The following information must be confirmed by the organization:

-   Official logo in SVG or transparent PNG format.
-   Confirmed event year and date.
-   Confirmed venue and route.
-   Registration URL or form.
-   Confirmed race categories and distances.
-   Registration fee, if any.
-   Awards and participant benefits.
-   Medical and safety arrangements.
-   Official contact email and phone number.
-   Official social media URLs.
-   Real event photographs and news updates.

Do not publish sample dates, locations, services, awards, or contact
information as facts until verified.

------------------------------------------------------------------------

## 11. Final Design Goal

The finished website should feel like a modern community marathon brand:
energetic but calm, visually engaging but minimal, and easy for anyone
to use.

**The most important action is registration.** Every major section
should help visitors understand the event, trust the organizers, and
find the registration path without confusion.
