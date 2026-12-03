<?php
require "./resources/config.php";


// $paginaAtiva e $nomeUsuario são definidos na página que inclui este arquivo
function classeMenu($pagina, $paginaAtiva)
{
    return $pagina === $paginaAtiva ? 'menu-link ativo' : 'menu-link';
}
?>
<aside class="sidebar">
    <img src="assets/images/logo_text.png" width="175px" height="175px" alt="Logo EstoqueON">

    <nav>
        <ul class="sidebar-menu">
            <li>
                <a href="http://localhost/EstoqueON/produtos/listar.php" class="<?= classeMenu('produtos', $paginaAtiva) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                        <path d="M21 8 12 3 3 8v8l9 5 9-5z" />
                        <path d="m3 8 9 5 9-5M12 13v8" />
                    </svg>
                    Produtos
                </a>
            </li>
            <li>
                <a href="http://localhost/EstoqueON/estoque/movimentacoes.php" class="<?= classeMenu('movimentacoes', $paginaAtiva) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 4 3 8l4 4M3 8h14M17 20l4-4-4-4M21 16H7" />
                    </svg>
                    Movimentações
                </a>
            </li>
            <li>
                <a href="http://localhost/EstoqueON/estoque/listar.php" class="<?= classeMenu('estoque', $paginaAtiva) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                        <path d="M3 9h18v11H3zM3 9l2-5h14l2 5M9 13h6" />
                    </svg>
                    Estoque
                </a>
            </li>

            <br><br><br><br><br><br><br>

            <li>
                <a href="http://localhost/EstoqueON/resources/logout.php" class="<?= classeMenu('estoque', $paginaAtiva) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 17l5-5-5-5" />
                        <path d="M15 12H3" />
                        <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                    </svg>
                    Sair
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-usuario">
        <div class="usuario-icone">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
            </svg>
        </div>
        <span class="usuario-nome"><?= htmlspecialchars($_SESSION["nome"]) ?></span>
    </div>
</aside>