# Accessibility

Every SVG, including KPIs, is exposed as one image with a required `<title>` and `<desc>`. The description includes the series name and each label/value pair so the important data is not available only through shape or color. Bars use a single `currentColor`; meaning does not depend on a tenant-specific color distinction.

The bar renderer shortens long visible labels and very long visual number strings while retaining the complete label/value pairs in SVG metadata. A consuming application should also provide an adjacent table or text summary when users need to compare, copy or inspect individual values. P1 tests check markup and escaped text, not announcements by NVDA, JAWS, VoiceOver or TalkBack.
