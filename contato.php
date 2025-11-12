<?php
include_once __DIR__ . '/header.php';

$nome = '';
$email = '';
$mensagem = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if ($nome === '') {
        $error = 'Preencha o nome.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'E-mail inválido.';
    } elseif ($mensagem === '') {
        $error = 'Preencha a mensagem.';
    }

    if ($error === '') {
        header('Location: ' . $_SERVER['PHP_SELF'] . '?ok=1&nome=' . urlencode($nome));
        exit;
    }
}
?>
<style>
    .content {
        max-width: 500px;
        margin: 20px auto;
        font-family: Arial, sans-serif;
        color: white;
    }
    form {
        background-color: #1d0223ff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(155, 0, 255, 0.7);
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    form label {
        font-weight: bold;
        font-size: 14px;
    }
    form input[type="text"],
    form input[type="email"],
    form textarea {
        width: 95%;
        background-color: #1a1138ff;
        border: none;
        border-radius: 6px;
        padding: 10px;
        color: white;
        font-size: 14px;
        resize: vertical;
    }
    form input::placeholder,
    form textarea::placeholder {
        color: #b9a8ff;
        font-style: abstract;
    }
    form button[type="submit"] {
        background-color: #481a73ff;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px;
        font-size: 16px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    button {
        width: 100%;
    }
    form button[type="submit"]:hover {
        background-color: #aa33ff;
    }
    p.error {
        color: red;
        text-align: center;
        font-weight: bold;
    }
    p.success {
        color: #90ee90;
        text-align: center;
        font-weight: bold;
    }
</style>

<div class="content">
    <h2>Fale Conosco</h2>
    <p>Preencha o formulário abaixo e entraremos em contato o mais breve possível.</p>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['ok'])): ?>
        <p class="success">Obrigado, <?php echo htmlspecialchars($_GET['nome'] ?? ''); ?>! Sua mensagem foi enviada com sucesso.</p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" placeholder="Seu nome completo" required value="<?php echo htmlspecialchars($nome); ?>">

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" placeholder="Seu e-mail" required value="<?php echo htmlspecialchars($email); ?>">

        <label for="mensagem">Mensagem:</label>
        <textarea id="mensagem" name="mensagem" rows="5" placeholder="Digite sua mensagem..." required><?php echo htmlspecialchars($mensagem); ?></textarea>

        <button type="submit">Enviar</button>
    </form>
</div>

<?php
include_once __DIR__ . '/footer.php';
?>
