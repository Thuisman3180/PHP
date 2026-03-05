<?php
$magic8ball= [
    "Ja",
    "Nee",
    "Misschien",
    "Oke",
    "Vraag maar aan Thomas",
    "Zouden de buren dan nog wel van je houden?",
    "Stuur maar door naar de servicedesk"
];


echo "Magic 8 Ball zegt: ".$magic8ball[rand(0,count($magic8ball)-1)];
?>
