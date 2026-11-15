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

{{-- Chatway live chat. Off until this site has its own widget: create one at
     chatway.app, put its ID in the tag below and remove the comment markers
     around it. Never reuse another site's ID; its conversations would land in
     that site's inbox.

     To change it: swap the ID in the tag below, redeploy this file and run
     `php artisan view:clear` on the server, or the compiled view keeps
     serving the old markup.

     base.blade.php includes this file, and the admin panel extends a different
     layout, so the widget renders on the public pages only.

     Do not try to confirm it with headless Chrome: Chatway paints nothing under
     a HeadlessChrome user agent, and under a spoofed one it loads its DOM but
     keeps .disable--widget (display:none). That is its own bot handling, not a
     broken install. prod-api.chatway.app/api/widget/<id> 404s for every ID
     including known-live ones, so it is useless as a check too. Confirm the tag
     is in the served HTML, then look in a real browser. --}}
{{-- <script id="chatway" async="true" src="https://cdn.chatway.app/widget.js?id=WIDGET-ID-HERE"></script> --}}

{{-- End livechat code  --}}




