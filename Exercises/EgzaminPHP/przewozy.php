<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Firma Przewozowa</title>
    <link rel='stylesheet' type='text/css' href='styles.css'>
</head>
<body>
    <header>
        <h1>Firma przewozowa Półdarmo</h1>
    </header>
    <nav>
        <a href="kw1.png">kwerenda1</a>
        <a href="kw2.png">kwerenda2</a>
        <a href="kw3.png">kwerenda3</a>
        <a href="kw4.png">kwerenda4</a>
    </nav>
    <main>
        <section id="sekcjaLewa">
            <h2>Zadania do wykonania</h2>
            <table>
                <tr>
                    <th>Zadanie do wykonania</th>
                    <th>Data realizacji</th>
                    <th>Akcja</th>
                </tr>
                    <?php
                        $db = mysqli_connect('localhost','root','','przewozy');

                        if (isset($_GET['id'])) {
                            $id = (int)($_GET['id']);
                            $query = 'DELETE FROM zadania WHERE id_zadania = ' . $id . ';';
                            mysqli_query($db, $query);
                        }

                        if(isset($_POST['doWykonania']) && isset($_POST['dataRealizacji'])){
                            $query = 'INSERT INTO zadania VALUES (NULL, "'. $_POST['doWykonania'] . '", "'. $_POST['dataRealizacji'] . '", 1);';
                             mysqli_query($db, $query);
                        }

                        $query = mysqli_query($db,'SELECT id_zadania, zadanie, data  FROM zadania;');
                        
                        while($row = mysqli_fetch_array($query)){
                            echo '<tr>';
                            echo '<td>' . $row['zadanie'] . '</td>';
                            echo '<td>' . $row['data'] . '</td>';
                            echo '<td><a href="?id='.$row['id_zadania'].'">Usuń</a></td>';
                            echo '</tr>';
                        }

                mysqli_close($db);


                    ?>
            </table>
            <form method="POST">
                <label for="doWykonania">Zadanie do wykonania:</label>
                <input id="doWykonania" name="doWykonania" type="text"><br>
                <label for="dataRealizacji" >Data realizacji:</label>
                <input id="dataRealizacji" type="date" name="dataRealizacji">
                <input type="submit" value="Dodaj">
            </form>


        </section>
        <section id="sekcjaPrawa">
            <img src="auto.png" alt="auto firmowe">
            <h3>Nasza specjalność</h3>
            <ul>
                <li>Przeprowadzki</li>
                <li>Przewóz mebli</li>
                <li>Przesyłki gabarytowe</li>
                <li>Wynajem pojazdów</li>
                <li>Zakupy towarów</li>
            </ul>
        </section>
    </main>
    <footer>
        <p>Stronę wykonał: 24</p>
    </footer>
</body>
</html>
