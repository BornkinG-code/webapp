(function(){
  let lastId = 0;
  let audioCtx = null;
  const orderList = document.getElementById('orderList');

  function playNewOrderBeep() {
    try {
      audioCtx = audioCtx || new (window.AudioContext || window.webkitAudioContext)();
      const osc = audioCtx.createOscillator();
      const gain = audioCtx.createGain();
      osc.type = 'sine';
      osc.frequency.value = 880;
      gain.gain.value = 0.001;
      osc.connect(gain);
      gain.connect(audioCtx.destination);
      const now = audioCtx.currentTime;
      gain.gain.exponentialRampToValueAtTime(0.18, now + 0.01);
      gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.22);
      osc.start(now);
      osc.stop(now + 0.23);
    } catch (e) {
      // ignore autoplay/device audio restrictions
    }
  }

  function render(orders){
    orderList.innerHTML = orders.map(o => {
      const items = o.items.map(i=>`<li>${i.name} x${i.quantity}</li>`).join('');
      return `<div class="col-12 col-lg-6"><div class="card p-3"><div class="d-flex justify-content-between"><h5>Order #${o.id}</h5><span class="badge text-bg-secondary">${o.status}</span></div><div>Table: ${o.table_name || ('T'+o.table_id)}</div><div>${o.customer_name} (${o.mobile})</div><ul>${items}</ul><small>${o.note || ''}</small><div class="mt-2"><button class="btn btn-sm btn-success" data-id="${o.id}" data-status="accepted">Accept</button> <button class="btn btn-sm btn-danger" data-id="${o.id}" data-status="rejected">Reject</button> <a class="btn btn-sm btn-outline-dark" target="_blank" href="print_kot.php?id=${o.id}">Print KOT</a></div></div></div>`;
    }).join('');

    orderList.querySelectorAll('button[data-status]').forEach(btn => {
      btn.onclick = async () => {
        const body = new URLSearchParams({id: btn.dataset.id, status: btn.dataset.status});
        await fetch(window.DTL.statusUrl, {method: 'POST', body});
        load();
      };
    });
  }

  async function load(){
    const res = await fetch(window.DTL.fetchUrl + '?last_id=' + lastId);
    const data = await res.json();
    if (data.has_new) playNewOrderBeep();
    if (data.max_id) { lastId = Math.max(lastId, data.max_id); }
    render(data.orders || []);
  }

  document.addEventListener('click', () => {
    if (audioCtx && audioCtx.state === 'suspended') audioCtx.resume().catch(() => {});
  }, { once: true });

  load();
  setInterval(load, 8000);
})();
