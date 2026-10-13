<?php

/*
| Default content for the Invisible Character tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
| Keys also defined in _shared.php (hero points, widget frame, structured data) replace the image-related text there.
*/

return [
    // Hero.
    'h1' => 'Invisible Character (ㅤ) – Copy & Paste Blank Text',
    'intro' => ['type' => 'textarea', 'value' => 'Copy and paste an invisible character for blank names, empty messages and bios. One click copies blank text that apps keep, even where a normal space is removed.'],

    // Summary box.
    'summary' => ['type' => 'textarea', 'value' => 'Click "Copy large" to copy the Hangul Filler (U+3164), a blank character that most apps treat as a letter, so it works where a normal space is removed. Paste it into a name, message or bio. If an app rejects it, try another character from the list, such as the Braille Pattern Blank (U+2800) or Zero Width Space (U+200B).'],

    // Image beside the summary: upload it as the Page Image in the admin. Alt text and an optional caption go here.
    'figure_alt' => ['type' => 'textarea', 'value' => ''],
    'figure_caption' => ['type' => 'textarea', 'value' => ''],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Copy blank and zero-width characters, and find hidden ones in text.'],

    // Highlights section. Icons are names from resources/views/components/ui/icon.blade.php.
    'hero_point_3' => '65 characters',
    'hero_point_3_icon' => 'layers',
    'hero_point_3_text' => ['type' => 'textarea', 'value' => 'Blank and zero-width Unicode characters, each with its code point and HTML entity.'],
    'hero_point_4' => 'Hidden character checker',
    'hero_point_4_icon' => 'search',
    'hero_point_4_text' => ['type' => 'textarea', 'value' => 'Paste text to find invisible characters and remove them.'],
    'hero_point_1_text' => ['type' => 'textarea', 'value' => 'Copy as many invisible characters as you like, with no fees or limits.'],

    // FAQ footer link and structured data.
    'faq_more_html' => ['type' => 'html', 'value' => ''],
    'schema_category' => 'UtilitiesApplication',
    'schema_subcategory' => 'Text utility',

    // Widget: frame and privacy note.
    'widget_aria_label' => 'Invisible character tool',
    'widget_noscript' => ['type' => 'textarea', 'value' => 'The copy buttons need JavaScript. Please enable JavaScript in your browser to copy invisible characters.'],
    'widget_privacy_note' => ['type' => 'textarea', 'value' => 'Everything runs in your browser. Text you paste into the checker is not uploaded or stored.'],

    // Widget: method 1, copy buttons.
    'invisible_method_1_heading' => 'Copy Invisible Character in One Click',
    'invisible_method_1_text' => ['type' => 'textarea', 'value' => 'Click a button below to copy an invisible character to your clipboard.'],
    'invisible_copy_small' => 'Copy small',
    'invisible_copy_medium' => 'Copy medium',
    'invisible_copy_large' => 'Copy large',

    // Widget: method 2, generator.
    'invisible_method_2_heading' => 'Blank Text Generator',
    'invisible_method_2_text' => ['type' => 'textarea', 'value' => 'Generate as many empty characters as you need: enter the number of blank spaces, click "Copy" and paste them where you want.'],
    'invisible_preview_label' => 'Preview of the generated blank text, highlighted so you can see its width',
    'invisible_count_label' => 'Number of characters',
    'invisible_decrease_label' => 'One fewer character',
    'invisible_increase_label' => 'One more character',
    'invisible_generate_button' => 'Copy',

    // Widget: test area.
    'invisible_test_heading' => 'Test Your Blank Text',
    'invisible_test_text' => ['type' => 'textarea', 'value' => 'Paste the invisible character below to test it. If the light grey text disappears, your blank character is working.'],
    'invisible_test_placeholder' => 'Paste the invisible character here to test it…',
    'invisible_paste_button' => 'Paste',
    'invisible_test_copy_label' => 'Copy text',
    'invisible_test_clear_label' => 'Clear text',

    // Widget: character list.
    'invisible_list_heading' => 'Invisible Unicode Characters List',
    'invisible_list_description' => 'Every code point and HTML entity below is checked against the Unicode standard. Some apps strip certain characters, so if one does not work, try another.',
    'invisible_width_blank' => 'Blank space',
    'invisible_width_zero' => 'Zero width',
    'invisible_copy_short' => 'Copy',

    // Widget: hidden character checker.
    'invisible_checker_heading' => 'Find and Remove Hidden Characters',
    'invisible_checker_text' => ['type' => 'textarea', 'value' => 'Paste any text to find hidden characters in it, then remove them.'],
    'invisible_checker_placeholder' => 'Paste text here…',
    'invisible_remove_button' => 'Remove invisible characters',
    'invisible_copy_text_button' => 'Copy text',

    // Widget: messages shown by JavaScript. :tokens are filled in at runtime.
    'invisible_msg_copied' => 'Copied',
    'invisible_msg_copied_count' => ':count invisible characters copied',
    'invisible_msg_copy_failed' => 'Copying failed. Select the text and press Ctrl+C or Cmd+C.',
    'invisible_msg_count_invalid' => 'Enter a number between 1 and :max.',
    'invisible_msg_none_found' => 'No invisible characters found.',
    'invisible_msg_found' => 'Found :count invisible characters:',
    'invisible_msg_removed' => 'Removed :count invisible characters.',
    'invisible_msg_characters' => 'Characters: :count',
    'invisible_msg_cleared' => 'Text cleared.',

    // Structured data feature list.
    'feature_1' => 'One-click copy of the Hangul Filler (U+3164) invisible character',
    'feature_2' => '65 blank and zero-width Unicode characters to copy, with code points and HTML entities',
    'feature_3' => 'Generator for blank text of up to 10,000 characters',
    'feature_4' => 'Checker that finds and removes invisible characters in text',
    'feature_5' => 'Runs in your browser with no account or sign-up',

    // Introduction section.
    'why_heading' => 'What is an invisible character?',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>An invisible character is a Unicode character that shows as blank space, or takes up no space at all, but still counts as a real character. Apps that trim or reject normal spaces usually keep it, so you can use it for blank names, empty messages and hidden spacing.</p>
<p>A normal space (<code>U+0020</code>) is often removed from the start and end of text, and a name made only of spaces is treated as empty. Invisible characters such as the Hangul Filler, the Braille Pattern Blank and the Zero Width Space are different code points, so most apps see them as text, even though nothing appears on screen.</p>
<p>People use invisible characters to leave a name or nickname blank in games and chat apps, to send an empty message, to add line breaks or spacing in social media bios, and to keep two words from being split at the end of a line.</p>
<p>The default character on this page is the <strong>Hangul Filler</strong> (<code>U+3164</code>). It was designed as a placeholder in Korean text, renders as blank space in most fonts, and is accepted by many apps that reject plain spaces.</p>
HTML],

    // Images: pick the Image field in the admin and upload. *_alt is the alt text, an optional *_caption shows below it.
    'why_image' => ['type' => 'image', 'value' => ''],
    'why_image_alt' => '',

    // How-to steps.
    'how_to_heading' => 'How to use an invisible character',
    'how_to_step_1_title' => 'Copy the character',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Click Copy small, medium or large, or set a number and copy that many.'],
    'how_to_step_2_title' => 'Paste it',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'Paste it with Ctrl+V or Cmd+V, or long-press and choose Paste on a phone.'],
    'how_to_step_3_title' => 'Test it',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Paste it in the test box. If the grey text disappears, it works. If not, try another character.'],

    // Extra content sections, shown after the how-to steps. Add section_3_heading and section_3_body to add another.
    'section_1_heading' => 'Blank space copy and paste',
    'section_1_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>Blank text is text made of invisible characters instead of letters. Copy it from the buttons above, then paste it anywhere you would type: a name field, a chat box, a bio or a document. It looks empty, but the app sees characters, so the field is accepted.</p>
