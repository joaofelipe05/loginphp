<?php 
    session_start();
    if(empty($_SESSION)){
        print "<script>location.href='index.php';</script>";

    }
    

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar navbar light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand">Sistema X</a>
        <?php 
            print "Olá, " .$_SESSION["nome"];
            print "<a href='logout.php' class=btn btn-danger'>Sair</a>";
        ?>
    </div>
    </nav>
</body>

</html>