(function ($) {
    let socket;
    let currentUser;

    function initChat() {
        const widget = $('#workcity-chat-widget');
        if (!widget.length) return;

        const userId = widget.data('user');
        const userRole = widget.data('role');

        // Initialize socket connection
        socket = io(workcity_ajax.socket_url);

        // Set up event listeners
        $('#send-message').on('click', sendMessage);
        $('#chat-message-input').on('keypress', function (e) {
            if (e.which === 13) sendMessage();
        });

        // Load existing messages
        loadMessages();

        // Socket event listeners
        socket.on('new_message', function (message) {
            displayMessage(message);
        });
    }

    function sendMessage() {
        const input = $('#chat-message-input');
        const message = input.val().trim();
        if (!message) return;

        // Send via REST API (proxy through WordPress)
        $.ajax({
            url: '/wp-json/workcity/v1/chat-proxy/messages',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                content: message,
                conversation: getCurrentConversationId()
            }),
            success: function (response) {
                input.val('');
            },
            error: function (xhr) {
                console.error('Failed to send message:', xhr);
            }
        });
    }

    function displayMessage(message) {
        const messagesContainer = $('#chat-messages');
        const messageEl = $(`
            <div class="chat-message">
                <strong>${message.sender.name}:</strong> ${message.content}
                <small>${new Date(message.createdAt).toLocaleTimeString()}</small>
            </div>
        `);
        messagesContainer.append(messageEl);
        messagesContainer.scrollTop(messagesContainer[0].scrollHeight);
    }

    function loadMessages() {
        // Load message history
        const conversationId = getCurrentConversationId();
        if (!conversationId) return;

        $.get(`/wp-json/workcity/v1/chat-proxy/messages/${conversationId}`)
            .done(function (messages) {
                messages.forEach(displayMessage);
            });
    }

    function getCurrentConversationId() {
        // For demo, return a default conversation ID
        // In real implementation, this would be determined by context
        return 'default-conversation';
    }

    $(document).ready(initChat);

})(jQuery);