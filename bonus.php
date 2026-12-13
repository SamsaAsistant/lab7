<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Бонусне завдання - ЛР7</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e8eef5;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #263b5e;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 25px 0;
        }

        button {
            background: #3867b2;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 7px;
            cursor: pointer;
        }

        button:hover {
            background: #24477e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #3867b2;
            color: white;
        }

        tr:nth-child(even) {
            background: #eef3fa;
        }

        #message {
            margin-top: 15px;
            color: #3867b2;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Динамічна таблиця персонажів</h1>

    <div class="buttons">
        <button id="refresh">Оновити дані</button>
        <button id="sortName">Сортувати за іменем</button>
        <button id="sortAffiliation">Сортувати за фракцією</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>Ім'я персонажа</th>
                <th>Фракція</th>
            </tr>
        </thead>

        <tbody id="characterTable">
        </tbody>
    </table>

    <p id="message"></p>

</div>

<script>
$(document).ready(function() {

    var characters = [];
    var nameAscending = true;
    var affiliationAscending = true;

    // Завантаження даних із JSON-файлу
    function loadData() {

        $("#message").text("Завантаження даних...");

        $.ajax({
            url: "characters.json",
            method: "GET",
            dataType: "json",

            success: function(data) {

                characters = data;

                displayData();

                $("#message").text("Дані успішно завантажено!");
            },

            error: function() {

                $("#message").text("Помилка завантаження JSON-файлу.");

            }
        });
    }

    // Виведення даних у таблицю
    function displayData() {

        var table = $("#characterTable");

        table.empty();

        characters.forEach(function(character) {

            var row = $("<tr>");

            $("<td>").text(character.name).appendTo(row);
            $("<td>").text(character.affiliation).appendTo(row);

            table.append(row);

        });
    }

    // Оновлення таблиці
    $("#refresh").click(function() {

        loadData();

    });

    // Сортування за іменем
    $("#sortName").click(function() {

        characters.sort(function(a, b) {

            return nameAscending
                ? a.name.localeCompare(b.name)
                : b.name.localeCompare(a.name);

        });

        nameAscending = !nameAscending;

        displayData();

    });

    // Сортування за фракцією
    $("#sortAffiliation").click(function() {

        characters.sort(function(a, b) {

            return affiliationAscending
                ? a.affiliation.localeCompare(b.affiliation)
                : b.affiliation.localeCompare(a.affiliation);

        });

        affiliationAscending = !affiliationAscending;

        displayData();

    });

    // Початкове завантаження
    loadData();

});
</script>

</body>
</html>
