
<?php 
    $title = "TAKE ALL THE LOVE";
    $artist = "Athur Nery";

    $verseCount = 3;
    $chorusCount = 2;

    // repeating nouns
    $nounLove = "love";
    $nounDays = "days";
    $nounLies = "lies";
    $nounlips = "lips";
    $nounOptions = "options";

    // repeating verbs
    $verbTake = "Take";
    $verbGive = "give";
    $verbLive = "live";
    $verbKeep = "keep";
    $verbCome = "come";
    $verbVisit = "visit";
    $verbTaste = "taste";
    $verbCount = "count";
    $verbMatter = "matter";

    $noun = [
        "romance",
        "Label",
        "actions",
        "us",
        "wish",
        "heart",
        "sleeve",
        "heavens",
        "desires"
    ];

    $verb = [
        "see",
        "cravin'",
        "denying",
        "controlling",
        "waiting",
        "beggin'",
        "tolerating",
        "wanting",
        "Leave",
        "coming",
        "suffocated",
        "got"
    ];

    $verse1 = [
        "You′ll be safe in my " . $noun[0] . ", babe",
        "" . $noun[1] . " fading, but I " . $verb[0] . " you " . $verb[1] . "for more",
        "You're" . $verb[2] . "it, but you ain't" . $verb[3] . "your" . $noun[2],
        "Keep me guessing, but don′t " . $verbKeep . " me" . $verb[4] . "for" . $noun[3]
    ];

    $verse2 = [
        "Got my " . $noun[5] . " on my" . $noun[6],
        "I'm " . $verb[5] . " the " . $noun[7] . " to be good to me",
        "Are you obsessive, " . $nounLove . "? Hmm",
        "'Cause I′m " . $verb[6] . " all of your " . $noun[8],
        "I'll keep you " . $verb[7] . " me more, ooh",
        $verb[8] . ", but I'll " . $verbKeep . " you " . $verb[9],
        "I′m sure it's my " . $nounLove . " that got you " . $verb[10]
    ];

    $verse3 = [
        "You " . $verbCome . " over but not too often",
        "You don't " . $verbVisit . " ′cause you got more " . $nounOptions,
        "You " . $verbCome . " over but not too often",
        "You don't " . $verbVisit . " 'cause you got more " . $nounOptions
    ];

    $chorus = [
        "Oh, I " . $verbLive . " to appreciate you",
        $verbTake . " all the " . $nounLove . " that I " . $verbGive ,
        "All that I " . $noun[4] . " is for you to " . $verbTake . " me",
        "But I " . $verbTaste . " the " . $nounLies . " on your " . $nounlips,
        "I " . $verbCount . " the " . $nounDays . " when we′re in " . $nounLove,
        "'Cause I only " . $verbMatter . " when he′s not around",
        "Oh, but I " . $verbLive . " to appreciate you",
        $verbTake . " all the " . $nounLove . " that I " . $verbGive
    ];

    $section = [
        $verse1 = [
            "You′ll be safe in my " . $noun[0] . ", babe",
            "" . $noun[1] . "fading, but I " . $verb[0] . " you " . $verb[1] . "for more",
            "You're" . $verb[2] . "it, but you ain't" . $verb[3] . "your" . $noun[2],
            "Keep me guessing, but don′t " . $verbKeep . " me" . $verb[4] . "for" . $noun[3]
        ],
        $verse2 = [
            "Got my " . $noun[5] . " on my" . $noun[6],
            "I'm " . $verb[5] . " the " . $noun[7] . " to be good to me",
            "Are you obsessive, " . $nounLove . "? Hmm",
            "'Cause I′m " . $verb[6] . " all of your " . $noun[8],
            "I'll keep you " . $verb[7] . " me more, ooh",
            $verb[8] . ", but I'll " . $verbKeep . " you " . $verb[9],
            "I′m sure it's my " . $nounLove . " that got you " . $verb[10]
        ],
        $verse3 = [
            "You " . $verbCome . " over but not too often",
            "You don't " . $verbVisit . " ′cause you got more " . $nounOptions,
            "You " . $verbCome . " over but not too often",
            "You don't " . $verbVisit . " 'cause you got more " . $nounOptions
        ],
        $chorus = [
            "Oh, I " . $verbLive . " to appreciate you",
            $verbTake . " all the " . $nounLove . " that I " . $verbGive ,
            "All that I " . $noun[4] . " is for you to " . $verbTake . " me",
            "But I " . $verbTaste . " the " . $nounLies . " on your " . $nounlips,
            "I " . $verbCount . " the " . $nounDays . " when we′re in " . $nounLove,
            "'Cause I only " . $verbMatter . " when he′s not around",
            "Oh, but I " . $verbLive . " to appreciate you",
            $verbTake . " all the " . $nounLove . " that I " . $verbGive
        ]
    ];

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Song Lyrics</title>

        <style>
            .container {
                width: 100%;
                height: auto;
                margin: auto;
                text-align: center;
                background-color: grey;
            }

            section {
                margin: 0 37%;
                padding: 10px auto;
                text-align: center;
                border-radius: 12px;
                background-color: black;
            }

            #artist {
                color: black;
            }
            h2 {
                padding: 5px auto 0 auto;
                color: white;
            }

            p {
                padding-bottom: 10px;
                color: white;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <h1>Title: <?= $title ?></h1>
            <p id="artist">Artist: <?= $artist?></p>

            <section>
                <h2>Verse 1</h2>
                <?php foreach ($section[0] as $line) {
                    echo "<p>$line</p>";
                } ?>
            </section>

            <section>
                <h2>Chorus 1</h2>
                <?php foreach ($section[3] as $line) {
                    echo "<p>$line</p>";
                } ?>
            </section>

            <section>
                <h2>Verse 2</h2>
                <?php foreach ($section[1] as $line) {
                    echo "<p>$line</p>";
                } ?>
            </section>

            <section>
                <h2>Chorus 2</h2>
                <?php foreach ($section[3] as $line) {
                    echo "<p>$line</p>";
                } ?>
            </section>

            <section>
                <h2>Verse 3</h2>
                <?php foreach ($section[2] as $line) {
                    echo "<p>$line</p>";
                } ?>
            </section>
        </div>
    </body>
</html>