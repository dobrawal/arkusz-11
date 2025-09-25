<html lang="pl">
    <head>
        <meta charset="utf8">
        <title>wolontariat</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <header>
        <h1>KONKURS-WOLONTARIAT SZKOLNY</h1>
    </header>
    <main>
        <section id="left">
            <h3>Konkursowe nagrody</h3>
            <button onclick="location.reload()">Losuj nowe nagrody</button>
            <table>
                <tr>
                    <th>Nr.</th>
                    <th>Nazwa</th>
                    <th>Opis</th>
                    <th>Wartość</th>
                </tr>
        <?php
             $db=mysqli_connect('localhost','root','','konkurs');
             $zapytanie1="select nazwa, opis ,cena from nagrody GROUP by rand() limit 5;";
             $wynik=mysqli_query($db,$zapytanie1);

             $i=1;
             while($w=mysqli_fetch_array($wynik))
             {
                echo "<tr>";
                echo "<td>". $i ."</td>";
                echo "<td>". $w['nazwa'] ."</td>";
                echo "<td>". $w['opis'] ."</td>";
                echo "<td>". $w['cena'] ."</td>";
                echo "</tr>";
                $i++;
             }

             mysqli_close($db);
        ?>
            </table>
        </section>
        <section id="right">
            <h4>Polecane linki</h4>
            <ul>
                <li><a href="">Kwerenda 1</a></li>
                <li><a href="">Kwerenda 2</a></li>
                <li><a href="">Kwerenda 3</a></li>
                <li><a href="">Kwerenda 4</a></li>
            </ul>
        </section>
    </main>
    <footer>
        <p>Numer:</p>
    </footer>
    </body>
</html>