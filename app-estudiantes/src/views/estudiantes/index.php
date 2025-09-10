<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border = "1">
        <tr>
            <th> ID</th> 
            <th>Nombre</th>
            <th>Apellido Paterno</th>
            <th>Apellido Materno</th>
            <th>Run</th>
            <th>Curso</th>
        </tr>
        <?php foreach($estudiantes as $e) { ?>
            <tr>
                <th><?php echo $e->estudiante_id ?></th>
                <th><?php echo $e->nombre ?></th>
                <th><?php echo $e->apellido1 ?></th>
                <th><?php echo $e->apellido2 ?></th>
                <th><?php echo $e->run ?></th>
                <th><?php echo $e->curso ?></th>
            </tr>
        <?php } ?>
    </table>
</body>
</html>