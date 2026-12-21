<?php
/**
 * Writes `fits` into each section's manifest.json: where Agent 7 may use the section when it builds a site from a
 * brief (Site7 Engine docs/28 §8 phase 6). Plain PHP, run from the repo root:
 *
 *   php tools/fits.php            (writes)
 *   php tools/fits.php --list     (prints the table only)
 *
 * fits:
 *   block   the brief's block (the intake's entry type handle) the section stands for
 *   look    the block's look it is (the intake's look key), or null: no look of its own
 *   items   'list': the brief's items fill a repeatable list (as many as the brief has); 'none': the section shows a
 *           section's entries or has no items (the brief's items are not used)
 *   images  pictures the brief must have for it
 *   pick    whether Agent 7 may choose it by itself (false: a video, a demo platform, the banner fields, content
 *           too particular to fill from a brief; it stays in the library for people)
 *   note    why it isn't picked, for the table
 */

$table = [
    // handle => [block, look, items, images, pick, note]
    '00-heading-content' => ['headingContent', null, 'none', 0, true],
    '01-heading-content' => ['headingContent', null, 'none', 0, true],
    '02-heading-content' => ['headingContent', null, 'none', 0, true],
    '03-buttons' => ['buttons', null, 'none', 0, false, 'five demo buttons; the brief has one'],
    '04-hero-banner-item' => ['heroBannerItem', 'dark', 'none', 1, false, 'a banner goes in the banner field'],
    '05-page-banner' => ['pageBanner', null, 'none', 1, false, 'a banner goes in the banner field'],
    '06-cta-banner' => ['ctaBanner', 'left-light', 'none', 0, true],
    '07-cta-banner' => ['ctaBanner', 'dark', 'none', 0, true],
    '08-services' => ['services', 'grid-3', 'none', 0, true],
    '09-services' => ['services', 'grid-4', 'none', 0, true],
    '10-services' => ['services', 'list', 'none', 0, true],
    '11-services' => ['services', 'slider', 'none', 0, true],
    '12-services' => ['services', null, 'none', 0, false, 'hand-made demo cards'],
    '13-our-process' => ['ourProcess', null, 'list', 0, true],
    '14-our-process' => ['ourProcess', null, 'list', 0, true],
    '15-our-process' => ['ourProcess', null, 'list', 0, true],
    '16-our-process' => ['ourProcess', null, 'list', 0, true],
    '17-image-video-with-text' => ['imageWithText', 'image-left', 'none', 1, true],
    '18-image-video-with-text' => ['imageWithText', 'image-right', 'none', 1, true],
    '19-image-video-with-text' => ['imageWithText', null, 'none', 0, false, 'needs a video'],
    '20-image-video-with-text' => ['imageWithText', 'image-left', 'none', 1, true],
    '21-image-video-with-text' => ['imageWithText', null, 'none', 0, false, 'needs a video'],
    '22-image-video-with-text' => ['imageWithText', null, 'none', 0, false, 'needs a video'],
    '23-single-image' => ['image', null, 'none', 1, true],
    '24-multi-image' => ['images', null, 'none', 2, true],
    '25-image-gallery' => ['imageGallery', 'grid', 'none', 0, false, 'shows the Gallery section, not the brief\'s pictures'],
    '26-image-gallery' => ['imageGallery', 'slider', 'none', 3, true],
    '27-image-gallery' => ['imageGallery', 'thumbs', 'none', 3, true],
    '28-single-video' => ['video', null, 'none', 0, false, 'needs a video'],
    '29-single-video' => ['video', null, 'none', 0, false, 'needs a video'],
    '30-accordion' => ['accordion', 'simple', 'list', 0, true],
    '31-accordion' => ['accordion', 'bordered', 'list', 0, true],
    '32-accordion' => ['accordion', 'cards', 'list', 0, true],
    '33-accordion' => ['accordion', null, 'list', 0, true],
    '34-accordion' => ['accordion', null, 'list', 0, false, 'each item needs its own picture'],
    '35-accordion' => ['accordion', 'with-image', 'list', 1, true],
    '36-testimonials' => ['testimonials', null, 'none', 0, true],
    '37-testimonials' => ['testimonials', null, 'none', 0, true],
    '38-reviews' => ['reviews', null, 'none', 0, true],
    '39-reviews' => ['reviews', null, 'none', 0, false, 'Google only'],
    '40-reviews' => ['reviews', null, 'none', 0, false, 'Trustpilot only'],
    '41-reviews' => ['reviews', null, 'none', 0, false, 'Facebook only'],
    '42-reviews' => ['reviews', null, 'none', 0, false, 'the ratings only'],
    '43-teams' => ['teams', null, 'none', 0, true],
    '44-teams' => ['teams', null, 'none', 0, true],
    '45-client-logos' => ['clientLogos', null, 'none', 3, true],
    '46-client-logos' => ['clientLogos', null, 'none', 3, true],
    '47-client-logos' => ['clientLogos', null, 'none', 3, true],
    '48-awards' => ['awards', null, 'list', 0, true],
    '49-awards' => ['awards', null, 'list', 0, true],
    '50-awards' => ['awards', null, 'list', 0, true],
    '51-portfolios' => ['portfolios', null, 'none', 0, true],
    '52-portfolios' => ['portfolios', null, 'none', 0, true],
    '53-case-studies' => ['casestudies', null, 'none', 0, true],
    '54-case-studies' => ['casestudies', null, 'none', 0, true],
    '55-case-studies' => ['casestudies', null, 'none', 0, true],
    '56-case-studies' => ['casestudies', null, 'none', 0, true],
    '57-blogs' => ['blogs', null, 'none', 0, true],
    '58-blogs' => ['blogs', null, 'none', 0, true],
    '59-blogs' => ['blogs', null, 'none', 0, true],
    '60-products' => ['products', 'grid-3', 'none', 0, true],
    '61-products' => ['products', 'slider', 'none', 0, true],
    '62-pricing-and-compare' => ['pricingCompare', null, 'none', 0, false, 'demo plans and prices'],
    '63-pricing-and-compare' => ['pricingCompare', null, 'none', 0, false, 'demo plans and prices'],
    '64-pricing-and-compare' => ['pricingCompare', null, 'none', 0, false, 'demo plans and prices'],
    '65-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked blog posts, not the brief\'s cards'],
    '66-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked blog posts, not the brief\'s cards'],
    '67-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked blog posts, not the brief\'s cards'],
    '68-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked blog posts, not the brief\'s cards'],
    '69-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked blog posts, not the brief\'s cards'],
    '70-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked blog posts, not the brief\'s cards'],
    '71-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked services, not the brief\'s cards'],
    '72-universal-card' => ['universalCard', null, 'none', 0, false, 'lists case studies, not the brief\'s cards'],
    '73-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked blog posts, not the brief\'s cards'],
    '74-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked blog posts, not the brief\'s cards'],
    '75-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked blog posts, not the brief\'s cards'],
    '76-universal-card' => ['universalCard', null, 'none', 0, false, 'lists picked blog posts, not the brief\'s cards'],
    '77-before-after-slider' => ['beforeAfterSlider', null, 'none', 2, true],
    '78-before-after-slider' => ['beforeAfterSlider', null, 'none', 4, true],
    '79-before-after-slider' => ['beforeAfterSlider', null, 'none', 2, true],
    '80-contact' => ['contact', 'layout-1', 'none', 0, true],
    '81-contact' => ['contact', 'layout-2', 'none', 0, true],
    '82-form' => ['form', null, 'none', 0, true],
    '83-newsletter' => ['newsletter', null, 'none', 0, true],
    '84-newsletter' => ['newsletter', null, 'none', 0, true],
    '85-map' => ['map', null, 'none', 0, false, 'the demo address\'s map'],
];

$root = dirname(__DIR__) . '/sections';
$list = in_array('--list', $argv, true);
$missing = [];
foreach (glob($root . '/*/manifest.json') as $file) {
    $handle = basename(dirname($file));
    if (!isset($table[$handle])) {
        $missing[] = $handle;
        continue;
    }
    [$block, $look, $items, $images, $pick] = $table[$handle];
    $note = $table[$handle][5] ?? null;
    $fits = array_filter(['block' => $block, 'look' => $look, 'items' => $items, 'images' => $images, 'pick' => $pick, 'note' => $note],
        fn ($v) => $v !== null);
    printf("%-26s %-18s %-11s %-5s %d  %s%s\n", $handle, $block, $look ?? '-', $items, $images, $pick ? 'yes' : 'no ', $note ? "  ({$note})" : '');
    if ($list) {
        continue;
    }
    $manifest = json_decode(file_get_contents($file), true);
    $manifest['fits'] = $fits;
    file_put_contents($file, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n");
}
if ($missing) {
    echo 'Not in the table (no fits): ' . implode(', ', $missing) . "\n";
}