<p>Use <strong>Copy small</strong>, <strong>Copy medium</strong> or <strong>Copy large</strong> for one character of a different width, or the blank text generator to copy up to 10,000 empty characters at once. To check the result, paste it in the test box: if the grey placeholder text disappears, the blank space is there.</p>
HTML],
    'section_1_image' => ['type' => 'image', 'value' => ''],
    'section_1_image_alt' => '',
    'section_2_heading' => 'Where to use invisible characters',
    'section_2_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>Apps change their rules over time, so a character that works today may be blocked later. If one is removed, try another from the list above.</p>
<h3>WhatsApp</h3>
<p>Paste the Hangul Filler (ㅤ) into the message box to send a blank message, or into your About or name field to make it look empty. WhatsApp does not send a message that is only spaces, but it sends one made of invisible characters.</p>
<h3>Instagram</h3>
<p>Use blank characters to add empty lines between paragraphs in your bio or captions, which Instagram otherwise collapses, or to center short lines with spacing.</p>
<h3>Discord</h3>
<p>Many users set a blank nickname on a server with the Hangul Filler or Braille Pattern Blank. Some servers block blank nicknames with moderation bots, and Discord may change what it allows.</p>
<h3>TikTok and YouTube</h3>
<p>Invisible characters let you add spacing in bios and descriptions, and line breaks that the editor would otherwise remove. Blank comments are often filtered as spam.</p>
<h3>Free Fire, PUBG Mobile and other games</h3>
<p>Players use the Hangul Filler (ㅤ) for blank or spaced-out nicknames in games such as Free Fire, PUBG Mobile, Among Us and Steam profiles. Each game filters names differently: if your name is rejected, try the Halfwidth Hangul Filler (U+FFA0) or Braille Pattern Blank (U+2800), and check the game's naming rules.</p>
<h3>Fortnite and Roblox</h3>
<p>Epic Games display names and Roblox usernames only allow a limited set of characters, so blank names are usually rejected there. Roblox usernames accept only letters, numbers and underscores.</p>
<h3>Documents, code and forms</h3>
<p>A no-break space keeps two words on the same line, a zero width space marks where a long word may break, and a word joiner prevents a break. Invisible characters are also used to test how websites and apps handle unusual input.</p>
HTML],
    'section_2_image' => ['type' => 'image', 'value' => ''],
    'section_2_image_alt' => '',

    // Detailed guidance section.
    'details_heading' => 'Blank characters and zero-width characters',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Blank characters</h3>
