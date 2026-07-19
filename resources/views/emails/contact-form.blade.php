<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .field { margin-bottom: 12px; }
        .label { font-weight: bold; color: #666; font-size: 12px; text-transform: uppercase; }
        .value { margin-top: 4px; }
        .message-box { background: #f5f5f5; padding: 16px; border-radius: 8px; margin-top: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>New Contact Form Message</h2>
        <div class="field">
            <div class="label">From</div>
            <div class="value">{{ $senderName }} &lt;{{ $senderEmail }}&gt;</div>
        </div>
        <div class="field">
            <div class="label">Phone</div>
            <div class="value">{{ $senderPhone }}</div>
        </div>
        <div class="field">
            <div class="label">Subject</div>
            <div class="value">{{ $subject }}</div>
        </div>
        <div class="field">
            <div class="label">Message</div>
            <div class="message-box">{{ $message }}</div>
        </div>
    </div>
</body>
</html>
