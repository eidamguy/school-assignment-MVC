<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>CatsSSSSSSSSSSSSS</h1>
    <table>
        <?php foreach($this->data as $value): ?>
        <tr>
            <td><?= $value["id"]; ?></td>
            <td><?= $value["name"]; ?></td>
            <td><?= $value["age"]; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>