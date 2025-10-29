<?php
// alerta-agua.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Carrega o PHPMailer da pasta vendor (sem Composer)
require_once 'vendor/phpmailer/phpmailer/src/Exception.php';
require_once 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require_once 'vendor/phpmailer/phpmailer/src/SMTP.php';

// Determina o nível do alerta
$nivel = isset($_GET['nivel']) ? $_GET['nivel'] : 'inicial';

// Configurações baseadas no nível
switch($nivel) {
    case 'inicial':
        $assunto = "🚨 ALERTA: Nível Crítico Inicial - Sistema de Água";
        $mensagem = "O sistema detectou que o nível da água atingiu o primeiro estágio crítico.\n\n";
        break;
    case 'medio':
        $assunto = "🚨🚨 ALERTA: Nível Crítico Médio - Sistema de Água";
        $mensagem = "ATENÇÃO! O nível da água atingiu estágio médio crítico.\nRequer monitoramento constante.\n\n";
        break;
    case 'avancado':
        $assunto = "🚨🚨🚨 ALERTA: Nível Crítico Avançado - Sistema de Água";
        $mensagem = "URGENTE! Nível da água em estágio avançado crítico!\nAção imediata necessária! Risco de transbordamento.\n\n";
        break;
    default:
        $assunto = "⚠️ ALERTA: Sistema de Água";
        $mensagem = "Alerta do sistema de monitoramento de água.\n\n";
}

// Completa a mensagem
$mensagem .= "Data/hora: " . date('d/m/Y H:i:s') . "\n";
$mensagem .= "Local: Sistema Arduino\n";
$mensagem .= "Status: Requer atenção";

try {
    $mail = new PHPMailer(true);
    
    // Configurações do servidor
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->Port       = 587;
    $mail->SMTPAuth   = true;
    $mail->Username   = 'adailtonc716@gmail.com';
    $mail->Password   = 'mhpm akfl boop wmsd'; // sua senha de app
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->CharSet    = 'UTF-8';
    
    // Remetente e destinatário
    $mail->setFrom('adailtonc716@gmail.com', 'Sistema de Alerta Água');
    $mail->addAddress('adailtonc716@gmail.com');
    
    // Conteúdo
    $mail->isHTML(false);
    $mail->Subject = $assunto;
    $mail->Body    = $mensagem;
    
    $mail->send();
    echo "✅ E-mail de alerta (" . $nivel . ") enviado com sucesso!";
    
} catch (Exception $e) {
    echo "❌ Erro ao enviar e-mail: " . $e->getMessage();
}