<?php

if(!$_SESSION["user_id"]){
    header("location:?p=signin");
}
include('common/head.php'); 
$sess_user_type = $_SESSION["user_type"];
?>

<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>
	<!-- [ Pre-loader ] End -->
	<!-- [ navigation menu ] start -->	
	<?php include('common/nav.php'); ?>
	<!-- [ navigation menu ] end -->

	<!-- [ Header ] start -->
	<?php include('common/top_bar.php'); ?>
	<!-- [ Header ] end -->
	
	

<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
    <div class="pcoded-content">       
        
        <!-- [ breadcrumb ] end -->
        <!-- [ Main Content ] start -->
        <div class="row">
            <!-- [ sample-table ] start -->
            <div class="col-sm-12">
                <div class="card">

                    <div class="card-header">
                        <h5>WhatsApp Chat</h5>
                    </div>
                    <div class="card-body chat-card-body">
                        <div class="whatsapp-chat">
                            <aside class="chat-sidebar" aria-label="Contacts">
                                <div class="chat-sidebar-heading">
                                    <h6>Conversations</h6>
                                    <input type="search" id="chatContactSearch" class="form-control" placeholder="Search name or phone" aria-label="Search contacts">
                                </div>
                                <div id="chatContactList" class="chat-contact-list" aria-live="polite">
                                    <div class="chat-empty-state">Loading contacts...</div>
                                </div>
                            </aside>
                            <section class="chat-conversation" aria-label="Chat conversation">
                                <div id="chatWelcome" class="chat-welcome">
                                    <div class="chat-welcome-icon"><i class="feather icon-message-circle"></i></div>
                                    <h4>Your conversations</h4>
                                    <p>Select a contact to view their conversation.</p>
                                </div>
                                <div id="chatActiveConversation" class="chat-active-conversation" hidden>
                                    <header class="chat-conversation-header">
                                        <div class="chat-avatar" id="chatHeaderAvatar"></div>
                                        <div class="chat-contact-details">
                                            <h6 id="chatHeaderName"></h6>
                                            <span id="chatHeaderPhone"></span>
                                        </div>
                                        <button type="button" id="chatReloadButton" class="chat-reload-button" aria-label="Refresh messages" title="Refresh messages">
                                            <i class="feather icon-refresh-cw" aria-hidden="true"></i>
                                        </button>
                                    </header>
                                    <div id="chatMessages" class="chat-messages" role="log" aria-live="polite" aria-label="Messages"></div>
                                    <form id="chatMessageForm" class="chat-composer">
                                        <label class="sr-only" for="chatMessageInput">Type a message</label>
                                        <textarea id="chatMessageInput" class="form-control" rows="1" placeholder="Type a message" maxlength="2000" required></textarea>
                                        <button type="submit" class="chat-send-button" aria-label="Send message" title="Send message">
                                            <i class="feather icon-navigation" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                    <div id="chatMessageStatus" class="chat-message-status" role="status" aria-live="polite"></div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>

            <!-- [ sample-page ] end -->
        </div>
        <!-- [ Main Content ] end -->
    </div>
