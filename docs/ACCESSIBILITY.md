# Accessibility

Every SVG, including KPIs, is exposed as one image with a required `<title>` and `<desc>`. The description includes the series name and each label/value pair so the important data is not available only through shape or color. Bars use a single `currentColor`; meaning does not depend on a tenant-specific color distinction.

All SVG text uses `fill="currentColor"`, like the bars, so text and shapes inherit the host page's text color. The consumer owns the resulting contrast; the audit measured 16.3:1 (dark theme) and 17.4:1 (light theme) in Chrome with ordinary page colors.

Titles, descriptions, labels and KPI texts must contain at least one visible character; strings made only of spaces, format controls or combining marks are rejected so the accessible name is never empty.

The bar renderer draws labels and numbers in clipped columns outside the plot. Labels are shortened with an ellipsis from an estimated rendered width (per grapheme: emoji 1.3 em; wide East Asian characters and W, M, @, %, Œ, Æ 1 em; other capitals 0.8 em; others 0.62 em). Because the estimate cannot know the actual font, an unusually wide label can be cut at the column edge without an ellipsis; it never overlaps a bar. Visible numbers longer than 10 characters are shown with four significant digits and an exponent. KPI values are never truncated: the font shrinks to 18 px and is then compressed horizontally, which can reduce legibility for values near the 80-byte limit. The complete label/value pairs and texts always remain in `<title>`/`<desc>`.

A consuming application should also provide an adjacent table or text summary when users need to compare, copy or inspect individual values.

Evidence boundary: automated tests check markup, escaping, names and geometry, and the P2 audit measured contrast and layout in Chrome. No announcement was tested with NVDA, JAWS, VoiceOver or TalkBack, and no WCAG conformance is claimed.
