(function ($) {
    'use strict';

    var contacts = [];
    var activeContact = null;
    var sendingMessage = false;
    var refreshingMessages = false;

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

    function getMessagePreview(text) {
        var words = (text || '').trim().split(/\s+/);
        if (words.length <= 5) {
            return text || 'Start a conversation';
        }
        return words.slice(0, 5).join(' ') + '...';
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
            var latestMessage = getMessagePreview(contact.messages.length ? contact.messages[contact.messages.length - 1].text : '');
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

    function appendMessage(message) {
        var $message = $('<div>', {
            'class': 'chat-message ' + (message.outgoing ? 'outgoing' : 'incoming')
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

    function renderConversationMessages(contact) {
        $('#chatMessages').empty();
        contact.messages.forEach(function (message) {
            appendMessage(message);
        });
        $('#chatMessages').scrollTop($('#chatMessages')[0].scrollHeight);
    }

    function openConversation(contact) {
        activeContact = contact;
        $('#chatWelcome').prop('hidden', true);
        $('#chatActiveConversation').prop('hidden', false);
        $('#chatHeaderAvatar').text(getInitials(contact.name));
        $('#chatHeaderName').text(contact.name);
        $('#chatHeaderPhone').text(contact.phone);
        $('#chatMessageStatus').text('');
        renderConversationMessages(contact);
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

    $('#chatReloadButton').on('click', function () {
        if (!activeContact || refreshingMessages) {
            return;
        }

        var contactId = activeContact.id;
        refreshingMessages = true;
        $(this).prop('disabled', true).addClass('is-loading');
        $('#chatMessageStatus').text('Refreshing messages...');

        $.ajax({
            method: 'GET',
            url: 'chat/function.php',
            data: { fn: 'getContacts' },
            dataType: 'json'
        }).done(function (response) {
            if (!response.status || !Array.isArray(response.data)) {
                if (activeContact && activeContact.id === contactId) {
                    $('#chatMessageStatus').text(response.message || 'Unable to refresh messages.');
                }
                return;
            }

            contacts = response.data;
            renderContacts($('#chatContactSearch').val());
            var refreshedContact = contacts.find(function (contact) {
                return contact.id === contactId;
            });
            if (!refreshedContact) {
                if (activeContact && activeContact.id === contactId) {
                    $('#chatMessageStatus').text('This contact could not be found.');
                }
                return;
            }

            if (activeContact && activeContact.id === contactId) {
                activeContact = refreshedContact;
                renderConversationMessages(refreshedContact);
                $('#chatMessageStatus').text('Messages updated.');
            }
        }).fail(function () {
            if (activeContact && activeContact.id === contactId) {
                $('#chatMessageStatus').text('Unable to refresh messages. Please try again.');
            }
        }).always(function () {
            refreshingMessages = false;
            $('#chatReloadButton').prop('disabled', false).removeClass('is-loading');
        });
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
        if (!text || sendingMessage) {
            return;
        }

        var contact = activeContact;
        sendingMessage = true;
        $('.chat-send-button').prop('disabled', true);
        $('#chatMessageStatus').text('Saving message...');
        $.ajax({
            method: 'POST',
            url: 'chat/function.php',
            data: { fn: 'sendMessage', contact_id: contact.id, message: text },
            dataType: 'json'
        }).done(function (response) {
            if (!response.status || !response.message) {
                if (activeContact && activeContact.id === contact.id) {
                    $('#chatMessageStatus').text(response.message || 'Unable to save this message.');
                }
                return;
            }

            contact.messages.push(response.message);
            if (activeContact && activeContact.id === contact.id) {
                appendMessage(response.message);
                $('#chatMessageInput').val('').trigger('focus');
                $('#chatMessages').scrollTop($('#chatMessages')[0].scrollHeight);
                $('#chatMessageStatus').text('Message saved.');
            }
            renderContacts($('#chatContactSearch').val());
        }).fail(function (xhr) {
            var response = xhr.responseJSON;
            if (activeContact && activeContact.id === contact.id) {
                $('#chatMessageStatus').text(response && response.message ? response.message : 'Unable to save this message. Please try again.');
            }
        }).always(function () {
            sendingMessage = false;
            $('.chat-send-button').prop('disabled', false);
        });
    });

    $('#chatMessageInput').on('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            $('#chatMessageForm').trigger('submit');
        }
    });

    $(loadContacts);
})(jQuery);
