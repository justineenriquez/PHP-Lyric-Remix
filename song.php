<?php

// Enriquez, Justine Paul A.
// WD-201

// String Variables
$favoritesong = "Had Me By Halftime";
$artist = "Morgan Wallen";
$mood = "Romantic";

// Numeric Variables + Operators
$verseCount = 2;
$bridgeCount = 1;
$repeatChorus = 1 + 2;
$totalSections = $verseCount + $bridgeCount + $repeatChorus;

// Arrays 
$nouns = ["baby", "you", "me", "jersey", "football", "smile", "ticket"];
$verbs = ["catching", "singing", "tossing", "watching", "holding", "scored"];
$adjectives = ["extra", "home", "first", "last", "good", "free", "country"];

// Song Sections
$verse1 = [
    "You were talkin' trash, we were $verbs[2] bags",
    "When I $verbs[0] your name at a corn hole game",
    "September Saturday in Rocky Top",
    "On top of G10 parking lot",
    "Said $nouns[0], where you sitting? I got an $adjectives[0] $nouns[6]",
    "It's right on the 50",
];

$chorus1 = [
    "You had a 16 $adjectives[1] team $nouns[3] on",
    "$verbs[1] every word to the fight song",
    "Had your airplane bottles from your purse out",
    "Had a $adjectives[6] mile $nouns[5] every $adjectives[2] down",
    "Last thing on $nouns[2]'s mind was the $nouns[4]",
    "$verbs[3] $nouns[1] girl like it's gonna be a $adjectives[4] fall",
    "You would've thought that post-game kiss would've made $nouns[2] wanna make $nouns[1] mine",
    "But $nouns[1] had $nouns[2] by halftime"
];

$verse2 = [
    "They sent out the Pride of the Southland band",
    "And all $nouns[2] could think about was $verbs[4] your hand",
    "Was just gonna catch it on a couch TV",
    "And $adjectives[3] second $verbs[5] a couple tickets for $adjectives[5]",
    "But {$nouns[0]} I'd have paid anything to see"
];

$chorus2 = [
    "That 16 $adjectives[1] team $nouns[3] on, $verbs[1] every word to the fight song",
    "Had your airplane bottles from your purse out",
    "Had a $adjectives[6] mile $nouns[5] every $adjectives[2] down",
    "Last thing on my mind was the $nouns[4]",
    "Watching you girl like it's gonna be a $adjectives[4] fall",
    "You would've thought that post-game kiss would've made me wanna make you mine",
    "But you had me by halftime",
    "You had me by halftime",
    "You had me by halftime"
];

$bridge = [
    "Now every time the leaves start fallin' down",
    "I get to thinkin' 'bout $nouns[1]"
];

// Type Juggling
$juggling1 = "5" + 5; 
$juggling2 = "Halftime " . 2; 
?>

<!DOCTYPE html>
<html>
<body>

<h1><?= $favoritesong ?></h1>
<p>By <?= $artist ?></p>
<p>Mood: <?= $mood ?></p>
<p>Total Song Sections: <?= $totalSections ?></p>
    <style>
        body {
            background-color: white;
            text-align: center;
        }
    </style>
    <h2>Verse 1</h2>
    <p><?= $verse1[0] ?></p>
    <p><?= $verse1[1] ?></p>
    <p><?= $verse1[2] ?></p>
    <p><?= $verse1[3] ?></p>
    <p><?= $verse1[4] ?></p>
    <p><?= $verse1[5] ?></p>

    <h2>Chorus</h2>
    <?php foreach ($chorus1 as $line) echo "<p>$line</p>"; ?>

    <h2>Verse 2</h2>
    <?php foreach ($verse2 as $line) echo "<p>$line</p>"; ?>

    <h2>Chorus</h2>
    <?php foreach ($chorus2 as $line) echo "<p>$line</p>"; ?>

    <h2>Bridge</h2>
    <?php foreach ($bridge as $line) echo "<p>$line</p>"; ?>

    <h2>Final Chorus</h2>
    <?php foreach ($chorus1 as $line) echo "<p>$line</p>"; ?>

    <h2>Type Juggling Examples</h2>
    <p><?= $juggling1 ?></p>
    <p><?= $juggling2 ?></p>

</body>
</html>