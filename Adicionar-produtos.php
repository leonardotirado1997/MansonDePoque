<?php
session_start();
if (!isset($_SESSION['id'])) {
  exit();
}
require_once 'conexao.php'; // MOVER para depois da verificação de sessão

// TESTE: Verificar se a conexão está funcionando
if ($conexao->connect_error) {
  die("Erro de conexão: " . $conexao->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Adicionar produtos</title>
</head>

<body>
  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?= $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
      <?= $_SESSION['message'] ?>
      </button>
    </div>
    <?php unset($_SESSION['message']); ?>
  <?php endif; ?>
  <div class="container mt-5">
    <div class="card-form p-4 shadow-sm rounded">
      <h3 class="mb-4">Adicionar Produto</h3>
      <form action="salvar_produto.php" method="POST" enctype="multipart/form-data">
        <!-- Seção de Imagem -->
        <div class="row mb-3">
          <label class="col-sm-3 col-form-label">Imagem</label>
          <div class="col-sm-6 img-container">
            <img id="preview" src="img\imagemdefundo.jpg" alt="Prévia da imagem" class="product-image">
          </div>
        </div>

        <div class="row mb-3">
          <label class="col-sm-3 col-form-label">Selecionar imagem</label>
          <div class="col-sm-6">
            <input type="file" class="form-control" name="imagem" accept="image/*" onchange="previewImage(event)">
          </div>
        </div>

        <!-- Campos do formulário -->
        <div class="row mb-3">
          <label for="codigo" class="col-sm-3 col-form-label">Nome do produto</label>
          <div class="col-sm-9">
            <input type="text" class="form-control" id="nomeproduto" name="nomeproduto" placeholder="Ex:Boneca de porcelana Katherine's collection" required>
          </div>
        </div>

        <div class="row mb-3">
          <label for="tipo" class="col-sm-3 col-form-label">Tipo do Produto</label>
          <div class="col-sm-9">
            <input type="text" class="form-control" id="tipo" name="tipo" placeholder="Ex: Discos" required>
          </div>
        </div>
        <div class="row mb-3">
          <label for="preco" class="col-sm-3 col-form-label">Preço</label>
          <div class="col-sm-9">
            <div class="input-group">
              <span class="input-group-text">R$</span>
              <input type="number" step="0.01" class="form-control" id="preco" name="preco" placeholder="0.00" required>
            </div>
          </div>
        </div>
        <div class="row mt-6">
          <div class="col-sm-12 offset-sm-3">
            <button type="submit" class="btn btn-primary">Adicionar Produto</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <div class="container" id="tabela-produto">
    <!-- Tabela de produtos -->
    <h3 class="mt-5">Produtos disponivéis</h3>
    <?php
    // VERIFICAR primeiro se a tabela existe
    $tableCheck = $conexao->query("SHOW TABLES LIKE 'produtos'");
    if ($tableCheck->num_rows == 0) {
      echo "<div class='alert alert-danger'>A tabela 'maisonDepoque' não existe no banco de dados.</div>";
    } else {
      // Consulta corrigida - verificar o nome exato da tabela
      $query = "SELECT id, imagem, nomeproduto, tipo, preco, FROM produtos";
      $result = $conexao->query($query);

      // DEBUG: Mostrar número de resultados
      echo "<div class='alert alert-info'>Produtos encontrados: " . $result->num_rows . "</div>";

      if ($result) {
        if ($result->num_rows > 0) {
    ?>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Imagem</th>
                <th>Nome do produto</th>
                <th>Tipo</th>
                <th>Preço</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><img src='imagem.php?id=<?= $row['id'] ?>' style='max-width:80px;max-height:80px;'></td>
                  <td><?php echo htmlspecialchars($row['nomeproduto']); ?></td>
                  <td><?php echo htmlspecialchars($row['tipo']); ?></td>
                  <td><?php echo "R$ " . number_format($row['preco'], 2, ',', '.'); ?></td>
                  <td>
                    <a href="editar_produto.php?id=<?= $row['id']; ?>" class="btn btn-secondary">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="excluir_produto.php?id=<?= $row['id']; ?>" class="btn btn-danger">
                      <i class="fas fa-trash-alt"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
    <?php
        } else {
          echo "<div class='alert alert-warning'>Nenhum produto cadastrado.</div>";
        }
      } else {
        echo "<div class='alert alert-danger'>Erro na consulta: " . $conexao->error . "</div>";
      }
    }
    $conexao->close();
    ?>
  </div>
</body>

</html>