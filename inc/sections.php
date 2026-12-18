<?php
// Section registry: which sections each template has, their editable fields and default text.
// Field types: text, textarea, rich, image, list (with 'item' sub-fields).
// Any text may use {city} {state} {brand} {phone}; they are filled in when the page is shown.
function services_default(): array {
    return [
     ['AC repair', 'Not cooling, noisy or switching itself off? We look for the cause and explain your options before any work is planned.', 'tech-kneeling-outdoors'],
     ['AC installation and replacement', 'A new system planned around your home, with the choices explained in plain words before anything is booked.', 'residential-unit-wall'],
     ['Furnace repair', 'A furnace that will not start, keeps switching off or blows cold air. Gas work needs a properly licensed trade.', 'basement-furnace-system'],
     ['Furnace installation', 'A new furnace planned around your home, its gas supply and ducting, with permits explained up front.', 'fireplace-warm-glow'],
     ['Heat pump service', 'Heat pumps that cool in summer and heat in winter, serviced and repaired with the right tools.', 'residential-wall-units'],
     ['Tune up and maintenance', 'A careful check of your system ahead of the busy season, with a clear note of what we found.', 'tech-multimeter'],
     ['Thermostat installation', 'A new standard or smart thermostat fitted, set up and shown to you before we leave.', 'smart-thermostat-hand'],
     ['Duct cleaning and repair', 'Leaky, loose or dusty ducts looked at, cleaned or repaired so the air reaches the rooms it should.', 'inspecting-floor-vent'],
     ['Ductless mini split', 'Cool and heat a single room or an addition without running new ducts through the house.', 'wall-mounted-ac-indoor'],
     ['Indoor air quality', 'Filters, purifiers and ventilation options explained, so you can choose what suits the air in your home.', 'round-vent-top'],
     ['Refrigerant leak', 'Refrigerant work needs certified trades and is never a do it yourself job. Tell us what you noticed and we explain the next step.', 'manifold-gauge-hands'],
     ['Cooling or heating diagnosis', 'Not sure what is wrong? We start by finding out, then tell you what we found and what your options are.', 'man-adjusting-thermostat'],
    ];
}

