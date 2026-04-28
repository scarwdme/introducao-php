<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $data = $_POST["data"];
    $compromisso = $_POST["compromisso"];

    echo "<div class='resultado'>";
    echo "<h3>Agenda do dia:</h3>";
    echo "Nome: $nome<br>";
    echo "Email: $email<br>";
    echo "Data: $data<br>";
    echo "Compromisso: $compromisso<br>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agenda Estudantil</title>
    <style>
        body {
            background-color: #22580b;
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            color: #22580b;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #22580b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #145a45;
        }

        .resultado {
            background: #ffffff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Agenda Estudantil</h2>

    <form method="POST">
        Nome:<br>
        <input type="text" name="nome" required>

        Email:<br>
        <input type="email" name="email" required>

        Data:<br>
        <input type="date" name="data" required>

        Compromisso:<br>
        <textarea name="compromisso" required></textarea>

        <button type="submit">Salvar</button>
    </form>
</div>

</body>
</html>