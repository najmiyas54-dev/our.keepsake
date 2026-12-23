<script>
(function () {
    var lastCount = 0;
    var inboxUrl = '{{ url("/inbox") }}';
    var unreadUrl = '{{ url("/inbox/unread") }}';
    var iconUrl = '{{ asset("images/chessy.jpg") }}';

    if ('Notification' in window && Notification.permission === 'default') {
        document.addEventListener('click', function() {
            Notification.requestPermission();
        }, { once: true });
    }

    function showBanner(count) {
        var old = document.getElementById('inapp-notif');
        if (old) old.remove();

        if (!document.getElementById('inapp-style')) {
            var s = document.createElement('style');
            s.id = 'inapp-style';
            s.textContent = '@keyframes slideUp{from{opacity:0;transform:translateX(-50%) translateY(20px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}';
            document.head.appendChild(s);
        }

        var el = document.createElement('div');
        el.id = 'inapp-notif';
        el.style.cssText = 'position:fixed;bottom:20px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,#e07aaa,#93c5fd);color:#fff;padding:12px 22px;border-radius:20px;font-family:Poppins,sans-serif;font-size:0.88rem;font-weight:600;z-index:9999;box-shadow:0 8px 32px rgba(224,122,170,0.4);display:flex;align-items:center;gap:8px;white-space:nowrap;animation:slideUp 0.3s ease;';

        var text = document.createElement('span');
        text.textContent = '💌 ' + count + ' pesan baru!';

        var link = document.createElement('a');
        link.href = inboxUrl;
        link.textContent = 'Buka';
        link.style.cssText = 'color:#fff;font-weight:700;text-decoration:underline;';

        var close = document.createElement('button');
        close.textContent = '✕';
        close.style.cssText = 'background:none;border:none;color:#fff;font-size:1.1rem;cursor:pointer;line-height:1;padding:0;';
        close.onclick = function() { el.remove(); };

        el.appendChild(text);
        el.appendChild(link);
        el.appendChild(close);
        document.body.appendChild(el);

        setTimeout(function() { if (el.parentElement) el.remove(); }, 5000);
    }

    function checkNotif() {
        fetch(unreadUrl)
            .then(function(r) { return r.json(); })
            .then(function(data) {
                var count = data.count || 0;

                document.querySelectorAll('.notif-badge').forEach(function(b) {
                    b.textContent = count;
                    b.style.display = count > 0 ? 'inline-flex' : 'none';
                });

                if (count > lastCount) {
                    if ('Notification' in window && Notification.permission === 'granted') {
                        new Notification('💌 Our Keepsake', {
                            body: 'Kamu punya ' + count + ' pesan baru!',
                            icon: iconUrl,
                            tag: 'inbox-notif',
                            renotify: true,
                        });
                    }
                    showBanner(count);
                }
                lastCount = count;
            }).catch(function() {});
    }

    checkNotif();
    setInterval(checkNotif, 5000);
})();
</script>
