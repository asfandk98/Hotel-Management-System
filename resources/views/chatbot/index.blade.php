@extends('layouts.master')

@section('content')
<div class="container py-4 virtual-agent-popup">
    <h2>Hotel Booking Chatbot</h2>

   <div id="chat-window" class="chat-window">
        <div id="messages">
            <div class="msg bot-msg">
                👋 Hi! I’m your smart hotel booking assistant.<br>
                I can help you find hotels and rooms within your budget.<br>
                Just tell me your <strong>price range</strong> or type <code>talk to agent</code> to speak with our reservation team.
            </div>
        </div>
    </div>

    <form id="chat-form" class="mt-3 d-flex" autocomplete="off">
        @csrf
        <input type="text" id="user-input" class="form-control" placeholder="Type your message..." required>
        <button type="submit" class="btn btn-primary ms-2">Send</button>
    </form>
</div>
@endsection

@push('scripts')
<script>




document.addEventListener("DOMContentLoaded", function () {
    const chatForm = document.getElementById("chat-form");
    const userInput = document.getElementById("user-input");
    const messagesDiv = document.getElementById("messages");

    chatForm.addEventListener("submit", function (e) {
        e.preventDefault();
        const message = userInput.value.trim();
        if (!message) return;

        // Display user message
        messagesDiv.innerHTML += `<div class="msg user-msg"><strong>You:</strong> ${message}</div>`;
        userInput.value = "";
        messagesDiv.scrollTop = messagesDiv.scrollHeight;

        // Check if user wants to talk to agent
        if (message.toLowerCase().includes("talk to agent") || message.toLowerCase().includes("whatsapp")) {
            messagesDiv.innerHTML += `<div class="msg bot-msg">Sure! You can chat with our reservation team directly on WhatsApp:<br><a href="https://wa.me/971502477593" target="_blank" class="btn btn-success mt-2">Chat on WhatsApp</a></div>`;
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
            return;
        }

        fetch("{{ route('chatbot.message') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ message: message })
        })
        .then(res => res.json())
        .then(data => {
            messagesDiv.innerHTML += `<div class="msg bot-msg"><strong>Bot:</strong> ${data.reply}</div>`;
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        })
        .catch(err => {
            messagesDiv.innerHTML += `<div class="msg bot-msg text-danger">Something went wrong. Please try again.</div>`;
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        });
    });

function checkBlockedDates(roomId, checkin, checkout, callback) {
    fetch(`/check-blocked-dates?room_id=${roomId}&checkin=${checkin}&checkout=${checkout}`)
        .then(res => res.json())
        .then(data => {
            if (data.blocked) {
                messagesDiv.innerHTML += `<div class="msg bot-msg">🚫 Sorry, your selected dates are not available. Please choose different dates.</div>`;
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            } else {
                callback();
            }
        })
        .catch(err => {
            messagesDiv.innerHTML += `<div class="msg bot-msg text-danger">⚠️ Something went wrong while checking availability.</div>`;
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        });
}

});
</script>

<style>
    .msg {
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        max-width: 80%;
        line-height: 1.5;
    }
    .user-msg {
        background: #d9fdd3;
        align-self: flex-end;
        text-align: right;
        margin-left: auto;
    }
    .bot-msg {
        background: #e9ecef;
        align-self: flex-start;
        margin-right: auto;
    }
.virtual-agent-popup {
    max-width: 350px; /* desktop limit */
    width: 100%;
    right: 10px;
    bottom: 20px;
    position: fixed;
    z-index: 9999;
}

/* Mobile fix */
@media (max-width: 576px) {
    .virtual-agent-popup {
        max-width: 100%;   /* full width */
        right: 0;          /* align to screen edge */
        left: 0;           /* center it */
        margin: 0 auto;    /* no side spacing */
        border-radius: 0;  /* optional: remove rounded corners for full-width */
    }
}
/* Optional: center or adjust for desktop */

</style>
@endpush
@push('scripts')