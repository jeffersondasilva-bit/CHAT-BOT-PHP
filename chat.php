<?php
// ============================================
// chat_gpt4all.php
// INTERFACE DO CHAT (somente HTML + JS)
// A API REAL ESTÁ EM: chat_api.php
// ============================================

date_default_timezone_set('America/Sao_Paulo');
$hora = intval(date("H"));
$saudacao = ($hora < 12) ? "Bom dia" : (($hora < 18) ? "Boa tarde" : "Boa noite");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>HUB Assistente</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="chat.css">
</head>

<body>

<div class="chat-wrapper">

    <!-- HEADER -->
    <div class="chat-header">
        <div class="chat-header-left">
            <div class="chat-header-avatar">
                <img src="LOGO_HUB.png" alt="HUB">
            </div>

            <div class="chat-header-info">
                <div class="chat-header-title">HUB · Assistente</div>
                <div id="header-status" class="chat-header-subtitle">
                    <span class="status-dot"></span>
                    <span class="status-text">Online · aguardando seu nome</span>
                </div>
            </div>
        </div>

        <div class="chat-header-right">
            <div class="chat-header-user-name">Você</div>
            <div class="chat-header-user-avatar">
                <img src="LOGO_HUB.png">
            </div>
        </div>
    </div>

    <!-- CORPO -->
    <div class="chat-body" id="chatBody">

        <div class="chat-date"><span>Hoje</span></div>

        <div class="chat-message bot">
            <div class="chat-message-bubble">
                <div class="chat-message-content">
                    <?= $saudacao ?>! Tudo certinho por aí? 😊  
                    Eu sou o HUB e vou te ajudar hoje!  
                    Pra começar, qual é o seu nome?
                </div>
                <div class="chat-message-footer">
                    <span class="chat-message-time"><?= date("H:i") ?></span>
                </div>
            </div>
        </div>

        <!-- Digitando -->
        <div class="chat-message bot typing-container" id="typingBubble">
            <div class="chat-message-bubble typing-bubble">
                Digitando <span class="typing-dots"><span></span><span></span><span></span></span>
            </div>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="chat-footer">
        <div class="chat-input-wrapper">
            <input id="messageInput" class="chat-input" type="text" placeholder="Digite sua mensagem...">
        </div>
        <button id="sendButton" class="chat-send-btn">
            <svg class="send-icon icon-send" viewBox="0 0 24 24">
                <path d="M4.5 20.75L19.25 12 4.5 3.25 4.5 10.5 13.5 12 4.5 13.5z"/>
            </svg>
        </button>
    </div>

</div>

<script src="chat_gpt4all.js"></script>
</body>
</html>