function section_types(): array {
    $why = [
        ['Plain explanations', 'We tell you what we found in everyday words, show you the options and let you decide what happens next.'],
        ['Made for {city} summers', 'Air conditioners in {city} work hard for a big part of the year. We look at how your system is really being used, not just the label on the unit.'],
        ['Respect for your home', 'Floors protected, tools tidy and the work area cleaned up before we say we are done.'],
        ['The right trade for the job', 'Refrigerant and gas work need properly licensed and certified trades. We tell you early what your job involves.'],
        ['Straight pricing', 'You hear how the price is worked out before work starts. If we find something new, you hear about it first.'],
        ['Easy to reach', 'Call or use the form. Pick whichever suits you and we take it from there.'],
    ];
    $steps = [
        ['Tell us what your home is doing', 'Add the jobs you need, set the dial to how warm the house feels and write a short note. It takes about a minute.'],
        ['We read it and reply', 'We review your request, ask any questions and explain the next step.'],
        ['Agree the plan', 'You get the scope and how the price is worked out before work starts, then we find a time that suits you.'],
        ['Work done and tested', 'We finish the job, test the system, tidy up and walk you through what we did.'],
    ];
    $price = [
        ['Fixed price', 'When the job is clear, like a new thermostat or a straightforward replacement, we agree the price before work starts.'],
        ['Diagnose first', 'When the system is not cooling or not heating, we find the cause first, then explain your options and the cost before going further.'],
        ['Bundled visit', 'A tune up, a new thermostat and a filter change can share one visit instead of three separate bookings.'],
    ];
    $stats = [['{jobs}', 'Everyday jobs'], ['{areas}', 'Areas served'], ['4', 'Steps to done'], ['2', 'Ways to reach us']];
    $values = [
        ['Straight talk', 'You hear what is wrong, what we suggest and how the work is priced before anything begins.'],
        ['Respect for your home', 'We protect the area we work in and leave it tidy.'],
        ['The rules, followed', 'Where a job needs a licensed or certified trade, a permit or an inspection, we tell you early what to expect.'],
    ];
    $rules = [
        ['Licensed work', 'Heating and cooling work needs properly licensed trades.'],
        ['Refrigerant handling', 'Handling refrigerant needs the right certification.'],
        ['Permits and inspections', 'Permits and inspections follow the rules where you live.'],
    ];
    $T = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'text', 'default' => $d];
    $A = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'textarea', 'default' => $d];
    $I = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'image', 'default' => $d];
    $R = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'rich', 'default' => $d];
    $L = fn($k, $l, $a, $b, $d) => ['k' => $k, 'label' => $l, 'type' => 'list', 'sub' => [$a, $b], 'default' => $d];
    return [
      'hero' => ['label' => 'Banner', 'fixed' => true, 'fields' => [$T('kicker', 'Small line above the headline', ''), $A('sub', 'Paragraph under the headline'), $I('image', 'Banner picture', 'img/rooftop-bucket-hat.jpg')]],
      'hero_home' => ['label' => 'Home banner', 'fixed' => true, 'fields' => [$T('kicker', 'Small line above the headline', 'HVAC contractor in {city}, {state}'), $A('sub', 'Paragraph under the headline'), $I('image', 'Banner picture', 'img/rooftop-bucket-hat.jpg'), $T('btn', 'Main button text', 'Request a quote'), $L('facts', 'Three facts in the glass strip', 'Label', 'Value', [['Serving', '{city} and nearby'], ['Request', 'Online or by phone'], ['Systems', 'Cooling and heating']])]],
      'marquee' => ['label' => 'Moving job strip (uses your services list)', 'fields' => []],
      'about_home' => ['label' => 'About teaser', 'fields' => [$T('label', 'Label', 'About us'), $A('text', 'Statement (reveals as you scroll)', 'When the air conditioner gives up in a {city} summer, nobody wants a lecture. Long hot summers and the odd winter cold snap give a system plenty to do, so we keep things simple. We keep it simple. We look at the system, explain what we found in plain words, agree how the work is priced before we start, and tell you straight when a job needs a licensed or certified trade.'), $T('link', 'Link text', 'Our story'), $I('image', 'Picture', 'img/tech-indoor-maintenance.jpg'), $T('caption', 'Picture caption', 'Serving {city} and nearby'), $L('stats', 'Numbers', 'Number', 'Label', $stats)]],
      'services_home' => ['label' => 'Services list', 'fields' => [$T('label', 'Label', 'What we do'), $T('title', 'Heading (use *stars* for the warm word)', 'Everyday jobs, *one request*.'), $A('intro', 'Intro', 'Add any job to your list and send it in a single request. Cooling, heating and airflow work can share one visit.')]],
      'why' => ['label' => 'Why choose us', 'fields' => [$T('label', 'Label', 'Why locals call us'), $T('title', 'Heading', 'Comfort work that respects your *home*.'), $L('items', 'Reasons', 'Title', 'Text', $why)]],
      'band' => ['label' => 'Full width picture', 'fields' => [$T('title', 'Words on the picture (new line allowed)', "Cool in July.\n*Warm in January.*"), $I('image', 'Picture', 'img/suburb-tiled-roofs.jpg')]],
      'process' => ['label' => 'How it works', 'fields' => [$T('label', 'Label', 'How it works'), $T('title', 'Heading', 'From first message to finished in *four steps*.'), $L('steps', 'Steps', 'Title', 'Text', $steps)]],
      'rules' => ['label' => 'Licences, certification and permits strip', 'fields' => [$T('label', 'Label', 'The paperwork'), $T('title', 'Heading', 'Some jobs need *licensed* and certified trades.'), $A('body', 'Text', 'Heating and cooling work touches refrigerant, gas and electrical supply. Those jobs need properly licensed and certified trades, and permits and inspections follow local rules in {city}. [Owner to confirm: contractor licence type and number, refrigerant handling certification, and how permits are handled.]'), $L('items', 'Three short points', 'Title', 'Text', $rules)]],
      'list' => ['label' => 'Quote form with job list and dial', 'fixed' => true, 'fields' => [$T('label', 'Label', 'Request a quote'), $T('title', 'Heading', 'Pick the jobs. *Set the dial.*'), $A('intro', 'Intro', 'Choose the jobs, drag the dial to how warm your house feels right now and tell us the rest. We reply with the next steps.'), $T('form_title', 'Form heading', 'Where should we send your quote?')]],
      'gallery' => ['label' => 'Photo gallery (uses Projects)', 'fields' => [$T('label', 'Label', 'On the job'), $T('title', 'Heading', 'Gauges out. *Airflow on*.'), $A('intro', 'Intro', 'Gauges, ladders, tools and plenty of patience all come with us. You do not need to supply a thing.')]],
      'pricing' => ['label' => 'Pricing', 'fields' => [$T('label', 'Label', 'How we price'), $T('title', 'Heading', 'How we price a *comfort job*.'), $L('items', 'Options', 'Title', 'Text', $price)]],
      'tips' => ['label' => 'While you wait (safety tips)', 'fields' => [$T('label', 'Label', 'While you wait'), $T('title', 'Heading', 'Something feels off? *Stay safe*, then read this.'), $L('items', 'Tips', 'Title', 'Text', [['Check the basics', 'Look at the thermostat settings and make sure supply vents are not blocked by furniture. If the house still does not feel right, get in touch.'], ['Ice or water around the system', 'Switch the system off at the thermostat and tell us what you saw. Please do not chip at ice or open any panels.'], ['Gas smell or carbon monoxide alarm', 'Leave the home straight away with everyone inside, then call your gas company or 911 from outside. Do not go back in until you are told it is safe.']]), $T('foot', 'Small print', 'General safety information only. It does not replace advice from a qualified professional. Refrigerant, gas and electrical work belong to properly licensed and certified trades, never a do it yourself job.')]],
      'areas' => ['label' => 'Service areas', 'fields' => [$T('label', 'Label', 'Where we work'), $T('title', 'Heading', 'AC repair and heating in {city}, {state} *and nearby*.')]],
      'faq' => ['label' => 'Questions and answers', 'fields' => [$T('title', 'Heading', 'Heating and cooling questions, *answered*.')]],
      'cta' => ['label' => 'Call to action (edit once under Blocks)', 'fields' => [$T('title', 'Heading for this page only (leave empty to use the shared block)', '')]],
      'svclist' => ['label' => 'Services rows (uses your services list)', 'fields' => []],
      'note' => ['label' => 'Note box', 'fields' => [$T('title', 'Heading', 'Work that needs *licensed* trades.'), $A('body', 'Text', 'Refrigerant, gas and electrical work need properly licensed and certified trades, and permits and inspections follow the rules where you live. If your job may need a permit we say so up front. [Owner to confirm: licence and certification details.]')]],
      'story' => ['label' => 'Our story', 'fields' => [$A('body', 'Text (blank line starts a new paragraph, first paragraph is large)', "A home that is too hot or too cold is hard to ignore, which is why a call about the air conditioner or the heater feels so urgent. We want your call to {brand} to be the calm part of the day.\n\nYou get a plain explanation of what is wrong, the options for putting it right and how the price is worked out before work starts. We protect floors and furniture, test our work and clean up after ourselves.\n\nEvery home in {city} has its own age, its own ducting and its own quirks, so we look for the cause of a problem and not only the symptom.\n\nRefrigerant, gas and electrical work must be done by properly licensed and certified trades, and permits and inspections follow local rules. When your job may need one, we tell you at the start.")]],
      'photos3' => ['label' => 'Three photos', 'fields' => [$I('a', 'Photo 1', 'img/woman-thermostat-bright-room.jpg'), $I('b', 'Photo 2', 'img/tech-kneeling-outdoors.jpg'), $I('c', 'Photo 3', 'img/family-living-room.jpg')]],
      'values' => ['label' => 'Principles', 'fields' => [$T('label', 'Label', 'Principles'), $T('title', 'Heading', 'What we *stand for*.'), $L('items', 'Principles', 'Title', 'Text', $values)]],
      'stats' => ['label' => 'Numbers', 'fields' => [$L('items', 'Numbers', 'Number', 'Label', $stats)]],
      'contact' => ['label' => 'Contact details and form', 'fixed' => true, 'fields' => [$T('form_title', 'Form heading', 'Request your quote'), $I('image', 'Picture', 'img/rooftop-repair.jpg')]],
      'body' => ['label' => 'Main text', 'fixed' => true, 'fields' => [$R('html', 'Content', '')]],
      'children' => ['label' => 'List of child pages', 'fields' => [$T('title', 'Heading', 'Pages in this section')]],
      'related' => ['label' => 'Related services', 'fields' => [$T('title', 'Heading', 'Other heating and cooling jobs we do')]],
      'thanks' => ['label' => 'Thank you message', 'fixed' => true, 'fields' => [$A('text', 'Message', 'We will be in touch soon. If it is urgent, ring the number below.')]],
    ];
}

