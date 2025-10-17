<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Таблица для фильтра по статусу</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: center;
        }
        select {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h2>Список сделок</h2>

    <label for="statusFilter">Фильтр по статусу:</label>
    <select id="statusFilter">
        <option value="all">Все</option>
        <option value="WON">WON</option>
        <option value="LOSE">LOSE</option>
        <option value="IN_PROGRESS">IN_PROGRESS</option>
    </select>

    <table id="dealsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Статус</th>
                <th>Сумма</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <script>
        const deals = <?php echo json_encode($deals, JSON_UNESCAPED_UNICODE); ?>;

        function renderTable(filter) {
            const tbody = $("#dealsTable tbody");
            tbody.empty();

            const filteredDeals = filter === "all" 
                ? deals 
                : deals.filter(d => d.status === filter);

            filteredDeals.forEach(deal => {
                tbody.append(`
                    <tr>
                        <td>${deal.id}</td>
                        <td>${deal.title}</td>
                        <td>${deal.status}</td>
                        <td>${deal.amount}</td>
                    </tr>
                `);
            });
        }

        $("#statusFilter").on("change", function() {
            renderTable($(this).val());
        });
        renderTable("all");
    </script>
</body>
</html>
