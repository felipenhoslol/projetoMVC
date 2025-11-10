<?php

require_once BASE_PATH . '/views/layouts/header.php';

$isEdit = isset($produto['id']) && !empty($produto['id']);
$formAction = $isEdit ? '/projeto-mvc/produtos/salvar' : '/projeto-mvc/produtos/salvar';
?>

<h2><?php echo $isEdit ? 'Editar Produto' : 'Adicionar Novo Produto'; ?></h2>

<form action="<?php echo $formAction; ?>" method="POST">

    <?php if ($isEdit) : ?>
        <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
    <?php endif; ?>

    <div>
        <label for="nome">Nome do Produto:</label>
        <input type="text" id="nome" name="nome" 
               value="<?php echo htmlspecialchars($produto['nome']); ?>" required>
    </div>

    <div>
        <label for="preco">Preço:</label>
        <input type="number" step="0.01" id="preco" name="preco" 
               value="<?php echo htmlspecialchars($produto['preco']); ?>" required>
    </div>

    <div>
        <label for="categoria">Categoria:</label>
        <input type="text" id="categoria" name="categoria" 
               value="<?php echo htmlspecialchars($produto['categoria']); ?>" required>
    </div>

    <div>
        <button type="submit">
            <?php echo $isEdit ? 'Atualizar Produto' : 'Salvar Novo Produto'; ?>
        </button>
    </div>
</form>

<?php
require_once BASE_PATH . '/views/layouts/footer.php';
?>