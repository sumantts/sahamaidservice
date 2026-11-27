(function ($) {
    'use strict';

    var contacts = [];
    var activeContact = null;
    var storageKey = 'sahamaidservice-chat-replies';
    var storageWarning = false;
    var replies = loadReplies();

    function loadReplies() {
        try {
            var storedReplies = window.localStorage.getItem(storageKey);
            var parsedReplies = storedReplies ? JSON.parse(storedReplies) : {};
            if (parsedReplies && typeof parsedReplies === 'object' && !Array.isArray(parsedReplies)) {
                return parsedReplies;
            }
        } catch (error) {
            storageWarning = true;
        }
        storageWarning = true;
        return {};
    }

    function saveReplies() {
        try {
            window.localStorage.setItem(storageKey, JSON.stringify(replies));
            return true;
        } catch (error) {
            return false;
        }
    }

    function getContactReplies(contactId) {
        return Array.isArray(replies[contactId]) ? replies[contactId] : [];
    }

    function updateUnreadBadge(count) {
        var unreadCount = parseInt(count, 10) || 0;
        $('#chatUnreadBadge')
            .text(unreadCount > 99 ? '99+' : unreadCount)
            .attr('aria-label', unreadCount + ' unread chats')
            .toggle(unreadCount > 0);
    }

    function markContactRead(contact) {
        if (!contact.unread) {
            return;
        }

        $.ajax({
            method: 'POST',
            url: 'chat/function.php',
            data: { fn: 'markRead', contact_id: contact.id },
            dataType: 'json'
        }).done(function (response) {
            if (!response.status) {
                $('#chatMessageStatus').text(response.message || 'Unable to update chat read status.');
                return;
            }

            contact.unread = false;
            updateUnreadBadge(response.unread_count);
            renderContacts($('#chatContactSearch').val());
        }).fail(function () {
            $('#chatMessageStatus').text('Unable to update chat read status. Please try again.');
        });
    }

    function getInitials(name) {
        var words = name.trim().split(/\s+/);
        return words.length > 1
            ? (words[0].charAt(0) + words[1].charAt(0)).toUpperCase()
            : name.substring(0, 2).toUpperCase();
    }

    function formatTime(value) {
        var date = value ? new Date(value.replace(' ', 'T')) : new Date();
        if (isNaN(date.getTime())) {
            return '';
        }
        return date.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
    }

    function renderContacts(searchTerm) {
        var $list = $('#chatContactList');
        var query = (searchTerm || '').toLowerCase();
        $list.empty();

        var matchingContacts = contacts.filter(function (contact) {
            return (contact.name + ' ' + contact.phone).toLowerCase().indexOf(query) !== -1;
        });

        if (!matchingContacts.length) {
            $list.append($('<div>', {
                'class': 'chat-empty-state',
                text: contacts.length ? 'No contacts match your search.' : 'No contacts found.'
            }));
            return;
        }

        matchingContacts.forEach(function (contact) {
            var allMessages = contact.messages.concat(getContactReplies(contact.id));
            var latestMessage = allMessages.length ? allMessages[allMessages.length - 1].text : 'Start a conversation';
            var $button = $('<button>', {
                type: 'button',
                'class': 'chat-contact' + (activeContact && activeContact.id === contact.id ? ' active' : ''),
                'aria-label': contact.name + ', ' + contact.phone
            }).data('contact-id', contact.id);
            var $copy = $('<span>', { 'class': 'chat-contact-copy' });

            $button.append($('<span>', { 'class': 'chat-avatar', text: getInitials(contact.name) }));
            $copy.append($('<span>', { 'class': 'chat-contact-name', text: contact.name }));
            $copy.append($('<span>', { 'class': 'chat-contact-phone', text: contact.phone }));
            $copy.append($('<span>', { 'class': 'chat-contact-preview', text: latestMessage }));
            $button.append($copy);
            $list.append($button);
        });
    }

    function appendMessage(message, isOutgoing) {
        var $message = $('<div>', {
            'class': 'chat-message ' + (isOutgoing ? 'outgoing' : 'incoming')
        });
        $message.append($('<p>', {
            'class': 'chat-message-text',
            text: message.text
        }));
        if (message.time) {
            $message.append($('<span>', {
                'class': 'chat-message-time',
                text: formatTime(message.time)
            }));
        }
        $('#chatMessages').append($message);
    }

    function openConversation(contact) {
        activeContact = contact;
        $('#chatWelcome').prop('hidden', true);
        $('#chatActiveConversation').prop('hidden', false);
        $('#chatHeaderAvatar').text(getInitials(contact.name));
        $('#chatHeaderName').text(contact.name);
        $('#chatHeaderPhone').text(contact.phone);
        $('#chatMessageStatus').text(storageWarning ? 'Browser storage is unavailable; replies may not be retained.' : '');
        $('#chatMessages').empty();

        contact.messages.forEach(function (message) {
            appendMessage(message, false);
        });
        getContactReplies(contact.id).forEach(function (message) {
            appendMessage(message, true);
        });

        $('#chatMessages').scrollTop($('#chatMessages')[0].scrollHeight);
        $('#chatMessageInput').trigger('focus');
        renderContacts($('#chatContactSearch').val());
        markContactRead(contact);
    }

    function loadContacts() {
        $.ajax({
            method: 'GET',
            url: 'chat/function.php',
            data: { fn: 'getContacts' },
            dataType: 'json'
        }).done(function (response) {
            if (!response.status || !Array.isArray(response.data)) {
                $('#chatContactList').empty().append($('<div>', {
                    'class': 'chat-empty-state',
                    text: response.message || 'Unable to load contacts.'
                }));
                return;
            }

            contacts = response.data;
            renderContacts('');
        }).fail(function () {
            $('#chatContactList').empty().append($('<div>', {
                'class': 'chat-empty-state',
                text: 'Unable to load contacts. Please refresh the page.'
            }));
        });
    }

    $(document).on('click', '.chat-contact', function () {
        var contactId = $(this).data('contact-id');
        var contact = contacts.find(function (item) {
            return item.id === contactId;
        });
        if (contact) {
            openConversation(contact);
        }
    });

    $('#chatContactSearch').on('input', function () {
        renderContacts($(this).val());
    });

    $('#chatMessageForm').on('submit', function (event) {
        event.preventDefault();
        if (!activeContact) {
            return;
        }

        var text = $('#chatMessageInput').val().trim();
        if (!text) {
            return;
        }

        var message = { text: text, time: new Date().toISOString() };
        if (!Array.isArray(replies[activeContact.id])) {
            replies[activeContact.id] = [];
        }
        replies[activeContact.id].push(message);
        var saved = saveReplies();
        appendMessage(message, true);
        $('#chatMessageInput').val('').trigger('focus');
        $('#chatMessages').scrollTop($('#chatMessages')[0].scrollHeight);
        $('#chatMessageStatus').text(saved ? 'Reply saved in this browser.' : 'Reply added, but could not be saved in this browser.');
        renderContacts($('#chatContactSearch').val());
    });

    $('#chatMessageInput').on('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            $('#chatMessageForm').trigger('submit');
        }
    });

    $(loadContacts);
})(jQuery);
