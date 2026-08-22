{{-- Add your livechat, telegram code here  --}}

{{--Start whatsapp code --}}

@if($settings->whatsapp)
<script type="text/javascript">
    (function () {
        var options = {
            whatsapp: "{{$settings->whatsapp}}", // WhatsApp number
            call_to_action: "Message us", // Call to action
            position: "left", // Position may be 'right' or 'left'
            pre_filled_message: "Hello I am", // WhatsApp pre-filled message
        };
        var proto = document.location.protocol, host = "getbutton.io", url = proto + "//static." + host;
        var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
        s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
        var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    })();
</script>
@endif

{{-- End whatsap code  --}}


{{-- Paste Your  Live chart code  From Down Here --}}

{{-- Chatway live chat. This widget ID belongs to Freeway Shipments; a new
     client branch must create its own at chatway.app, because reusing this one
     would drop their visitors' conversations into this client's inbox.

     base.blade.php includes this file, and the admin panel extends a different
     layout, so the widget renders on the public pages only.

     Do not try to confirm it with headless Chrome: Chatway paints nothing under
     a HeadlessChrome user agent, and under a spoofed one it loads its DOM but
     keeps .disable--widget (display:none). That is its own bot handling, not a
     broken install. Check the tag is in the HTML, then look in a real browser. --}}
<script id="chatway" async="true" src="https://cdn.chatway.app/widget.js?id=r63hdNxHjMm5"></script>

{{-- End livechat code  --}}




