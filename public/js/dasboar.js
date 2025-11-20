// Minimal interactivity for dasboar demo
document.addEventListener('DOMContentLoaded', function(){
    // Handle buy button clicks: POST to /cart/add and update button state
    function csrfToken(){
        const m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.getAttribute('content') : '';
    }

    document.querySelectorAll('.buy').forEach(function(btn){
        btn.addEventListener('click', async function(){
            const id = btn.getAttribute('data-id');
            if (!id) return;

            btn.disabled = true;
            const previous = btn.textContent;
            btn.textContent = 'Menambahkan...';

            try{
                const res = await fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ id: parseInt(id,10), qty: 1 })
                });

                if (!res.ok) throw new Error('Network error');
                const json = await res.json();
                if (json.success) {
                    // redirect user to checkout for this product
                    window.location.href = '/checkout/' + id;
                    return;
                } else {
                    btn.textContent = 'Error';
                    btn.disabled = false;
                    setTimeout(()=> btn.textContent = previous, 1500);
                }
            } catch(err){
                console.error(err);
                btn.textContent = 'Gagal';
                btn.disabled = false;
                setTimeout(()=> btn.textContent = previous, 1500);
            }
        });
    });

        // Favorite toggle buttons
        document.querySelectorAll('.fav-toggle').forEach(function(btn){
            btn.addEventListener('click', async function(e){
                e.preventDefault();
                const id = btn.getAttribute('data-id');
                if (!id) return;
                const previous = btn.innerHTML;
                btn.disabled = true;
                try{
                    const res = await fetch('/favorites/toggle', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken(),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ id: parseInt(id,10) })
                    });
                    if (!res.ok) throw new Error('Network');
                    const json = await res.json();
                    if (json.success) {
                        // toggle visual state
                        if (json.status === 'added') {
                            btn.classList.add('fav-on');
                            btn.innerHTML = '❤';
                        } else {
                            btn.classList.remove('fav-on');
                            btn.innerHTML = '♡';
                        }
                        // update badge count if present
                        const badge = document.getElementById('favorites-badge');
                        if (badge) {
                            // fetch new count via session length isn't available; approximate using existing value
                            let v = parseInt(badge.textContent || '0',10);
                            v = json.status === 'added' ? v+1 : Math.max(0, v-1);
                            badge.textContent = v > 0 ? v : '';
                            badge.style.display = v > 0 ? 'inline-block' : 'none';
                        }
                    }
                } catch(err){
                    console.error(err);
                } finally {
                    btn.disabled = false;
                }
            });
        });
});
