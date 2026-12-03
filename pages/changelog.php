<?php require_once __DIR__ . '/../includes/staging-gate.php'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="A history of updates to the NewHydrogen website.">
    <meta name="robots" content="noindex">
    <link rel="icon" type="image/png" href="/assets/images/favicon.png">
    <link rel="stylesheet" href="/assets/css/style.css">
    <title>Changelog | NewHydrogen</title>
    <style>
        body { background: #f5f8f7; color: #091113; font-family: Manrope, sans-serif; }
        .changelog-header { background: #fff; border-bottom: 1px solid #dce6e1; }
        .changelog-header-inner {
            max-width: 1320px; margin: 0 auto; padding: 1.5rem clamp(1rem, 3vw, 2rem);
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .changelog-logo { display: block; width: min(12rem, 55vw); height: auto; }
        .changelog-home { color: #176840; font-size: 1rem; font-weight: 700; }
        .changelog-home:hover { text-decoration: underline; }
        .changelog-main { max-width: 56rem; margin: 0 auto; padding: clamp(3rem, 8vw, 6rem) clamp(1rem, 4vw, 2rem); }
        .changelog-main h1 { font-size: clamp(2.75rem, 7vw, 4.5rem); font-weight: 700; letter-spacing: -.045em; line-height: 1; }
        .changelog-intro { margin-top: 1rem; font-size: 1.125rem; color: #40554b; }
        .changelog-list { margin-top: 2rem; border: 1px solid #dce6e1; border-radius: 1rem; background: #fff; }
        .changelog-list li { display: grid; grid-template-columns: 6rem minmax(0, 1fr); gap: 1rem; padding: 1.5rem clamp(1.125rem, 4vw, 2rem); }
        .changelog-list li + li { border-top: 1px solid #dce6e1; }
        .changelog-list h2 { font-size: 1rem; font-weight: 800; color: #176840; }
        .changelog-list p { font-size: 1rem; line-height: 1.6; }
        @media (max-width: 480px) { .changelog-list li { grid-template-columns: 1fr; gap: .25rem; } }
    </style>
</head>
<body>
    <header class="changelog-header">
        <div class="changelog-header-inner">
            <a href="/"><img class="changelog-logo" src="/assets/images/logo-dark-bigh-aug-27-a.svg" alt="NewHydrogen home"></a>
            <a class="changelog-home" href="/">Home</a>
        </div>
    </header>
    <main class="changelog-main">
        <h1>Changelog</h1>
        <p class="changelog-intro">A history of updates to the NewHydrogen website.</p>
        <ol class="changelog-list" reversed>
            <li><h2>Version 16</h2><p>Added an interactive global hydrogen demand map and 22 country profiles above the existing Market page sections.</p></li>
            <li><h2>Version 15</h2><p>Updated the About page introduction and ThermoLoop® overview.</p></li>
            <li><h2>Version 14</h2><p>Reduced the width of the homepage explainer video and Breaking News card by another 20%.</p></li>
            <li><h2>Version 13</h2><p>Made the homepage explainer video and Breaking News card 10% narrower.</p></li>
            <li><h2>Version 12</h2><p>Brightened the red on the Breaking News label and Read More button.</p></li>
            <li><h2>Version 11</h2><p>Changed the homepage Breaking News label to red.</p></li>
            <li><h2>Version 10</h2><p>Changed the Breaking News Read More button to red with white text.</p></li>
            <li><h2>Version 9</h2><p>Restyled the homepage Breaking News card to match NewHydrogen’s green accents, typography, and feature cards.</p></li>
            <li><h2>Version 8</h2><p>Revised the fourth homepage bullet and mission statement, and added a Breaking News card below the explainer video.</p></li>
            <li><h2>Version 7</h2><p>Added the homepage market-opportunity copy, specified natural gas as a fossil fuel feedstock, and reordered the words in the “Water + Heat” card heading.</p></li>
            <li><h2>Version 6</h2><p>Increased the homepage headline’s font size by 7%.</p></li>
            <li><h2>Version 5</h2><p>Added this changelog and linked it from the homepage footer.</p></li>
            <li><h2>Version 4</h2><p>Removed the Special Report announcement and webinar video from the homepage.</p></li>
            <li><h2>Version 3</h2><p>Changed the homepage headline from “Using Heat and Water” to “Using Water and Heat.”</p></li>
            <li><h2>Version 2</h2><p>Rebuilt the secondary pages from the original templates, restored 20 missing routes, and removed the extra footer from press releases.</p></li>
            <li><h2>Version 1</h2><p>Imported the original website and published the private demo.</p></li>
        </ol>
    </main>
</body>
</html>
