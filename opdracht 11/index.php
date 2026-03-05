<?php
$pokemon = array(
    array("Pokémon Red", "Start your journey in Kanto, catch Pokémon, and become Champion (red version exclusives).", "download.jpg"),
    array("Pokémon Blue", "Kanto adventure like Red with different version-exclusive Pokémon", "download (1).jpg"),
    array("Pokémon Gold", "Explore Johto, discover 100 new Pokémon, and enjoy day/night cycles and breeding.", "download (2).jpg"),
);
?>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
    <tr>
        <th>Titel</th>
        <th>Omschrijving</th>
        <th>Afbeelding</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($pokemon as $poke): ?>
        <tr>
            <td><?php echo $poke[0]; ?></td>
            <td><?php echo $poke[1]; ?></td>
            <td><img src="<?php echo $poke[2]; ?>" alt="<?php echo $poke[0]; ?>" style="width:100px;"></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
