document.addEventListener('DOMContentLoaded', () => {
    // 1. Kaydırmaya duyarlı üst menü gölgesi
    const nav = document.getElementById('main-nav');
    if (nav) {
        const toggleScrolled = () => nav.classList.toggle('is-scrolled', window.scrollY > 10);
        toggleScrolled();
        window.addEventListener('scroll', toggleScrolled, { passive: true });
    }

    // 2. Sepet adedini sayfa yenilemeden sunucuda güncelle (/api/sepet/guncelle)
    const cartLines = document.getElementById('cart-lines');
    const cartAlert = document.getElementById('cart-alert');
    const subtotalEl = document.getElementById('subtotal');
    const cartCountEl = document.getElementById('cart-count');
    const csrf = document.body.dataset.csrf || '';

    if (cartLines) {
        let timer = null;
        cartLines.addEventListener('change', (e) => {
            const input = e.target.closest('.qty');
            if (!input) return;
            clearTimeout(timer);
            timer = setTimeout(async () => {
                const productId = Number(input.dataset.product || 0);
                const qty = Number(input.value || 0);
                try {
                    const res = await fetch('/api/sepet/guncelle', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': csrf,
                        },
                        body: JSON.stringify({ productId, qty }),
                    });
                    const data = await res.json();
                    if (cartAlert) {
                        if (data.error) {
                            cartAlert.textContent = data.error;
                            cartAlert.classList.remove('d-none');
                        } else {
                            cartAlert.classList.add('d-none');
                        }
                    }
                    if (Array.isArray(data.lines)) {
                        const map = new Map(data.lines.map((l) => [Number(l.id), l]));
                        cartLines.querySelectorAll('[data-line]').forEach((row) => {
                            const id = Number(row.dataset.line);
                            const line = map.get(id);
                            if (!line) {
                                row.remove();
                            } else {
                                const qInput = row.querySelector('.qty');
                                const totalEl = row.querySelector('.line-total');
                                if (qInput) qInput.value = line.qty;
                                if (totalEl) totalEl.textContent = line.total;
                            }
                        });
                        if (data.lines.length === 0) {
                            window.location.reload();
                            return;
                        }
                    }
                    if (subtotalEl && data.subtotal) subtotalEl.textContent = data.subtotal;
                    if (cartCountEl && typeof data.count === 'number') {
                        cartCountEl.textContent = String(data.count);
                        cartCountEl.classList.remove('is-pop');
                        void cartCountEl.offsetWidth;
                        cartCountEl.classList.add('is-pop');
                    }
                } catch {
                    if (cartAlert) {
                        cartAlert.textContent = 'Sepet güncellenirken bağlantı hatası oluştu.';
                        cartAlert.classList.remove('d-none');
                    }
                }
            }, 120);
        });
    }

    // 3. Ürün detay görseli büyütme (Lightbox)
    const lightbox = document.getElementById('img-lightbox');
    if (lightbox) {
        const lbImg = lightbox.querySelector('img');
        const closeBtn = lightbox.querySelector('.sc-lightbox-close');
        const closeBox = () => {
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
        };
        document.querySelectorAll('[data-lightbox]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const img = trigger.querySelector('img');
                if (!img || !lbImg) return;
                lbImg.src = img.src;
                lbImg.alt = img.alt;
                lightbox.classList.add('is-open');
                lightbox.setAttribute('aria-hidden', 'false');
            });
        });
        closeBtn?.addEventListener('click', closeBox);
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeBox();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && lightbox.classList.contains('is-open')) closeBox();
        });
    }

    // 4. Giriş sayfasında demo hesap hızlı doldurma
    document.querySelectorAll('[data-demo-email]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const form = chip.closest('.surface-card')?.querySelector('form');
            const emailInput = form?.querySelector('input[name="email"]');
            const passInput = form?.querySelector('input[name="password"]');
            if (emailInput) emailInput.value = chip.dataset.demoEmail || '';
            if (passInput) passInput.value = 'demo12345';
            emailInput?.focus();
        });
    });
});