<p>Characters such as the Hangul Filler, Braille Pattern Blank and the Unicode space characters take up visible width, like a space. They are the best choice for blank names and empty messages, because the field does not look empty to the app.</p>

<h3>Zero-width characters</h3>
<p>Characters such as the Zero Width Space, Zero Width Joiner and Word Joiner take up no space at all. They control how text is joined or broken: a zero-width space allows a line break inside a long word, while a word joiner prevents one. Some apps remove them, so they are less reliable for blank names.</p>

<h3>Why an app might reject it</h3>
<p>Some games and platforms filter invisible characters to prevent empty or impersonating usernames. If a character is removed or shown as a box, try another from the list. Fonts that do not include a character may also show it as a box or question mark.</p>

<h3>Finding hidden characters in text</h3>
<p>Invisible characters can also cause problems: a zero-width space copied from a web page can break a password, a search or a line of code. Paste the text into the checker above to see which invisible characters it contains and remove them.</p>
HTML],
    'details_image' => ['type' => 'image', 'value' => ''],
    'details_image_alt' => '',

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this invisible character tool?',
    'benefit_1_icon' => 'clipboard',
    'benefit_1_title' => 'One-click copy',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Copy the character straight to your clipboard without selecting anything.'],
    'benefit_2_icon' => 'layers',
    'benefit_2_title' => 'Many characters',
    'benefit_2_text' => ['type' => 'textarea', 'value' => '65 verified characters. If one is blocked, another from the list usually works.'],
    'benefit_3_icon' => 'search',
    'benefit_3_title' => 'Find hidden text',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Spot and remove invisible characters that break passwords or code.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Private',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Everything runs in your browser. Nothing you paste is uploaded.'],

    // FAQs.
    'faq_1_question' => 'How do I type an invisible character?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Most keyboards cannot type one directly. The easiest way is to copy it from this page and paste it. On Windows you can also type some characters with Alt codes, such as Alt+255 for a no-break space, but copying works on every device.</p>'],
    'faq_2_question' => 'Which invisible character works best?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>The Hangul Filler (U+3164) works in the most apps, which is why it is the default. If it is blocked, try the Braille Pattern Blank (U+2800), the Halfwidth Hangul Filler (U+FFA0) or the Zero Width Space (U+200B).</p>'],
    'faq_3_question' => 'Can I use an invisible character as a blank name?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>Often, yes. Many games and chat apps accept a name made only of invisible characters. Some platforms block them, so check the platform\'s rules and try another character if the first one is rejected.</p>'],
    'faq_4_question' => 'How do I send an empty message?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Copy an invisible character, paste it into the message box and send it. Apps that do not allow empty messages see a character, so the message is sent, but it appears blank.</p>'],
    'faq_5_question' => 'What is the difference between an invisible character and a space?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>Apps often trim normal spaces from the start and end of text, or treat text made only of spaces as empty. Invisible characters are different Unicode characters, so they are usually kept.</p>'],
    'faq_6_question' => 'How can I remove invisible characters from text?',
    'faq_6_answer' => ['type' => 'html', 'value' => '<p>Paste the text into the checker on this page. It lists every invisible character it finds, and the remove button deletes them so you can copy clean text.</p>'],
    'faq_7_question' => 'Can I send an empty message on WhatsApp?',
    'faq_7_answer' => ['type' => 'html', 'value' => '<p>Yes. Copy the Hangul Filler (ㅤ) with Copy large, paste it into the WhatsApp message box and send it. The message arrives as a blank bubble. The same works for your WhatsApp name and About text.</p>'],
    'faq_8_question' => 'How do I type an invisible character on iPhone or Android?',
    'faq_8_answer' => ['type' => 'html', 'value' => '<p>Phone keyboards cannot type one directly. Open this page, tap Copy large, then long-press the text field in your app and tap Paste. To reuse it later, save it as a text replacement shortcut in your keyboard settings.</p>'],
    'faq_9_question' => 'What is the ㅤ character called?',
    'faq_9_answer' => ['type' => 'html', 'value' => '<p>It is the Hangul Filler, code point <code>U+3164</code>, HTML entity <code>&amp;#x3164;</code>. It comes from the Korean alphabet, where it fills an empty position in a syllable, and most fonts draw it as blank space.</p>'],
    'faq_10_question' => 'Why does the invisible character show as a box?',
    'faq_10_answer' => ['type' => 'html', 'value' => '<p>The font on that device does not include the character, so it shows a box or question mark instead. Try a different character from the list, such as the Braille Pattern Blank (U+2800), which most phones support.</p>'],
    'faq_11_question' => 'Can I hide my username with blank text?',
    'faq_11_answer' => ['type' => 'html', 'value' => '<p>On many apps you can set a display name made of invisible characters, so it looks blank. Your account still has a unique ID or handle, so you are not anonymous, and some platforms do not allow blank names at all.</p>'],
    'faq_12_question' => 'Is this invisible character tool free?',
    'faq_12_answer' => ['type' => 'html', 'value' => '<p>Yes. It is free with no sign-up and no limits, and it runs in your browser, so nothing you paste is uploaded.</p>'],
];
