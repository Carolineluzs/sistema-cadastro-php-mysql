<?php
include_once('config.php');

$sql = "SELECT * FROM usuarios";
$result = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html>
<body>

<h2>Lista de Clientes</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Telefone</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['nome']."</td>
            <td>".$row['email']."</td>
            <td>".$row['telefone']."</td>
          </tr>";
}
?>

</table>

</body>
</html>