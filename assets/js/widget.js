/**
 * Worknoon Chat Widget JavaScript
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        const $toggleBtn = $('#worknoon-chat-toggle');
        const $chatWindow = $('#worknoon-chat-window');
        const $closeBtn = $('#worknoon-chat-close');
        const $messageInput = $('#worknoon-chat-input');
        const $sendBtn = $('#worknoon-chat-send');
        const $messagesContainer = $('#worknoon-chat-messages');

        if ($toggleBtn.length) {
            $toggleBtn.on('click', function() {
                $chatWindow.slideToggle(300);
            });
        }

        if ($closeBtn.length) {
            $closeBtn.on('click', function() {
                $chatWindow.slideUp(300);
            });
        }

        async function sendMessage() {
            const messageText = $messageInput.val().trim();
            
            if (!messageText) {
                return;
            }

            addMessageToUI(messageText, 'user');
            $messageInput.val('');

            try {
                const response = await fetch(worknoonChat.ajaxUrl.replace('admin-ajax.php', 'wp-json/worknoon-chat/v1/proxy/messages'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': worknoonChat.nonce
                    },
                    body: JSON.stringify({
                        conversationId: 'demo-conversation',
                        text: messageText
                    })
                });
                
                const data = await response.json();
                console.log('Message sent successfully:', data);
            } catch (err) {
                console.error('Failed to send message:', err);
            }

            setTimeout(function() {
                const botResponses = [
                    'Thank you for your message! How can I assist you further?',
                    'Great question! Let me help you with that.',
                    'I understand. Let me check that for you.',
                    'Thanks for reaching out! Someone will get back to you shortly.'
                ];
                const randomResponse = botResponses[Math.floor(Math.random() * botResponses.length)];
                addMessageToUI(randomResponse, 'bot');
            }, 1000);
        }

        function addMessageToUI(text, type) {
            const $messageDiv = $('<div></div>')
                .addClass('worknoon-chat-message')
                .addClass(type === 'user' ? 'worknoon-chat-message-user' : 'worknoon-chat-message-bot');
            
            const $textParagraph = $('<p></p>').text(text);
            $messageDiv.append($textParagraph);
            $messagesContainer.append($messageDiv);
            
            $messagesContainer.scrollTop($messagesContainer[0].scrollHeight);
        }

        if ($sendBtn.length) {
            $sendBtn.on('click', sendMessage);
        }

        if ($messageInput.length) {
            $messageInput.on('keypress', function(e) {
                if (e.which === 13) {
                    sendMessage();
                }
            });
        }
    });

})(jQuery);
