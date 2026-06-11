
<!DOCTYPE html>
<html lang="cs">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Výpis osob</title>
</head>
<body>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Jméno</th>
                <th>Příjmení</th>
                <th>Věk</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $pripojeni = new mysqli(
                "localhost", 
                "root", 
                "", 
                "pokus");
            

            $vysledek = $pripojeni->query("SELECT * FROM osoba");

            while($radek = $vysledek->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($radek["jmeno"]) . "</td>";
                echo "<td>" . htmlspecialchars($radek['prijmeni']) . "</td>";
                echo "<td>" . htmlspecialchars($radek['vek']) . "</td>";
                echo "</tr>";
            }
            
            $pripojeni->close();
        ?>
        </tbody>
    </table>
</div>

</body>
</html>