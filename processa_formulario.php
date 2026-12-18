<?php
// Se o arquivo for acessado diretamente, redireciona para a página inicial
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

require __DIR__ . '/vendor/autoload.php';

// 1. Coleta os dados brutos (o escape para HTML é feito só na hora de exibir)
$limpaLinha = fn($v) => trim(str_replace(["\r", "\n"], ' ', (string) $v));
$nomeRaw     = $limpaLinha($_POST['nome'] ?? '');
$emailRaw    = $limpaLinha($_POST['email'] ?? '');
$empresaRaw  = $limpaLinha($_POST['empresa'] ?? '');
$mensagemRaw = trim((string) ($_POST['mensagem'] ?? ''));

// 2. Validação básica
$valido = !($nomeRaw === '' || $emailRaw === '' || $empresaRaw === '' || $mensagemRaw === ''
    || !filter_var($emailRaw, FILTER_VALIDATE_EMAIL));

// 3. Envio do e-mail via SMTP (Gmail)
$erroEnvio = false;
if ($valido) {
    $config = is_file(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : null;

    try {
        if (!$config) {
            throw new MailException('Arquivo config.php não encontrado.');
        }

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $config['smtp_host'];
        $mail->Port       = $config['smtp_port'];
        $mail->SMTPAuth   = true;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Username   = $config['smtp_usuario'];
        $mail->Password   = $config['smtp_senha'];
        $mail->CharSet    = PHPMailer::CHARSET_UTF8;

        // Envia pela própria conta; o visitante entra como "Responder para"
        $mail->setFrom($config['smtp_usuario'], $config['remetente_nome']);
        $mail->addAddress($config['destinatario']);
        $mail->addReplyTo($emailRaw, $nomeRaw);

        $mail->Subject = 'Novo pedido de orçamento: ' . $empresaRaw;
        $mail->Body    = "Você recebeu um novo contato através do site:\n\n"
            . "Nome: {$nomeRaw}\n"
            . "Empresa: {$empresaRaw}\n"
            . "E-mail: {$emailRaw}\n\n"
            . "Mensagem:\n{$mensagemRaw}\n";

        $mail->send();
    } catch (MailException $e) {
        $erroEnvio = true;
        error_log('Falha ao enviar formulário de contato: ' . (isset($mail) ? $mail->ErrorInfo : $e->getMessage()));
    }
}

$sucesso = $valido && !$erroEnvio;

// Versões escapadas para exibição na página
$nome  = htmlspecialchars($nomeRaw);
$email = htmlspecialchars($emailRaw);
$primeiroNome = explode(' ', $nome)[0] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $sucesso ? 'Obrigado!' : ($erroEnvio ? 'Erro no envio' : 'Verifique os dados') ?> | TechSolv</title>
    <meta name="theme-color" content="#12649E">
    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg?v=<?= filemtime(__DIR__ . '/assets/img/favicon.svg') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <style>
        .result-page {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 32px 16px;
            background-color: var(--brand-blue-ink);
            background-image:
                linear-gradient(rgba(255, 255, 255, .07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .07) 1px, transparent 1px),
                linear-gradient(rgba(255, 255, 255, .035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .035) 1px, transparent 1px);
            background-size: 120px 120px, 120px 120px, 24px 24px, 24px 24px;
        }

        .result-card {
            max-width: 520px;
            width: 100%;
            background: #fff;
            border-radius: var(--r-panel);
            box-shadow: var(--shadow-float);
            padding: 40px 32px;
            text-align: center;
        }

        .result-card h1 {
            font-weight: 500;
            letter-spacing: -.015em;
        }

        .result-icon {
            display: grid;
            place-items: center;
            width: 56px;
            height: 56px;
            margin: 28px auto 20px;
            border-radius: var(--r-card);
            font-size: 1.75rem;
        }

        .result-icon.ok {
            background: #EEF4FA;
            color: var(--brand-blue);
        }

        .result-icon.err {
            background: #FDF0E6;
            color: var(--brand-orange-600);
        }
    </style>
</head>

<body>
    <main class="result-page">
        <div class="result-card">
            <a href="index.php"><img src="assets/img/logo.svg" alt="TechSolv" width="153" height="40"></a>

            <?php if ($sucesso): ?>
                <div class="result-icon ok"><i class="bi bi-check-lg"></i></div>
                <h1 class="h3 ">Obrigado, <?= $primeiroNome ?>!</h1>
                <p class="text-muted mb-4">Sua solicitação de orçamento foi recebida com sucesso. Nossa equipe
                    entrará em contato em até 24 horas no e-mail <strong><?= $email ?></strong>.</p>
                <a href="index.php" class="btn btn-accent btn-lg"><i class="bi bi-arrow-left me-1"></i> Voltar para o site</a>
            <?php elseif ($erroEnvio): ?>
                <div class="result-icon err"><i class="bi bi-exclamation-lg"></i></div>
                <h1 class="h3 ">Não foi possível enviar</h1>
                <p class="text-muted mb-4">Tivemos um problema ao enviar sua mensagem. Tente novamente em alguns
                    minutos ou fale com a gente direto pelo
                    <a href="https://wa.me/5569993885148" target="_blank" rel="noopener">WhatsApp</a>.</p>
                <a href="index.php#contato" class="btn btn-accent btn-lg"><i class="bi bi-arrow-left me-1"></i> Voltar ao formulário</a>
            <?php else: ?>
                <div class="result-icon err"><i class="bi bi-exclamation-lg"></i></div>
                <h1 class="h3 ">Verifique os dados</h1>
                <p class="text-muted mb-4">Por favor, preencha todos os campos corretamente e informe um e-mail
                    válido.</p>
                <a href="index.php#contato" class="btn btn-accent btn-lg"><i class="bi bi-arrow-left me-1"></i> Voltar ao formulário</a>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>
