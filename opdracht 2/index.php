<html>
<body>

<?php

$headername = "kopje";

$kopjes = array("<h1>$headername 1</h1>", "<h2>$headername 2</h2>", "<h3>$headername 3</h3>", "<h4>$headername 4</h4>", "<h5>$headername 5</h5>", "<h6>$headername 6</h6>");

foreach ($kopjes as $x) {
    echo $x;

}

foreach (array_reverse($kopjes) as $x) {
    echo $x;
}

?>


</body>
</html>