</div>
<!-- [ Main Content ] end -->
	<?php include('common/footer.php'); ?>
    
    <script src="chat/function.js?d=<?=date('YmdHis')?>"></script>
    <style>
        .chat-card-body { padding: 0 !important; }
        .whatsapp-chat { display: flex; min-height: 610px; height: min(72vh, 760px); background: #fff; }
        .chat-sidebar { display: flex; width: 320px; min-width: 320px; max-width: 320px; flex: 0 0 320px; flex-direction: column; border-right: 1px solid #e8e8e8; box-sizing: border-box; }
        .chat-sidebar-heading { padding: 20px 18px 14px; border-bottom: 1px solid #eee; }
        .chat-sidebar-heading h6 { margin-bottom: 14px; font-size: 16px; }
        .chat-sidebar-heading input { border-radius: 20px; background: #f5f6f7; }
        .chat-contact-list { flex: 1; overflow-y: auto; }
        .chat-contact { display: flex; width: 100%; align-items: center; padding: 13px 16px; border: 0; border-bottom: 1px solid #f1f1f1; background: #fff; text-align: left; cursor: pointer; }
        .chat-contact:hover, .chat-contact.active { background: #f2f7f6; }
        .chat-avatar { display: flex; width: 44px; height: 44px; flex: 0 0 44px; align-items: center; justify-content: center; border-radius: 50%; background: #dcefe9; color: #16846b; font-size: 16px; font-weight: 600; }
        .chat-contact-copy { min-width: 0; flex: 1; margin-left: 12px; }
        .chat-contact-name, .chat-contact-phone, .chat-contact-preview { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .chat-contact-name { color: #222; font-weight: 600; }
        .chat-contact-phone, .chat-contact-preview { margin-top: 3px; color: #777; font-size: 12px; }
        .chat-contact-preview { display: -webkit-box; color: #909090; white-space: normal; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
        .chat-conversation { position: relative; display: flex; min-width: 0; flex: 1; flex-direction: column; background-color: #f6f4ee; }
        .chat-welcome { display: flex; flex: 1; flex-direction: column; align-items: center; justify-content: center; padding: 24px; color: #777; text-align: center; }
        .chat-welcome-icon { display: flex; width: 68px; height: 68px; align-items: center; justify-content: center; margin-bottom: 16px; border-radius: 50%; background: #e4efec; color: #16846b; font-size: 28px; }
        .chat-welcome h4 { color: #333; }
        .chat-active-conversation { display: flex; min-height: 0; flex: 1; flex-direction: column; }
        #chatWelcome[hidden], #chatActiveConversation[hidden] { display: none !important; }
        .chat-conversation-header { position: relative; display: flex; min-height: 72px; align-items: center; padding: 12px 64px 12px 20px; background: #fff; border-bottom: 1px solid #eee; }
        .chat-contact-details { margin-left: 12px; }
        .chat-contact-details h6 { margin: 0 0 3px; color: #222; }
        .chat-contact-details span { color: #777; font-size: 12px; }
        .chat-reload-button { position: absolute; top: 16px; right: 16px; display: inline-flex; width: 40px; height: 40px; align-items: center; justify-content: center; padding: 0; border: 0; border-radius: 50%; background: transparent; color: #16846b; cursor: pointer; }
        .chat-reload-button .feather { font-size: 18px; line-height: 1; }
        .chat-reload-button:hover { background: #e4efec; }
        .chat-reload-button:focus-visible { outline: 2px solid #16846b; outline-offset: 2px; }
        .chat-reload-button:disabled { cursor: not-allowed; opacity: .55; }
        .chat-reload-button.is-loading .feather { animation: chat-reload-spin .8s linear infinite; }
        @keyframes chat-reload-spin { to { transform: rotate(360deg); } }
        .chat-messages { display: flex; flex: 1; flex-direction: column; gap: 10px; overflow-y: auto; padding: 22px; }
        .chat-message { max-width: min(78%, 560px); padding: 10px 13px 6px; border-radius: 8px; box-shadow: 0 1px 1px rgba(0,0,0,.08); overflow-wrap: anywhere; }
        .chat-message.incoming { align-self: flex-start; background: #fff; border-top-left-radius: 2px; }
        .chat-message.outgoing { align-self: flex-end; background: #d9fdd3; border-top-right-radius: 2px; }
        .chat-message-text { margin: 0; color: #252525; white-space: pre-wrap; }
        .chat-message-time { display: block; margin-top: 5px; color: #888; font-size: 10px; text-align: right; }
        .chat-composer { display: flex; align-items: flex-end; gap: 10px; padding: 12px 16px; background: #f4f4f4; }
        .chat-composer textarea { max-height: 120px; resize: vertical; border: 0; border-radius: 8px; background: #fff; }
        .chat-send-button { display: inline-flex; width: 38px; height: 38px; flex: 0 0 38px; align-items: center; justify-content: center; padding: 0; border: 0; border-radius: 50%; background: transparent; color: #16846b; cursor: pointer; }
        .chat-send-button .feather { display: block; font-size: 20px; line-height: 1; }
        .chat-send-button:hover { background: #e4efec; }
        .chat-send-button:focus-visible { outline: 2px solid #16846b; outline-offset: 2px; }
        .chat-send-button:disabled { cursor: not-allowed; opacity: .55; }
        .chat-message-status { min-height: 20px; padding: 0 17px 5px; background: #f4f4f4; color: #777; font-size: 11px; }
        .chat-empty-state { padding: 24px 16px; color: #777; text-align: center; font-size: 13px; }
        @media (max-width: 767px) {
            .whatsapp-chat { height: auto; min-height: 70vh; flex-direction: column; }
            .chat-sidebar { width: 100%; min-width: 0; max-width: none; flex: 0 0 240px; max-height: 34vh; border-right: 0; border-bottom: 1px solid #e8e8e8; }
            .chat-contact-list { min-height: 0; }
            .chat-conversation { min-height: 420px; }
            .chat-messages { padding: 16px 12px; }
            .chat-message { max-width: 88%; }
        }
    </style>