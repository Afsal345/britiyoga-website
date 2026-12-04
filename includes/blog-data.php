<?php
/**
 * Briti Yoga – blog posts.
 *
 * HOW TO ADD A NEW POST
 * 1. Copy one of the entries below and paste it at the TOP of the $BLOG_POSTS array (newest first).
 * 2. Give it a unique 'slug' (lowercase, words joined by hyphens) – this becomes the URL: /blog/your-slug
 * 3. Fill in title, meta_title (max ~60 characters), meta_desc (~150 characters), date (YYYY-MM-DD),
 *    category, image (an existing image path), image_alt, excerpt and body.
 * 4. In 'body' use <h2> for main sections and <h3> for sub-sections (the table of contents is built from the <h2>s).
 *    Tokens you can use anywhere in the text: {CITY} (primary city), {AREAS} (all service areas, e.g. "Abu Dhabi & Al Ain"),
 *    {AREA2} (second service area), {PHONE}, {R} (site root, for internal links, e.g. <a href="{R}classes.php">).
 * 5. Add the new URL to sitemap.xml (or run: php includes/generate-sitemap.php > sitemap.xml).
 */

$BLOG_POSTS = [

/* ------------------------------------------------------------------ */
[
    'slug'       => 'yoga-classes-al-ain-abu-dhabi-private-group-home',
    'title'      => 'Yoga Classes in {AREA2} & {CITY}: Private, Group or At Home?',
    'meta_title' => 'Yoga Classes in {AREA2} & {CITY}: Private, Group or Home',
    'meta_desc'  => 'Choosing yoga classes in {AREA2} or {CITY}? Compare private, group and at-home sessions and find the format that fits your goals and schedule.',
    'date'       => '2026-11-13',
    'category'   => 'Classes',
    'image'      => 'images/gallery/10.jpeg',
    'image_alt'  => 'Group yoga class with students on colourful mats',
    'excerpt'    => 'Private sessions, small groups or a teacher who comes to your home – here is how to choose the yoga format that suits your goals, schedule and budget in {AREA2} and {CITY}.',
    'body'       => <<<'HTML'
<p>Whether you live in the garden city of {AREA2} or in the capital, {CITY}, the hardest part of starting yoga is often not the first Sun Salutation – it is deciding <em>how</em> to practise. Studio timetables, online videos, private teachers and corporate sessions all promise results. This guide explains the three main ways to learn yoga with a teacher – private one-on-one sessions, group classes and at-home sessions – so you can choose with confidence.</p>

<h2>Why the format matters as much as the style</h2>
<p>Most beginners spend a lot of time comparing styles: Hatha, Vinyasa, Kriya, therapeutic yoga. Style matters, but the format you learn in decides how much personal attention you receive, how quickly you build safe habits and – honestly – whether you keep going after the first month. A good format fits your body, your goals and your week.</p>
<p>Ask yourself three questions before you book anything:</p>
<ul>
  <li><strong>What is my main goal?</strong> General fitness, flexibility, stress relief, recovery from an injury, a health condition, or simply a calmer mind.</li>
  <li><strong>How much guidance do I need?</strong> If you have back pain, are pregnant, are recovering from surgery or have never exercised, you need closer supervision.</li>
  <li><strong>What can I realistically commit to?</strong> Two fixed classes a week, or sessions that move around a shift pattern and family life?</li>
</ul>

<h2>Private one-on-one yoga sessions</h2>
<p>In a private session the whole class is designed around you. The teacher assesses your posture, flexibility, breathing and any medical history first, then builds a sequence for your body – not for the average person in the room.</p>
<h3>Who private yoga suits best</h3>
<ul>
  <li>Complete beginners who feel self-conscious in a group.</li>
  <li>People managing back pain, joint stiffness, stress, sleep problems or lifestyle conditions, who need a <a href="{R}therapy.php">therapeutic approach</a>.</li>
  <li>Anyone with a specific goal – weight management, preparing for a trek, improving flexibility for another sport.</li>
  <li>Busy professionals who need sessions to fit an irregular calendar.</li>
</ul>
<h3>What to expect</h3>
<p>A typical first session includes a conversation about your health and routine, simple movement tests and an introduction to breathing (pranayama). Later sessions progress at your pace. Because the teacher sees every repetition, alignment mistakes are corrected early – which is the single biggest reason private students progress quickly and safely.</p>

<h2>Group yoga classes</h2>
<p>Group classes bring a shared energy that many people love. Practising alongside others is motivating, the cost per class is usually lower than private tuition, and a regular group creates a sense of community – something that matters in both {CITY} and {AREA2}, where many residents are far from family.</p>
<h3>Who group classes suit best</h3>
<ul>
  <li>Healthy adults who want a regular, sociable routine.</li>
  <li>Friends, families or neighbours who want to practise together.</li>
  <li>Students who already know the basics and want to deepen their practice.</li>
</ul>
<h3>Getting the most out of a group</h3>
<p>Arrive a few minutes early and tell the teacher about any injury. Keep the class small if you can – a group of a manageable size still allows the teacher to offer individual adjustments and alternatives. If you are brand new, consider one or two private sessions first; you will enter the group already understanding the foundations.</p>

<h2>Yoga at home in {AREA2} and {CITY}</h2>
<p>Home sessions combine the attention of private yoga with the comfort of your own space. There is no travel, no parking and no rush – just a mat on your floor, your garden or your villa's majlis. Families often book a home session for two or three people together, which turns yoga into shared family time.</p>
<p>Home yoga works especially well for:</p>
<ul>
  <li>Parents with young children, and new mothers in the post-natal period (with medical clearance).</li>
  <li>Older adults who prefer gentle practice in a familiar setting.</li>
  <li>Anyone recovering from illness or surgery who cannot travel easily.</li>
  <li>People who simply feel more relaxed – and therefore breathe and move better – at home.</li>
</ul>
<p>All you need is a quiet area roughly the size of two yoga mats, comfortable clothing and a water bottle. Your teacher will advise on props such as a block, strap or cushion; household items often work just as well.</p>

<h2>Quick comparison</h2>
<ul>
  <li><strong>Personal attention:</strong> private and home sessions offer the most; groups offer less but more community.</li>
  <li><strong>Pace:</strong> private sessions move at your speed; groups follow a shared plan.</li>
  <li><strong>Health conditions:</strong> private or home sessions are the safer starting point.</li>
  <li><strong>Motivation:</strong> groups help people who enjoy company; private sessions help people who need accountability.</li>
  <li><strong>Flexibility of timing:</strong> private and home sessions can be scheduled around you.</li>
</ul>

<h2>Practising yoga in the UAE climate</h2>
<p>From May to September, outdoor practice in both {AREA2} and {CITY} is best kept to early mornings or moved indoors. Drink water through the day – not just during class – and avoid a heavy meal in the two hours before practice. In the cooler months, a session in a shaded garden or by the water is one of the great pleasures of living in the UAE.</p>

<h2>How Briti Yoga works with students in {AREAS}</h2>
<p>Briti Yoga is led by Brinda Tamilarasan, an independent yoga teacher and therapist whose training includes 300 hours of advanced teacher training with Kaya Yoga, studies with S-VYASA in Bangalore and Advanced Pranic Healing. Brinda offers one-on-one, group, corporate and therapeutic sessions, and has led community yoga events in both cities – including an International Yoga Day session in {AREA2} in 2022.</p>
<p>Every new student can begin with a <a href="{R}classes.php">demo class</a>, where Brinda assesses your strengths and goals and recommends the format – private, group or at home – that will help you most.</p>

<h2>Frequently asked questions</h2>
<h3>Do I need to be flexible to join a class?</h3>
<p>No. Flexibility is a result of yoga, not a requirement. See our <a href="{R}faq.php">FAQ page</a> for more answers.</p>
<h3>How many sessions a week should I do?</h3>
<p>Two to three sessions a week is a realistic target for most beginners, with a few minutes of breathing practice on the other days.</p>
<h3>Can I switch formats later?</h3>
<p>Absolutely. Many students start privately, then join a group once they feel confident – or the other way round.</p>
<p class="post-note">This article is general information and not medical advice. If you have a health condition, are pregnant or are recovering from an injury, please consult your doctor before starting a new exercise programme.</p>
HTML
],

/* ------------------------------------------------------------------ */
[
    'slug'       => 'corporate-yoga-workplace-wellness',
    'title'      => 'Corporate Yoga in {CITY}: A Simple Guide to Workplace Wellness',
    'meta_title' => 'Corporate Yoga in {CITY}: Workplace Wellness Guide',
    'meta_desc'  => 'How corporate yoga supports focus, posture and stress at work in {AREAS}: session formats, desk stretches and how to set up a programme.',
    'date'       => '2026-11-11',
    'category'   => 'Corporate Yoga',
    'image'      => 'images/gallery/14.jpeg',
    'image_alt'  => 'Large group of participants at a corporate yoga session',
    'excerpt'    => 'Long hours, screens and deadlines take a toll. Here is how a simple corporate yoga programme can support your team’s posture, focus and stress levels – and how to start one.',
    'body'       => <<<'HTML'
<p>Office life in {CITY} moves fast. Long commutes, air-conditioned meeting rooms, hours in front of a laptop and late calls across time zones are normal for many professionals in the UAE. Over months and years, that routine shows up as stiff necks, tight hips, shallow breathing, poor sleep and a steady background hum of stress. Corporate yoga is one of the simplest, lowest-cost ways an organisation can respond.</p>

<h2>What is corporate yoga?</h2>
<p>Corporate yoga means bringing a qualified yoga teacher into the workplace – in person or online – to lead sessions designed for employees. Unlike a studio class, a workplace session is planned around the realities of office work: limited time, office clothing, mixed fitness levels, and the need to return to a desk feeling refreshed rather than exhausted.</p>
<p>A session can be as short as 20 minutes of chair-based stretching and breathing, or a full hour of mat practice in a meeting room, rooftop or garden.</p>

<h2>Why workplaces invest in yoga</h2>
<h3>Posture and desk-related discomfort</h3>
<p>Sitting for long periods tends to round the upper back and shorten the hip flexors. Gentle backbends, hip openers and shoulder mobility work counteract those patterns and can ease the everyday aches many desk workers simply accept.</p>
<h3>Stress management</h3>
<p>Slow, controlled breathing – a core part of every yoga class – activates the body’s relaxation response. Even a few minutes of pranayama can help people feel calmer and more focused before an important meeting.</p>
<h3>Focus and energy</h3>
<p>Short movement breaks improve circulation and give the mind a reset. Many teams find that a mid-afternoon session beats another cup of coffee.</p>
<h3>Team connection</h3>
<p>Practising together, without job titles, builds a different kind of connection between colleagues – especially valuable for multicultural teams in {AREAS}.</p>

<h2>Session formats that work in offices</h2>
<ul>
  <li><strong>Desk or chair yoga (15–30 minutes):</strong> no mats or changing required. Neck, shoulder, wrist and spine mobility plus breathing.</li>
  <li><strong>Lunchtime mat class (45–60 minutes):</strong> a fuller practice for staff who can change clothes.</li>
  <li><strong>Breathing and meditation sessions:</strong> ideal before high-pressure periods such as year-end or product launches.</li>
  <li><strong>Wellness workshops:</strong> one-off sessions on topics such as back care, sleep or stress, often during wellness weeks or International Yoga Day (21 June).</li>
  <li><strong>Online sessions:</strong> useful for hybrid teams spread between {AREAS} and beyond.</li>
</ul>

<h2>Five desk stretches you can try today</h2>
<ol>
  <li><strong>Seated cat-cow:</strong> hands on knees, inhale and lift the chest, exhale and round the back. Repeat 6 times.</li>
  <li><strong>Neck release:</strong> drop the right ear towards the right shoulder, breathe for 5 breaths, then switch sides.</li>
  <li><strong>Seated twist:</strong> sit tall, turn gently to the right holding the back of the chair, 5 breaths each side.</li>
  <li><strong>Wrist and finger stretch:</strong> extend one arm, gently draw the fingers back with the other hand, then reverse.</li>
  <li><strong>Box breathing:</strong> inhale for 4, hold for 4, exhale for 4, hold for 4 – repeat for one minute.</li>
</ol>
<p>Move slowly, never into pain, and stop if anything feels wrong.</p>

<h2>How to set up a corporate yoga programme</h2>
<h3>1. Start with a conversation</h3>
<p>Ask employees what they need: back care, stress relief, energy, or simply a regular break. A short survey helps the teacher plan the right content.</p>
<h3>2. Choose a realistic schedule</h3>
<p>Consistency beats intensity. One session a week, at the same time, usually builds better attendance than occasional long events.</p>
<h3>3. Find the space</h3>
<p>A meeting room with chairs moved aside is enough for 8–12 people. For larger groups, use a training room, rooftop (in the cooler months) or a hybrid online format.</p>
<h3>4. Make it inclusive</h3>
<p>Offer chair-based options so everyone can join regardless of fitness, age, clothing or mobility. A good teacher will give alternatives for every pose.</p>
<h3>5. Review and adjust</h3>
<p>After a few weeks, collect feedback and adjust timing, length or focus.</p>

<h2>Measuring the value of a wellness programme</h2>
<p>Wellness is personal, so the most useful measures are usually simple. Track attendance over the first two or three months, ask participants to rate their energy, stress and physical comfort before and after a block of sessions, and invite open comments. Many organisations also look at how often staff use the techniques on their own – a two-minute breathing break before a presentation, or a stretch between calls, is a sign the programme is working.</p>
<p>Leaders play a big part. When managers join the sessions themselves, attendance tends to rise and employees feel genuinely encouraged to take a break rather than guilty for stepping away from their desks.</p>
<h3>Common questions from HR teams</h3>
<p><strong>Do employees need yoga experience?</strong> No. Sessions are designed for complete beginners, with options for those who want more challenge.</p>
<p><strong>Do we need mats?</strong> Not for chair yoga. For mat classes, employees can bring their own or the organisation can keep a small set on site.</p>
<p><strong>Can sessions be held in Arabic-, English- or mixed-language teams?</strong> Yoga is taught mainly through demonstration and simple cues, so mixed teams take part easily; the teacher will check understanding throughout.</p>

<h2>Corporate yoga with Briti Yoga</h2>
<p>Brinda Tamilarasan designs <a href="{R}customized.php">customised programmes</a> for teams and organisations in {AREAS}, combining yoga, breathing, meditation and simple lifestyle guidance. She has led group sessions for organisations, schools and community events across the emirate. Sessions can take place at your office or online, and every programme starts with a conversation about your team’s needs.</p>
<p>To discuss a workplace programme, <a href="{R}contact.php">get in touch</a> or message us on WhatsApp.</p>
<p class="post-note">The suggestions in this article are general wellness information. Employees with medical conditions, injuries or pregnancy should check with a doctor before joining physical activity sessions.</p>
HTML
],

/* ------------------------------------------------------------------ */
[
    'slug'       => 'yoga-for-back-pain',
    'title'      => 'Yoga for Back Pain: Gentle Poses and Safe Practice Tips',
    'meta_title' => 'Yoga for Back Pain: Gentle Poses & Safety Tips | {CITY}',
    'meta_desc'  => 'Gentle yoga poses and breathing that may ease everyday lower back stiffness, plus safety tips. Therapeutic yoga in {AREAS} with Briti Yoga.',
    'date'       => '2026-11-08',
    'category'   => 'Yoga Therapy',
    'image'      => 'images/gallery/17.jpg',
    'image_alt'  => 'Yoga practitioner in a gentle seated forward bend on a mat by the sea',
    'excerpt'    => 'Everyday back stiffness is one of the most common reasons people start yoga. These gentle poses and safety tips can help you practise wisely.',
    'body'       => <<<'HTML'
<p>Back pain is one of the most common complaints of modern life. Long hours at a desk or behind the wheel, lifting children, poor sleep and stress all add up. Many people in {CITY} first come to yoga hoping to ease a stiff or aching back – and gentle, well-guided yoga can be a valuable part of looking after your spine.</p>
<p class="post-note"><strong>Important:</strong> this article is for everyday muscular stiffness only. If your pain is severe, follows an accident, travels down the leg, comes with numbness, weakness, fever or problems with bladder or bowel control, see a doctor straight away. Always get medical advice before starting yoga for a diagnosed back condition.</p>

<h2>Why yoga can help an aching back</h2>
<p>Most everyday back discomfort is linked to a combination of factors: tight hips and hamstrings, weak core and gluteal muscles, a stiff upper back and tension held through stress. Yoga addresses all of these together:</p>
<ul>
  <li><strong>Mobility:</strong> slow movement brings circulation and ease to the spine and hips.</li>
  <li><strong>Strength:</strong> poses such as bridge and bird-dog build the muscles that support the spine.</li>
  <li><strong>Awareness:</strong> you learn how you sit, stand and lift – and how to change it.</li>
  <li><strong>Relaxation:</strong> deep breathing helps release protective muscle tension.</li>
</ul>

<h2>Seven gentle poses for everyday back stiffness</h2>
<p>Practise on a mat or carpet. Move slowly, breathe through your nose and stay in a comfortable range – mild stretching sensation is fine, sharp pain is not.</p>
<h3>1. Constructive rest</h3>
<p>Lie on your back, knees bent, feet flat and hip-width apart. Rest your hands on your belly and breathe slowly for 2–3 minutes. Let the lower back settle naturally.</p>
<h3>2. Knees-to-chest (Apanasana)</h3>
<p>Draw both knees towards the chest and hold behind the thighs. Rock gently side to side to massage the lower back. 5–8 breaths.</p>
<h3>3. Cat–cow (Marjaryasana–Bitilasana)</h3>
<p>On hands and knees, inhale to lift the chest and tailbone, exhale to round the spine. Repeat 8–10 times, moving with the breath.</p>
<h3>4. Child’s pose (Balasana)</h3>
<p>Sit back towards the heels with the knees apart and arms forward or alongside the body. Place a cushion under the hips or chest if needed. Breathe into the back of the ribs for 6–10 breaths.</p>
<h3>5. Bird-dog</h3>
<p>From hands and knees, extend the right arm and left leg, keeping the hips level. Hold for 3 breaths, then switch. This builds deep core stability. 5 rounds each side.</p>
<h3>6. Bridge (Setu Bandhasana)</h3>
<p>Lying on your back, press through the feet and lift the hips a comfortable height. Lower slowly, one vertebra at a time. Repeat 6 times.</p>
<h3>7. Supine twist</h3>
<p>Lying down with knees bent, lower both knees gently to one side and turn the head the other way. 5–8 breaths each side.</p>

<h2>Breathing for back tension</h2>
<p>Stress and pain feed each other. Try this simple practice in constructive rest: breathe in through the nose for a count of four, and breathe out slowly for a count of six. Continue for three to five minutes. Longer exhalations encourage the nervous system to relax, which often allows tight muscles to soften too.</p>

<h2>Poses to approach with care</h2>
<p>Not every pose suits every back. Until you have guidance from a teacher who knows your history, be cautious with:</p>
<ul>
  <li>Deep forward bends with straight legs, especially rounding quickly from standing.</li>
  <li>Deep backbends such as wheel or full camel.</li>
  <li>Strong twists under load, or jumping transitions.</li>
  <li>Any pose that recreates or sharpens your usual pain.</li>
</ul>

<h2>Daily habits that protect your back</h2>
<ul>
  <li>Stand up and move for a few minutes every 30–45 minutes of sitting.</li>
  <li>Set your screen at eye level and keep your feet flat on the floor.</li>
  <li>Bend your knees and keep loads close to your body when lifting.</li>
  <li>Stay hydrated – especially important in the UAE heat.</li>
  <li>Walk regularly; in the cooler months the parks and corniches of {AREAS} are ideal.</li>
</ul>

<h2>A simple 10-minute back-care routine</h2>
<p>If you have the all-clear from your doctor, this short sequence can become a daily habit – first thing in the morning or after a long day at your desk:</p>
<ol>
  <li>Constructive rest with slow breathing – 2 minutes.</li>
  <li>Knees-to-chest with gentle rocking – 1 minute.</li>
  <li>Cat–cow – 10 slow rounds.</li>
  <li>Bird-dog – 5 rounds each side.</li>
  <li>Bridge – 6 slow repetitions.</li>
  <li>Supine twist – 5 breaths each side.</li>
  <li>Child’s pose – 1 minute.</li>
</ol>
<p>Notice how your back feels before and after, and keep a simple diary. Over a few weeks, patterns become clear: which movements feel good, which you should modify, and how sleep, stress and sitting time affect your comfort. Share these notes with your teacher – they make a personalised plan far more precise.</p>
<h3>How often should I practise?</h3>
<p>Little and often works best for backs. Ten minutes most days is generally more helpful than one long session a week. Consistency also helps you notice early warning signs, so you can rest or adjust before a minor niggle becomes a bigger problem.</p>

<h2>When to choose therapeutic yoga</h2>
<p>If back pain keeps returning, a one-size-fits-all class may not be enough. <a href="{R}therapy.php">Therapeutic yoga</a> starts with an assessment of your posture, movement and history, followed by a personalised sequence that evolves as you improve. It is designed to complement – never replace – the advice of your doctor or physiotherapist.</p>
<p>At Briti Yoga, Brinda Tamilarasan offers therapeutic one-on-one sessions in {AREAS}, at home or online. Read more about our <a href="{R}classes.php">therapeutic classes</a>, or <a href="{R}contact.php">contact us</a> to book a demo class.</p>
HTML
],

/* ------------------------------------------------------------------ */
[
    'slug'       => 'meditation-for-beginners',
    'title'      => 'Meditation for Beginners: A Simple 10-Minute Daily Practice',
    'meta_title' => 'Meditation for Beginners: 10-Minute Daily Practice',
    'meta_desc'  => 'New to meditation? A simple step-by-step 10-minute practice, breathing techniques, common obstacles and tips to build the habit – from Briti Yoga, {CITY}.',
    'date'       => '2026-11-05',
    'category'   => 'Meditation',
    'image'      => 'images/gallery/11.jpeg',
    'image_alt'  => 'Woman sitting cross-legged in meditation on a yoga mat',
    'excerpt'    => 'You do not need an empty mind, a mountain retreat or an hour a day. Here is a simple 10-minute meditation practice anyone can start today.',
    'body'       => <<<'HTML'
<p>Meditation has a reputation for being difficult – something that requires an empty mind, perfect posture and hours of silence. In reality, meditation is a skill, and like any skill it starts small. Ten minutes a day, practised consistently, is enough to begin noticing a difference in how you respond to stress.</p>

<h2>What meditation really is</h2>
<p>In the yoga tradition, meditation (dhyana) is the seventh of Patanjali’s eight limbs of yoga. It follows pratyahara (drawing the senses inward) and dharana (concentration). Put simply: you choose a point of focus – the breath, a sound, a word – and each time the mind wanders, you gently bring it back. The returning <em>is</em> the practice. A wandering mind is not failure; it is the exercise.</p>

<h2>Benefits people commonly notice</h2>
<ul>
  <li>Feeling calmer and less reactive in stressful moments.</li>
  <li>Better concentration at work or study.</li>
  <li>Easier time falling asleep.</li>
  <li>Greater awareness of thoughts and emotions.</li>
  <li>A sense of space and quiet in a busy day.</li>
</ul>
<p>Everyone’s experience is different, and benefits build gradually with regular practice.</p>

<h2>Before you start</h2>
<h3>Choose a time</h3>
<p>Early morning, before the household wakes, works well for many people. Others prefer the evening to unwind. The best time is the one you will keep.</p>
<h3>Choose a place</h3>
<p>A quiet corner, a cushion or chair, and your phone on silent. You do not need a special room.</p>
<h3>Find a comfortable posture</h3>
<p>Sit cross-legged on a cushion, kneel with a cushion between your heels, or sit on a chair with your feet flat. Keep the spine upright but not rigid, shoulders relaxed, hands resting on the thighs.</p>

<h2>A simple 10-minute meditation</h2>
<ol>
  <li><strong>Settle (1 minute):</strong> close your eyes or lower your gaze. Notice the points where your body touches the floor or chair.</li>
  <li><strong>Three deep breaths (1 minute):</strong> breathe in slowly through the nose, and breathe out a little longer than you breathe in.</li>
  <li><strong>Natural breathing (6 minutes):</strong> let the breath return to its natural rhythm. Rest your attention on the sensation of the breath at the nostrils or the belly. When you notice the mind has wandered, silently note “thinking” and return to the breath.</li>
  <li><strong>Widen awareness (1 minute):</strong> let your attention expand to the whole body and the sounds around you.</li>
  <li><strong>Close (1 minute):</strong> take a deeper breath, open your eyes slowly and notice how you feel before moving on.</li>
</ol>

<h2>Breathing techniques that support meditation</h2>
<h3>Abdominal breathing</h3>
<p>Place one hand on the chest and one on the belly. Breathe so the lower hand rises and falls more than the upper. This encourages slow, relaxed breathing.</p>
<h3>Nadi shodhana (alternate nostril breathing)</h3>
<p>Close the right nostril with the thumb and breathe in through the left; close the left with the ring finger and breathe out through the right; breathe in through the right, then out through the left. Continue gently for 2–3 minutes. Learn this with a teacher if you are new to pranayama.</p>
<h3>Humming breath (bhramari)</h3>
<p>Breathe in, then hum softly on the exhale. The gentle vibration helps many people settle a busy mind.</p>

<h2>Common obstacles – and what to do</h2>
<ul>
  <li><strong>“My mind won’t stop.”</strong> It is not supposed to. Simply notice and return, again and again.</li>
  <li><strong>“I get sleepy.”</strong> Sit more upright, open the eyes slightly, or practise at a different time.</li>
  <li><strong>“I don’t have time.”</strong> Start with three minutes. Consistency matters more than length.</li>
  <li><strong>“My body is uncomfortable.”</strong> Use a chair or more cushions. Gentle yoga before sitting also helps.</li>
</ul>

<h2>Building a daily habit</h2>
<p>Link meditation to something you already do – after brushing your teeth, before your morning coffee or straight after your yoga practice. Keep a simple note of each session. After two weeks, increase the time by a few minutes if you wish.</p>

<h2>Meditation and yoga practice together</h2>
<p>Traditionally, the physical postures of yoga were a preparation for sitting comfortably in meditation. Even today, a few minutes of gentle movement – neck rolls, cat–cow, a forward bend and a short twist – makes it much easier to sit still. Many students find that ending their yoga practice with five to ten minutes of quiet sitting is the most natural way to build a meditation habit, because the body is already relaxed and the breath already slow.</p>
<h3>Walking meditation</h3>
<p>If sitting still feels impossible, try walking meditation. Walk slowly in a quiet space, coordinating your steps with your breath and noticing the sensations of each foot lifting, moving and touching the ground. In the cooler months, a slow, mindful walk in one of the many parks in {AREAS} can be a beautiful practice in itself.</p>
<h3>Meditation for families</h3>
<p>Children can enjoy short, playful practices – listening for sounds, breathing like a balloon, or lying still with a soft toy rising and falling on the belly. Two or three minutes is plenty. Practising together is a lovely way to end the day.</p>

<h2>Learning meditation with a teacher in {AREAS}</h2>
<p>Books and apps are a good start, but a teacher can help you choose techniques that suit your temperament, correct your posture and breathing, and answer the questions that come up as your practice deepens. At Briti Yoga, Brinda Tamilarasan teaches <a href="{R}meditation.php">guided meditation and pranayama</a> in private and group sessions across {AREAS}, at home or online.</p>
<p>New to yoga terms such as dharana, pranayama or mantra? Our <a href="{R}yoga-terms.php">glossary of yoga terms</a> explains them simply. When you are ready, <a href="{R}contact.php">book a demo session</a>.</p>
<p class="post-note">Meditation is a wellbeing practice, not a treatment. If you are living with anxiety, depression or trauma, please work alongside a qualified health professional.</p>
HTML
],

/* ------------------------------------------------------------------ */
[
    'slug'       => 'ayurvedic-yoga-doshas-basics',
    'title'      => 'Ayurvedic Yoga Basics: Practising for Vata, Pitta and Kapha',
    'meta_title' => 'Ayurvedic Yoga Basics: Vata, Pitta & Kapha | Briti Yoga',
    'meta_desc'  => 'An introduction to Ayurvedic yoga: the three doshas, how to adapt your yoga practice, breathing and daily routine to each, and living in balance in the UAE.',
    'date'       => '2026-11-03',
    'category'   => 'Ayurvedic Yoga',
    'image'      => 'images/home-gal/1.jpg',
    'image_alt'  => 'Yoga teacher seated in a cross-legged pose with hands in prayer position',
    'excerpt'    => 'Yoga and Ayurveda are sister sciences. Learn the three doshas and how to adapt your yoga practice, breathing and routine to bring them into balance.',
    'body'       => <<<'HTML'
<p>Yoga and Ayurveda grew from the same Vedic roots in India. Yoga offers practices for body, breath and mind; Ayurveda – from the Sanskrit <em>ayus</em> (life) and <em>veda</em> (knowledge) – offers a framework for understanding your individual constitution and living in harmony with it. Ayurvedic yoga brings the two together: instead of one practice for everyone, you adapt your yoga to your nature and your current state of balance.</p>

<h2>The three doshas in brief</h2>
<p>Ayurveda describes three doshas, or functional energies, made from the five elements. Everyone has all three, in a unique proportion.</p>
<h3>Vata – air and space</h3>
<p>Vata governs movement: breath, circulation, nerve impulses and thought. When balanced, vata brings creativity and enthusiasm. When out of balance it may show up as restlessness, anxiety, dry skin, irregular digestion or difficulty sleeping.</p>
<h3>Pitta – fire and water</h3>
<p>Pitta governs transformation: digestion, metabolism and sharpness of mind. Balanced pitta brings focus, courage and leadership. Excess pitta may appear as irritability, impatience, overheating, acidity or perfectionism.</p>
<h3>Kapha – earth and water</h3>
<p>Kapha governs structure and stability: strength, immunity and lubrication of the joints. Balanced kapha brings calm, loyalty and endurance. Excess kapha may feel like heaviness, sluggishness, congestion or lack of motivation.</p>

<h2>How Ayurvedic yoga adapts your practice</h2>
<p>The principle is simple: <strong>like increases like, and opposites balance</strong>. A practice that is fast and heating suits a sluggish kapha morning but may aggravate a fiery pitta afternoon.</p>
<h3>Practice for balancing vata</h3>
<ul>
  <li>Slow, steady, grounding sequences with longer holds.</li>
  <li>Standing poses such as mountain, warrior II and tree; forward bends; gentle hip openers.</li>
  <li>Warmth and routine – practise at the same time each day.</li>
  <li>Breathing: slow abdominal breathing and nadi shodhana.</li>
  <li>A long, supported relaxation at the end.</li>
</ul>
<h3>Practice for balancing pitta</h3>
<ul>
  <li>Cooling, non-competitive practice at a moderate pace – effort without strain.</li>
  <li>Forward bends, twists, side bends and gentle heart-opening poses.</li>
  <li>Avoid practising in the midday heat – very relevant in the UAE summer.</li>
  <li>Breathing: cooling breaths such as sheetali or sheetkari, learned with a teacher.</li>
</ul>
<h3>Practice for balancing kapha</h3>
<ul>
  <li>Energising, flowing practice with steady rhythm – for example Sun Salutations.</li>
  <li>Backbends, standing sequences and balancing poses that build heat and lightness.</li>
  <li>Early-morning practice to shake off heaviness.</li>
  <li>Breathing: invigorating practices such as kapalabhati, only after learning them safely.</li>
</ul>

<h2>Daily routine (dinacharya)</h2>
<p>Ayurveda places great importance on daily rhythm. Simple habits support every dosha:</p>
<ul>
  <li>Wake at a regular time, ideally around sunrise.</li>
  <li>Drink a glass of warm water on waking.</li>
  <li>Move your body – yoga, walking or both.</li>
  <li>Eat your main meal at midday, when digestion is strongest, and keep dinner lighter and earlier.</li>
  <li>Wind down in the evening with less screen time, gentle stretches or meditation.</li>
</ul>

<h2>Living in balance in the UAE climate</h2>
<p>The hot months in {AREAS} naturally increase pitta, while long hours in strong air-conditioning and frequent travel can aggravate vata. Practically, that might mean choosing calmer, cooling practices in summer, staying well hydrated, favouring fresh, seasonal foods and keeping a steady routine even when life is busy. In the cooler winter months, a more energetic practice outdoors in the early morning can feel wonderful.</p>

<h2>Where does Panchakarma fit?</h2>
<p>Panchakarma (“five actions”) is a traditional Ayurvedic cleansing programme. It should only be undertaken under the supervision of a qualified Ayurvedic practitioner. Yoga, breathing and lifestyle guidance can complement such a programme and support you afterwards. Read more on our <a href="{R}ayurvedic.php">Ayurvedic yoga page</a>.</p>

<h2>How to recognise your dominant dosha</h2>
<p>A qualified practitioner considers many factors, but a few everyday clues can give you a starting point:</p>
<ul>
  <li><strong>Vata-dominant</strong> people are often slim, quick-moving and quick-thinking, enjoy change and variety, and tend to feel the cold.</li>
  <li><strong>Pitta-dominant</strong> people often have a medium, athletic build, a strong appetite, a sharp, goal-driven mind and dislike hot weather.</li>
  <li><strong>Kapha-dominant</strong> people often have a sturdy build, steady energy and excellent stamina, a calm temperament and enjoy routine and comfort.</li>
</ul>
<p>Most people are a combination of two doshas. Your <em>constitution</em> (prakriti) stays the same through life, while your <em>current state</em> (vikriti) changes with season, age, stress and routine – which is why the same person may need a calming practice one month and an energising one the next.</p>
<h3>A balanced practice for everyone</h3>
<p>If you are unsure of your dosha, choose a balanced practice: a gentle warm-up, a few Sun Salutations at a comfortable pace, standing poses, a twist, a forward bend, a short inversion such as legs-up-the-wall, and a long relaxation. Finish with five minutes of slow breathing. This simple structure suits almost everyone and is an excellent foundation to personalise later.</p>

<h2>Ayurvedic yoga with Briti Yoga in {AREAS}</h2>
<p>At Briti Yoga, Brinda Tamilarasan begins with a conversation about your health, lifestyle, diet and routine to understand your dosha balance. Your sessions then combine suitable asanas, pranayama and practical lifestyle suggestions. Sessions are available one-on-one, at home or online across {AREAS}. <a href="{R}contact.php">Contact us</a> for a free consultation.</p>
<p class="post-note">Ayurvedic yoga is a complementary wellbeing approach and not a substitute for medical care. Please consult your doctor before making changes if you have a medical condition or take medication.</p>
HTML
],

/* ------------------------------------------------------------------ */
[
    'slug'       => 'benefits-of-yoga-therapy',
    'title'      => 'What Is Yoga Therapy? Benefits and What to Expect in a Session',
    'meta_title' => 'Yoga Therapy in {CITY}: Benefits & What to Expect',
    'meta_desc'  => 'How yoga therapy differs from a regular class, who it can help, the benefits and what happens in a first session. Briti Yoga, {AREAS}.',
    'date'       => '2026-11-02',
    'category'   => 'Yoga Therapy',
    'image'      => 'images/gallery/20.jpg',
    'image_alt'  => 'Yoga practitioner seated in a gentle twist on a mat by the sea',
    'excerpt'    => 'Yoga therapy adapts yoga to the individual – their body, health history and goals. Here is how it differs from a regular class and what to expect.',
    'body'       => <<<'HTML'
<p>Most yoga classes teach one sequence to a room full of people. Yoga therapy turns that around: it starts with the individual – their body, their health history, their lifestyle and their goals – and adapts the tools of yoga to suit them. For people managing pain, stress or a long-term condition, that difference can be what makes yoga safe, enjoyable and sustainable.</p>

<h2>Yoga therapy vs. a regular yoga class</h2>
<ul>
  <li><strong>Assessment first:</strong> a therapeutic session begins with questions about your health, routine and goals, and often simple movement and breathing observations.</li>
  <li><strong>Personalised practice:</strong> poses, breathing and relaxation are chosen and modified for you; props are used freely.</li>
  <li><strong>Progress over time:</strong> the practice evolves as your body responds.</li>
  <li><strong>Home practice:</strong> you usually receive a short routine to practise between sessions.</li>
  <li><strong>Teamwork:</strong> yoga therapy complements medical care and works alongside your doctor or physiotherapist – it never replaces them.</li>
</ul>

<h2>Who can yoga therapy help?</h2>
<p>People come to therapeutic yoga for many reasons, including:</p>
<ul>
  <li>Everyday back, neck and shoulder stiffness, often linked to desk work.</li>
  <li>Stress, poor sleep and feeling constantly “switched on”.</li>
  <li>Returning to movement after an injury or illness, once cleared by a doctor.</li>
  <li>Lifestyle-related concerns such as weight management or low energy.</li>
  <li>Supporting general wellbeing during pregnancy and after birth, with medical approval.</li>
  <li>Older adults who want to stay mobile, steady and independent.</li>
</ul>

<h2>Benefits people commonly notice</h2>
<h3>Physical</h3>
<ul>
  <li>Improved mobility and flexibility in stiff joints.</li>
  <li>Better posture and body awareness.</li>
  <li>Stronger postural and core muscles.</li>
  <li>Better balance – especially valuable as we age.</li>
</ul>
<h3>Mental and emotional</h3>
<ul>
  <li>A calmer response to stress through breath awareness.</li>
  <li>Better quality rest and relaxation.</li>
  <li>A sense of agency – tools you can use yourself, every day.</li>
</ul>
<p>Results vary from person to person and depend on regular practice. A responsible teacher will never promise a cure.</p>

<h2>The tools of yoga therapy</h2>
<h3>Asana (postures)</h3>
<p>Chosen and modified to build strength and mobility where you need it, while avoiding movements that aggravate your condition.</p>
<h3>Pranayama (breathing)</h3>
<p>Breathing practices help regulate energy and calm the nervous system. Slow exhalations are a simple, powerful starting point.</p>
<h3>Relaxation and meditation</h3>
<p>Guided relaxation (such as yoga nidra) and meditation help release tension and improve rest.</p>
<h3>Lifestyle guidance</h3>
<p>Small changes to routine, sleep, posture at work and – in an Ayurvedic approach – diet can support what happens on the mat.</p>
<h3>Complementary healing</h3>
<p>Some practitioners, including Briti Yoga, also offer sound healing and pranic healing as gentle, complementary relaxation practices. Learn more on our <a href="{R}therapy.php">therapy and healing page</a>.</p>

<h2>What happens in your first session</h2>
<ol>
  <li><strong>Conversation:</strong> your health history, current concerns, medication, lifestyle and goals. Bring any relevant reports.</li>
  <li><strong>Observation:</strong> how you stand, move and breathe.</li>
  <li><strong>Gentle practice:</strong> a short, safe sequence to see how your body responds.</li>
  <li><strong>Plan:</strong> recommendations for session frequency and a simple home practice.</li>
</ol>
<p>Wear comfortable clothes, avoid a heavy meal for two hours beforehand and tell your teacher about any pain during the session.</p>

<h2>How to choose a yoga therapist</h2>
<ul>
  <li>Look for substantial training beyond a basic teacher course, and ongoing study.</li>
  <li>Expect detailed questions about your health – that is a good sign.</li>
  <li>Be wary of anyone promising cures or advising you to stop medical treatment.</li>
  <li>Choose someone you feel comfortable talking to openly.</li>
</ul>

<h2>How long before you notice a difference?</h2>
<p>Everyone responds differently, but many people notice small changes – easier breathing, better sleep, less stiffness on waking – within a few weeks of regular practice. Deeper changes in strength, posture and habits take longer and depend on consistency between sessions. That is why yoga therapy usually works in blocks of sessions, with a home routine in between, rather than as a one-off appointment.</p>
<h3>Online or in person?</h3>
<p>In-person sessions allow hands-on observation and are ideal at the start. Online sessions work well once you know your routine, or when travel is difficult. Many students in {AREAS} combine the two – for example, a home visit every few weeks and short online check-ins in between.</p>
<h3>Practising safely at home</h3>
<ul>
  <li>Practise on a non-slip surface with enough space to lie down and stretch your arms.</li>
  <li>Keep your sequence exactly as prescribed until your teacher progresses it.</li>
  <li>Stop and make a note if a pose causes pain, dizziness or numbness, and mention it in your next session.</li>
  <li>Stay hydrated and avoid practising straight after a large meal.</li>
</ul>

<h2>Therapeutic yoga with Briti Yoga in {AREAS}</h2>
<p>Brinda Tamilarasan’s training includes 300 hours of advanced yoga teacher training with Kaya Yoga, studies with S-VYASA in Bangalore – one of India’s best-known yoga universities – and Advanced Pranic Healing. Her <a href="{R}classes.php">therapeutic classes</a> are one-on-one and available across {AREAS}, at home or online.</p>
<p>Not sure if therapeutic yoga is right for you? <a href="{R}contact.php">Book a free consultation</a> and talk it through.</p>
<p class="post-note">Yoga therapy is complementary and not a substitute for diagnosis or treatment by a medical professional. Always consult your doctor before starting a new exercise programme.</p>
HTML
],

];
