(() => {
  'use strict';

  const ready = (fn) => {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  };

  const rupiah = (value) => 'Rp' + Number(value || 0).toLocaleString('id-ID');

  function initMobileMenu() {
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');
    if (!toggle || !menu) return;
    toggle.addEventListener('click', () => {
      const open = menu.classList.toggle('hidden') === false;
      toggle.setAttribute('aria-expanded', String(open));
    });
  }

  function initFlash() {
    document.querySelectorAll('[data-dismiss]').forEach((button) => {
      button.addEventListener('click', () => {
        const target = button.closest('[data-toast]');
        if (target) target.remove();
      });
    });
    document.querySelectorAll('[data-toast]').forEach((toast) => {
      window.setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 240ms ease';
        window.setTimeout(() => toast.remove(), 260);
      }, 6500);
    });
  }

  function initConfirmations() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
      form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
      });
    });
    document.querySelectorAll('button[data-confirm]').forEach((button) => {
      button.addEventListener('click', (event) => {
        if (!window.confirm(button.dataset.confirm)) event.preventDefault();
      });
    });
  }

  function initFilters() {
    const toggle = document.querySelector('[data-filter-toggle]');
    const panel = document.querySelector('[data-filter-panel]');
    if (toggle && panel) {
      toggle.addEventListener('click', () => {
        const hidden = panel.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', String(!hidden));
      });
    }

    const listButton = document.querySelector('[data-view-list]');
    const mapButton = document.querySelector('[data-view-map]');
    const listPanel = document.querySelector('[data-results-list]');
    const mapPanel = document.querySelector('[data-results-map]');
    if (listButton && mapButton && listPanel && mapPanel) {
      const setView = (view) => {
        const showMap = view === 'map';
        listPanel.classList.toggle('hidden', showMap);
        mapPanel.classList.toggle('hidden', !showMap);
        listButton.classList.toggle('chip-active', !showMap);
        mapButton.classList.toggle('chip-active', showMap);
        if (showMap) {
          window.setTimeout(() => window.dispatchEvent(new Event('resize')), 60);
        }
      };
      listButton.addEventListener('click', () => setView('list'));
      mapButton.addEventListener('click', () => setView('map'));
    }
  }

  function initGeolocation() {
    document.querySelectorAll('[data-geolocate]').forEach((button) => {
      button.addEventListener('click', () => {
        if (!navigator.geolocation) {
          button.textContent = 'Lokasi tidak didukung';
          return;
        }
        const label = button.querySelector('[data-geo-label]') || button;
        const original = label.textContent;
        label.textContent = 'Mencari lokasi…';
        navigator.geolocation.getCurrentPosition(
          (position) => {
            document.querySelectorAll('[data-latitude]').forEach((input) => {
              input.value = position.coords.latitude.toFixed(7);
            });
            document.querySelectorAll('[data-longitude]').forEach((input) => {
              input.value = position.coords.longitude.toFixed(7);
            });
            label.textContent = 'Lokasi terdeteksi';
            document.querySelectorAll('[data-geo-note]').forEach((note) => {
              note.classList.remove('hidden');
            });
            window.setTimeout(() => { label.textContent = original; }, 3000);
          },
          () => {
            label.textContent = 'Izin lokasi ditolak';
            window.setTimeout(() => { label.textContent = original; }, 3000);
          },
          { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
        );
      });
    });
  }

  function initServicePicker() {
    const select = document.querySelector('[data-service-select]');
    if (!select) return;
    const priceTarget = document.querySelector('[data-service-price]');
    const daysTarget = document.querySelector('[data-service-days]');
    const fabricSelect = document.querySelector('[data-fabric-select]');
    const workSelect = document.querySelector('[data-work-select]');
    const estimate = document.querySelector('[data-price-estimate]');
    const summary = document.querySelector('[data-service-summary]');

    const fabricLabels = {
      pelanggan: 'Bahan dari pelanggan',
      penjahit: 'Bahan dari penjahit',
    };
    const workLabels = {
      jahit_saja: 'Jahit saja',
      pola_potong_jahit: 'Pola, potong, dan jahit',
    };

    const update = () => {
      const option = select.options[select.selectedIndex];
      if (!option || !option.value) {
        if (priceTarget) priceTarget.textContent = 'Pilih layanan';
        if (daysTarget) daysTarget.textContent = '';
        if (summary) summary.classList.add('hidden');
        return;
      }
      const min = Number(option.dataset.min || 0);
      const max = Number(option.dataset.max || 0);
      const days = option.dataset.days || '';
      const fabrics = (option.dataset.fabrics || 'pelanggan,penjahit').split(',').filter(Boolean);
      const works = (option.dataset.works || 'jahit_saja,pola_potong_jahit').split(',').filter(Boolean);

      if (priceTarget) priceTarget.textContent = min === max ? rupiah(min) : `${rupiah(min)}–${rupiah(max)}`;
      if (daysTarget) daysTarget.textContent = days ? `Estimasi ${days} hari` : '';
      if (estimate) estimate.textContent = min === max ? rupiah(min) : `${rupiah(min)}–${rupiah(max)}`;

      if (fabricSelect) {
        const current = fabricSelect.value;
        fabricSelect.innerHTML = '';
        fabrics.forEach((value) => {
          const el = document.createElement('option');
          el.value = value;
          el.textContent = fabricLabels[value] || value;
          if (value === current) el.selected = true;
          fabricSelect.appendChild(el);
        });
      }
      if (workSelect) {
        const current = workSelect.value;
        workSelect.innerHTML = '';
        works.forEach((value) => {
          const el = document.createElement('option');
          el.value = value;
          el.textContent = workLabels[value] || value;
          if (value === current) el.selected = true;
          workSelect.appendChild(el);
        });
      }
      if (summary) summary.classList.remove('hidden');
    };

    select.addEventListener('change', update);
    update();
  }

  function initPaymentMethods() {
    document.querySelectorAll('[data-payment-form]').forEach((form) => {
      form.querySelectorAll('input[name="method"]').forEach((input) => {
        input.addEventListener('change', () => {
          form.querySelectorAll('[data-method-card]').forEach((card) => {
            card.classList.toggle('border-maroon', card.contains(input) && input.checked);
            card.classList.toggle('bg-cream', card.contains(input) && input.checked);
          });
        });
      });
    });
  }

  function initCopy() {
    document.querySelectorAll('[data-copy]').forEach((button) => {
      button.addEventListener('click', async () => {
        const value = button.dataset.copy || '';
        try {
          await navigator.clipboard.writeText(value);
          const original = button.textContent;
          button.textContent = 'Tersalin';
          window.setTimeout(() => { button.textContent = original; }, 1800);
        } catch {
          window.prompt('Salin kode berikut:', value);
        }
      });
    });
  }

  function initImagePreview() {
    document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
      const target = document.querySelector(input.dataset.preview);
      if (!target) return;
      input.addEventListener('change', () => {
        const file = input.files && input.files[0];
        if (!file) {
          target.innerHTML = '';
          return;
        }
        const image = document.createElement('img');
        image.src = URL.createObjectURL(file);
        image.alt = 'Pratinjau berkas';
        image.className = 'mt-2 h-32 w-full rounded-xl border border-line object-cover';
        target.innerHTML = '';
        target.appendChild(image);
      });
    });
  }

  function initChat() {
    const shell = document.querySelector('[data-chat]');
    if (!shell) return;
    const thread = shell.querySelector('[data-chat-thread]');
    const form = shell.querySelector('form');
    const input = form ? form.querySelector('textarea, input[name="body"]') : null;
    const empty = shell.querySelector('[data-chat-empty]');
    let lastId = Number(shell.dataset.lastId || 0);
    const me = Number(shell.dataset.me || 0);
    const pollUrl = shell.dataset.pollUrl;
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const scroll = () => {
      thread.scrollTop = thread.scrollHeight;
    };

    const addMessage = (message, prepend = false) => {
      if (document.querySelector(`[data-message-id="${message.id}"]`)) return;
      const mine = Number(message.sender_id) === me;
      const wrapper = document.createElement('div');
      wrapper.dataset.messageId = message.id;
      wrapper.className = mine ? 'flex justify-end' : 'flex justify-start';
      const bubble = document.createElement('div');
      bubble.className = mine
        ? 'max-w-[85%] rounded-2xl rounded-br-md bg-maroon px-4 py-2.5 text-sm text-white'
        : 'max-w-[85%] rounded-2xl rounded-bl-md border border-line bg-surface px-4 py-2.5 text-sm';
      const name = document.createElement('p');
      name.className = mine ? 'mb-1 text-[10px] font-semibold text-cream/70' : 'mb-1 text-[10px] font-semibold text-muted';
      name.textContent = mine ? 'Anda' : (message.sender_name || 'Pengguna');
      const body = document.createElement('p');
      body.className = 'whitespace-pre-line';
      body.textContent = message.body;
      const time = document.createElement('p');
      time.className = mine ? 'mt-1 text-right text-[10px] text-cream/60' : 'mt-1 text-[10px] text-muted';
      time.textContent = message.created_label || '';
      bubble.append(name, body, time);
      wrapper.appendChild(bubble);
      if (prepend) thread.prepend(wrapper);
      else thread.appendChild(wrapper);
      if (empty) empty.classList.add('hidden');
      lastId = Math.max(lastId, Number(message.id));
      shell.dataset.lastId = String(lastId);
      scroll();
    };

    const poll = async () => {
      if (!pollUrl || document.hidden) return;
      try {
        const response = await fetch(`${pollUrl}?after=${lastId}`, {
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!response.ok) return;
        const data = await response.json();
        (data.messages || []).forEach((message) => addMessage(message));
      } catch {
        /* polling is best-effort */
      }
    };

    if (form) {
      form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!input || input.value.trim() === '') return;
        const submit = form.querySelector('button[type="submit"]');
        if (submit) submit.disabled = true;
        try {
          const body = new FormData(form);
          body.set('_token', token);
          const response = await fetch(form.action, {
            method: 'POST',
            body,
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          });
          if (!response.ok) throw new Error('failed');
          const data = await response.json();
          if (data.message) addMessage(data.message);
          input.value = '';
          input.style.height = '';
        } catch {
          form.submit();
        } finally {
          if (submit) submit.disabled = false;
        }
      });
      if (input) {
        input.addEventListener('keydown', (event) => {
          if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            form.requestSubmit();
          }
        });
      }
    }

    scroll();
    window.setInterval(poll, 6000);
  }

  function initMaps() {
    if (typeof L === 'undefined') return;

    const baseIcon = (label) => L.divIcon({
      className: '',
      html: `<div class="map-marker"><span>${String(label).replace(/[<>&"]/g, '')}</span></div>`,
      iconSize: [34, 34],
      iconAnchor: [17, 34],
      popupAnchor: [0, -30],
    });

    document.querySelectorAll('[data-map]').forEach((mapEl) => {
      const center = [Number(mapEl.dataset.lat || -7.7956), Number(mapEl.dataset.lng || 110.3695)];
      const zoom = Number(mapEl.dataset.zoom || 12);
      const map = L.map(mapEl, { scrollWheelZoom: false }).setView(center, zoom);
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap',
      }).addTo(map);

      let markers = [];
      try {
        markers = JSON.parse(document.getElementById(mapEl.dataset.markers || '')?.textContent || '[]');
      } catch {
        markers = [];
      }
      const bounds = [];
      markers.forEach((marker, index) => {
        if (!marker.lat || !marker.lng) return;
        const point = [Number(marker.lat), Number(marker.lng)];
        bounds.push(point);
        L.marker(point, { icon: baseIcon(index + 1) })
          .addTo(map)
          .bindPopup(`<div style="font-family:Inter,sans-serif;min-width:150px"><strong style="color:#482326">${marker.name}</strong><br><span style="font-size:12px;color:#6B625C">${marker.meta || ''}</span><br><a href="${marker.url}" style="font-size:12px;color:#482326;font-weight:600">Lihat profil</a></div>`);
      });
      if (bounds.length) map.fitBounds(bounds, { padding: [30, 30], maxZoom: 14 });
    });

    document.querySelectorAll('[data-map-picker]').forEach((mapEl) => {
      const latInput = document.querySelector('[data-latitude]');
      const lngInput = document.querySelector('[data-longitude]');
      const note = document.querySelector('[data-pin-note]');
      const lat = Number((latInput && latInput.value) || mapEl.dataset.lat || -7.7956);
      const lng = Number((lngInput && lngInput.value) || mapEl.dataset.lng || 110.3695);
      const map = L.map(mapEl, { scrollWheelZoom: false }).setView([lat, lng], 14);
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap',
      }).addTo(map);
      const marker = L.marker([lat, lng], { icon: baseIcon('•'), draggable: true }).addTo(map);
      const sync = (position) => {
        if (latInput) latInput.value = position.lat.toFixed(7);
        if (lngInput) lngInput.value = position.lng.toFixed(7);
        if (note) note.textContent = 'Titik lokasi dipilih. Detail alamat tetap hanya dibagikan setelah pesanan diterima.';
      };
      marker.on('dragend', () => sync(marker.getLatLng()));
      map.on('click', (event) => {
        marker.setLatLng(event.latlng);
        sync(event.latlng);
      });
      window.setTimeout(() => map.invalidateSize(), 100);
    });
  }

  function initOrderEstimate() {
    const form = document.querySelector('[data-order-form]');
    if (!form) return;
    const service = form.querySelector('[data-service-select]');
    const fabric = form.querySelector('[data-fabric-select]');
    const work = form.querySelector('[data-work-select]');
    const box = form.querySelector('[data-order-summary]');
    if (!service || !box) return;
    const update = () => {
      if (!service.value) {
        box.classList.add('hidden');
        return;
      }
      const option = service.options[service.selectedIndex];
      const min = Number(option.dataset.min || 0);
      const max = Number(option.dataset.max || 0);
      const fabricText = fabric && fabric.selectedOptions[0] ? fabric.selectedOptions[0].textContent : '';
      const workText = work && work.selectedOptions[0] ? work.selectedOptions[0].textContent : '';
      box.classList.remove('hidden');
      box.querySelector('[data-summary-service]').textContent = option.textContent.split(' — ')[0];
      box.querySelector('[data-summary-fabric]').textContent = fabricText;
      box.querySelector('[data-summary-work]').textContent = workText;
      box.querySelector('[data-summary-price]').textContent = min === max ? rupiah(min) : `${rupiah(min)}–${rupiah(max)}`;
    };
    ['change'].forEach((eventName) => {
      service.addEventListener(eventName, update);
      if (fabric) fabric.addEventListener(eventName, update);
      if (work) work.addEventListener(eventName, update);
    });
    update();
  }

  function initRoleToggle() {
    const inputs = document.querySelectorAll('[data-role-input]');
    const panels = document.querySelectorAll('[data-role-panel]');
    if (!inputs.length || !panels.length) return;
    const update = () => {
      const selected = document.querySelector('[data-role-input]:checked');
      const role = selected ? selected.value : 'customer';
      panels.forEach((panel) => {
        panel.classList.toggle('hidden', panel.dataset.rolePanel !== role);
      });
    };
    inputs.forEach((input) => input.addEventListener('change', update));
    update();
  }

  function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach((group) => {
      const buttons = group.querySelectorAll('[data-tab-target]');
      const panels = group.querySelectorAll('[data-tab-panel]');
      buttons.forEach((button) => {
        button.addEventListener('click', () => {
          buttons.forEach((item) => item.classList.remove('chip-active'));
          button.classList.add('chip-active');
          panels.forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.tabPanel !== button.dataset.tabTarget);
          });
        });
      });
    });
  }

  ready(() => {
    initMobileMenu();
    initFlash();
    initConfirmations();
    initFilters();
    initGeolocation();
    initServicePicker();
    initPaymentMethods();
    initCopy();
    initImagePreview();
    initChat();
    initMaps();
    initOrderEstimate();
    initRoleToggle();
    initTabs();
  });
})();
