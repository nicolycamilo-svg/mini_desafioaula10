<?php include 'config.php'; // Inclui o arquivo ?>
<!DOCTYPE html>
<html lang="pt-br">
<body style="background: <?php echo $tema === 'escuro' ? '#222' : '#fff'; ?>; color: <?php echo $tema === 'escuro' ? '#fff' : '#222'; ?>;">
    
    <h2>Usuário da Sessão: <?php echo $_SESSION['usuario']; ?></h2>
    <p>Tema salvo no Cookie: <strong><?php echo $tema; ?></strong></p>

    <a href="?tema=claro">Modo Claro</a> | 
    <a href="?tema=escuro">Modo Escuro</a>

</body>
</html> 



