<?php

require_once BASE_PATH . '/views/layouts/header.php';
?>

<h2>Lista de Produtos</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Categoria</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (isset($produtos) && count($produtos) > 0) :
            foreach ($produtos as $produto) :
        ?>
                <tr>
                    <td><?php echo htmlspecialchars($produto['id']); ?></td>
                    
                    <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                    <td>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
                    <td><?php echo htmlspecialchars($produto['categoria']); ?></td>
                    <td>
                        <a href="/projeto-mvc/produtos/editar/<?php echo $produto['id']; ?>">Editar</a>
                        <a href="/projeto-mvc/produtos/excluir/<?php echo $produto['id']; ?>" 
                           onclick="return confirm('Tem certeza que deseja excluir?');">
                           Excluir
                        </a>
                    </td>
                </tr>
        <?php
            endforeach;
        else :
        ?>
            <tr>
                <td colspan="5">Nenhum produto cadastrado.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
require_once BASE_PATH . '/views/layouts/footer.php';
?>