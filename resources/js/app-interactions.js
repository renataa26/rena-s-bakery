/* ============================================================
   Sakura Bakery - interaksi umum: menu mobile, stepper qty,
   hitung ongkir checkout, dan efek "pop" kartu.
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {
  /* --- modal masuk / daftar --- */
  const authDialog = document.querySelector('[data-auth-dialog]');

  if (authDialog) {
    const panels = authDialog.querySelectorAll('[data-auth-panel]');

    const showAuth = (mode) => {
      panels.forEach((panel) => {
        panel.hidden = panel.dataset.authPanel !== mode;
      });
      authDialog.setAttribute('aria-labelledby', mode === 'register' ? 'auth-register-title' : 'auth-dialog-title');
      if (!authDialog.open) authDialog.showModal();
      authDialog.querySelector(`[data-auth-panel="${mode}"] input:not([type="hidden"])`)?.focus();
    };

    document.querySelectorAll('[data-auth-open]').forEach((link) => {
      link.addEventListener('click', (event) => {
        event.preventDefault();
        showAuth(link.dataset.authOpen);
      });
    });

    authDialog.querySelectorAll('[data-auth-switch]').forEach((button) => {
      button.addEventListener('click', () => showAuth(button.dataset.authSwitch));
    });

    authDialog.querySelector('[data-auth-close]')?.addEventListener('click', () => authDialog.close());
    authDialog.addEventListener('click', (event) => {
      if (event.target === authDialog) authDialog.close();
    });

    if (authDialog.dataset.initialMode) showAuth(authDialog.dataset.initialMode);
  }

  /* --- menu mobile --- */
  const toggle = document.querySelector('[data-menu-toggle]');
  const nav = document.querySelector('[data-nav-links]');

  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    nav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* --- stepper qty --- */
  document.querySelectorAll('[data-qty]').forEach((box) => {
    const input = box.querySelector('input');
    if (!input) return;

    box.querySelectorAll('button').forEach((btn) => {
      btn.addEventListener('click', () => {
        const step = Number(btn.dataset.step || 0);
        const min = Number(input.min || 0);
        const max = Number(input.max || 99);
        const next = Math.min(max, Math.max(min, Number(input.value || 1) + step));
        input.value = next;

        if (box.dataset.autoSubmit !== undefined && input.form) {
          input.form.requestSubmit();
        }
      });
    });
  });

  /* --- checkout: ongkir mengikuti metode pengambilan --- */
  const checkout = document.querySelector('[data-checkout]');

  if (checkout) {
    const subtotal = Number(checkout.dataset.subtotal || 0);
    const fee = Number(checkout.dataset.fee || 0);
    const freeMin = Number(checkout.dataset.freeMin || 0);
    const feeLine = document.querySelector('[data-fee-line]');
    const totalLine = document.querySelector('[data-total-line]');
    const addressBox = document.querySelector('[data-address-box]');
    const addressInput = document.querySelector('[data-address-input]');
    const formatter = new Intl.NumberFormat('id-ID');

    const render = () => {
      const selected = checkout.querySelector('input[name="fulfillment"]:checked');
      const isDelivery = selected && selected.value === 'delivery';
      const deliveryFee = isDelivery && subtotal < freeMin ? fee : 0;

      if (addressBox) addressBox.hidden = !isDelivery;
      if (addressInput) addressInput.required = Boolean(isDelivery);

      if (feeLine) {
        feeLine.textContent = deliveryFee === 0
          ? (isDelivery ? 'Gratis' : 'Rp 0')
          : `Rp ${formatter.format(deliveryFee)}`;
      }
      if (totalLine) totalLine.textContent = `Rp ${formatter.format(subtotal + deliveryFee)}`;
    };

    checkout.querySelectorAll('input[name="fulfillment"]').forEach((radio) => {
      radio.addEventListener('change', render);
    });

    render();
  }

  /* --- efek pop kartu produk saat diklik --- */
  document.querySelectorAll('.product-card').forEach((card) => {
    card.addEventListener('animationend', () => card.classList.remove('is-pop'));
  });
});