function template_sections(): array {
    return [
      'home' => ['hero_home', 'marquee', 'about_home', 'services_home', 'why', 'band', 'process', 'rules', 'list', 'gallery', 'pricing', 'tips', 'areas', 'faq', 'cta'],
      'services' => ['hero', 'svclist', 'note', 'faq', 'cta'],
      'about' => ['hero', 'story', 'photos3', 'values', 'stats', 'cta'],
      'contact' => ['hero', 'contact', 'faq'],
      'thanks' => ['thanks'],
      'content' => ['hero', 'body', 'faq', 'cta'],
      'service' => ['hero', 'body', 'faq', 'related', 'cta'],
      'hub' => ['hero', 'body', 'children', 'cta'],
    ];
}
function template_label(string $t): string {
    return ['home' => 'Home', 'services' => 'Services hub', 'about' => 'About', 'contact' => 'Contact', 'thanks' => 'Thank you', 'content' => 'Standard page', 'service' => 'Service page', 'hub' => 'Section hub'][$t] ?? $t;
}

function section_default_data(string $type): array {
    $out = [];
    foreach (section_types()[$type]['fields'] ?? [] as $f) $out[$f['k']] = $f['default'];
    return $out;
}

/** Merge stored sections with the template list: keeps order, fills defaults, ignores unknown types. */
function page_sections(array $page): array {
    $types = section_types(); $order = template_sections()[$page['template']] ?? ['hero', 'body'];
    $stored = json_decode($page['sections'] ?: '[]', true) ?: [];
    $byType = []; $seq = [];
    foreach ($stored as $s) { if (isset($types[$s['type'] ?? '']) && in_array($s['type'], $order, true) && !isset($byType[$s['type']])) { $byType[$s['type']] = $s; $seq[] = $s['type']; } }
    foreach ($order as $t) if (!isset($byType[$t])) { $byType[$t] = ['type' => $t, 'visible' => true, 'data' => []]; $seq[] = $t; }
    $res = [];
    foreach ($seq as $t) {
        $s = $byType[$t];
        $d = array_merge(section_default_data($t), array_filter((array)($s['data'] ?? []), fn($v) => $v !== null));
        $vis = !empty($types[$t]['fixed']) ? true : (($s['visible'] ?? true) !== false);
        $res[] = ['type' => $t, 'visible' => $vis, 'data' => $d];
    }
    return $res;
}
