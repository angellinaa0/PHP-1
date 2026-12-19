<?php

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

$byeCount = 0;

while (true) {
    echo "> ";
    $message = trim(fgets(STDIN));

    if ($message === "ПОКА!") {
        $byeCount++;

        if ($byeCount === 3) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
            break;
        } else {
            $year = rand(1930, 1950);
            echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
        }

    } elseif (str_ends_with($message, "!")) {
        $byeCount = 0;
        $year = rand(1930, 1950);
        echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";

    } else {
        $byeCount = 0;
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}

?>