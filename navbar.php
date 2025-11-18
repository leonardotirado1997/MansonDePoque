<?php
// Função para gerar NavBar unificada
// Determina o link do perfil baseado no tipo de usuário
$perfil_link = "login.php";
$perfil_text = "Seu Perfil";
$logout_link = "logout.php";

if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == 'admin') {
        $perfil_link = "adicionar-produto.php";
        $perfil_text = isset($_SESSION['usuario_nome']) ? "Admin " . $_SESSION['usuario_nome'] : "Admin";
    } else {
        $perfil_link = "perfil_cliente.php";
        $perfil_text = isset($_SESSION['usuario_nome']) ? $_SESSION['usuario_nome'] : "Seu Perfil";
    }
}
?>
<nav class="nav-bar">
  <ul class="nav-list">
    <li><a href="index.php">Início</a></li>
    <li class="dropdown">
      <button class="dropbtn">Categorias</button>
      <div class="dropdown-content">
        <a href="categoriacd.php">CD's</a>
        <a href="categoriasdisco.php">Discos</a>
        <a href="categoriasdvd.php">DVD's</a>
        <a href="categoriaboneca.php">Bonecas</a>
        <a href="categoriaoutros.php">Outros</a>
      </div>
    </li>
    <li class="dropdown">
      <button class="dropbtn"><?php echo htmlspecialchars($perfil_text); ?></button>
      <div class="dropdown-content">
        <?php if (isset($_SESSION['logado']) && $_SESSION['logado'] === true): ?>
          <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == 'admin'): ?>
            <a href="adicionar-produto.php">Meu Perfil</a>
            <a href="carrinho-compras.php">Carrinho</a>
            <a href="logout.php">Sair</a>
          <?php else: ?>
            <a href="perfil_cliente.php">Perfil</a>
            <a href="carrinho-compras.php">Minhas compras</a>
            <a href="logout.php">Sair</a>
          <?php endif; ?>
        <?php else: ?>
          <a href="login.php">Perfil</a>
          <a href="carrinho-compras.php">Minhas compras</a>
          <a href="login.php">Sair</a>
        <?php endif; ?>
      </div>
    </li>
    <li><a href="sobrenos.php">Sobre nós</a></li>
  </ul>
</nav>

